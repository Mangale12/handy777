<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatQuickQuestion;
use App\Services\ChatQuestionOptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChatQuickQuestionController extends Controller
{
    public function index(ChatQuestionOptionService $questionOptions)
    {
        $quickQuestions = $questionOptions->quickQuestions(true, 'all');

        return view('admin.chat-quick-questions.index', compact('quickQuestions'));
    }

    public function create()
    {
        return view('admin.chat-quick-questions.create', [
            'quickQuestion' => new ChatQuickQuestion([
                'sort_order' => 0,
                'is_active' => true,
                'display_scope' => 'both',
                'auto_reply_enabled' => false,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        ChatQuickQuestion::create($this->validated($request));

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Quick question added successfully.');
    }

    public function edit(ChatQuickQuestion $chatQuickQuestion)
    {
        return view('admin.chat-quick-questions.edit', [
            'quickQuestion' => $chatQuickQuestion,
        ]);
    }

    public function update(Request $request, ChatQuickQuestion $chatQuickQuestion)
    {
        $data = $this->validated($request, $chatQuickQuestion);
        $oldImagePath = $chatQuickQuestion->image_path;

        $chatQuickQuestion->update($data);

        if ($oldImagePath && !empty($data['image_path']) && $oldImagePath !== $data['image_path']) {
            $this->deleteImage($oldImagePath);
        }

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Quick question updated successfully.');
    }

    public function destroy(ChatQuickQuestion $chatQuickQuestion)
    {
        $imagePath = $chatQuickQuestion->image_path;
        $chatQuickQuestion->delete();
        $this->deleteImage($imagePath);

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Quick question deleted successfully.');
    }

    private function validated(Request $request, ?ChatQuickQuestion $chatQuickQuestion = null): array
    {
        $autoReplyEnabled = $request->boolean('auto_reply_enabled');
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,gif,webp,avif,bmp,heic,heif,tif,tiff'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'display_scope' => ['required', 'string', 'in:player,admin,both'],
            'auto_reply_enabled' => ['nullable', 'boolean'],
            'auto_reply_message' => [$autoReplyEnabled ? 'required' : 'nullable', 'string', 'max:5000'],
        ]);

        $validated = [
            'question' => trim($data['question']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'display_scope' => $data['display_scope'],
            'auto_reply_enabled' => $autoReplyEnabled,
            'auto_reply_message' => $autoReplyEnabled
                ? trim((string) ($data['auto_reply_message'] ?? ''))
                : null,
        ];

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->storeImage($request);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($chatQuickQuestion ? $chatQuickQuestion->image_path : null);
            $validated['image_path'] = null;
        } elseif (!$chatQuickQuestion) {
            $validated['image_path'] = null;
        }

        return $validated;
    }

    private function storeImage(Request $request): string
    {
        $image = $request->file('image');
        $directory = public_path('uploads/chat_questions');

        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw ValidationException::withMessages(['image' => 'The image upload folder is not writable.']);
        }

        $extension = strtolower($image->guessExtension() ?: $image->getClientOriginalExtension() ?: 'bin');
        $fileName = Str::random(40) . '.' . $extension;

        try {
            $image->move($directory, $fileName);
        } catch (\Throwable $exception) {
            report($exception);
            throw ValidationException::withMessages(['image' => 'The image could not be uploaded. Please try again.']);
        }

        return 'uploads/chat_questions/' . $fileName;
    }

    private function deleteImage(?string $imagePath): void
    {
        $imagePath = ltrim((string) $imagePath, '/');
        if (strpos($imagePath, 'uploads/chat_questions/') !== 0) {
            return;
        }

        $fullPath = public_path($imagePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
