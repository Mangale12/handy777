<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\ChatQuestionOptionService;
use App\Services\ChatPushService;

class ChatController extends Controller
{
    private const VISITOR_ONLINE_TIMEOUT = 60;

    public function index(Request $request)
    {
        $this->touchAgentPresence();
        $status = in_array($request->query('status', 'open'), ['open', 'closed', 'all'], true)
            ? $request->query('status', 'open')
            : 'open';
        $sessionsQuery = $this->sessionQuery();
        if ($status !== 'all') {
            $sessionsQuery->where('s.status', $status);
        }
        $sessions = $sessionsQuery->get();
        $selectedSession = null;
        $messages = collect();

        if ($request->filled('session')) {
            $selectedSession = $this->findSession($request->query('session'));

            if ($selectedSession) {
                if (!$sessions->contains('session_id', $selectedSession->session_id)) {
                    $selectedSummary = $this->sessionQuery()
                        ->where('s.session_id', $selectedSession->session_id)
                        ->first();
                    if ($selectedSummary) {
                        $sessions->prepend($selectedSummary);
                    }
                }
                $this->markSessionAsRead($selectedSession->session_id);
                $this->syncAgentMessageStatuses($selectedSession->session_id);
                $messages = $this->messageCollection($selectedSession->session_id);
            }
        }

        return view('admin.chat.index', [
            'sessions' => $sessions,
            'selectedSession' => $selectedSession,
            'messages' => $messages,
            'status' => $status,
        ]);
    }

    public function sessions(Request $request): JsonResponse
    {
        $this->touchAgentPresence();
        $query = $this->sessionQuery();

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('s.status', $request->input('status'));
        }

        $searchTerm = trim((string) $request->input('search', ''));
        if ($searchTerm !== '') {
            $search = '%' . $searchTerm . '%';
            $query->where(function ($builder) use ($search) {
                $builder->where('s.session_id', 'like', $search)
                    ->orWhere('s.visitor_name', 'like', $search)
                    ->orWhere('s.visitor_email', 'like', $search)
                    ->orWhere('s.ip_address', 'like', $search)
                    ->orWhereExists(function ($formQuery) use ($search) {
                        $formQuery->select(DB::raw(1))
                            ->from('forms as f')
                            ->whereColumn('f.email', 's.visitor_email')
                            ->where(function ($formBuilder) use ($search) {
                                $formBuilder->where('f.full_name', 'like', $search)
                                    ->orWhere('f.number', 'like', $search)
                                    ->orWhere('f.game_id', 'like', $search)
                                    ->orWhere('f.facebook_name', 'like', $search)
                                    ->orWhere('f.mail', 'like', $search);
                            });
                    })
                    ->orWhereExists(function ($messageQuery) use ($search) {
                        $messageQuery->select(DB::raw(1))
                            ->from('chat_messages as cm')
                            ->whereColumn('cm.session_id', 's.session_id')
                            ->where(function ($messageBuilder) use ($search) {
                                $messageBuilder->where('cm.message', 'like', $search)
                                    ->orWhere('cm.file_name', 'like', $search);
                            });
                    });
            });
        }

        return response()->json(['sessions' => $query->get()]);
    }

    public function quickQuestions(ChatQuestionOptionService $questionOptions): JsonResponse
    {
        return response()->json([
            'quick_questions' => $questionOptions->quickQuestions(false, 'admin'),
        ]);
    }

    public function pushConfig(): JsonResponse
    {
        return response()->json([
            'enabled' => ChatPushService::isConfigured(),
            'public_key' => config('services.webpush.public_key'),
        ]);
    }

    public function subscribePush(Request $request): JsonResponse
    {
        if (!ChatPushService::isConfigured()) {
            return response()->json(['message' => 'Web Push is not configured on the server.'], 503);
        }

        $data = $request->validate([
            'endpoint' => ['required', 'url', 'max:2048'],
            'keys' => ['required', 'array'],
            'keys.p256dh' => ['required', 'string', 'max:512'],
            'keys.auth' => ['required', 'string', 'max:512'],
            'contentEncoding' => ['nullable', 'string', 'in:aes128gcm,aesgcm'],
        ]);

        DB::table('chat_push_subscriptions')->updateOrInsert(
            ['endpoint' => $data['endpoint']],
            [
                'user_id' => optional($request->user())->id,
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
                'updated_at' => now('UTC'),
                'created_at' => now('UTC'),
            ]
        );

        return response()->json(['success' => true]);
    }

    public function unsubscribePush(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url', 'max:2048'],
        ]);

        DB::table('chat_push_subscriptions')->where('endpoint', $data['endpoint'])->delete();

        return response()->json(['success' => true]);
    }

    public function messages(string $sessionId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);
        $this->touchAgentPresence($session->session_id);
        $this->markSessionAsRead($session->session_id);
        $this->syncAgentMessageStatuses($session->session_id);

        return response()->json([
            'session' => $this->sessionQuery()->where('s.session_id', $session->session_id)->first(),
            'messages' => $this->messageCollection($session->session_id),
        ]);
    }

    public function updateProfile(Request $request, string $sessionId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);
        $currentEmail = strtolower(trim((string) $session->visitor_email));
        $data = $request->validate([
            'full_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'number' => ['nullable', 'string', 'max:50'],
            'game_id' => ['nullable', 'string', 'max:100'],
            'facebook_name' => ['nullable', 'string', 'max:100'],
        ]);

        $email = strtolower(trim($data['email']));
        $fullName = trim((string) ($data['full_name'] ?? ''));
        $number = trim((string) ($data['number'] ?? ''));
        $gameId = trim((string) ($data['game_id'] ?? ''));
        $facebookName = trim((string) ($data['facebook_name'] ?? ''));

        if (Schema::hasTable('chat_emails')) {
            $currentChatEmailId = DB::table('chat_emails')
                ->whereRaw('LOWER(TRIM(email)) = ?', [$currentEmail])
                ->value('id');
            $duplicateQuery = DB::table('chat_emails')
                ->whereRaw('LOWER(TRIM(email)) = ?', [$email]);
            if ($currentChatEmailId) {
                $duplicateQuery->where('id', '!=', $currentChatEmailId);
            }
            $duplicate = $duplicateQuery->exists();

            if ($duplicate && $email !== $currentEmail) {
                return response()->json(['message' => 'That email is already assigned to another chat account.'], 422);
            }
        }

        DB::transaction(function () use ($session, $currentEmail, $email, $fullName, $number, $gameId, $facebookName): void {
            if (Schema::hasTable('chat_emails')) {
                DB::table('chat_emails')
                    ->whereRaw('LOWER(TRIM(email)) = ?', [$currentEmail])
                    ->update([
                        'email' => $email,
                        'display_name' => $fullName ?: null,
                        'phone' => $number ?: null,
                        'game_id' => $gameId ?: null,
                        'facebook_name' => $facebookName ?: null,
                        'updated_at' => now('UTC'),
                    ]);
            }

            if (Schema::hasTable('forms')) {
                $form = DB::table('forms')
                    ->whereRaw('LOWER(TRIM(email)) = ?', [$currentEmail])
                    ->orderByDesc('id')
                    ->first();

                if ($form) {
                    DB::table('forms')
                        ->where('id', $form->id)
                        ->update([
                            'full_name' => $fullName ?: null,
                            'email' => $email,
                            'number' => $number ?: null,
                            'game_id' => $gameId ?: null,
                            'facebook_name' => $facebookName ?: null,
                        ]);
                }
            }

            DB::table('chat_sessions')
                ->where('session_id', $session->session_id)
                ->update([
                    'visitor_name' => $fullName ?: $email,
                    'visitor_email' => $email,
                    'last_activity' => now('UTC'),
                ]);
        });

        return response()->json([
            'success' => true,
            'session' => $this->sessionQuery()->where('s.session_id', $session->session_id)->first(),
        ]);
    }

    public function storeMessage(Request $request, string $sessionId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);
        $this->touchAgentPresence($session->session_id);

        if ($session->status === 'closed') {
            return response()->json(['message' => 'This conversation is closed.'], 422);
        }

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:5000'],
            'reply_to_id' => ['nullable', 'integer'],
            'chat_question_id' => ['nullable', 'integer'],
            'quick_question_id' => ['nullable', 'integer'],
            'file' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,avif,bmp,heic,heif,tif,tiff,pdf,doc,docx,xls,xlsx,csv,txt,zip'],
        ]);

        $messageText = trim((string) ($validated['message'] ?? ''));
        $replyToId = isset($validated['reply_to_id']) ? (int) $validated['reply_to_id'] : null;
        $chatQuestionId = isset($validated['chat_question_id']) ? (int) $validated['chat_question_id'] : null;
        $quickQuestionId = isset($validated['quick_question_id']) ? (int) $validated['quick_question_id'] : null;

        if ($replyToId !== null && !DB::table('chat_messages')
            ->where('id', $replyToId)
            ->where('session_id', $session->session_id)
            ->exists()) {
            return response()->json(['message' => 'The message you are replying to no longer exists.'], 422);
        }

        if ($messageText === '' && !$request->hasFile('file')) {
            return response()->json(['message' => 'Write a message or attach a file.'], 422);
        }

        $status = $this->visitorIsViewing($session) ? 'seen'
            : ($this->visitorIsOnline($session) ? 'delivered' : 'sent');

        $messageData = [
            // Automatic replies are player-only. An admin quick-tag click
            // sends the question text without its reply attachment.
            'message_type' => 'text',
            'message' => $messageText !== '' ? $messageText : null,
            'reply_to_id' => $replyToId,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = \Illuminate\Support\Str::random(32) . '.' . strtolower($file->getClientOriginalExtension());
            $uploadDirectory = public_path('uploads');

            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
                return response()->json(['message' => 'File upload failed: upload folder is not writable.'], 500);
            }

            // Read the MIME type while the uploaded temporary file still exists.
            $mimeType = (string) $file->getMimeType();
            try {
                $file->move($uploadDirectory, $fileName);
            } catch (\Throwable $exception) {
                report($exception);
                return response()->json(['message' => 'File upload failed. Please try again.'], 500);
            }
            if (!is_file($uploadDirectory . DIRECTORY_SEPARATOR . $fileName)) {
                return response()->json(['message' => 'File upload failed. Please try again.'], 500);
            }
            $messageData['message_type'] = $this->isInlineImageMime($mimeType) ? 'image' : 'file';
            $messageData['file_path'] = 'uploads/' . $fileName;
            $messageData['file_name'] = $file->getClientOriginalName();
        }

        $messageId = DB::table('chat_messages')->insertGetId(array_merge([
            'session_id' => $session->session_id,
            'sender' => 'agent',
            'status' => $status,
            'is_read' => 0,
            'created_at' => now('UTC'),
        ], $this->currentAgentIdentity(), $messageData));

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update(['last_activity' => now('UTC')]);

        $message = $this->messageQuery()->where('m.id', $messageId)->first();

        return response()->json(['message' => $this->formatMessage($message)], 201);
    }

    public function destroyMessage(string $sessionId, int $messageId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);
        $message = DB::table('chat_messages')
            ->where('id', $messageId)
            ->where('session_id', $session->session_id)
            ->first();

        abort_unless($message, 404);

        DB::table('chat_messages')
            ->where('id', $messageId)
            ->where('session_id', $session->session_id)
            ->delete();

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update(['last_activity' => now('UTC')]);

        return response()->json([
            'success' => true,
            'message_id' => $messageId,
        ]);
    }

    public function markRead(string $sessionId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);
        $this->touchAgentPresence($session->session_id);
        $this->markSessionAsRead($session->session_id);

        return response()->json(['success' => true]);
    }

    public function toggleBlock(string $sessionId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);
        $blocked = !(bool) $session->is_blocked;

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update([
                'is_blocked' => $blocked ? 1 : 0,
                'last_activity' => now('UTC'),
            ]);

        DB::table('chat_messages')->insert(array_merge([
            'session_id' => $session->session_id,
            'sender' => 'system',
            'message_type' => 'text',
            'message' => $blocked ? 'Chat blocked by support.' : 'Chat unblocked by support.',
            'status' => 'sent',
            'is_read' => 1,
            'created_at' => now('UTC'),
        ], $this->currentAgentIdentity()));

        return response()->json([
            'session' => $this->sessionQuery()->where('s.session_id', $session->session_id)->first(),
        ]);
    }

    public function toggleClose(string $sessionId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);
        $closed = $session->status !== 'closed';

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update([
                'status' => $closed ? 'closed' : 'open',
                'last_activity' => now('UTC'),
            ]);

        DB::table('chat_messages')->insert(array_merge([
            'session_id' => $session->session_id,
            'sender' => 'system',
            'message_type' => 'text',
            'message' => $closed ? 'Chat closed by support.' : 'Chat reopened by support.',
            'status' => 'sent',
            'is_read' => 1,
            'created_at' => now('UTC'),
        ], $this->currentAgentIdentity()));

        return response()->json([
            'session' => $this->sessionQuery()->where('s.session_id', $session->session_id)->first(),
        ]);
    }

    public function destroySession(string $sessionId): JsonResponse
    {
        $session = $this->findSessionOrFail($sessionId);

        DB::transaction(function () use ($session) {
            DB::table('chat_messages')->where('session_id', $session->session_id)->delete();
            DB::table('chat_sessions')->where('session_id', $session->session_id)->delete();
        });

        return response()->json(['success' => true]);
    }

    private function sessionQuery()
    {
        $query = DB::table('chat_sessions as s')
            ->select([
                's.session_id',
                's.visitor_name',
                's.visitor_email',
                's.ip_address',
                's.status',
                's.is_blocked',
                's.is_read',
                's.is_viewing',
                's.is_typing',
                's.last_activity',
                's.last_presence',
                's.created_at',
            ]);

        if (Schema::hasTable('chat_emails')) {
            $query->leftJoin('chat_emails as ce', function ($join) {
                $join->whereRaw('LOWER(TRIM(ce.email)) = LOWER(TRIM(s.visitor_email))');
            })->addSelect([
                'ce.display_name as chat_display_name',
                'ce.phone as chat_phone',
                'ce.game_id as chat_game_id',
                'ce.facebook_name as chat_facebook_name',
            ]);
        }

        return $query
            ->selectSub(function ($query) {
                $query->from('forms as f')
                    ->select('f.id')
                    ->whereColumn('f.email', 's.visitor_email')
                    ->orderByDesc('f.id')
                    ->limit(1);
            }, 'form_id')
            ->selectSub(function ($query) {
                $query->from('forms as f')
                    ->select('f.full_name')
                    ->whereColumn('f.email', 's.visitor_email')
                    ->orderByDesc('f.id')
                    ->limit(1);
            }, 'form_full_name')
            ->selectSub(function ($query) {
                $query->from('forms as f')
                    ->select('f.number')
                    ->whereColumn('f.email', 's.visitor_email')
                    ->orderByDesc('f.id')
                    ->limit(1);
            }, 'form_number')
            ->selectSub(function ($query) {
                $query->from('forms as f')
                    ->select('f.game_id')
                    ->whereColumn('f.email', 's.visitor_email')
                    ->orderByDesc('f.id')
                    ->limit(1);
            }, 'form_game_id')
            ->selectSub(function ($query) {
                $query->from('forms as f')
                    ->select('f.facebook_name')
                    ->whereColumn('f.email', 's.visitor_email')
                    ->orderByDesc('f.id')
                    ->limit(1);
            }, 'form_facebook_name')
            ->selectSub(function ($query) {
                $query->from('forms as f')
                    ->select('f.mail')
                    ->whereColumn('f.email', 's.visitor_email')
                    ->orderByDesc('f.id')
                    ->limit(1);
            }, 'form_mail')
            ->selectSub(function ($query) {
                $query->from('forms as f')
                    ->select('f.balance')
                    ->whereColumn('f.email', 's.visitor_email')
                    ->orderByDesc('f.id')
                    ->limit(1);
            }, 'form_balance')
            ->selectSub(function ($query) {
                $query->from('chat_messages as m')
                    ->select('m.message')
                    ->whereColumn('m.session_id', 's.session_id')
                    ->orderByDesc('m.created_at')
                    ->limit(1);
            }, 'last_message')
            ->selectSub(function ($query) {
                $query->from('chat_messages as m')
                    ->select('m.message_type')
                    ->whereColumn('m.session_id', 's.session_id')
                    ->orderByDesc('m.created_at')
                    ->limit(1);
            }, 'last_message_type')
            ->selectSub(function ($query) {
                $query->from('chat_messages as m')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('m.session_id', 's.session_id')
                    ->where('m.sender', 'visitor')
                    ->where('m.is_read', 0);
            }, 'unread_count')
            ->selectSub(function ($query) {
                $query->from('chat_messages as m')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('m.session_id', 's.session_id');
            }, 'message_count')
            ->selectRaw("(TIMESTAMPDIFF(SECOND, COALESCE(s.last_presence, s.last_activity), UTC_TIMESTAMP()) < " . self::VISITOR_ONLINE_TIMEOUT . ") as visitor_online")
            ->orderByRaw('COALESCE(s.last_activity, s.created_at) DESC');
    }

    private function findSession(string $sessionId)
    {
        return DB::table('chat_sessions')
            ->where('session_id', $sessionId)
            ->first();
    }

    private function findSessionOrFail(string $sessionId)
    {
        abort_unless($session = $this->findSession($sessionId), 404);

        return $session;
    }

    private function messageCollection(string $sessionId): Collection
    {
        return $this->messageQuery()
            ->where('m.session_id', $sessionId)
            ->orderBy('m.created_at')
            ->orderBy('m.id')
            ->get()
            ->map(fn ($message) => $this->formatMessage($message));
    }

    private function formatMessage($message): array
    {
        $data = (array) $message;
        if (!empty($data['created_at'])) {
            $data['created_at'] = Carbon::parse((string) $data['created_at'], 'UTC')->toIso8601String();
        }
        $data['file_url'] = !empty($data['file_path'])
            ? asset('public/' . ltrim($data['file_path'], '/'))
            : null;

        $data['reply_to'] = !empty($data['reply_to_id']) && array_key_exists('reply_to_sender', $data)
            && $data['reply_to_sender'] !== null
            ? [
                'id' => (int) $data['reply_to_id'],
                'sender' => $data['reply_to_sender'],
                'user_id' => $data['reply_to_user_id'],
                'user_name' => $data['reply_to_user_name'],
                'message' => $data['reply_to_message'],
                'message_type' => $data['reply_to_type'],
                'file_name' => $data['reply_to_file_name'],
            ]
            : null;

        unset($data['reply_to_sender'], $data['reply_to_user_id'], $data['reply_to_user_name'], $data['reply_to_message'], $data['reply_to_type'], $data['reply_to_file_name']);

        return $data;
    }

    private function messageQuery()
    {
        return DB::table('chat_messages as m')
            ->leftJoin('chat_messages as r', 'r.id', '=', 'm.reply_to_id')
            ->leftJoin('users as agent_user', 'agent_user.id', '=', 'm.user_id')
            ->leftJoin('users as reply_user', 'reply_user.id', '=', 'r.user_id')
            ->select([
                'm.id',
                'm.sender',
                'm.user_id',
                DB::raw("COALESCE(NULLIF(m.user_name, ''), agent_user.name) as user_name"),
                'm.message',
                'm.message_type',
                'm.file_path',
                'm.file_name',
                'm.status',
                'm.reply_to_id',
                'm.created_at',
                'r.sender as reply_to_sender',
                'r.user_id as reply_to_user_id',
                DB::raw("COALESCE(NULLIF(r.user_name, ''), reply_user.name) as reply_to_user_name"),
                'r.message as reply_to_message',
                'r.message_type as reply_to_type',
                'r.file_name as reply_to_file_name',
            ]);
    }

    private function isInlineImageMime(string $mimeType): bool
    {
        return in_array(strtolower($mimeType), [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/avif',
            'image/bmp',
            'image/x-ms-bmp',
        ], true);
    }

    private function markSessionAsRead(string $sessionId): void
    {
        DB::table('chat_sessions')
            ->where('session_id', $sessionId)
            ->update(['is_read' => 1]);

        DB::table('chat_messages')
            ->where('session_id', $sessionId)
            ->where('sender', 'visitor')
            ->update([
                'is_read' => 1,
                'status' => 'seen',
            ]);
    }

    private function visitorIsOnline($session): bool
    {
        return !empty($session->last_presence)
            && Carbon::parse((string) $session->last_presence, 'UTC')->timestamp > now('UTC')->subSeconds(self::VISITOR_ONLINE_TIMEOUT)->timestamp;
    }

    private function visitorIsViewing($session): bool
    {
        return (bool) $session->is_viewing && $this->visitorIsOnline($session);
    }

    /**
     * Promote support messages as the visitor comes online or opens the chat.
     * Statuses only move forward: sent -> delivered -> seen.
     */
    private function syncAgentMessageStatuses(string $sessionId): void
    {
        $session = $this->findSession($sessionId);
        if (!$session) {
            return;
        }

        if ($this->visitorIsViewing($session)) {
            DB::table('chat_messages')
                ->where('session_id', $sessionId)
                ->where('sender', 'agent')
                ->where('status', '!=', 'seen')
                ->update(['status' => 'seen', 'is_read' => 1]);

            return;
        }

        if ($this->visitorIsOnline($session)) {
            DB::table('chat_messages')
                ->where('session_id', $sessionId)
                ->where('sender', 'agent')
                ->where('status', 'sent')
                ->update(['status' => 'delivered']);
        }
    }

    private function touchAgentPresence(?string $sessionId = null): void
    {
        if (!Schema::hasTable('admin_users')) {
            return;
        }

        $user = auth()->user();
        $username = (string) ($user->email ?? $user->name ?? 'admin');
        $displayName = (string) ($user->name ?? $user->email ?? 'Support Agent');
        $presence = [
            'last_activity' => now('UTC'),
            'is_viewing' => $sessionId ? 1 : 0,
            'is_typing' => 0,
            'viewing_session_id' => $sessionId,
        ];

        $existing = DB::table('admin_users')->where('username', $username)->first();
        if ($existing) {
            DB::table('admin_users')->where('id', $existing->id)->update($presence);
            return;
        }

        $firstAgent = DB::table('admin_users')->orderBy('id')->first();
        if ($firstAgent) {
            DB::table('admin_users')->where('id', $firstAgent->id)->update(array_merge($presence, [
                'username' => $username,
                'display_name' => $displayName,
            ]));
            return;
        }

        // The presence table is optional for existing installations. Do not
        // create an authentication-like record just to report online status.
    }

    private function currentAgentIdentity(): array
    {
        if (!Schema::hasColumn('chat_messages', 'user_id')) {
            return [];
        }

        $user = auth()->user();

        return [
            'user_id' => optional($user)->id,
            'user_name' => optional($user)->name ?: null,
        ];
    }

}
