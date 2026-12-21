@extends('legal.layout')

@section('title', 'Terms & Conditions | AB Gaming')

@section('content')
    <p class="updated">Last updated: {{ date('F j, Y') }}</p>
    <h1>Terms &amp; Conditions</h1>
    <p>These Terms &amp; Conditions govern your use of the AB Gaming website, support chat, games, forms, and related services. By using the service, you agree to use it lawfully and responsibly.</p>

    <h2>Responsible use</h2>
    <p>You must provide accurate information, keep access codes private, and use the service only for lawful purposes. Do not impersonate another person, interfere with the service, abuse support staff, attempt unauthorized access, or submit harmful or misleading content.</p>

    <h2>Support and communications</h2>
    <p>When you request support or submit a form, AB Gaming may send service-related email messages needed to respond to you or provide access. Promotional messages, where applicable, should include a way to stop future promotional messages.</p>

    <h2>Games, promotions, and eligibility</h2>
    <p>Individual games, promotions, or events may have additional rules, eligibility requirements, dates, limits, and prize terms. Those rules apply to the relevant activity and will be provided with it. Participation is subject to applicable law.</p>

    <h2>Service availability</h2>
    <p>We work to keep AB Gaming available and accurate, but features, content, events, and availability may change without notice. We may suspend access when necessary for security, maintenance, abuse prevention, or legal reasons.</p>

    <h2>Content and links</h2>
    <p>You are responsible for content you submit. AB Gaming may remove content that violates these terms or creates risk. Links to third-party websites are provided for convenience; their content and policies are controlled by those third parties.</p>

    <h2>Contact</h2>
    <p>Questions about these terms can be sent to <a href="mailto:{{ config('mail.from.address') }}">{{ config('mail.from.address') }}</a>.</p>
@endsection
