@extends('legal.layout')

@section('title', 'Privacy Policy | AB Gaming')

@section('content')
    <p class="updated">Last updated: {{ date('F j, Y') }}</p>
    <h1>Privacy Policy</h1>
    <p>AB Gaming respects your privacy. This policy explains what information we collect when you use our website, support chat, games, forms, and related services, and how we use it.</p>

    <h2>Information we collect</h2>
    <p>Depending on how you use AB Gaming, we may collect information you provide directly, such as your name, email address, phone number, Facebook name, game or account details, support requests, and chat messages. We may also receive technical information such as your IP address, browser, device, and the date and time of an interaction.</p>

    <h2>How we use information</h2>
    <ul>
        <li>To provide customer support and respond to your requests.</li>
        <li>To verify account or support access and protect the service from abuse.</li>
        <li>To operate, maintain, and improve our website, games, and services.</li>
        <li>To send service-related messages that you request or that are necessary to support your account.</li>
        <li>To meet legal, security, and fraud-prevention requirements.</li>
    </ul>

    <h2>Sharing and service providers</h2>
    <p>We do not sell your personal information. We may share limited information with trusted providers that host our service, deliver email, or help us maintain security. These providers may use the information only to perform services for AB Gaming or as required by law.</p>

    <h2>Retention and security</h2>
    <p>We keep information only for as long as it is reasonably needed for support, account records, security, legal obligations, or legitimate business purposes. We use reasonable safeguards, but no online service can guarantee absolute security.</p>

    <h2>Your choices</h2>
    <p>You may ask us to access, correct, or delete personal information we hold about you, subject to legal and operational requirements. You may also ask us to stop non-essential promotional messages. Contact us using the email address below and include enough information for us to identify your request.</p>

    <h2>Children</h2>
    <p>Our services are not intended for children who are not permitted to use online services under the laws that apply to them. If you believe a child has provided personal information, please contact us so we can review the request.</p>

    <h2>Contact</h2>
    <p>For privacy questions or requests, email <a href="mailto:{{ config('mail.from.address') }}">{{ config('mail.from.address') }}</a>.</p>
@endsection
