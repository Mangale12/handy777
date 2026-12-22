<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/handy_fav.png') }}">
    <title>Verify chat access · {{ config('app.name', 'AB Gaming') }}</title>
    <style>
        :root { --blue:#246bfe; --blue-dark:#7448f5; --pink:#f0449d; --ink:#172033; --muted:#65708a; --line:#dfe5f0; }
        * { box-sizing:border-box; }
        html, body { min-height:100%; margin:0; }
        body { position:relative; display:grid; place-items:center; padding:24px; color:var(--ink); background:radial-gradient(circle at 8% 0%, rgba(36,107,254,.12), transparent 28rem),radial-gradient(circle at 92% 8%, rgba(240,68,157,.11), transparent 26rem),#f4f7fb; font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; }
        body::before { position:fixed; z-index:-1; inset:0; content:""; background-image:var(--background-image); background-position:center; background-size:cover; opacity:.08; pointer-events:none; }
        .shell { position:relative; isolation:isolate; width:min(100%,520px); overflow:hidden; border:1px solid rgba(223,229,240,.9); border-radius:28px; background:rgba(255,255,255,.82); box-shadow:0 24px 70px rgba(35,48,86,.16); }
        .shell::before { position:absolute; z-index:0; inset:0; content:""; background-image:var(--background-image); background-position:center; background-size:cover; opacity:.05; pointer-events:none; }
        .shell > * { position:relative; z-index:1; }
        .hero { padding:34px 34px 28px; color:#fff; background:linear-gradient(135deg,rgba(23,31,61,.94),rgba(45,44,113,.94) 58%,rgba(111,54,166,.92)),var(--background-image); background-position:center center; background-size:cover; text-align:center; }
        .home-link { display:inline-flex; align-items:center; gap:6px; margin-bottom:18px; padding:7px 12px; border:1px solid rgba(255,255,255,.4); border-radius:999px; color:#fff; background:rgba(255,255,255,.12); font-size:12px; font-weight:750; text-decoration:none; }
        .home-link:hover { background:rgba(255,255,255,.2); }
        .home-email { margin:-10px auto 20px; max-width:100%; overflow:hidden; color:rgba(255,255,255,.78); font-size:11px; text-overflow:ellipsis; white-space:nowrap; }
        .brand { display:grid; width:72px; height:72px; margin:0 auto 22px; padding:5px; place-items:center; border:1px solid rgba(255,255,255,.45); border-radius:20px; background:rgba(255,255,255,.16); box-shadow:inset 0 1px rgba(255,255,255,.3),0 8px 22px rgba(36,107,254,.2); overflow:hidden; }
        .brand img { width:100%; height:100%; border-radius:15px; object-fit:cover; object-position:center bottom; margin-top:-1rem; }
        h1 { margin:0 0 10px; font-size:30px; letter-spacing:-.04em; }
        .hero p { margin:0; color:rgba(255,255,255,.82); line-height:1.55; }
        .body { padding:30px 34px 36px; background:rgba(255,255,255,.97); }
        .eyebrow { margin:0 0 8px; color:var(--blue); font-size:12px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .body h2 { margin:0 0 8px; font-size:21px; letter-spacing:-.03em; }
        .hint { margin:0 0 22px; color:var(--muted); font-size:14px; line-height:1.5; }
        .success { margin:0 0 18px; padding:11px 12px; border:1px solid #bbf7d0; border-radius:11px; color:#166534; background:#f0fdf4; font-size:13px; line-height:1.45; }
        label { display:block; margin-bottom:8px; color:#344054; font-size:13px; font-weight:700; }
        input { width:100%; height:46px; padding:0 12px; border:1px solid var(--line); border-radius:11px; outline:0; color:var(--ink); background:rgba(255,255,255,.9); font:inherit; letter-spacing:.08em; transition:border-color .2s,box-shadow .2s; }
        input:focus { border-color:var(--blue); box-shadow:0 0 0 4px rgba(24,119,242,.12); }
        .error { margin:8px 0 0; color:#b42318; font-size:13px; }
        button { width:100%; height:46px; margin-top:18px; border:0; border-radius:11px; color:#fff; background:linear-gradient(100deg,var(--blue),var(--blue-dark),var(--pink)); font:inherit; font-weight:750; cursor:pointer; box-shadow:0 8px 18px rgba(91,73,231,.22); transition:filter .2s,transform .1s; }
        button:hover { filter:brightness(1.08); }
        button:active { transform:translateY(1px); }
        .alternate { margin:20px 0 0; color:var(--muted); font-size:13px; text-align:center; }
        .alternate a { color:var(--blue); font-weight:750; text-decoration:none; }
        .alternate a:hover { text-decoration:underline; }
        .privacy { margin:18px 0 0; color:#98a2b3; font-size:12px; text-align:center; }
        @media (max-width:520px) { body { padding:0; } .shell { min-height:100vh; border:0; border-radius:0; } .hero,.body { padding-left:24px; padding-right:24px; } }
    </style>
</head>
<body>
    <main class="shell" style="--background-image: url('{{ asset('images/abgaming.jpeg') }}');">
        <section class="hero">
            <a class="home-link" href="{{ route('chat') }}" aria-label="Back to email sign in">← Back</a>
            @if (!empty($email))
                <div class="home-email" title="{{ $email }}">{{ $email }}</div>
            @endif
            <div class="brand" aria-hidden="true"><img src="{{ asset('images/abgaming.jpeg') }}" alt="AB Gaming"></div>
            <h1>Verify your access</h1>
            <p>Enter the secure code we sent to your email to continue to support chat.</p>
        </section>

        <section class="body">
            @if (session('status'))
                <div class="success" role="status">{{ session('status') }}</div>
            @endif

            <p class="eyebrow">Secure verification</p>
            <h2>Enter your chat code</h2>
            @if (!empty($email))
                <p class="hint">The code was sent to <strong>{{ $email }}</strong>. You can enter it here or use the direct access button in the email.</p>
            @else
                <p class="hint">Enter the chat code from your support email. You can also request a new code using your email address.</p>
            @endif

            <form method="POST" action="{{ route('chat.verify.submit') }}">
                @csrf
                <label for="chat_code">Chat code</label>
                <input id="chat_code" type="text" name="chat_code" value="{{ old('chat_code') }}" placeholder="Enter your chat code" autocomplete="one-time-code" autocapitalize="characters" required autofocus>
                @error('chat_code')<div class="error">{{ $message }}</div>@enderror
                <button type="submit">Open support chat</button>
            </form>

            <p class="alternate"><a href="{{ route('chat') }}">Use a different email address</a></p>
            <p class="privacy">Your access is remembered on this device after verification.</p>
        </section>
    </main>
</body>
</html>
