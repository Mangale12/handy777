@extends('newLayout.layouts.newLayout')

@section('title', 'Add Quick Question')

@section('content')
    @include('admin.chat-quick-questions._form', [
        'formAction' => route('admin.chat-quick-questions.store'),
        'formMethod' => 'POST',
        'heading' => 'Add Quick Question',
        'submitLabel' => 'Save',
    ])
@endsection
