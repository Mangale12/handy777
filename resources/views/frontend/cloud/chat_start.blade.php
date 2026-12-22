@php
    // A chat email can be created from the admin panel before a matching
    // record exists in the forms table, so the profile is optional here.
    $chatFullName = trim((string) data_get($user, 'full_name', ''));
    $chatEmail = trim((string) data_get($user, 'email', '')) ?: trim((string) ($email ?? ''));
    $chatPhone = trim((string) data_get($user, 'number', ''));
    $chatGameId = trim((string) data_get($user, 'game_id', ''));
    $chatFacebookName = trim((string) data_get($user, 'facebook_name', ''));
    $chatCodeDisplay = trim((string) ($chat_code ?? session('chat_code', '')));
    $chatSupportName = 'AB Gaming Support';
    $chatUserInitial = strtoupper(substr($chatFullName ?: 'U', 0, 1));
    $chatSupportPhone = trim((string) config('app.support_phone', ''));
    $chatSupportPhoneHref = preg_replace('/[^0-9+]/', '', $chatSupportPhone);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('images/handy_fav.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover, interactive-widget=resizes-content">
    <title>{{ $chatSupportName }} · Chat Support</title>
    
    <!-- SEO & Meta Tags -->
    <meta name="description" content="Connect with our support team instantly through our dedicated chat portal.">
    <!-- Theme color adapts to light/dark mode for status bar -->
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)" id="theme-color-light">
    <meta name="theme-color" content="#000000" media="(prefers-color-scheme: dark)" id="theme-color-dark">
    <style>
        :root {
            --ios-blue: #246bfe;
            --ios-purple: #7448f5;
            --ios-pink: #f0449d;
            --ios-gold: #ffb62e;
            --ios-gray: #ffffff;
            --ios-gray-text: #64708c;
            --ios-bg: #f4f7fb;
            --ios-surface: #eef1ff;
            --ios-border: #dfe5f0;
            --ios-text: #172033;
            --ios-bubble-visitor: linear-gradient(135deg, #246bfe 0%, #7448f5 100%);
            --ios-bubble-agent: #ffffff;
            --ios-bubble-visitor-text: #ffffff;
            --ios-bubble-agent-text: #000000;
            --ios-header-bg: linear-gradient(135deg, rgba(23,31,61,.96), rgba(45,44,113,.96) 58%, rgba(111,54,166,.94));
            
            --safe-top: env(safe-area-inset-top, 0px);
            --safe-bottom: env(safe-area-inset-bottom, 0px);
        }

        [data-theme="dark"] {
            --ios-bg: #080b18;
            --ios-surface: #151b33;
            --ios-border: #2a3760;
            --ios-text: #ffffff;
            --ios-gray: #151b33;
            --ios-bubble-agent: #151b33;
            --ios-bubble-agent-text: #ffffff;
            --ios-gray-text: #8e8e93;
            --ios-header-bg: linear-gradient(135deg, #062e67, #321575 58%, #71144e);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            height: 100%;
            /* dvh = dynamic viewport height: shrinks automatically when soft keyboard opens */
            height: 100dvh;
            overflow: hidden;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at 10% 0%, rgba(8,126,255,.14), transparent 34%), radial-gradient(circle at 90% 100%, rgba(233,43,159,.13), transparent 32%), var(--ios-bg);
            color: var(--ios-text);
            display: flex;
            flex-direction: column;
            line-height: 1.4;
            /* -webkit-fill-available covers older Safari that doesn't support dvh */
            min-height: -webkit-fill-available;
        }

        body::before {
            position: fixed;
            z-index: -1;
            inset: 0;
            content: "";
            background-image: var(--background-image);
            background-position: center;
            background-size: cover;
            opacity: .08;
            pointer-events: none;
        }

        /* ── Header ── */
        header {
            /* Uses CSS variable so dark mode is respected */
            background: var(--ios-header-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 0;
            padding-top: calc(var(--safe-top) + 12px);
            padding-bottom: 12px;
            padding-left: 16px;
            padding-right: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(23, 42, 106, .22);
        }

        .chat-logout-form {
            position: absolute;
            top: calc(var(--safe-top) + 14px);
            right: 12px;
            z-index: 3;
            display: inline-flex;
        }

        .chat-header-actions {
            position: static;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            order: 2;
            width: 100%;
            margin-top: 9px;
        }

        .user-details-toggle {
            display: inline-flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 50%;
            color: #fff;
            background: rgba(4, 17, 66, .2);
            cursor: pointer;
            backdrop-filter: blur(8px);
        }

        .user-details-toggle:hover,
        .user-details-toggle[aria-expanded="true"],
        .voice-call-toggle:hover,
        .conversation-search-toggle:hover,
        .conversation-search-toggle[aria-expanded="true"] {
            background: rgba(255,255,255,.24);
        }

        .voice-call-toggle {
            display: inline-flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 50%;
            color: #fff;
            background: rgba(4, 17, 66, .2);
            cursor: pointer;
            text-decoration: none;
            backdrop-filter: blur(8px);
        }

        .voice-call-toggle[aria-disabled="true"] {
            cursor: not-allowed;
            opacity: .62;
        }

        .conversation-search-toggle {
            display: inline-flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 50%;
            color: #fff;
            background: rgba(4, 17, 66, .2);
            cursor: pointer;
            backdrop-filter: blur(8px);
        }

        .user-details-toggle:focus-visible,
        .voice-call-toggle:focus-visible,
        .conversation-search-toggle:focus-visible,
        .user-details-close:focus-visible,
        .chat-logout-btn:focus-visible,
        .chat-home-link:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }

        .chat-home-link {
            position: absolute;
            top: calc(var(--safe-top) + 14px);
            left: 12px;
            z-index: 2;
            min-height: 30px;
            padding: 6px 10px;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 999px;
            color: #fff;
            background: rgba(4, 17, 66, .2);
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            backdrop-filter: blur(8px);
        }

        .chat-home-link:active {
            transform: scale(.96);
        }

        .chat-logout-btn {
            min-height: 30px;
            padding: 6px 10px;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 999px;
            color: #fff;
            background: rgba(4, 17, 66, .2);
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            backdrop-filter: blur(8px);
        }

        .chat-logout-btn:active {
            transform: scale(.96);
        }

        .agent-info {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 0 0 auto;
            order: 1;
            width: 100%;
            text-align: center;
        }

        .agent-avatar {
            width: 46px;
            height: 46px;
            border: 3px solid rgba(255,255,255,.9);
            border-radius: 15px;
            background: #080b18;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(5, 12, 55, .28);
        }
        .agent-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        .agent-name {
            max-width: 82vw;
            overflow: hidden;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
            text-shadow: 0 1px 8px rgba(0,0,0,.18);
        }

        .agent-handle {
            max-width: 82vw;
            overflow: hidden;
            color: rgba(255,255,255,.78);
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .chat-home-tools {
            position: absolute;
            top: calc(var(--safe-top) + 14px);
            left: 12px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .chat-home-link {
            position: static;
        }

        .chat-home-email {
            position: absolute;
            top: calc(var(--safe-top) + 52px);
            left: 12px;
            z-index: 2;
            max-width: min(190px, calc(100vw - 24px));
            min-width: 0;
            overflow: hidden;
            color: rgba(255,255,255,.82);
            font-size: 10px;
            font-weight: 650;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-header-edit {
            display: inline-flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 50%;
            color: #fff;
            background: rgba(255,255,255,.12);
            cursor: pointer;
        }

        .profile-header-edit:hover {
            background: rgba(255,255,255,.24);
        }

        /* ── Account details drawer ── */
        .user-details-layer {
            position: absolute;
            z-index: 250;
            inset: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .user-details-layer.is-open {
            visibility: visible;
            pointer-events: auto;
        }

        .user-details-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(4, 10, 30, .42);
            opacity: 0;
            transition: opacity .2s ease;
        }

        .user-details-layer.is-open .user-details-backdrop {
            opacity: 1;
        }

        .user-details-panel {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(320px, 88%);
            overflow-y: auto;
            padding: calc(var(--safe-top) + 18px) 20px calc(var(--safe-bottom) + 20px);
            color: var(--ios-text);
            background: rgba(255,255,255,.98);
            box-shadow: -12px 0 35px rgba(10, 20, 65, .2);
            transform: translateX(100%);
            transition: transform .24s ease;
        }

        [data-theme="dark"] .user-details-panel {
            background: rgba(15, 22, 48, .98);
        }

        .user-details-layer.is-open .user-details-panel {
            transform: translateX(0);
        }

        .user-details-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 22px;
        }

        .user-details-eyebrow {
            margin-bottom: 4px;
            color: var(--ios-blue);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .user-details-heading h2 {
            margin: 0;
            font-size: 20px;
            line-height: 1.2;
        }

        .user-details-close {
            display: inline-flex;
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 50%;
            color: var(--ios-gray-text);
            background: var(--ios-surface);
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }

        .user-details-heading-actions {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .user-details-edit {
            display: inline-flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 50%;
            color: var(--ios-blue);
            background: var(--ios-surface);
            cursor: pointer;
        }

        .user-details-edit:hover,
        .user-details-edit[aria-expanded="true"] {
            color: #fff;
            background: var(--ios-blue);
        }

        .user-details-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding: 14px;
            border: 1px solid var(--ios-border);
            border-radius: 15px;
            background: var(--ios-surface);
        }

        .user-details-avatar {
            display: inline-flex;
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-purple), var(--ios-pink));
            font-size: 19px;
            font-weight: 800;
        }

        .user-details-profile strong,
        .user-details-profile small {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-details-profile strong { font-size: 15px; }
        .user-details-profile small { margin-top: 4px; color: var(--ios-gray-text); font-size: 12px; }

        .user-details-list {
            margin: 0;
        }

        .user-details-list > div {
            padding: 12px 0;
            border-bottom: 1px solid var(--ios-border);
        }

        .user-details-list dt {
            margin-bottom: 4px;
            color: var(--ios-gray-text);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .user-details-list dd {
            margin: 0;
            overflow-wrap: anywhere;
            font-size: 14px;
        }

        .user-details-list dd small,
        .profile-edit-hint {
            display: block;
            margin-top: 4px;
            color: var(--ios-gray-text);
            font-size: 11px;
        }

        .profile-edit-form {
            display: grid;
            gap: 13px;
        }

        .profile-edit-form[hidden] {
            display: none;
        }

        .profile-edit-form label {
            display: block;
            margin-bottom: 5px;
            color: var(--ios-gray-text);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .profile-edit-form input {
            width: 100%;
            min-height: 40px;
            padding: 9px 10px;
            border: 1px solid var(--ios-border);
            border-radius: 9px;
            outline: 0;
            color: var(--ios-text);
            background: var(--ios-bg);
            font: inherit;
            font-size: 13px;
        }

        .profile-edit-form input:focus {
            border-color: var(--ios-blue);
            box-shadow: 0 0 0 3px rgba(36,107,254,.13);
        }

        .profile-edit-form input[readonly] {
            color: var(--ios-gray-text);
            background: var(--ios-surface);
        }

        .profile-edit-error {
            display: none;
            color: #b42318;
            font-size: 12px;
            line-height: 1.4;
        }

        .profile-edit-error.show {
            display: block;
        }

        .profile-edit-actions {
            display: flex;
            gap: 8px;
            margin-top: 2px;
        }

        .profile-edit-actions button {
            min-height: 40px;
            flex: 1;
            padding: 8px 10px;
            border: 0;
            border-radius: 9px;
            font: inherit;
            font-size: 13px;
            font-weight: 750;
            cursor: pointer;
        }

        .profile-edit-cancel {
            color: var(--ios-text);
            background: var(--ios-surface);
        }

        .profile-edit-save {
            color: #fff;
            background: var(--ios-blue);
        }

        .profile-edit-actions button:disabled {
            cursor: wait;
            opacity: .6;
        }

        .agent-status {
            font-size: 11px;
            color: rgba(255,255,255,.86);
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #4cd964;
        }

        /* ── Messages Container ── */
        .chat-wrapper {
            position: relative;
            isolation: isolate;
            display: flex;
            flex-direction: column;
            flex: 1;
            /* min-height:0 is CRITICAL — without it, flex children won't shrink below their content size */
            min-height: 0;
            overflow: hidden;
        }

        .chat-wrapper::before {
            position: absolute;
            z-index: 0;
            inset: 0;
            content: "";
            background-image: var(--background-image);
            background-position: center;
            background-size: cover;
            opacity: .12;
            pointer-events: none;
        }

        .chat-wrapper > main { position: relative; z-index: 1; }
        .chat-wrapper > footer { z-index: 11; }

        .conversation-search-panel {
            position: relative;
            z-index: 12;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-bottom: 1px solid var(--ios-border);
            background: rgba(255,255,255,.94);
        }

        .conversation-search-panel[hidden] { display: none; }

        [data-theme="dark"] .conversation-search-panel { background: rgba(15, 22, 48, .96); }
        .conversation-search-panel input {
            min-width: 0;
            flex: 1;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--ios-border);
            border-radius: 9px;
            outline: 0;
            color: var(--ios-text);
            background: var(--ios-gray);
            font: inherit;
            font-size: 13px;
        }
        .conversation-search-panel input:focus { border-color: var(--ios-blue); box-shadow: 0 0 0 3px rgba(36,107,254,.14); }
        .conversation-search-panel button {
            display: inline-flex;
            height: 32px;
            align-items: center;
            justify-content: center;
            padding: 0 8px;
            border: 1px solid var(--ios-border);
            border-radius: 8px;
            color: var(--ios-gray-text);
            background: var(--ios-gray);
            font: inherit;
            font-size: 12px;
            cursor: pointer;
        }
        .conversation-search-panel button:hover { color: var(--ios-blue); background: var(--ios-surface); }
        .conversation-search-panel button:disabled { cursor: not-allowed; opacity: .45; }
        .conversation-search-status { min-width: 52px; color: var(--ios-gray-text); font-size: 11px; text-align: center; white-space: nowrap; }
        .conversation-search-close { font-size: 19px !important; line-height: 1; }
        .msg-row.search-target .bubble { animation: conversationSearchPulse 2.4s ease-out; }
        @keyframes conversationSearchPulse {
            0%, 100% { box-shadow: inherit; }
            12% { box-shadow: 0 0 0 4px rgba(36,107,254,.45), 0 6px 18px rgba(36,107,254,.28); }
            45% { box-shadow: 0 0 0 4px rgba(240,68,157,.3), 0 6px 18px rgba(36,107,254,.2); }
        }

        main {
            flex: 1 1 0;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 2px;
            scroll-behavior: smooth;
            justify-content: flex-start;
            background: linear-gradient(180deg, rgba(248,250,255,.84), rgba(235,241,255,.84));
        }

        [data-theme="dark"] main {
            background: linear-gradient(180deg, #0d1430, #080b18);
        }

        /* ── Pre-chat ── */
        #prechat-screen {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 20% 12%, rgba(36,107,254,.38), transparent 30%), radial-gradient(circle at 84% 84%, rgba(240,68,157,.34), transparent 34%), linear-gradient(145deg, rgba(6,21,47,.90), rgba(36,16,90,.90) 58%, rgba(107,18,78,.88)), var(--background-image);
            background-position: center;
            background-size: cover;
            z-index: 200;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            text-align: center;
        }

        #prechat-screen .welcome-desc {
            color: rgba(255,255,255,.78);
        }

        .welcome-icon {
            width: 80px;
            height: 80px;
            padding: 4px;
            border: 3px solid rgba(255,255,255,.8);
            border-radius: 24px;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-purple), var(--ios-pink));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-bottom: 24px;
            box-shadow: 0 14px 34px rgba(74, 62, 224, .34);
        }

        .welcome-icon img {
            width: 100%;
            height: 100%;
            border-radius: 18px;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            background: linear-gradient(90deg, var(--ios-blue), var(--ios-purple), var(--ios-pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .welcome-desc {
            font-size: 16px;
            color: var(--ios-gray-text);
            margin-bottom: 32px;
            max-width: 280px;
        }

        .input-group {
            width: 100%;
            max-width: 320px;
            margin-bottom: 20px;
        }

        .ios-input {
            width: 100%;
            background: var(--ios-surface);
            border: none;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 17px;
            color: var(--ios-text);
            outline: none;
        }

        .ios-btn {
            width: 100%;
            max-width: 320px;
            background: var(--ios-blue);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .ios-btn:active {
            opacity: 0.7;
        }

        /* ── Message Bubbles ── */
        .msg-row {
            display: flex;
            width: 100%;
            position: relative;
            z-index: 1;
            margin-bottom: 2px;
        }

        .msg-row.message-menu-open { z-index: 100; }

        .msg-row.visitor {
            justify-content: flex-end;
        }

        .msg-row.agent {
            justify-content: flex-start;
        }

        .message-line {
            display: flex;
            width: 100%;
            align-items: flex-end;
            gap: 8px;
        }

        .msg-row.visitor .message-line {
            justify-content: flex-end;
        }

        .msg-row.agent .message-line {
            justify-content: flex-start;
        }

        .message-avatar {
            display: inline-flex;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255,255,255,.9);
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(135deg, #246bfe, #7448f5);
            box-shadow: 0 4px 10px rgba(31,48,110,.18);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .02em;
            line-height: 1;
        }

        .message-avatar.agent {
            background: linear-gradient(135deg, #0f172a, #4f46e5);
        }

        .bubble {
            max-width: 75%;
            padding: 8px 14px;
            font-size: 16px;
            position: relative;
            line-height: 1.35;
        }

        .visitor .bubble {
            background: var(--ios-bubble-visitor);
            color: var(--ios-bubble-visitor-text);
            box-shadow: 0 6px 16px rgba(64, 76, 210, .2);
            border-radius: 18px 18px 4px 18px;
        }

        .agent .bubble {
            background: var(--ios-bubble-agent);
            color: var(--ios-bubble-agent-text);
            border: 1px solid rgba(220,229,255,.9);
            box-shadow: 0 4px 14px rgba(41,65,133,.08);
            border-radius: 18px 18px 18px 4px;
        }

        /* Grouping logic */
        .msg-row.first-in-group .bubble.visitor { border-radius: 18px 18px 4px 18px; }
        .msg-row.middle-in-group .bubble.visitor { border-radius: 18px 4px 4px 18px; }
        .msg-row.last-in-group .bubble.visitor  { border-radius: 18px 4px 18px 18px; }
        .msg-row.single-in-group .bubble.visitor { border-radius: 18px 18px 18px 18px; }
        
        .msg-row.first-in-group .bubble.agent { border-radius: 18px 18px 18px 4px; }
        .msg-row.middle-in-group .bubble.agent { border-radius: 4px 18px 18px 4px; }
        .msg-row.last-in-group .bubble.agent  { border-radius: 4px 18px 18px 18px; }
        .msg-row.single-in-group .bubble.agent { border-radius: 18px 18px 18px 18px; }

        .msg-row[data-sender-change="true"] {
            margin-top: 10px;
        }

        .bubble img {
            max-width: 220px;
            max-height: 260px;
            border-radius: 14px;
            display: block;
            cursor: zoom-in;
            object-fit: cover;
        }

        .chat-file-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: inherit;
            font-weight: 600;
            word-break: break-word;
            text-decoration: none;
        }

        .chat-file-link:hover {
            text-decoration: underline;
        }

        .file-caption {
            margin-top: 7px;
            white-space: pre-wrap;
        }

        /* Time label shown below last bubble in a group */
        .msg-time {
            font-size: 11px;
            color: var(--ios-gray-text);
            margin-top: 3px;
            margin-bottom: 6px;
            padding: 0 4px;
            opacity: 0;
            transform: translateY(-4px);
            transition: opacity 0.2s ease, transform 0.2s ease;
            pointer-events: none;
        }
        .msg-row.visitor + .msg-time { text-align: right; }
        .msg-row.agent  + .msg-time { text-align: left;  }
        .msg-time.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* WhatsApp-style outgoing message state: one check = sent, two =
           delivered, blue two-check = seen. */
        .message-ticks {
            display: inline-block;
            margin-left: 8px;
            color: rgba(255,255,255,.78);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: -3px;
            line-height: 1;
            vertical-align: middle;
        }

        .message-ticks.delivered { color: rgba(255,255,255,.96); }
        .message-ticks.seen { color: #62d9ff; }

        .message-stack {
            display: flex;
            flex-direction: column;
            max-width: min(75%, calc(100% - 38px));
            position: relative;
        }

        .msg-row.visitor .message-stack { align-items: flex-end; }
        .msg-row.agent .message-stack { align-items: flex-start; }
        .message-stack .bubble { max-width: 100%; }

        .message-reply {
            margin: -2px -4px 8px;
            padding: 7px 9px;
            border-left: 3px solid currentColor;
            border-radius: 7px;
            color: inherit;
            background: rgba(255,255,255,.16);
            font-size: 12px;
            line-height: 1.3;
            opacity: .9;
            overflow: hidden;
        }

        .agent .message-reply { background: #eef2ff; }
        .message-reply strong, .message-reply span { display: block; }
        .message-reply span {
            display: -webkit-box;
            margin-top: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .message-actions {
            position: relative;
            z-index: 20;
            display: inline-flex;
            flex: 0 0 26px;
            align-self: center;
            margin-left: 4px;
        }

        .reply-message-btn {
            display: grid;
            width: 26px;
            height: 26px;
            margin: 0;
            padding: 0;
            place-items: center;
            border: 0;
            border-radius: 50%;
            color: var(--ios-gray-text);
            background: var(--ios-surface);
            box-shadow: 0 2px 8px rgba(31,48,110,.12);
            font-size: 21px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 1px;
            cursor: pointer;
        }

        .reply-message-btn:hover { color: var(--ios-blue); background: var(--ios-surface); }
        .reply-message-btn svg { width: 17px; height: 17px; display: block; }
        .message-menu {
            position: absolute;
            top: calc(100% + 4px);
            right: 0;
            z-index: 1000;
            min-width: 125px;
            padding: 5px;
            border: 1px solid var(--ios-border);
            border-radius: 10px;
            background: var(--ios-gray);
            box-shadow: 0 10px 24px rgba(15, 23, 42, .18);
        }
        .message-menu[hidden] { display: none; }
        .message-menu button {
            display: flex;
            width: 100%;
            height: 32px;
            align-items: center;
            gap: 8px;
            margin: 0;
            padding: 0 8px;
            border: 0;
            border-radius: 7px;
            color: var(--ios-text);
            background: transparent;
            box-shadow: none;
            font-size: 12px;
            font-weight: 500;
            text-align: left;
            white-space: nowrap;
        }
        .msg-row.visitor .message-menu { right: 0; left: auto; }
        .msg-row.agent .message-menu { right: auto; left: 0; }
        .message-menu button:hover { color: var(--ios-blue); background: var(--ios-surface); filter: none; }
        .message-menu button.delete-message:hover { color: #b42318; background: #fff1f0; }
        [data-theme="dark"] .message-menu button.delete-message:hover { background: rgba(180, 35, 24, .18); }

        .msg-row.reply-target .bubble {
            animation: replyTargetPulse 2.4s ease-out;
        }

        @keyframes replyTargetPulse {
            0%, 100% { box-shadow: inherit; }
            12% { box-shadow: 0 0 0 4px rgba(36,107,254,.45), 0 6px 18px rgba(36,107,254,.28); }
            45% { box-shadow: 0 0 0 4px rgba(240,68,157,.3), 0 6px 18px rgba(36,107,254,.2); }
        }

        /* Tap on a bubble to reveal timestamp */
        .msg-row.show-time + .msg-time {
            opacity: 1;
            transform: translateY(0);
        }

        .day-sep {
            text-align: center;
            font-size: 11px;
            font-weight: 500;
            color: var(--ios-gray-text);
            margin: 18px 0 8px;
            letter-spacing: 0.3px;
        }

        /* ── Lightbox ── */
        #lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.92);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            cursor: zoom-out;
            animation: fadeIn 0.2s ease;
        }
        #lightbox.active { display: flex; }
        #lightbox img {
            max-width: 100%;
            max-height: 90dvh;
            border-radius: 12px;
            object-fit: contain;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            pointer-events: none;
        }
        #lightbox-close {
            position: fixed;
            top: 16px;
            right: 16px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        /* ── Footer / Input ── */
        footer {
            flex-shrink: 0;
            padding: 8px 12px calc(var(--safe-bottom) + 8px);
            background: rgba(255,255,255,.82);
            border-top: 1px solid rgba(220,229,255,.9);
            box-shadow: 0 -8px 24px rgba(41,65,133,.06);
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 8px;
            /* Always visible at bottom */
            position: sticky;
            bottom: 0;
            z-index: 10;
        }

        [data-theme="dark"] footer,
        [data-theme="dark"] .input-container {
            background: rgba(15, 22, 48, .94);
        }

        .input-container {
            flex: 1;
            background: rgba(255,255,255,.92);
            border: 0.5px solid var(--ios-border);
            border-radius: 20px;
            display: flex;
            align-items: flex-end;
            padding: 4px 12px;
            min-height: 38px;
        }

        #message-input {
            flex: 1;
            background: none;
            border: none;
            padding: 6px 0;
            font-size: 16px;
            font-family: inherit;
            color: var(--ios-text);
            max-height: 120px;
            overflow-y: auto;
            outline: none;
            resize: none;
        }

        .reply-preview {
            display: flex;
            flex: 0 0 100%;
            align-items: center;
            gap: 8px;
            min-width: 0;
            padding: 4px 8px 2px;
            border-left: 3px solid var(--ios-blue);
            color: var(--ios-text);
            background: rgba(36,107,254,.07);
            font-size: 12px;
        }

        .reply-preview[hidden] { display: none; }
        .reply-preview-copy { min-width: 0; flex: 1; }
        .reply-preview-copy strong, .reply-preview-copy span { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .reply-preview-copy span { margin-top: 2px; color: var(--ios-gray-text); }
        .reply-preview-close { width: 26px; height: 26px; border: 0; border-radius: 50%; color: var(--ios-gray-text); background: transparent; font-size: 18px; cursor: pointer; }
        .reply-preview-close:hover { color: var(--ios-text); background: rgba(100,112,140,.12); }

        .action-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ios-purple);
            background: none;
            border: none;
            cursor: pointer;
            flex-shrink: 0;
        }

        .send-btn {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--ios-blue), var(--ios-purple));
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.1s;
        }

        .send-btn.disabled {
            opacity: 0.3;
            cursor: default;
        }

        .send-btn:active:not(.disabled) {
            transform: scale(0.9);
        }

        .bubble.emoji-only {
            background: none !important;
            font-size: 44px;
            padding: 0;
            line-height: 1;
        }

        /* ── Animations ── */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .msg-row {
            animation: slideIn 0.2s ease-out forwards;
        }

        /* ── Media Queries ── */
        @media (min-width: 768px) {
            body {
                background: radial-gradient(circle at 14% 10%, rgba(8,126,255,.18), transparent 32%), radial-gradient(circle at 86% 90%, rgba(233,43,159,.18), transparent 34%), #eef2fb;
                align-items: center;
                justify-content: center;
            }
            .chat-wrapper {
                width: 400px;
                height: min(800px, 90vh);
                flex: none;
                background-color: var(--ios-bg);
                box-shadow: 0 24px 70px rgba(31,48,110,.22), 0 0 0 1px rgba(255,255,255,.8);
                border-radius: 20px;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                position: relative;
            }
            .chat-wrapper footer {
                position: relative;
                bottom: auto;
            }
            #prechat-screen {
                position: absolute;
            }
        }

        /* Image Preview Overlay */
        #preview-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.1);
            z-index: 50;
            display: none;
            flex-direction: column;
            justify-content: flex-end;
            padding-bottom: 100px;
            padding-left: 20px;
            pointer-events: none;
        }
        .preview-card {
            pointer-events: auto;
            background: var(--ios-surface);
            padding: 8px;
            border-radius: 12px;
            width: fit-content;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: relative;
        }
        .preview-card img {
            max-width: 100px;
            max-height: 100px;
            border-radius: 8px;
        }

        #file-preview-name {
            display: none;
            max-width: 180px;
            color: var(--ios-text);
            font-size: 14px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .remove-preview {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff3b30;
            color: white;
            border: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            font-size: 12px;
            cursor: pointer;
        }

        .system-msg {
            text-align: center;
            font-size: 13px;
            color: var(--ios-gray-text);
            margin: 10px 0;
            padding: 0 40px;
        }

        .chat-question-options {
            display: flex;
            flex-direction: column;
            gap: 9px;
            width: 100%;
            margin: 8px 0 14px;
        }

        .chat-question-options[hidden] { display: none; }

        .chat-question-intro {
            margin: 2px 4px 1px;
            color: var(--ios-gray-text);
            font-size: 13px;
            font-weight: 600;
        }

        .chat-question-option {
            display: flex;
            width: 100%;
            min-height: 54px;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin: 0;
            padding: 12px 13px;
            border: 1px solid var(--ios-purple);
            border-radius: 15px;
            color: var(--ios-purple);
            background: rgba(255,255,255,.12);
            box-shadow: none;
            font: inherit;
            font-size: 14px;
            font-weight: 650;
            line-height: 1.35;
            text-align: left;
            cursor: pointer;
            transition: background .2s, color .2s, transform .1s, opacity .2s;
        }

        .chat-question-option-copy { display: flex; min-width: 0; align-items: center; gap: 10px; }
        .chat-question-option-label { overflow-wrap: anywhere; }

        .chat-question-option:hover {
            color: #fff;
            background: var(--ios-purple);
            filter: none;
        }

        .chat-question-option:active { transform: scale(.99); }
        .chat-question-option:disabled { opacity: .55; cursor: wait; }
        .chat-question-option-arrow { flex: 0 0 auto; font-size: 23px; font-weight: 400; line-height: 1; }

        [data-theme="dark"] .chat-question-option { background: rgba(21,27,51,.54); }

        .quick-question-tags {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 7px;
            overflow-x: auto;
            padding: 8px 12px 9px;
            border-top: 1px solid rgba(220,229,255,.9);
            background: rgba(255,255,255,.88);
            scrollbar-width: thin;
        }

        .quick-question-tags[hidden] { display: none; }

        .quick-question-tag {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 6px;
            min-height: 42px;
            padding: 5px 12px 5px 7px;
            border: 1px solid #c7d2fe;
            border-radius: 999px;
            color: #4f46e5;
            background: #eef2ff;
            font-size: 12px;
            font-weight: 650;
            line-height: 1.2;
            white-space: nowrap;
            cursor: pointer;
            transition: background .2s, color .2s, opacity .2s;
        }

        .quick-question-tag:hover { border-color: var(--ios-blue); color: #fff; background: var(--ios-blue); }
        .quick-question-tag:disabled { cursor: wait; opacity: .55; }

        [data-theme="dark"] .quick-question-tags { border-color: var(--ios-border); background: rgba(15,22,48,.94); }
        [data-theme="dark"] .quick-question-tag { border-color: #3b4b90; color: #c7d2fe; background: #1b2450; }

        .new-msg-pill {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: calc(var(--safe-bottom) + 72px);
            z-index: 30;
            background: var(--ios-blue);
            color: #fff;
            border: none;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 14px;
            box-shadow: 0 6px 20px rgba(0, 122, 255, 0.35);
            display: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .new-msg-pill.show {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .load-older-messages {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            align-self: center;
            min-height: 36px;
            margin: 0 auto 8px;
            padding: 7px 13px;
            border: 1px solid rgba(36,107,254,.28);
            border-radius: 999px;
            color: var(--ios-blue);
            background: rgba(255,255,255,.9);
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .load-older-messages:hover { background: rgba(36,107,254,.1); }
        .load-older-messages:disabled { cursor: wait; opacity: .6; }
        [data-theme="dark"] .load-older-messages { border-color: #3b4b90; background: rgba(21,27,51,.92); }

        #chat-error {
            position: absolute;
            right: 14px;
            bottom: calc(var(--safe-bottom) + 64px);
            left: 14px;
            z-index: 40;
            display: none;
            padding: 9px 12px;
            border: 1px solid rgba(255, 59, 48, .2);
            border-radius: 10px;
            color: #a51d18;
            background: rgba(255, 241, 240, .96);
            font-size: 12px;
            text-align: center;
            box-shadow: 0 5px 18px rgba(0,0,0,.12);
        }

        #chat-error.show { display: block; }
    </style>
</head>
<body>
    <div class="chat-wrapper" style="--background-image: url('{{ asset('images/abgaming.jpeg') }}');">
        <!-- Connection state; the chat code was already submitted on /chat. -->
        <div id="prechat-screen">
            <div class="welcome-icon">
                <img src="{{ asset('images/abgaming.jpeg') }}" alt="AB Gaming">
            </div>
            <h1 class="welcome-title">{{ $chatSupportName }}</h1>
            <p class="welcome-desc">Connecting your support chat…</p>
            <div id="chat-start-error" role="alert" style="display:none;color:#ff3b30;font-size:14px;margin-top:10px;text-align:center;"></div>
            <a id="chat-back-link" href="{{ route('chat') }}" style="display:none;margin-top:16px;color:#007aff;font-size:14px;text-decoration:none;">Return to chat code form</a>
        </div>

        <header>
            <div class="chat-home-tools">
                <a class="chat-home-link" href="{{ route('homePage') }}" aria-label="Back to home">← Home</a>
                <button id="profile-header-edit" class="profile-header-edit" type="button" aria-label="Edit your details" title="Edit your details">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 16l-1 4ZM14.5 7.5l2 2"></path></svg>
                </button>
            </div>
            @if (!empty($email))
                <div id="chat-email-display-box" class="chat-home-email" title="{{ $email }}"><span id="chat-email-display">{{ $email }}</span></div>
            @endif
            <div class="chat-header-actions">
                @if ($chatSupportPhoneHref)
                    <a id="voice-call-button" class="voice-call-toggle" href="tel:{{ $chatSupportPhoneHref }}" aria-label="Call AB Gaming Support" title="Call AB Gaming Support">
                @else
                    <button id="voice-call-button" class="voice-call-toggle" type="button" aria-label="Voice call unavailable" aria-disabled="true" title="Voice calling is not configured">
                @endif
                    <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8 9.73a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                @if ($chatSupportPhoneHref)
                    </a>
                @else
                    </button>
                @endif
                <button id="conversation-search-toggle" class="conversation-search-toggle" type="button" aria-label="Search in conversation" aria-controls="conversation-search-panel" aria-expanded="false" title="Search in conversation">
                    <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="10.5" cy="10.5" r="6.5"></circle>
                        <path stroke-linecap="round" d="m16 16 4.5 4.5"></path>
                    </svg>
                </button>
                <button id="user-details-toggle" class="user-details-toggle" type="button" aria-label="Show your account details" aria-controls="user-details-panel" aria-expanded="false" title="Show account details">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path stroke-linecap="round" d="M12 10.5v5M12 7.5h.01"></path>
                    </svg>
                </button>
                <form class="chat-logout-form" id="chat-logout-form" method="POST" action="{{ route('chat.logout') }}">
                    @csrf
                    <button class="chat-logout-btn" type="submit">Log out</button>
                </form>
            </div>
            <div class="agent-info">
                <div class="agent-avatar" id="agent-avatar-icon">
                    <img src="{{ asset('images/abgaming.jpeg') }}" alt="AB Gaming">
                </div>
                <div class="agent-name" id="agent-display-name">{{ $chatSupportName }}</div>
                <div class="agent-handle">Support conversation</div>
                <div class="agent-status">
                    <span class="status-dot"></span>
                    Online
                </div>
            </div>
        </header>

        <div id="conversation-search-panel" class="conversation-search-panel" hidden>
            <input id="conversation-search-input" type="search" placeholder="Search in conversation..." autocomplete="off">
            <span id="conversation-search-status" class="conversation-search-status" aria-live="polite"></span>
            <button id="conversation-search-previous" type="button" title="Previous match" aria-label="Previous match">↑</button>
            <button id="conversation-search-next" type="button" title="Next match" aria-label="Next match">↓</button>
            <button id="conversation-search-close" class="conversation-search-close" type="button" title="Close search" aria-label="Close search">×</button>
        </div>

        <div id="user-details-layer" class="user-details-layer" aria-hidden="true">
            <div id="user-details-backdrop" class="user-details-backdrop"></div>
            <aside id="user-details-panel" class="user-details-panel" role="dialog" aria-modal="true" aria-labelledby="user-details-title" tabindex="-1">
                <div class="user-details-heading">
                    <div>
                        <div class="user-details-eyebrow">Your account</div>
                        <h2 id="user-details-title">User details</h2>
                    </div>
                    <div class="user-details-heading-actions">
                        <button id="profile-drawer-edit" class="user-details-edit" type="button" aria-label="Edit your details" title="Edit your details">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 16l-1 4ZM14.5 7.5l2 2"></path></svg>
                        </button>
                        <button id="user-details-close" class="user-details-close" type="button" aria-label="Close user details">&times;</button>
                    </div>
                </div>

                <div class="user-details-profile">
                    <span class="user-details-avatar" aria-hidden="true">{{ $chatUserInitial }}</span>
                    <span>
                        <strong>{{ $chatFullName ?: 'Account holder' }}</strong>
                        <small>{{ $chatEmail }}</small>
                    </span>
                </div>

                <div id="profile-view">
                    <dl class="user-details-list">
                        <div><dt>User code</dt><dd id="profile-code-value">{{ $chatCodeDisplay ?: 'Not available' }}<small>This cannot be changed.</small></dd></div>
                        <div><dt>Full name</dt><dd id="profile-name-value">{{ $chatFullName ?: 'Not provided' }}</dd></div>
                        <div><dt>Email</dt><dd id="profile-email-value">{{ $chatEmail ?: 'Not provided' }}</dd></div>
                        <div><dt>Phone</dt><dd id="profile-number-value">{{ $chatPhone ?: 'Not provided' }}</dd></div>
                        <div><dt>Game ID</dt><dd id="profile-game-id-value">{{ $chatGameId ?: 'Not provided' }}</dd></div>
                        <div><dt>Facebook</dt><dd id="profile-facebook-value">{{ $chatFacebookName ?: 'Not provided' }}</dd></div>
                    </dl>
                </div>

                <form id="profile-edit-form" class="profile-edit-form" hidden>
                    <div>
                        <label for="profile-code-input">User code</label>
                        <input id="profile-code-input" type="text" value="{{ $chatCodeDisplay }}" readonly>
                        <span class="profile-edit-hint">The user code is locked.</span>
                    </div>
                    <div>
                        <label for="profile-name-input">Full name</label>
                        <input id="profile-name-input" type="text" maxlength="100" autocomplete="name" value="{{ $chatFullName }}">
                    </div>
                    <div>
                        <label for="profile-email-input">Email</label>
                        <input id="profile-email-input" type="email" maxlength="150" autocomplete="email" required value="{{ $chatEmail }}">
                    </div>
                    <div>
                        <label for="profile-number-input">Phone</label>
                        <input id="profile-number-input" type="text" maxlength="50" autocomplete="tel" value="{{ $chatPhone }}">
                    </div>
                    <div>
                        <label for="profile-game-id-input">Game ID</label>
                        <input id="profile-game-id-input" type="text" maxlength="100" value="{{ $chatGameId }}">
                    </div>
                    <div>
                        <label for="profile-facebook-input">Facebook</label>
                        <input id="profile-facebook-input" type="text" maxlength="100" value="{{ $chatFacebookName }}">
                    </div>
                    <div id="profile-edit-error" class="profile-edit-error" role="alert"></div>
                    <div class="profile-edit-actions">
                        <button id="profile-edit-cancel" class="profile-edit-cancel" type="button">Cancel</button>
                        <button id="profile-edit-save" class="profile-edit-save" type="submit">Save changes</button>
                    </div>
                </form>
            </aside>
        </div>

        <main id="messages-container">
            <!-- Messages will be injected here -->
        </main>

        <button id="new-msg-pill" class="new-msg-pill" type="button"></button>

        <div id="preview-overlay">
            <div class="preview-card">
                <button class="remove-preview">&times;</button>
                <img id="image-preview" src="" alt="Selected Image">
                <span id="file-preview-name"></span>
            </div>
        </div>

        <div id="quick-question-tags" class="quick-question-tags" hidden aria-label="Quick questions"></div>

        <footer>
            <div id="reply-preview" class="reply-preview" hidden>
                <div class="reply-preview-copy">
                    <strong id="reply-preview-title">Replying to message</strong>
                    <span id="reply-preview-text"></span>
                </div>
                <button id="reply-preview-close" class="reply-preview-close" type="button" aria-label="Cancel reply">&times;</button>
            </div>
            <button class="action-btn" id="attach-btn">
                <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </button>
            <input type="file" id="file-input" accept="image/*,.avif,.bmp,.heic,.heif,.tif,.tiff,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip" style="display: none">
            
            <div class="input-container">
                <textarea id="message-input" placeholder="iMessage" rows="1"></textarea>
            </div>
            
            <button class="send-btn disabled" id="send-btn" title="Send">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 19V5M12 5L5 12M12 5L19 12" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </footer>
        <div id="chat-error" role="alert"></div>
    </div>

    <!-- Lightbox -->
    <div id="lightbox">
        <button id="lightbox-close" aria-label="Close">&times;</button>
        <img id="lightbox-img" src="" alt="Full size">
    </div>

    <script>
        // ── Constants & State ──
        // All chat requests use the Laravel controller endpoint.
        const API = @json(route('api.chat'));
        const submittedEmail = @json($email ?? '');
        const submittedChatCode = @json($chat_code ?? session('chat_code', ''));
        const submittedName = @json($chatFullName);
        let profile = {
            full_name: @json($chatFullName),
            email: @json($chatEmail),
            number: @json($chatPhone),
            game_id: @json($chatGameId),
            facebook_name: @json($chatFacebookName),
            chat_code: @json($chatCodeDisplay),
        };
        let sessionId = localStorage.getItem('wc_session_id') || null;
        let visitorEmail = submittedEmail || localStorage.getItem('wc_visitor_email') || null;
        let visitorChatCode = submittedChatCode || localStorage.getItem('wc_chat_code') || null;
        let visitorName = submittedName || localStorage.getItem('wc_visitor_name') || null;
        let lastMsgId = 0;
        let isPolling = false;
        let uploadFile = null;
        let replyingTo = null;
        let replyHighlightTimer = null;
        let loadedMessages = [];
        let hasOlderMessages = false;
        let loadingOlderMessages = false;
        let loadOlderButton = null;
        let chatQuestions = [];
        let chatQuestionOptions = null;
        let quickQuestions = [];
        let conversationSearchHighlightTimer = null;
        let presenceMarkedOffline = false;
        let unreadWhileScrolled = 0;
        let pollIntervalId = null;
        let heartbeatIntervalId = null;

        // ── DOM Elements ──
        const prechatScreen = document.getElementById('prechat-screen');
        const chatStartError = document.getElementById('chat-start-error');
        const chatBackLink = document.getElementById('chat-back-link');
        const messagesContainer = document.getElementById('messages-container');
        const messageInput = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        const attachBtn = document.getElementById('attach-btn');
        const fileInput = document.getElementById('file-input');
        const previewOverlay = document.getElementById('preview-overlay');
        const imagePreview = document.getElementById('image-preview');
        const filePreviewName = document.getElementById('file-preview-name');
        const removePreview = document.querySelector('.remove-preview');
        const newMsgPill = document.getElementById('new-msg-pill');
        const chatError = document.getElementById('chat-error');
        const quickQuestionTags = document.getElementById('quick-question-tags');
        const replyPreview = document.getElementById('reply-preview');
        const replyPreviewTitle = document.getElementById('reply-preview-title');
        const replyPreviewText = document.getElementById('reply-preview-text');
        const replyPreviewClose = document.getElementById('reply-preview-close');
        const userDetailsToggle = document.getElementById('user-details-toggle');
        const userDetailsLayer = document.getElementById('user-details-layer');
        const userDetailsPanel = document.getElementById('user-details-panel');
        const userDetailsClose = document.getElementById('user-details-close');
        const userDetailsBackdrop = document.getElementById('user-details-backdrop');
        const chatEmailDisplayBox = document.getElementById('chat-email-display-box');
        const chatEmailDisplay = document.getElementById('chat-email-display');
        const profileHeaderEdit = document.getElementById('profile-header-edit');
        const profileDrawerEdit = document.getElementById('profile-drawer-edit');
        const profileView = document.getElementById('profile-view');
        const profileEditForm = document.getElementById('profile-edit-form');
        const profileEditError = document.getElementById('profile-edit-error');
        const profileEditCancel = document.getElementById('profile-edit-cancel');
        const profileEditSave = document.getElementById('profile-edit-save');
        const profileCodeInput = document.getElementById('profile-code-input');
        const profileNameInput = document.getElementById('profile-name-input');
        const profileEmailInput = document.getElementById('profile-email-input');
        const profileNumberInput = document.getElementById('profile-number-input');
        const profileGameIdInput = document.getElementById('profile-game-id-input');
        const profileFacebookInput = document.getElementById('profile-facebook-input');
        const voiceCallButton = document.getElementById('voice-call-button');
        const conversationSearchToggle = document.getElementById('conversation-search-toggle');
        const conversationSearchPanel = document.getElementById('conversation-search-panel');
        const conversationSearchInput = document.getElementById('conversation-search-input');
        const conversationSearchStatus = document.getElementById('conversation-search-status');
        const conversationSearchPrevious = document.getElementById('conversation-search-previous');
        const conversationSearchNext = document.getElementById('conversation-search-next');
        const conversationSearchClose = document.getElementById('conversation-search-close');
        let chatErrorTimer = null;

        function profileText(value) {
            const text = String(value || '').trim();
            return text || 'Not provided';
        }

        function updateProfileView() {
            const fullName = profileText(profile.full_name);
            const email = profileText(profile.email);
            const number = profileText(profile.number);
            const gameId = profileText(profile.game_id);
            const facebookName = profileText(profile.facebook_name);
            const code = profileText(profile.chat_code);

            document.getElementById('profile-code-value').firstChild.textContent = code;
            document.getElementById('profile-name-value').textContent = fullName;
            document.getElementById('profile-email-value').textContent = email;
            document.getElementById('profile-number-value').textContent = number;
            document.getElementById('profile-game-id-value').textContent = gameId;
            document.getElementById('profile-facebook-value').textContent = facebookName;
            document.querySelector('.user-details-profile strong').textContent = fullName === 'Not provided' ? 'Account holder' : fullName;
            document.querySelector('.user-details-profile small').textContent = email;
            document.querySelector('.user-details-avatar').textContent = (profile.full_name || 'U').trim().charAt(0).toUpperCase() || 'U';

            if (chatEmailDisplay) {
                chatEmailDisplay.textContent = email;
                chatEmailDisplayBox.title = profile.email || '';
            }
        }

        function fillProfileForm() {
            profileCodeInput.value = profile.chat_code || '';
            profileNameInput.value = profile.full_name || '';
            profileEmailInput.value = profile.email || '';
            profileNumberInput.value = profile.number || '';
            profileGameIdInput.value = profile.game_id || '';
            profileFacebookInput.value = profile.facebook_name || '';
        }

        function setProfileEditing(editing) {
            if (!profileView || !profileEditForm) return;

            if (editing) {
                fillProfileForm();
                profileEditError.textContent = '';
                profileEditError.classList.remove('show');
            }

            profileView.hidden = editing;
            profileEditForm.hidden = !editing;
            profileDrawerEdit.setAttribute('aria-expanded', editing ? 'true' : 'false');
        }

        function openProfileEditor() {
            setUserDetailsOpen(true);
            setProfileEditing(true);
            profileNameInput.focus();
        }

        function applyProfile(user) {
            if (!user) return;

            profile = {
                ...profile,
                full_name: user.full_name ?? '',
                email: user.email ?? '',
                number: user.number ?? '',
                game_id: user.game_id ?? '',
                facebook_name: user.facebook_name ?? '',
                chat_code: user.chat_code || profile.chat_code || visitorChatCode || '',
            };
            updateProfileView();
            fillProfileForm();
        }

        function setUserDetailsOpen(open) {
            userDetailsLayer.classList.toggle('is-open', open);
            userDetailsLayer.setAttribute('aria-hidden', open ? 'false' : 'true');
            userDetailsToggle.setAttribute('aria-expanded', open ? 'true' : 'false');

            if (open) {
                userDetailsPanel.focus({ preventScroll: true });
            } else {
                userDetailsToggle.focus({ preventScroll: true });
            }
        }

        // ── Initialization ──
        function init() {
            // Fingerprint for session consistency. It must exist before the
            // automatic start request made after the /chat code form submits.
            if (!localStorage.getItem('wc_fp')) {
                const fp = Math.random().toString(36).substring(2, 15) + Date.now().toString(36);
                localStorage.setItem('wc_fp', fp);
            }

            // The chat-code form at /chat has already been submitted. Start the
            // Laravel chat session with that code and skip the second welcome form.
            if (submittedChatCode) {
                sessionId = null;
                visitorChatCode = submittedChatCode.trim().toUpperCase();
                visitorName = submittedName || visitorName || visitorEmail;
                startChat(visitorChatCode);
            } else if (sessionId) {
                prechatScreen.style.display = 'none';
                startPolling();
            } else {
                showChatStartError('No chat code was submitted for this chat.');
            }
        }

        // ── API Helpers ──
        async function apiFetch(action, data = {}) {
            const body = { action, ...data };
            if (sessionId) body.session_id = sessionId;
            
            try {
                const response = await fetch(API, {
                    method: 'POST',
                    headers: { 
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Session-ID': sessionId || '',
                        'X-Chat-Fingerprint': localStorage.getItem('wc_fp') || ''
                    },
                    body: JSON.stringify(body)
                });
                const contentType = response.headers.get('content-type') || '';
                const result = contentType.includes('application/json')
                    ? await response.json()
                    : { error: `Chat API returned HTTP ${response.status}` };

                if (!response.ok && !result.error) {
                    result.error = result.message || `Chat API returned HTTP ${response.status}`;
                }

                return result;
            } catch (error) {
                console.error('API Error:', error);
                return { error: 'Connection failed' };
            }
        }

        async function apiUpload(file, caption = '', replyToId = null) {
            const formData = new FormData();
            formData.append('action', 'send_message');
            formData.append('file', file);
            if (caption) formData.append('message', caption);
            if (replyToId) formData.append('reply_to_id', replyToId);
            if (sessionId) formData.append('session_id', sessionId);

            try {
                const response = await fetch(API, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Session-ID': sessionId || '',
                        'X-Chat-Fingerprint': localStorage.getItem('wc_fp') || ''
                    },
                    body: formData
                });
                const contentType = response.headers.get('content-type') || '';
                const result = contentType.includes('application/json')
                    ? await response.json()
                    : {};
                if (!response.ok && !result.error) {
                    result.error = result.message || `File upload failed (HTTP ${response.status}).`;
                }
                return result;
            } catch (error) {
                console.error('Upload Error:', error);
                return { error: 'Upload failed' };
            }
        }

        // ── Actions ──
        async function startChat(codeOverride = '') {
            const providedCode = typeof codeOverride === 'string' ? codeOverride : '';
            const chatCode = (providedCode || submittedChatCode || visitorChatCode || '').trim().toUpperCase();
            chatStartError.textContent = '';
            chatStartError.style.display = 'none';
            chatBackLink.style.display = 'none';
            if (!chatCode) {
                showChatStartError('Please return to the chat-code form and enter a valid code.');
                return;
            }

            const fp = localStorage.getItem('wc_fp');
            const name = (visitorName || '').trim();
            const res = await apiFetch('start_session', {
                name,
                chat_code: chatCode,
                fp,
            });

            if (res.session_id) {
                sessionId = res.session_id;
                visitorChatCode = chatCode;
                applyProfile(res.user);
                visitorEmail = (res.user && res.user.email) || visitorEmail;
                visitorName = (res.user && res.user.full_name) || name || visitorEmail;
                localStorage.setItem('wc_session_id', sessionId);
                localStorage.setItem('wc_chat_code', visitorChatCode);
                if (visitorEmail) localStorage.setItem('wc_visitor_email', visitorEmail);
                // Keep the legacy key for the existing widget/admin code.
                localStorage.setItem('wc_visitor_name', visitorName);
                
                prechatScreen.style.opacity = '0';
                setTimeout(() => {
                    prechatScreen.style.display = 'none';
                    startPolling();
                }, 300);
            } else {
                showChatStartError(res.error || 'Unable to start chat. Please try again.');
                console.error('Unable to start chat:', res.error || 'Unknown API error');
            }
        }

        function showChatStartError(message) {
            prechatScreen.style.display = 'flex';
            chatStartError.textContent = message;
            chatStartError.style.display = 'block';
            chatBackLink.style.display = 'inline-block';
        }

        async function sendMessage(questionText = null, questionId = null, quickQuestionId = null) {
            const text = questionText === null
                ? messageInput.value.trim()
                : String(questionText).trim();
            if (!text && !uploadFile) return false;

            let res;
            if (uploadFile) {
                res = await apiUpload(uploadFile, text, replyingTo ? replyingTo.id : null);
            } else {
                res = await apiFetch('send_message', {
                    message: text,
                    reply_to_id: replyingTo ? replyingTo.id : null,
                    chat_question_id: questionId,
                    quick_question_id: quickQuestionId,
                });
            }

            if (res.success) {
                if (uploadFile) clearPreview();
                messageInput.value = '';
                messageInput.style.height = 'auto';
                clearReply();
                playSound('send');
                updateSendButton();
                pollMessages();
                return true;
            }

            showChatError(getResponseError(res, 'The file could not be sent.'));

            if (isSessionNotFoundError(res)) {
                resetToWelcomeScreen();
            }

            return false;
        }

        async function loadChatQuestions() {
            if (!sessionId) return;

            const res = await apiFetch('get_questions');
            if (!Array.isArray(res.questions)) return;

            chatQuestions = res.questions.filter(question => question && question.id && question.question);
            renderChatQuestionOptions();
            requestAnimationFrame(() => {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            });
        }

        function renderChatQuestionOptions() {
            if (!chatQuestions.length) {
                if (chatQuestionOptions) {
                    chatQuestionOptions.remove();
                    chatQuestionOptions = null;
                }
                return;
            }

            if (!chatQuestionOptions) {
                chatQuestionOptions = document.createElement('section');
                chatQuestionOptions.className = 'chat-question-options';
                chatQuestionOptions.setAttribute('aria-label', 'Common chat questions');
                messagesContainer.appendChild(chatQuestionOptions);
            }

            chatQuestionOptions.innerHTML = '';
            const intro = document.createElement('div');
            intro.className = 'chat-question-intro';
            intro.textContent = 'How can we help you today?';
            chatQuestionOptions.appendChild(intro);

            chatQuestions.forEach(question => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'chat-question-option';
                const copy = document.createElement('span');
                copy.className = 'chat-question-option-copy';
                const label = document.createElement('span');
                label.className = 'chat-question-option-label';
                label.textContent = question.question;
                copy.appendChild(label);
                const arrow = document.createElement('span');
                arrow.className = 'chat-question-option-arrow';
                arrow.setAttribute('aria-hidden', 'true');
                arrow.textContent = '›';
                button.append(copy, arrow);
                button.addEventListener('click', async () => {
                    if (button.disabled) return;
                    button.disabled = true;
                    const sent = await sendMessage(question.question, question.id);
                    button.disabled = false;
                    if (!sent) button.focus();
                });
                chatQuestionOptions.appendChild(button);
            });
        }

        async function loadQuickQuestions() {
            if (!sessionId) return;

            const res = await apiFetch('get_quick_questions');
            if (!Array.isArray(res.quick_questions)) return;

            quickQuestions = res.quick_questions.filter(question => question && question.id && question.question);
            renderQuickQuestionTags();
        }

        function renderQuickQuestionTags() {
            quickQuestionTags.innerHTML = '';
            quickQuestionTags.hidden = !sessionId || !quickQuestions.length;
            if (quickQuestionTags.hidden) return;

            quickQuestions.forEach(question => {
                const tag = document.createElement('button');
                tag.type = 'button';
                tag.className = 'quick-question-tag';
                const label = document.createElement('span');
                label.textContent = question.question;
                tag.appendChild(label);
                tag.title = `Send: ${question.question}`;
                tag.addEventListener('click', async () => {
                    if (tag.disabled) return;
                    tag.disabled = true;
                    await sendMessage(
                        question.question,
                        question.chat_question_id || null,
                        question.source === 'quick_question' ? question.id : null
                    );
                    tag.disabled = false;
                });
                quickQuestionTags.appendChild(tag);
            });
        }

        function closeVisitorMessageMenus() {
            messagesContainer.querySelectorAll('.message-menu').forEach(menu => {
                menu.hidden = true;
                menu.closest('.msg-row')?.classList.remove('message-menu-open');
                const toggle = menu.parentElement?.querySelector('.reply-message-btn');
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            });
        }

        async function deleteVisitorMessage(message, row) {
            if (!message || message.sender !== 'visitor' || !window.confirm('Delete this message?')) return;

            const res = await apiFetch('delete_message', { message_id: message.id });
            if (!res.success) {
                showChatError(getResponseError(res, 'The message could not be deleted.'));
                return;
            }

            loadedMessages = loadedMessages.filter(item => String(item.id) !== String(message.id));
            row.remove();
            applyGroupingStyles();
            injectTimeLabels();
            if (!conversationSearchPanel.hidden) findConversationMatches(true);
        }

        function getResponseError(res, fallback) {
            if (!res) return fallback;
            if (typeof res.error === 'string' && res.error.trim()) return res.error;
            if (typeof res.message === 'string' && res.message.trim()) return res.message;
            if (res.errors && typeof res.errors === 'object') {
                const firstError = Object.values(res.errors).flat()[0];
                if (firstError) return String(firstError);
            }
            return fallback;
        }

        function showChatError(message) {
            chatError.textContent = message;
            chatError.classList.add('show');
            clearTimeout(chatErrorTimer);
            chatErrorTimer = setTimeout(() => chatError.classList.remove('show'), 5000);
        }

        function isSessionNotFoundError(res) {
            if (!res || typeof res.error !== 'string') return false;
            return res.error.trim().toLowerCase() === 'session not found';
        }

        function resetToWelcomeScreen() {
            sessionId = null;
            lastMsgId = 0;
            loadedMessages = [];
            chatQuestions = [];
            chatQuestionOptions = null;
            quickQuestions = [];
            isPolling = false;
            unreadWhileScrolled = 0;

            localStorage.removeItem('wc_session_id');

            if (pollIntervalId) {
                clearInterval(pollIntervalId);
                pollIntervalId = null;
            }
            if (heartbeatIntervalId) {
                clearInterval(heartbeatIntervalId);
                heartbeatIntervalId = null;
            }

            clearPreview();
            clearReply();
            closeConversationSearch();
            messagesContainer.innerHTML = '';
            quickQuestionTags.innerHTML = '';
            quickQuestionTags.hidden = true;
            messageInput.value = '';
            messageInput.style.height = 'auto';
            updateNewMessagePill();
            updateSendButton();

            showChatStartError('This chat session expired.');
        }

        function clearPreview() {
            uploadFile = null;
            fileInput.value = '';
            imagePreview.removeAttribute('src');
            imagePreview.style.display = 'block';
            filePreviewName.textContent = '';
            filePreviewName.style.display = 'none';
            previewOverlay.style.display = 'none';
            updateSendButton();
        }

        function messagePreviewText(message) {
            if (message && message.message) return String(message.message).replace(/\s+/g, ' ').trim();
            if (message && message.message_type === 'image') return 'Photo';
            if (message && message.message_type === 'file') return `📎 ${message.file_name || 'Attachment'}`;
            return 'Message';
        }

        function replyAuthorLabel(message) {
            if (message && message.sender === 'visitor') return 'You';
            return (message && message.user_name) || (message && message.user_id ? `User #${message.user_id}` : 'Admin');
        }

        function messageReplyMarkup(message) {
            if (!message || !message.reply_to) return '';
            const reply = message.reply_to;
            return `<div class="message-reply"><strong>${formatMessage(replyAuthorLabel(reply))}</strong><span>${formatMessage(messagePreviewText(reply))}</span></div>`;
        }

        function setReplyingTo(message) {
            if (!message || message.sender === 'system') return;
            replyingTo = message;
            replyPreviewTitle.textContent = `Replying to ${replyAuthorLabel(message)}`;
            replyPreviewText.textContent = messagePreviewText(message);
            replyPreview.hidden = false;
            highlightReplyTarget(message.id);
            messageInput.focus();
        }

        function clearReply() {
            replyingTo = null;
            replyPreview.hidden = true;
            replyPreviewTitle.textContent = 'Replying to message';
            replyPreviewText.textContent = '';
            clearReplyHighlight();
        }

        function highlightReplyTarget(messageId) {
            clearReplyHighlight();
            const target = Array.from(messagesContainer.querySelectorAll('.msg-row'))
                .find(row => String(row.dataset.messageId) === String(messageId));
            if (!target) return;

            target.classList.add('reply-target');
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            replyHighlightTimer = setTimeout(() => target.classList.remove('reply-target'), 2400);
        }

        function clearReplyHighlight() {
            if (replyHighlightTimer) {
                clearTimeout(replyHighlightTimer);
                replyHighlightTimer = null;
            }
            messagesContainer.querySelectorAll('.reply-target').forEach(row => row.classList.remove('reply-target'));
        }

        function clearConversationSearchHighlight() {
            if (conversationSearchHighlightTimer) {
                clearTimeout(conversationSearchHighlightTimer);
                conversationSearchHighlightTimer = null;
            }
            messagesContainer.querySelectorAll('.search-target').forEach(row => row.classList.remove('search-target'));
        }

        function highlightConversationSearchMatch() {
            clearConversationSearchHighlight();
            const match = conversationSearchMatches[conversationSearchIndex];
            if (!match) return;

            const target = Array.from(messagesContainer.querySelectorAll('.msg-row'))
                .find(row => String(row.dataset.messageId) === String(match.id));
            if (!target) return;

            target.classList.add('search-target');
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            conversationSearchHighlightTimer = setTimeout(() => target.classList.remove('search-target'), 2400);
        }

        let conversationSearchMatches = [];
        let conversationSearchIndex = -1;

        function updateConversationSearchStatus() {
            const query = conversationSearchInput.value.trim();
            conversationSearchStatus.textContent = !query
                ? ''
                : (conversationSearchMatches.length ? `${conversationSearchIndex + 1} of ${conversationSearchMatches.length}` : 'No matches');
            conversationSearchPrevious.disabled = conversationSearchMatches.length < 2;
            conversationSearchNext.disabled = conversationSearchMatches.length < 2;
        }

        function findConversationMatches(preserveCurrent = false) {
            const query = conversationSearchInput.value.trim().toLowerCase();
            const currentId = preserveCurrent && conversationSearchMatches[conversationSearchIndex]
                ? String(conversationSearchMatches[conversationSearchIndex].id)
                : null;
            conversationSearchMatches = query
                ? loadedMessages.filter(message => [message.message, message.file_name]
                    .some(value => String(value || '').toLowerCase().includes(query)))
                : [];
            conversationSearchIndex = conversationSearchMatches.length
                ? Math.max(0, currentId ? conversationSearchMatches.findIndex(message => String(message.id) === currentId) : 0)
                : -1;
            updateConversationSearchStatus();
            highlightConversationSearchMatch();
        }

        function openConversationSearch() {
            if (!sessionId) return;
            conversationSearchPanel.hidden = false;
            conversationSearchToggle.setAttribute('aria-expanded', 'true');
            conversationSearchInput.focus();
            conversationSearchInput.select();
            findConversationMatches();
        }

        function closeConversationSearch() {
            conversationSearchPanel.hidden = true;
            conversationSearchToggle.setAttribute('aria-expanded', 'false');
            conversationSearchInput.value = '';
            conversationSearchMatches = [];
            conversationSearchIndex = -1;
            updateConversationSearchStatus();
            clearConversationSearchHighlight();
        }

        function moveConversationSearchMatch(direction) {
            if (!conversationSearchMatches.length) return;
            const total = conversationSearchMatches.length;
            conversationSearchIndex = (conversationSearchIndex + direction + total) % total;
            updateConversationSearchStatus();
            highlightConversationSearchMatch();
        }

        // ── Polling & UI ──
        let audioCtx = null;
        function getAudioCtx() {
            if (!audioCtx) {
                try { audioCtx = new (window.AudioContext || window.webkitAudioContext)(); } catch (e) { }
            }
            return audioCtx;
        }

        function playSound(type) {
            const ctx = getAudioCtx();
            if (!ctx) return;
            if (type === 'send') {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.setValueAtTime(520, ctx.currentTime);
                osc.frequency.exponentialRampToValueAtTime(700, ctx.currentTime + 0.08);
                gain.gain.setValueAtTime(0.18, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.18);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.18);
            } else {
                [[440, 0], [660, 0.12]].forEach(([freq, delay]) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + delay);
                    gain.gain.setValueAtTime(0, ctx.currentTime + delay);
                    gain.gain.linearRampToValueAtTime(0.2, ctx.currentTime + delay + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + delay + 0.28);
                    osc.start(ctx.currentTime + delay);
                    osc.stop(ctx.currentTime + delay + 0.3);
                });
            }
        }

        function startPolling() {
            if (pollIntervalId) clearInterval(pollIntervalId);
            if (heartbeatIntervalId) clearInterval(heartbeatIntervalId);

            pollMessages(true).then(() => loadQuickQuestions()); // First poll, then show saved badge options
            pollIntervalId = setInterval(pollMessages, 3000);
            heartbeatIntervalId = setInterval(sendHeartbeat, 5000);
            
            // Unlock audio on first click
            document.body.addEventListener('click', () => getAudioCtx(), { once: true });
        }

        async function sendHeartbeat() {
            if (!sessionId) return;
            presenceMarkedOffline = false;
            const res = await apiFetch('heartbeat', {
                is_viewing: document.visibilityState === 'visible' ? 1 : 0,
            });
            if (isSessionNotFoundError(res)) {
                resetToWelcomeScreen();
            }
        }

        function markVisitorOffline() {
            if (!sessionId || presenceMarkedOffline) return;
            presenceMarkedOffline = true;

            const body = JSON.stringify({
                action: 'heartbeat',
                session_id: sessionId,
                is_leaving: 1,
                is_viewing: 0,
                is_typing: 0,
            });
            const blob = new Blob([body], { type: 'application/json' });

            if (navigator.sendBeacon && navigator.sendBeacon(API, blob)) return;

            fetch(API, {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Session-ID': sessionId,
                    'X-Chat-Fingerprint': localStorage.getItem('wc_fp') || '',
                },
                body,
            }).catch(() => {});
        }

        function updateLoadOlderButton() {
            if (!hasOlderMessages) {
                if (loadOlderButton) {
                    loadOlderButton.remove();
                    loadOlderButton = null;
                }
                return;
            }

            if (!loadOlderButton) {
                loadOlderButton = document.createElement('button');
                loadOlderButton.type = 'button';
                loadOlderButton.className = 'load-older-messages';
                loadOlderButton.addEventListener('click', loadOlderMessages);
            }

            loadOlderButton.disabled = loadingOlderMessages;
            loadOlderButton.textContent = loadingOlderMessages ? 'Loading older messages…' : 'Load older messages';
            if (loadOlderButton.parentElement !== messagesContainer) {
                messagesContainer.prepend(loadOlderButton);
            }
        }

        async function loadOlderMessages() {
            if (loadingOlderMessages || !hasOlderMessages || !loadedMessages.length) return;

            const oldestMessage = loadedMessages[0];
            if (!oldestMessage?.id) return;

            loadingOlderMessages = true;
            updateLoadOlderButton();
            const previousScrollTop = messagesContainer.scrollTop;
            const previousScrollHeight = messagesContainer.scrollHeight;

            try {
                const res = await apiFetch('get_messages', {
                    before_id: Number(oldestMessage.id),
                    limit: 100,
                });
                if (res.error) throw new Error(res.error);
                const olderMessages = Array.isArray(res.messages) ? res.messages : [];
                const knownIds = new Set(loadedMessages.map(message => String(message.id)));
                const uniqueOlderMessages = olderMessages.filter(message => !knownIds.has(String(message.id)));

                if (uniqueOlderMessages.length) {
                    loadedMessages = uniqueOlderMessages.concat(loadedMessages);
                    hasOlderMessages = Boolean(res.has_more);
                    messagesContainer.innerHTML = '';
                    renderMessages(loadedMessages, false, {
                        preserveScroll: true,
                        previousScrollTop,
                        previousScrollHeight,
                    });
                } else {
                    hasOlderMessages = false;
                }
            } catch (error) {
                showChatError(error.message || 'Older messages could not be loaded.');
            } finally {
                loadingOlderMessages = false;
                updateLoadOlderButton();
            }
        }

        async function pollMessages(isFirst = false) {
            if (!sessionId || isPolling || document.visibilityState !== 'visible') return;
            isPolling = true;

            const res = await apiFetch('get_messages', { since: lastMsgId, limit: 100 });
            isPolling = false;

            if (isSessionNotFoundError(res)) {
                resetToWelcomeScreen();
                return;
            }

            if (res.messages && res.messages.length > 0) {
                const newMessages = res.messages.filter(m => parseInt(m.id) > lastMsgId);

                if (isFirst) {
                    loadedMessages = res.messages.slice();
                    hasOlderMessages = Boolean(res.has_more);
                } else if (newMessages.length > 0) {
                    loadedMessages = loadedMessages.concat(newMessages);
                }

                if (isFirst) updateLoadOlderButton();
                
                if (newMessages.length > 0) {
                    const wasNearBottom = isNearBottom();
                    const hasAgentMsg = newMessages.some(m => m.sender === 'agent');
                    const shouldFollowMobileReply = isMobileChat() && hasAgentMsg;
                    // Batch all new messages then render as a group
                    renderMessages(newMessages, isFirst);
                    lastMsgId = Math.max(...newMessages.map(m => parseInt(m.id)));
                    
                    if (!isFirst) {
                        if (hasAgentMsg) playSound('receive');

                        if (!wasNearBottom && hasAgentMsg && !shouldFollowMobileReply) {
                            unreadWhileScrolled += newMessages.filter(m => m.sender === 'agent').length;
                            updateNewMessagePill();
                        } else if (wasNearBottom || shouldFollowMobileReply) {
                            unreadWhileScrolled = 0;
                            updateNewMessagePill();
                        }
                    }
                }
            }

            if (!conversationSearchPanel.hidden) findConversationMatches(true);

            updateMessageStatuses(res.status_updates);
            
            if (res.agent) {
                updateAgentStatus(res.agent);
            }
        }

        function updateAgentStatus(agent) {
            const statusEl = document.querySelector('.agent-status');
            const dotEl = document.querySelector('.status-dot');
            
            if (agent.online) {
                dotEl.style.background = '#4cd964';
                statusEl.innerHTML = '<span class="status-dot"></span> Online';
            } else {
                dotEl.style.background = '#8e8e93';
                statusEl.innerHTML = '<span class="status-dot" style="background: #8e8e93"></span> Offline';
            }
        }

        function isEmojiOnly(text) {
            if (!text) return false;
            const emojiRegex = /^(\u00a9|\u00ae|[\u2000-\u3300]|\ud83c[\ud000-\udfff]|\ud83d[\ud000-\udfff]|\ud83e[\ud000-\udfff])+$/;
            const stripped = text.replace(/\s/g, '');
            return emojiRegex.test(stripped) && stripped.length <= 6;
        }

        function parseChatDate(value) {
            const raw = String(value ?? '').trim();
            if (!raw) return null;
            const normalized = raw.includes('T') ? raw : raw.replace(' ', 'T');
            const hasTimezone = /(?:Z|[+-]\d{2}:?\d{2})$/i.test(normalized);
            const date = new Date(hasTimezone ? normalized : `${normalized}Z`);
            return Number.isNaN(date.getTime()) ? null : date;
        }

        function formatTime(dateStr) {
            const d = parseChatDate(dateStr);
            if (!d) return '';
            return d.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
        }

        function profileInitials(name) {
            const words = String(name || '').trim().split(/\s+/).filter(Boolean);
            if (!words.length) return 'U';
            if (words.length === 1) return words[0].slice(0, 2).toUpperCase();
            return (words[0].charAt(0) + words[words.length - 1].charAt(0)).toUpperCase();
        }

        function messageAvatarMarkup(message) {
            const isVisitor = message.sender === 'visitor';
            const name = isVisitor
                ? (profile.full_name || visitorName || visitorEmail || 'You')
                : 'AB';
            const initials = profileInitials(name);
            const label = isVisitor ? 'Your profile: ' + name : 'AB Gaming Support';

            return '<span class="message-avatar ' + (isVisitor ? 'visitor' : 'agent') + '" title="' + escapeAttribute(label) + '" aria-label="' + escapeAttribute(label) + '">' + escapeAttribute(initials) + '</span>';
        }

        function formatDaySep(dateStr) {
            const d = parseChatDate(dateStr);
            if (!d) return '';
            const today = new Date();
            const yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);
            if (d.toDateString() === today.toDateString()) return 'Today';
            if (d.toDateString() === yesterday.toDateString()) return 'Yesterday';
            return d.toLocaleDateString([], { weekday: 'long', month: 'short', day: 'numeric' });
        }

        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.add('active');
        }

        function messageStatusMarkup(msg) {
            if (msg.sender !== 'visitor') return '';

            const status = ['sent', 'delivered', 'seen'].includes(msg.status)
                ? msg.status
                : 'sent';
            const ticks = status === 'sent' ? '✓' : '✓✓';
            const label = status === 'seen'
                ? 'Seen'
                : (status === 'delivered' ? 'Delivered' : 'Sent');

            return `<span class="message-ticks ${status}" title="${label}" aria-label="${label}">${ticks}</span>`;
        }

        function updateMessageStatuses(statusUpdates) {
            if (!Array.isArray(statusUpdates)) return;

            statusUpdates.forEach(update => {
                const row = Array.from(messagesContainer.querySelectorAll('.msg-row'))
                    .find(element => String(element.dataset.messageId) === String(update.id));
                const ticks = row && row.querySelector('.message-ticks');
                if (!ticks) return;

                const status = ['sent', 'delivered', 'seen'].includes(update.status)
                    ? update.status
                    : 'sent';
                const label = status === 'seen'
                    ? 'Seen'
                    : (status === 'delivered' ? 'Delivered' : 'Sent');
                ticks.className = `message-ticks ${status}`;
                ticks.textContent = status === 'sent' ? '✓' : '✓✓';
                ticks.title = label;
                ticks.setAttribute('aria-label', label);
            });
        }

        function renderMessages(history, isFirst = false, options = {}) {
            const preserveScroll = Boolean(options.preserveScroll);
            const previousScrollTop = options.previousScrollTop ?? messagesContainer.scrollTop;
            const previousScrollHeight = options.previousScrollHeight ?? messagesContainer.scrollHeight;
            // Near-bottom check BEFORE adding new nodes
            const nearBottom = isNearBottom();
            
            let lastSender = null;
            let lastDate = null;

            // Find previous last row's sender to continue grouping
            const existingRows = messagesContainer.querySelectorAll('.msg-row');
            if (existingRows.length > 0) {
                const last = existingRows[existingRows.length - 1];
                lastSender = last.classList.contains('visitor') ? 'visitor' : (last.classList.contains('agent') ? 'agent' : 'system');
            }
            // Find last date separator
            const existingSeps = messagesContainer.querySelectorAll('.day-sep');
            if (existingSeps.length > 0) {
                lastDate = existingSeps[existingSeps.length - 1].dataset.date || null;
            }

            history.forEach((msg, idx) => {
                const parsedMessageDate = parseChatDate(msg.created_at);
                const msgDate = parsedMessageDate ? parsedMessageDate.toDateString() : '';
                if (lastDate !== msgDate) {
                    const sep = document.createElement('div');
                    sep.className = 'day-sep';
                    sep.dataset.date = msgDate;
                    sep.textContent = formatDaySep(msg.created_at);
                    messagesContainer.appendChild(sep);
                    lastDate = msgDate;
                }

                const senderChanged = lastSender !== null && lastSender !== msg.sender;
                const row = document.createElement('div');
                row.className = `msg-row ${msg.sender}`;
                row.dataset.sender = msg.sender;
                row.dataset.time = msg.created_at;
                row.dataset.messageId = msg.id;
                if (senderChanged) row.setAttribute('data-sender-change', 'true');

                if (msg.sender === 'system') {
                    row.innerHTML = `<div class="system-msg">${msg.message}</div>`;
                } else {
                    let content = '';
                    let extraClass = '';
                    if (msg.message_type === 'image') {
                        const imageUrl = msg.file_url || msg.file_path || '';
                        const escapedSrc = imageUrl.replace(/'/g, "\\'");
                        content = `<img src="${imageUrl}" alt="Image" onclick="openLightbox('${escapedSrc}')">`;
                        if (msg.message) content += `<div class="file-caption">${formatMessage(msg.message)}</div>`;
                    } else if (msg.message_type === 'file' && (msg.file_url || msg.file_path)) {
                        const fileUrl = msg.file_url || msg.file_path || '';
                        const fileName = formatMessage(msg.file_name || 'Download file');
                        content = `<a class="chat-file-link" href="${escapeAttribute(fileUrl)}" target="_blank" rel="noopener" download>📎 ${fileName}</a>`;
                        if (msg.message) content += `<div class="file-caption">${formatMessage(msg.message)}</div>`;
                    } else {
                        if (isEmojiOnly(msg.message)) extraClass = ' emoji-only';
                        content = formatMessage(msg.message);
                    }
                    const deleteAction = msg.sender === 'visitor'
                        ? '<button class="delete-message" type="button"><span aria-hidden="true">⌫</span><span>Delete</span></button>'
                        : '';
                    row.innerHTML = `<div class="message-stack"><div class="bubble${extraClass}">${messageReplyMarkup(msg)}${content}${messageStatusMarkup(msg)}</div></div><div class="message-actions"><button class="reply-message-btn" type="button" title="Message actions" aria-label="Message actions" aria-expanded="false"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8"></circle><circle cx="12" cy="12" r="1.8"></circle><circle cx="19" cy="12" r="1.8"></circle></svg></button><div class="message-menu" hidden><button class="message-reply-action" type="button"><span aria-hidden="true">↩</span><span>Reply</span></button>${deleteAction}</div></div>`;

                    const messageStack = row.querySelector('.message-stack');
                    const messageActions = row.querySelector('.message-actions');
                    const messageLine = document.createElement('div');
                    messageLine.className = 'message-line';
                    messageLine.insertAdjacentHTML('afterbegin', messageAvatarMarkup(msg));
                    messageLine.appendChild(messageStack);
                    messageLine.appendChild(messageActions);
                    row.appendChild(messageLine);

                    const messageToggle = row.querySelector('.reply-message-btn');
                    const messageMenu = row.querySelector('.message-menu');
                    messageToggle.addEventListener('click', (event) => {
                        event.stopPropagation();
                        const open = messageMenu.hidden;
                        closeVisitorMessageMenus();
                        messageMenu.hidden = !open;
                        row.classList.toggle('message-menu-open', open);
                        messageToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    });
                    row.querySelector('.message-reply-action').addEventListener('click', (event) => {
                        event.stopPropagation();
                        closeVisitorMessageMenus();
                        setReplyingTo(msg);
                    });
                    const deleteButton = row.querySelector('.delete-message');
                    if (deleteButton) {
                        deleteButton.addEventListener('click', (event) => {
                            event.stopPropagation();
                            closeVisitorMessageMenus();
                            deleteVisitorMessage(msg, row);
                        });
                    }

                    // Tap bubble to show/hide time
                    row.addEventListener('click', () => {
                        row.classList.toggle('show-time');
                    });
                }

                messagesContainer.appendChild(row);
                lastSender = msg.sender;
            });

            applyGroupingStyles();
            injectTimeLabels();

            // On mobile, keep incoming replies visible even when the keyboard
            // changed the container height and made it look away from bottom.
            const hasAgentMessage = history.some(msg => msg.sender === 'agent');
            const shouldScrollToLatest = !preserveScroll && (isFirst || nearBottom || (isMobileChat() && hasAgentMessage));
            if (preserveScroll) {
                requestAnimationFrame(() => {
                    messagesContainer.scrollTop = Math.max(0, previousScrollTop + messagesContainer.scrollHeight - previousScrollHeight);
                });
            } else if (shouldScrollToLatest) {
                scrollToLatestMessage();

                // An image reply can increase the scroll height after the
                // message has rendered. Follow it once its dimensions settle.
                messagesContainer.querySelectorAll('.msg-row.agent img').forEach(image => {
                    if (!image.complete) {
                        image.addEventListener('load', scrollToLatestMessage, { once: true });
                    }
                });
            }
        }

        function scrollToLatestMessage() {
            requestAnimationFrame(() => {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            });
        }

        function isMobileChat() {
            return window.matchMedia('(max-width: 767px)').matches;
        }

        function isNearBottom() {
            return messagesContainer.scrollTop + messagesContainer.clientHeight >= messagesContainer.scrollHeight - 120;
        }

        function updateNewMessagePill() {
            if (unreadWhileScrolled > 0) {
                const label = unreadWhileScrolled === 1 ? '1 new message' : `${unreadWhileScrolled} new messages`;
                newMsgPill.textContent = label;
                newMsgPill.classList.add('show');
            } else {
                newMsgPill.textContent = '';
                newMsgPill.classList.remove('show');
            }
        }

        function formatMessage(text) {
            if (!text) return '';
            return String(text)
                .replace(/[&<>'"]/g, character => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'
                }[character]))
                .replace(/\n/g, '<br>');
        }

        function escapeAttribute(value) {
            return String(value || '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[character]));
        }

        function applyGroupingStyles() {
            const rows = Array.from(document.querySelectorAll('.msg-row')).filter(r => !r.querySelector('.system-msg'));
            rows.forEach((row, i) => {
                const prev = rows[i - 1];
                const next = rows[i + 1];
                
                const sender = row.dataset.sender || (row.classList.contains('visitor') ? 'visitor' : 'agent');
                const prevSender = prev ? (prev.dataset.sender || (prev.classList.contains('visitor') ? 'visitor' : 'agent')) : null;
                const nextSender = next ? (next.dataset.sender || (next.classList.contains('visitor') ? 'visitor' : 'agent')) : null;

                row.classList.remove('first-in-group', 'middle-in-group', 'last-in-group', 'single-in-group');

                if (prevSender !== sender && nextSender !== sender) {
                    row.classList.add('single-in-group');
                } else if (prevSender !== sender && nextSender === sender) {
                    row.classList.add('first-in-group');
                } else if (prevSender === sender && nextSender === sender) {
                    row.classList.add('middle-in-group');
                } else if (prevSender === sender && nextSender !== sender) {
                    row.classList.add('last-in-group');
                }
            });
        }

        function injectTimeLabels() {
            // Remove old time labels first
            document.querySelectorAll('.msg-time').forEach(el => el.remove());

            const rows = Array.from(document.querySelectorAll('.msg-row')).filter(r => !r.querySelector('.system-msg'));
            rows.forEach((row, i) => {
                const next = rows[i + 1];
                const sender = row.dataset.sender;
                const nextSender = next ? next.dataset.sender : null;
                // Insert a time label after the last message in a group
                if (sender !== nextSender || !next) {
                    const timeEl = document.createElement('div');
                    timeEl.className = 'msg-time';
                    timeEl.textContent = formatTime(row.dataset.time);
                    row.after(timeEl);
                    // Show time when bubble is tapped
                    row.addEventListener('click', () => {
                        timeEl.classList.toggle('visible');
                    }, { once: false });
                }
            });
        }

        function updateSendButton() {
            const hasContent = messageInput.value.trim().length > 0 || uploadFile !== null;
            sendBtn.classList.toggle('disabled', !hasContent);
        }

        // ── Event Listeners ──
        if (voiceCallButton && voiceCallButton.getAttribute('aria-disabled') === 'true') {
            voiceCallButton.addEventListener('click', () => {
                showChatError('Voice calling is not configured yet.');
            });
        }

        conversationSearchToggle.addEventListener('click', openConversationSearch);
        conversationSearchInput.addEventListener('input', () => findConversationMatches());
        conversationSearchInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                moveConversationSearchMatch(event.shiftKey ? -1 : 1);
            }
            if (event.key === 'Escape') closeConversationSearch();
        });
        conversationSearchPrevious.addEventListener('click', () => moveConversationSearchMatch(-1));
        conversationSearchNext.addEventListener('click', () => moveConversationSearchMatch(1));
        conversationSearchClose.addEventListener('click', closeConversationSearch);

        document.addEventListener('visibilitychange', () => {
            presenceMarkedOffline = false;
            sendHeartbeat();
            if (document.visibilityState === 'visible') pollMessages();
        });
        window.addEventListener('pagehide', markVisitorOffline);
        window.addEventListener('beforeunload', markVisitorOffline);

        userDetailsToggle.addEventListener('click', () => {
            setUserDetailsOpen(!userDetailsLayer.classList.contains('is-open'));
        });
        profileHeaderEdit?.addEventListener('click', openProfileEditor);
        profileDrawerEdit?.addEventListener('click', () => {
            if (profileEditForm.hidden) {
                setProfileEditing(true);
                profileNameInput.focus();
            } else {
                setProfileEditing(false);
            }
        });
        profileEditCancel?.addEventListener('click', () => setProfileEditing(false));
        profileEditForm?.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!profileEmailInput.value.trim()) {
                profileEditError.textContent = 'Email is required.';
                profileEditError.classList.add('show');
                profileEmailInput.focus();
                return;
            }

            profileEditSave.disabled = true;
            profileEditError.textContent = '';
            profileEditError.classList.remove('show');

            const res = await apiFetch('update_profile', {
                full_name: profileNameInput.value.trim(),
                email: profileEmailInput.value.trim(),
                number: profileNumberInput.value.trim(),
                game_id: profileGameIdInput.value.trim(),
                facebook_name: profileFacebookInput.value.trim(),
            });

            profileEditSave.disabled = false;

            if (!res.success) {
                profileEditError.textContent = getResponseError(res, 'Your details could not be updated.');
                profileEditError.classList.add('show');
                return;
            }

            applyProfile(res.user);
            visitorEmail = profile.email || visitorEmail;
            visitorName = profile.full_name || visitorName || visitorEmail;
            if (visitorEmail) localStorage.setItem('wc_visitor_email', visitorEmail);
            localStorage.setItem('wc_visitor_name', visitorName || '');
            setProfileEditing(false);
            showChatError('Your details were updated.');
        });
        userDetailsClose.addEventListener('click', () => setUserDetailsOpen(false));
        userDetailsBackdrop.addEventListener('click', () => setUserDetailsOpen(false));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && userDetailsLayer.classList.contains('is-open')) {
                setUserDetailsOpen(false);
            }
        });
        document.addEventListener('click', closeVisitorMessageMenus);

        document.getElementById('chat-logout-form').addEventListener('submit', () => {
            markVisitorOffline();
            ['wc_session_id', 'wc_chat_code', 'wc_visitor_email', 'wc_visitor_name', 'wc_fp'].forEach(key => {
                localStorage.removeItem(key);
            });
        });

        messageInput.addEventListener('input', () => {
            messageInput.style.height = 'auto';
            messageInput.style.height = messageInput.scrollHeight + 'px';
            updateSendButton();
        });

        sendBtn.addEventListener('click', () => {
            if (!sendBtn.classList.contains('disabled')) sendMessage();
        });

        messageInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (!sendBtn.classList.contains('disabled')) sendMessage();
            }
        });

        attachBtn.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 10 * 1024 * 1024) {
                    clearPreview();
                    alert('Files must be 10 MB or smaller.');
                    return;
                }
                uploadFile = file;
                const previewableImage = ['image/jpeg', 'image/png', 'image/gif', 'image/webp']
                    .includes((file.type || '').toLowerCase());
                if (previewableImage) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block';
                        filePreviewName.textContent = '';
                        filePreviewName.style.display = 'none';
                        previewOverlay.style.display = 'flex';
                        updateSendButton();
                    };
                    reader.readAsDataURL(file);
                } else {
                    imagePreview.removeAttribute('src');
                    imagePreview.style.display = 'none';
                    filePreviewName.textContent = file.name;
                    filePreviewName.style.display = 'block';
                    previewOverlay.style.display = 'flex';
                    updateSendButton();
            }
            }
        });

        removePreview.addEventListener('click', clearPreview);
        replyPreviewClose.addEventListener('click', clearReply);

        newMsgPill.addEventListener('click', () => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            unreadWhileScrolled = 0;
            updateNewMessagePill();
        });

        messagesContainer.addEventListener('scroll', () => {
            if (isNearBottom() && unreadWhileScrolled > 0) {
                unreadWhileScrolled = 0;
                updateNewMessagePill();
            }
        });

        // Lightbox close
        const lightbox = document.getElementById('lightbox');
        document.getElementById('lightbox-close').addEventListener('click', () => lightbox.classList.remove('active'));
        lightbox.addEventListener('click', (e) => { if (e.target === lightbox) lightbox.classList.remove('active'); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') lightbox.classList.remove('active'); });

        // ── Dark mode detection + status bar theme-color sync ──
        const mq = window.matchMedia('(prefers-color-scheme: dark)');
        function applyTheme(dark) {
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
            // Swap theme-color so iOS status bar matches the app background
            const lightMeta = document.getElementById('theme-color-light');
            const darkMeta  = document.getElementById('theme-color-dark');
            if (lightMeta) lightMeta.setAttribute('media', dark ? 'not all' : '(prefers-color-scheme: light)');
            if (darkMeta)  darkMeta.setAttribute('media',  dark ? '(prefers-color-scheme: dark)' : 'not all');
        }
        applyTheme(mq.matches);
        mq.addEventListener('change', e => applyTheme(e.matches));

        init();
    </script>
</body>
</html>
