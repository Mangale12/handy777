@extends('newLayout.layouts.newLayout')

@section('title', 'Edit Quick Question')

@section('content')
    @include('admin.chat-quick-questions._form', [
        'formAction' => route('admin.chat-quick-questions.update', $quickQuestion),
        'formMethod' => 'PUT',
        'heading' => 'Edit Quick Question',
        'submitLabel' => 'Update',
        'quickQuestion' => $quickQuestion,
    ])
@endsection
