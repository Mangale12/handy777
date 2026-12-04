@extends('newLayout.layouts.newLayout')

@section('title', 'Chat Options')

@section('content')
    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="card-title mb-1">Chat Options</h3>
                        <p class="text-muted mb-0">Manage chat options and choose whether each one is available to the player, admin, or both.</p>
                    </div>
                    <a href="{{ route('admin.chat-quick-questions.create') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Add Option
                    </a>
                </div>
                <div class="card-body">
                    @if ($quickQuestions->isEmpty())
                        <div class="text-center text-muted py-4">
                            <p class="mb-3">No chat questions or quick options have been added yet.</p>
                            <a href="{{ route('admin.chat-quick-questions.create') }}" class="btn btn-success btn-sm">Add the first option</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">Order</th>
                                        <th>Option text</th>
                                        <th style="width:90px;">Reply Image</th>
                                        <th style="width:150px;">Type</th>
                                        <th style="width:130px;">Show On</th>
                                        <th style="width:140px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($quickQuestions as $quickQuestion)
                                        <tr>
                                            <td>{{ $quickQuestion->sort_order }}</td>
                                            <td>{{ $quickQuestion->question }}</td>
                                            <td>
                                                @if ($quickQuestion->reply_image_url)
                                                    <img class="quick-question-image-thumb" src="{{ $quickQuestion->reply_image_url }}" alt="Automatic reply image">
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($quickQuestion->source === 'chat_question')
                                                    <span class="badge badge-primary">Chat question</span>
                                                @else
                                                    @if ($quickQuestion->is_active)
                                                        <span class="badge badge-success">Quick badge</span>
                                                    @else
                                                        <span class="badge badge-secondary">Badge hidden</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                @switch($quickQuestion->display_scope)
                                                    @case('player') Player only @break
                                                    @case('admin') Admin only @break
                                                    @default Player + Admin
                                                @endswitch
                                            </td>
                                            <td>
                                                <div class="quick-question-actions">
                                                    <a href="{{ $quickQuestion->source === 'chat_question'
                                                        ? route('admin.chat-quick-questions.chat.edit', $quickQuestion->id)
                                                        : route('admin.chat-quick-questions.edit', $quickQuestion->id) }}"
                                                        class="btn btn-info btn-sm" title="Edit chat option" aria-label="Edit chat option">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <form action="{{ $quickQuestion->source === 'chat_question'
                                                        ? route('admin.chat-quick-questions.chat.destroy', $quickQuestion->id)
                                                        : route('admin.chat-quick-questions.destroy', $quickQuestion->id) }}"
                                                        method="POST" onsubmit="return confirm('Delete this chat option?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete quick question" aria-label="Delete quick question">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <style>
        .table td, .table th { vertical-align: middle; }
        .quick-question-image-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #dbe3ef; }
        .quick-question-actions { display: inline-flex; align-items: center; gap: 8px; }
        .quick-question-actions form { margin: 0; }
        .quick-question-actions .btn { width: 30px; height: 30px; padding: 0; }
    </style>
@endsection
