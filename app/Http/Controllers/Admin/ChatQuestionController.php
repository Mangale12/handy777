<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatQuestion;
use Illuminate\Http\Request;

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
            'chatQuestion' => new ChatQuestion(['auto_reply_enabled' => false]),
        ]);
    }

    public function store(Request $request)
    {
        ChatQuestion::create($this->validated($request));

        return redirect()
            ->route('admin.chat-questions.index')
            ->with('success', 'Chat question added successfully.');
    }

    public function edit(ChatQuestion $chatQuestion)
    {
        return view('admin.chat-questions.edit', compact('chatQuestion'));
    }

    public function update(Request $request, ChatQuestion $chatQuestion)
    {
        $chatQuestion->update($this->validated($request));

        return redirect()
            ->route('admin.chat-questions.index')
            ->with('success', 'Chat question updated successfully.');
    }

    public function destroy(ChatQuestion $chatQuestion)
    {
        $chatQuestion->delete();

        return redirect()
            ->route('admin.chat-questions.index')
            ->with('success', 'Chat question deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $autoReplyEnabled = $request->boolean('auto_reply_enabled');
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'auto_reply_enabled' => ['nullable', 'boolean'],
            'auto_reply_message' => [$autoReplyEnabled ? 'required' : 'nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['auto_reply_enabled'] = $autoReplyEnabled;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['auto_reply_message'] = $autoReplyEnabled
            ? trim((string) ($data['auto_reply_message'] ?? ''))
            : null;

        return $data;
    }
}
