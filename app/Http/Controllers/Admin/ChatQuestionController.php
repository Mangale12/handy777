<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChatQuestionController extends Controller
{
    public function index()
    {
        $chatQuestions = ChatQuestion::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.chat-questions.index', compact('chatQuestions'));
    }

    public function create()
    {
        return view('admin.chat-questions.create', [
            'chatQuestion' => new ChatQuestion([
                'auto_reply_enabled' => false,
                'show_as_quick' => true,
                'display_scope' => 'both',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        ChatQuestion::create($this->validated($request));

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Chat question added successfully.');
    }

    public function edit(ChatQuestion $chatQuestion)
    {
        return view('admin.chat-questions.edit', compact('chatQuestion'));
    }

    public function update(Request $request, ChatQuestion $chatQuestion)
    {
        $data = $this->validated($request, $chatQuestion);
        $oldImagePath = $chatQuestion->image_path;

        $chatQuestion->update($data);

        if ($oldImagePath && !empty($data['image_path']) && $oldImagePath !== $data['image_path']) {
            $this->deleteImage($oldImagePath);
        }

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Chat question updated successfully.');
    }

    public function destroy(ChatQuestion $chatQuestion)
    {
        $imagePath = $chatQuestion->image_path;
        $chatQuestion->delete();
        $this->deleteImage($imagePath);

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Chat question deleted successfully.');
    }

    private function validated(Request $request, ?ChatQuestion $chatQuestion = null): array
    {
        $autoReplyEnabled = $request->boolean('auto_reply_enabled');
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'image' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,gif,webp,avif,bmp,heic,heif,tif,tiff'],
            'remove_image' => ['nullable', 'boolean'],
            'auto_reply_enabled' => ['nullable', 'boolean'],
            'auto_reply_message' => [$autoReplyEnabled ? 'required' : 'nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'display_scope' => ['required', 'string', 'in:player,admin,both'],
        ]);

        $data['auto_reply_enabled'] = $autoReplyEnabled;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['show_as_quick'] = true;
        $data['auto_reply_message'] = $autoReplyEnabled
            ? trim((string) ($data['auto_reply_message'] ?? ''))
            : null;

        unset($data['image'], $data['remove_image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($chatQuestion ? $chatQuestion->image_path : null);
            $data['image_path'] = null;
        } elseif ($chatQuestion) {
            unset($data['image_path']);
        }

        return $data;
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
