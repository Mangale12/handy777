<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Services\ChatPushService;
use App\Services\ChatQuestionOptionService;

class ChatController extends Controller
{
    private const RATE_LIMIT = 30;
    private const RATE_DECAY = 60;
    private const INACTIVITY_GREETING_HOURS = 2;

    /**
     * The public chat endpoint. The legacy PHP switchboard used the same
     * action names, so the browser can keep one small JSON client while all
     * persistence and validation now goes through Laravel.
     */
    public function handle(Request $request): JsonResponse
    {
        switch ($request->input('action')) {
            case 'start_session':
                return $this->startSession($request);
            case 'send_message':
                return $this->sendMessage($request);
            case 'delete_message':
                return $this->deleteMessage($request);
            case 'get_messages':
                return $this->getMessages($request);
            case 'get_questions':
                return $this->getQuestions($request);
            case 'get_quick_questions':
                return $this->getQuickQuestions($request);
            case 'heartbeat':
                return $this->heartbeat($request);
            case 'update_profile':
                return $this->updateProfile($request);
            case 'check_rate_limit':
                return $this->checkRateLimit($request);
            case 'reopen_session':
                return $this->reopenSession($request);
            case 'get_settings':
                return response()->json([
                    'settings' => [
                        'support_name' => config('app.name', 'AB Gaming Support'),
                    ],
                ]);
            default:
                return response()->json(['error' => 'Unknown chat action.'], 400);
        }
    }

    private function startSession(Request $request): JsonResponse
    {
        $data = $request->validate([
            'chat_code' => ['required', 'string', 'max:64'],
            'fp' => ['required', 'string', 'max:128'],
        ]);

        $chatCode = Str::upper(trim($data['chat_code']));
        $chatEmail = $this->chatEmailForCode($chatCode);

        if (!$chatEmail) {
            return response()->json([
                'error' => 'This chat code is invalid or chat is disabled.',
            ], 422);
        }

        $email = Str::lower(trim($chatEmail->email));
        // The chat_emails table controls access. A matching form is optional
        // and is used only to enrich the visitor profile in the chat UI.
        $form = $this->formForEmail($email);

        $profile = $this->profilePayload($chatEmail, $form);
        $name = $profile['full_name'] ?: $email;
        $session = DB::table('chat_sessions')
            ->where('status', 'open')
            ->where(function ($query) use ($email, $data) {
                $query->where('visitor_email', $email)
                    ->orWhere(function ($fingerprint) use ($data) {
                        $fingerprint->where('browser_fp', $data['fp'])
                            ->whereNull('visitor_email');
                    });
            })
            ->orderByDesc('created_at')
            ->first();

        if ($session) {
            DB::table('chat_sessions')
                ->where('session_id', $session->session_id)
                ->update([
                    'visitor_name' => $name,
                    'visitor_email' => $email,
                    'browser_fp' => $data['fp'],
                    'ip_address' => $request->ip(),
                    'last_presence' => now('UTC'),
                    'last_activity' => now('UTC'),
                ]);
            $this->touchChatEmail($email);

            return response()->json([
                'session_id' => $session->session_id,
                'new' => false,
                'user' => $profile,
            ]);
        }

        $sessionId = Str::random(40);
        DB::table('chat_sessions')->insert([
            'session_id' => $sessionId,
            'visitor_name' => $name,
            'visitor_email' => $email,
            'browser_fp' => $data['fp'],
            'ip_address' => $request->ip(),
            'status' => 'open',
            'is_read' => 0,
            'is_blocked' => 0,
            'is_viewing' => 1,
            'is_typing' => 0,
            'last_activity' => now('UTC'),
            'last_presence' => now('UTC'),
            'created_at' => now('UTC'),
        ]);
        $this->touchChatEmail($email);

        return response()->json([
            'session_id' => $sessionId,
            'new' => true,
            'user' => $profile,
        ]);
    }

    private function getQuestions(Request $request): JsonResponse
    {
        $this->visitorSession($request);

        return response()->json([
            'questions' => app(ChatQuestionOptionService::class)->questions('player'),
        ]);
    }

    private function getQuickQuestions(Request $request): JsonResponse
    {
        $this->visitorSession($request);

        return response()->json([
            'quick_questions' => app(ChatQuestionOptionService::class)->quickQuestions(false, 'player'),
        ]);
    }

    private function updateProfile(Request $request): JsonResponse
    {
        $session = $this->visitorSession($request);
        $currentEmail = Str::lower(trim((string) $session->visitor_email));
        $chatEmail = $this->chatEmailForEmail($currentEmail);

        if (!$chatEmail) {
            return response()->json(['error' => 'Your chat account could not be found.'], 403);
        }

        $data = $request->validate([
            'full_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'number' => ['nullable', 'string', 'max:50'],
            'game_id' => ['nullable', 'string', 'max:100'],
            'facebook_name' => ['nullable', 'string', 'max:100'],
        ]);

        $email = Str::lower(trim($data['email']));
        $fullName = trim((string) ($data['full_name'] ?? ''));
        $number = trim((string) ($data['number'] ?? ''));
        $gameId = trim((string) ($data['game_id'] ?? ''));
        $facebookName = trim((string) ($data['facebook_name'] ?? ''));

        $duplicate = DB::table('chat_emails')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->where('id', '!=', $chatEmail->id)
            ->exists();

        if ($duplicate) {
            return response()->json(['error' => 'That email is already assigned to another chat account.'], 422);
        }

        $form = $this->formForEmail($currentEmail);

        DB::transaction(function () use (
            $chatEmail,
            $form,
            $session,
            $email,
            $fullName,
            $number,
            $gameId,
            $facebookName
        ) {
            DB::table('chat_emails')
                ->where('id', $chatEmail->id)
                ->update([
                    'email' => $email,
                    'display_name' => $fullName ?: null,
                    'phone' => $number ?: null,
                    'game_id' => $gameId ?: null,
                    'facebook_name' => $facebookName ?: null,
                    'updated_at' => now('UTC'),
                ]);

            if ($form) {
                $form->update([
                    'full_name' => $fullName ?: null,
                    'email' => $email,
                    'number' => $number ?: null,
                    'game_id' => $gameId ?: null,
                    'facebook_name' => $facebookName ?: null,
                ]);
            }

            DB::table('chat_sessions')
                ->where('session_id', $session->session_id)
                ->update([
                    'visitor_name' => $fullName ?: $email,
                    'visitor_email' => $email,
                    'last_activity' => now('UTC'),
                ]);
        });

        $updatedChatEmail = DB::table('chat_emails')->where('id', $chatEmail->id)->first();
        $updatedForm = $this->formForEmail($email);

        return response()->json([
            'success' => true,
            'user' => $this->profilePayload($updatedChatEmail, $updatedForm),
        ]);
    }

    private function sendMessage(Request $request): JsonResponse
    {
        $session = $this->visitorSession($request);

        if ($session->status === 'closed') {
            return response()->json(['error' => 'This chat is closed.'], 403);
        }

        if ($session->is_blocked) {
            return response()->json(['error' => 'Message sending is disabled for this chat.'], 403);
        }

        $rateKey = 'chat-messages:' . $session->session_id;
        if (RateLimiter::tooManyAttempts($rateKey, self::RATE_LIMIT)) {
            $retryAfter = RateLimiter::availableIn($rateKey);

            return response()->json([
                'error' => 'You have sent too many messages. Please try again shortly.',
                'rate_blocked' => true,
                'retry_after' => $retryAfter,
            ], 429);
        }

        $adminOnline = $this->adminIsOnline();
        $status = $this->visitorIsBeingViewed($session->session_id)
            ? 'seen'
            : ($adminOnline ? 'delivered' : 'sent');

        $data = $request->validate([
            'message' => ['nullable', 'string', 'max:5000'],
            'reply_to_id' => ['nullable', 'integer'],
            'chat_question_id' => ['nullable', 'integer'],
            'quick_question_id' => ['nullable', 'integer'],
        ]);
        $messageText = trim((string) ($data['message'] ?? ''));
        $replyToId = isset($data['reply_to_id']) ? (int) $data['reply_to_id'] : null;
        $chatQuestionId = isset($data['chat_question_id']) ? (int) $data['chat_question_id'] : null;
        $quickQuestionId = isset($data['quick_question_id']) ? (int) $data['quick_question_id'] : null;
        $chatQuestion = null;
        $quickQuestion = null;
        $optionImagePath = null;

        if ($chatQuestionId !== null && Schema::hasTable('chat_questions')) {
            $chatQuestionQuery = DB::table('chat_questions')
                ->where('id', $chatQuestionId);

            if (Schema::hasColumn('chat_questions', 'display_scope')) {
                $chatQuestionQuery->whereIn('display_scope', ['player', 'both']);
            }

            $chatQuestion = $chatQuestionQuery->first();

            // Only attach an automatic reply when the message really came
            // from the corresponding saved option.
            if (!$chatQuestion || trim((string) $chatQuestion->question) !== $messageText) {
                $chatQuestion = null;
            } else {
                $optionImagePath = $this->optionImagePath($chatQuestion->image_path ?? null);
            }
        }

        if (!$chatQuestion && $quickQuestionId !== null && Schema::hasTable('chat_quick_questions')) {
            $quickQuestionQuery = DB::table('chat_quick_questions')
                ->where('id', $quickQuestionId)
                ->where('is_active', true);

            if (Schema::hasColumn('chat_quick_questions', 'display_scope')) {
                $quickQuestionQuery->whereIn('display_scope', ['player', 'both']);
            }

            $quickQuestion = $quickQuestionQuery->first();
            if (!$quickQuestion || trim((string) $quickQuestion->question) !== $messageText) {
                $quickQuestion = null;
            } else {
                $optionImagePath = $this->optionImagePath($quickQuestion->image_path ?? null);
            }
        }

        if ($replyToId !== null && !DB::table('chat_messages')
            ->where('id', $replyToId)
            ->where('session_id', $session->session_id)
            ->exists()) {
            return response()->json(['error' => 'The message you are replying to no longer exists.'], 422);
        }

        $file = $request->file('file') ?: $request->file('image');

        if (!$file && $messageText === '') {
            return response()->json(['error' => 'Write a message or attach a file.'], 422);
        }

        $message = [
            // The saved option image belongs to the automatic agent reply,
            // never to the visitor's question message.
            'message_type' => 'text',
            'message' => $messageText !== '' ? $messageText : null,
            'reply_to_id' => $replyToId,
        ];

        if ($file) {
            $fileField = $request->hasFile('file') ? 'file' : 'image';
            $allowedChatTypes = 'jpg,jpeg,png,gif,webp,avif,bmp,heic,heif,tif,tiff,pdf,doc,docx,xls,xlsx,csv,txt,zip';
            $fileRules = [
                'file' => ['file', 'max:10240', 'mimes:' . $allowedChatTypes],
                // Keep the legacy `image` field working, while allowing the
                // HEIC/HEIF files produced by iPhones.
                'image' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,avif,bmp,heic,heif,tif,tiff'],
            ];
            $request->validate([$fileField => $fileRules[$fileField]]);

            $uploadDirectory = public_path('uploads');
            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
                return response()->json(['error' => 'File upload failed: upload folder is not writable.'], 500);
            }

            $fileName = Str::random(32) . '.' . strtolower($file->getClientOriginalExtension());
            // Read the MIME type while the uploaded temporary file still exists.
            $mimeType = (string) $file->getMimeType();
            try {
                $file->move($uploadDirectory, $fileName);
            } catch (\Throwable $exception) {
                report($exception);
                return response()->json(['error' => 'File upload failed. Please try again.'], 500);
            }
            if (!is_file($uploadDirectory . DIRECTORY_SEPARATOR . $fileName)) {
                return response()->json(['error' => 'File upload failed. Please try again.'], 500);
            }
            $message['message_type'] = $this->isInlineImageMime($mimeType)
                ? 'image'
                : 'file';
            $message['file_path'] = 'uploads/' . $fileName;
            $message['file_name'] = $file->getClientOriginalName();
        }

        RateLimiter::hit($rateKey, self::RATE_DECAY);

        $messageId = DB::table('chat_messages')->insertGetId(array_merge([
            'session_id' => $session->session_id,
            'sender' => 'visitor',
            'status' => $status,
            'is_read' => 0,
            'created_at' => now('UTC'),
        ], $message));

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update([
                'last_activity' => now('UTC'),
                'last_presence' => now('UTC'),
                'is_read' => 0,
            ]);

        $autoReply = '';
        $replyOption = $chatQuestion ?: $quickQuestion;
        if ($replyOption && (bool) ($replyOption->auto_reply_enabled ?? false)) {
            $autoReply = trim((string) ($replyOption->auto_reply_message ?? ''));

            if ($autoReply !== '') {
                $autoReplyMessage = [
                    'session_id' => $session->session_id,
                    'sender' => 'agent',
                    'message_type' => $optionImagePath ? 'image' : 'text',
                    'message' => $autoReply,
                    'status' => 'sent',
                    'is_read' => 0,
                    'created_at' => now('UTC'),
                ];

                if ($optionImagePath) {
                    $autoReplyMessage['file_path'] = $optionImagePath;
                    $autoReplyMessage['file_name'] = basename($optionImagePath);
                }

                DB::table('chat_messages')->insert($autoReplyMessage);

                DB::table('chat_sessions')
                    ->where('session_id', $session->session_id)
                    ->update(['last_activity' => now('UTC')]);
            }
        }

        // Send the inactivity greeting only after the visitor has sent a real
        // message, never merely because the chat screen was opened.
        if ($autoReply === '') {
            $this->sendInactivityGreeting($session, $messageId);
        }

        $storedMessage = $this->messageQuery()->where('m.id', $messageId)->first();
        $pushSessionId = $session->session_id;
        $pushVisitorName = (string) ($session->visitor_name ?: $session->visitor_email ?: 'Visitor');
        $pushMessageType = $message['message_type'];
        // Keep push-provider latency out of the visitor's send response. The
        // callback runs during Laravel's termination phase after the response
        // has been sent to the browser.
        app()->terminating(function () use ($pushSessionId, $pushVisitorName, $messageText, $pushMessageType) {
            app(ChatPushService::class)->notifyAdmins(
                $pushSessionId,
                $pushVisitorName,
                $messageText,
                $pushMessageType
            );
        });
        $response = [
            'success' => true,
            'id' => $messageId,
            'status' => $status,
            'message' => $this->formatMessage($storedMessage),
        ];

        if (RateLimiter::attempts($rateKey) >= self::RATE_LIMIT - 5) {
            $response['rate_warn'] = true;
            $response['rate_warn_msg'] = 'You are sending messages quickly. Please slow down.';
        }

        return response()->json($response);
    }

    private function getMessages(Request $request): JsonResponse
    {
        $session = $this->visitorSession($request);
        $since = max(0, (int) $request->input('since', 0));
        $beforeId = max(0, (int) $request->input('before_id', 0));
        $limit = max(0, (int) $request->input('limit', 0));

        // A message can be sent while support is offline and become delivered
        // later. Keep the persisted status in sync before returning the poll
        // response so the visitor's ticks reflect the recipient's presence.
        $this->syncVisitorMessageStatuses($session->session_id);

        DB::table('chat_messages')
            ->where('session_id', $session->session_id)
            ->where('sender', 'agent')
            ->where('status', '!=', 'seen')
            ->update(['status' => 'seen']);

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update(['last_presence' => now('UTC')]);

        $messagesQuery = $this->messageQuery()
            ->where('m.session_id', $session->session_id)
            ->when($since > 0, function ($query) use ($since) {
                $query->where('m.id', '>', $since);
            })
            ->when($beforeId > 0, function ($query) use ($beforeId) {
                $query->where('m.id', '<', $beforeId);
            });

        if ($since > 0) {
            $messagesQuery->orderBy('m.created_at')->orderBy('m.id');
        } else {
            $messagesQuery->orderByDesc('m.created_at')->orderByDesc('m.id');
        }

        if ($limit > 0) {
            $messagesQuery->limit(min($limit, 100));
        }

        $messages = $messagesQuery->get();
        if ($since === 0) {
            $messages = $messages->reverse()->values();
        }
        $hasMore = false;
        if ($limit > 0 && $since === 0 && $messages->isNotEmpty()) {
            $hasMore = DB::table('chat_messages')
                ->where('session_id', $session->session_id)
                ->where('id', '<', $messages->first()->id)
                ->exists();
        }
        $messages = $messages->map(fn ($message) => $this->formatMessage($message));

        // Status changes do not change a message's id, so they must be sent
        // separately when the client is polling with `since`.
        $statusUpdates = DB::table('chat_messages')
            ->select(['id', 'status'])
            ->where('session_id', $session->session_id)
            ->where('sender', 'visitor')
            ->orderBy('id')
            ->get();

        $freshSession = DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->first();

        return response()->json([
            'messages' => $messages,
            'has_more' => $hasMore,
            'status_updates' => $statusUpdates,
            'session' => $freshSession,
            'agent' => [
                'online' => $this->adminIsOnline(),
                'typing' => false,
                'viewing' => $this->visitorIsBeingViewed($session->session_id),
            ],
        ]);
    }

    private function deleteMessage(Request $request): JsonResponse
    {
        $session = $this->visitorSession($request);
        $messageId = max(0, (int) $request->input('message_id', 0));
        $message = DB::table('chat_messages')
            ->where('id', $messageId)
            ->where('session_id', $session->session_id)
            ->where('sender', 'visitor')
            ->first();

        if (!$message) {
            return response()->json(['error' => 'Only your messages can be deleted.'], 404);
        }

        DB::table('chat_messages')
            ->where('id', $messageId)
            ->where('session_id', $session->session_id)
            ->where('sender', 'visitor')
            ->delete();

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update(['last_activity' => now('UTC')]);

        return response()->json([
            'success' => true,
            'message_id' => $messageId,
        ]);
    }

    private function sendInactivityGreeting($session, int $triggerMessageId): void
    {
        if ($session->status !== 'open'
            || (bool) $session->is_blocked
            || !$this->chatEmailAllowed((string) $session->visitor_email)) {
            return;
        }

        DB::transaction(function () use ($session, $triggerMessageId): void {
            $lockedSession = DB::table('chat_sessions')
                ->where('session_id', $session->session_id)
                ->lockForUpdate()
                ->first();

            if (!$lockedSession
                || $lockedSession->status !== 'open'
                || (bool) $lockedSession->is_blocked
                || !$this->chatEmailAllowed((string) $lockedSession->visitor_email)) {
                return;
            }

            $lastMessage = DB::table('chat_messages')
                ->where('session_id', $lockedSession->session_id)
                ->where('id', '<', $triggerMessageId)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

            if ($lastMessage
                && $lastMessage->sender === 'system'
                && $lastMessage->message === 'How can I help you?') {
                return;
            }

            if ($lastMessage
                && Carbon::parse($lastMessage->created_at, 'UTC')->gt(now('UTC')->subHours(self::INACTIVITY_GREETING_HOURS))) {
                return;
            }

            DB::table('chat_messages')->insert([
                'session_id' => $lockedSession->session_id,
                'sender' => 'system',
                'message_type' => 'text',
                'message' => 'How can I help you?',
                'status' => 'sent',
                'is_read' => 0,
                'created_at' => now('UTC'),
            ]);

            DB::table('chat_sessions')
                ->where('session_id', $lockedSession->session_id)
                ->update(['last_activity' => now('UTC')]);
        });
    }

    private function heartbeat(Request $request): JsonResponse
    {
        $session = $this->visitorSession($request);
        $leaving = $request->boolean('is_leaving');
        $viewing = !$leaving && $request->boolean('is_viewing');
        $typing = !$leaving && $request->boolean('is_typing');

        DB::table('chat_sessions')
            ->where('session_id', $session->session_id)
            ->update([
                'last_presence' => $leaving ? now('UTC')->subMinute() : now('UTC'),
                'is_viewing' => $viewing,
                'is_typing' => $typing,
            ]);

        if ($viewing) {
            DB::table('chat_messages')
                ->where('session_id', $session->session_id)
                ->where('sender', 'agent')
                ->where('status', '!=', 'seen')
                ->update(['status' => 'seen']);
        }

        $this->syncVisitorMessageStatuses($session->session_id);

        return response()->json(['success' => true]);
    }

    private function checkRateLimit(Request $request): JsonResponse
    {
        $session = $this->visitorSession($request, false);
        if (!$session) {
            return response()->json(['blocked' => false, 'warn' => false, 'retry_after' => 0]);
        }

        $key = 'chat-messages:' . $session->session_id;
        return response()->json([
            'blocked' => RateLimiter::tooManyAttempts($key, self::RATE_LIMIT),
            'warn' => RateLimiter::attempts($key) >= self::RATE_LIMIT - 5,
            'retry_after' => RateLimiter::availableIn($key),
        ]);
    }

    private function reopenSession(Request $request): JsonResponse
    {
        $session = $this->visitorSession($request);
        DB::table('chat_sessions')->where('session_id', $session->session_id)->update(['status' => 'open']);
        DB::table('chat_messages')->insert([
            'session_id' => $session->session_id,
            'sender' => 'system',
            'message_type' => 'text',
            'message' => 'Chat has been reopened.',
            'status' => 'sent',
            'is_read' => 0,
            'created_at' => now('UTC'),
        ]);

        return response()->json(['success' => true]);
    }

    private function visitorSession(Request $request, bool $required = true)
    {
        $sessionId = (string) ($request->header('X-Session-ID') ?: $request->input('session_id'));
        $session = $sessionId
            ? DB::table('chat_sessions')->where('session_id', $sessionId)->first()
            : null;

        if (!$session && $required) {
            abort(response()->json(['error' => 'Session not found.'], 404));
        }

        if ($session && $request->header('X-Chat-Fingerprint')
            && hash_equals((string) $session->browser_fp, (string) $request->header('X-Chat-Fingerprint'))) {
            return $session;
        }

        if ($session && $request->header('X-Chat-Fingerprint')
            && !hash_equals((string) $session->browser_fp, (string) $request->header('X-Chat-Fingerprint'))) {
            abort(response()->json(['error' => 'Session not found.'], 404));
        }

        return $session;
    }

    private function formForEmail(string $email): ?Form
    {
        return Form::query()
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->first();
    }

    private function chatEmailForCode(string $chatCode)
    {
        if (!Schema::hasTable('chat_emails')) {
            return null;
        }

        return DB::table('chat_emails')
            ->whereRaw('UPPER(TRIM(chat_code)) = ?', [$chatCode])
            ->where('allow_chat', true)
            ->first();
    }

    private function chatEmailForEmail(string $email)
    {
        if (!Schema::hasTable('chat_emails')) {
            return null;
        }

        return DB::table('chat_emails')
            ->whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($email))])
            ->where('allow_chat', true)
            ->first();
    }

    private function chatEmailAllowed(string $email): bool
    {
        if (!$email || !Schema::hasTable('chat_emails')) {
            return false;
        }

        return DB::table('chat_emails')
            ->whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($email))])
            ->where('allow_chat', true)
            ->exists();
    }

    private function touchChatEmail(string $email): void
    {
        if (!Schema::hasTable('chat_emails')) {
            return;
        }

        DB::table('chat_emails')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->update(['last_chat_at' => now('UTC'), 'updated_at' => now('UTC')]);
    }

    private function profilePayload($chatEmail, ?Form $form): array
    {
        return [
            'id' => $form->id ?? null,
            'full_name' => trim((string) ($form->full_name ?? '')) ?: trim((string) ($chatEmail->display_name ?? '')),
            'email' => trim((string) ($chatEmail->email ?? $form->email ?? '')),
            'number' => $form->number ?? ($chatEmail->phone ?? null),
            'game_id' => $form->game_id ?? ($chatEmail->game_id ?? null),
            'facebook_name' => $form->facebook_name ?? ($chatEmail->facebook_name ?? null),
            'chat_code' => $chatEmail->chat_code ?? null,
        ];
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
                'user_id' => null,
                'user_name' => null,
                'message' => $data['reply_to_message'],
                'message_type' => $data['reply_to_type'],
                'file_name' => $data['reply_to_file_name'],
            ]
            : null;

        unset($data['user_id'], $data['user_name'], $data['reply_to_sender'], $data['reply_to_user_id'], $data['reply_to_user_name'], $data['reply_to_message'], $data['reply_to_type'], $data['reply_to_file_name']);

        return $data;
    }

    private function messageQuery()
    {
        return DB::table('chat_messages as m')
            ->leftJoin('chat_messages as r', 'r.id', '=', 'm.reply_to_id')
            ->select([
                'm.id',
                'm.sender',
                'm.message',
                'm.message_type',
                'm.file_path',
                'm.file_name',
                'm.status',
                'm.reply_to_id',
                'm.created_at',
                'r.sender as reply_to_sender',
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

    private function optionImagePath(?string $imagePath): ?string
    {
        $imagePath = ltrim(trim((string) $imagePath), '/');
        if (strpos($imagePath, 'uploads/chat_questions/') !== 0) {
            return null;
        }

        return is_file(public_path($imagePath)) ? $imagePath : null;
    }

    private function adminIsOnline(): bool
    {
        if (!Schema::hasTable('admin_users')) {
            return false;
        }

        return DB::table('admin_users')
            ->where('last_activity', '>', now('UTC')->subSeconds(10))
            ->exists();
    }

    private function visitorIsBeingViewed(string $sessionId): bool
    {
        if (!Schema::hasTable('admin_users')) {
            return false;
        }

        return DB::table('admin_users')
            ->where('last_activity', '>', now('UTC')->subSeconds(10))
            ->where('is_viewing', 1)
            ->where(function ($query) use ($sessionId) {
                $query->where('viewing_session_id', $sessionId)
                    ->orWhereNull('viewing_session_id');
            })
            ->exists();
    }

    /**
     * Promote visitor messages as support comes online or opens the session.
     * Statuses only move forward: sent -> delivered -> seen.
     */
    private function syncVisitorMessageStatuses(string $sessionId): void
    {
        if ($this->visitorIsBeingViewed($sessionId)) {
            DB::table('chat_messages')
                ->where('session_id', $sessionId)
                ->where('sender', 'visitor')
                ->where('status', '!=', 'seen')
                ->update(['status' => 'seen', 'is_read' => 1]);

            return;
        }

        if ($this->adminIsOnline()) {
            DB::table('chat_messages')
                ->where('session_id', $sessionId)
                ->where('sender', 'visitor')
                ->where('status', 'sent')
                ->update(['status' => 'delivered']);
        }
    }
}
