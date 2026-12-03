@extends('newLayout.layouts.newLayout')

@section('title', 'Add Chat Question')

@section('content')
    @include('admin.chat-questions._form', [
        'formAction' => route('admin.chat-quick-questions.chat.store'),
        'formMethod' => 'POST',
        'heading' => 'Add Chat Question',
        'submitLabel' => 'Save',
    ])
@endsection
