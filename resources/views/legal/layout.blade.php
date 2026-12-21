<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AB Gaming')</title>
    <style>
        :root { color-scheme: light; font-family: Arial, sans-serif; color: #172033; background: #f4f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f7fb; }
        .page { width: min(760px, calc(100% - 32px)); margin: 32px auto; padding: 28px 32px 34px; border: 1px solid #e5e7eb; border-radius: 14px; background: #fff; box-shadow: 0 8px 28px rgba(23, 32, 51, .08); }
        header { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 22px; border-bottom: 1px solid #e5e7eb; }
        .brand { color: #246bfe; font-size: 21px; font-weight: 800; text-decoration: none; }
        nav { display: flex; flex-wrap: wrap; gap: 12px; font-size: 13px; }
        nav a { color: #246bfe; text-decoration: none; }
        main { padding-top: 26px; line-height: 1.65; }
        h1 { margin: 0 0 10px; color: #172033; font-size: 30px; line-height: 1.2; }
        h2 { margin: 25px 0 8px; color: #172033; font-size: 19px; }
        p, li { color: #475467; font-size: 15px; }
        .updated { margin: 0 0 22px; color: #667085; font-size: 13px; }
        footer { margin-top: 32px; padding-top: 18px; border-top: 1px solid #e5e7eb; color: #667085; font-size: 12px; }
        @media (max-width: 560px) { .page { width: min(100% - 20px, 760px); margin: 10px auto; padding: 22px 18px 28px; } header { align-items: flex-start; flex-direction: column; } h1 { font-size: 26px; } }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <a class="brand" href="{{ url('/') }}">AB Gaming</a>
            <nav aria-label="Legal pages">
                <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                <a href="{{ route('terms.conditions') }}">Terms &amp; Conditions</a>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer>
            Questions about privacy or your account? Contact <a href="mailto:{{ config('mail.from.address') }}">{{ config('mail.from.address') }}</a>.
        </footer>
    </div>
</body>
</html>
