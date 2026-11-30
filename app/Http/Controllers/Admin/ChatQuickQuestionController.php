<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatQuickQuestion;
use Illuminate\Http\Request;

class ChatQuickQuestionController extends Controller
{
    public function index()
    {
        $quickQuestions = ChatQuickQuestion::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.chat-quick-questions.index', compact('quickQuestions'));
    }

    public function create()
    {
        return view('admin.chat-quick-questions.create', [
            'quickQuestion' => new ChatQuickQuestion([
                'sort_order' => 0,
                'is_active' => true,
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
        return view('admin.chat-quick-questions.edit', compact('chatQuickQuestion'));
    }

    public function update(Request $request, ChatQuickQuestion $chatQuickQuestion)
    {
        $chatQuickQuestion->update($this->validated($request));

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Quick question updated successfully.');
    }

    public function destroy(ChatQuickQuestion $chatQuickQuestion)
    {
        $chatQuickQuestion->delete();

        return redirect()
            ->route('admin.chat-quick-questions.index')
            ->with('success', 'Quick question deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'question' => trim($data['question']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
