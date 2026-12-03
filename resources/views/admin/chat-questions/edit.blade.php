@extends('newLayout.layouts.newLayout')

@section('title', 'Edit Chat Question')

@section('content')
    @include('admin.chat-questions._form', [
        'formAction' => route('admin.chat-quick-questions.chat.update', $chatQuestion),
        'formMethod' => 'PUT',
        'heading' => 'Edit Chat Question',
        'submitLabel' => 'Update',
    ])
@endsection
