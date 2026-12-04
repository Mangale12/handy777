@extends('newLayout.layouts.newLayout')

@section('title', 'Chat Questions')

@section('content')
    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="card-title mb-1">Chat Questions</h3>
                        <p class="text-muted mb-0">Manage player questions, reply images, audience, quick badges, and optional automatic replies.</p>
                    </div>
                    <a href="{{ route('admin.chat-questions.create') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Add Question
                    </a>
                </div>
                <div class="card-body">
                    @if ($chatQuestions->isEmpty())
                        <div class="text-center text-muted py-4">
                            <p class="mb-3">No chat questions have been added yet.</p>
                            <a href="{{ route('admin.chat-questions.create') }}" class="btn btn-success btn-sm">Add the first question</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:70px;">Order</th>
                                        <th>Question</th>
                                        <th style="width:90px;">Reply Image</th>
                                        <th style="width:150px;">Show On</th>
                                        <th>Auto Reply</th>
                                        <th>Reply Message</th>
                                        <th style="width:140px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($chatQuestions as $chatQuestion)
                                        <tr>
                                            <td>{{ $chatQuestion->sort_order }}</td>
                                            <td>{{ $chatQuestion->question }}</td>
                                            <td>
                                                @if ($chatQuestion->image_path)
                                                    <img class="question-image-thumb" src="{{ asset('public/' . ltrim($chatQuestion->image_path, '/')) }}" alt="Automatic reply image">
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @switch($chatQuestion->display_scope ?? 'both')
                                                    @case('player') Player only @break
                                                    @case('admin') Admin only @break
                                                    @default Player + Admin
                                                @endswitch
                                            </td>
                                            <td>
                                                @if ($chatQuestion->auto_reply_enabled)
                                                    <span class="badge badge-success">Enabled</span>
                                                @else
                                                    <span class="badge badge-secondary">Manual</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($chatQuestion->auto_reply_enabled)
                                                    {{ $chatQuestion->auto_reply_message }}
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="question-actions">
                                                    <a href="{{ route('admin.chat-questions.edit', $chatQuestion) }}"
                                                        class="btn btn-info btn-sm" title="Edit question" aria-label="Edit question">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('admin.chat-questions.destroy', $chatQuestion) }}"
                                                        method="POST" onsubmit="return confirm('Delete this chat question?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete question" aria-label="Delete question">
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
        .question-image-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #dbe3ef; }
        .question-actions { display: inline-flex; align-items: center; gap: 8px; }
        .question-actions form { margin: 0; }
        .question-actions .btn { width: 30px; height: 30px; padding: 0; }
    </style>
@endsection
