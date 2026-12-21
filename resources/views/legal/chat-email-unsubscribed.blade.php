@extends('legal.layout')

@section('title', 'Chat emails unsubscribed | AB Gaming')

@section('content')
    <h1>You are unsubscribed</h1>
    <p><strong>{{ $chatEmail->email }}</strong> will no longer receive AB Gaming chat access emails.</p>
    <p>Your existing chat records are not deleted. If you need access again, please contact AB Gaming support.</p>
@endsection
