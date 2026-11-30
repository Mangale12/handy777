@extends('newLayout.layouts.newLayout')

@section('title', 'Quick Questions')

@section('content')
    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="card-title mb-1">Quick Questions</h3>
                        <p class="text-muted mb-0">Manage the small quick-question tags shown at the bottom of both chats.</p>
                    </div>
                    <a href="{{ route('admin.chat-quick-questions.create') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Add Quick Question
                    </a>
                </div>
                <div class="card-body">
                    @if ($quickQuestions->isEmpty())
                        <div class="text-center text-muted py-4">No quick questions have been added yet.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">Order</th>
                                        <th>Tag text</th>
                                        <th style="width:120px;">Status</th>
                                        <th style="width:140px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($quickQuestions as $quickQuestion)
                                        <tr>
                                            <td>{{ $quickQuestion->sort_order }}</td>
                                            <td>{{ $quickQuestion->question }}</td>
                                            <td>
                                                @if ($quickQuestion->is_active)
                                                    <span class="badge badge-success">Visible</span>
                                                @else
                                                    <span class="badge badge-secondary">Hidden</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="quick-question-actions">
                                                    <a href="{{ route('admin.chat-quick-questions.edit', $quickQuestion) }}"
                                                        class="btn btn-info btn-sm" title="Edit quick question" aria-label="Edit quick question">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('admin.chat-quick-questions.destroy', $quickQuestion) }}"
                                                        method="POST" onsubmit="return confirm('Delete this quick question?')">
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
        .quick-question-actions { display: inline-flex; align-items: center; gap: 8px; }
        .quick-question-actions form { margin: 0; }
        .quick-question-actions .btn { width: 30px; height: 30px; padding: 0; }
    </style>
@endsection
