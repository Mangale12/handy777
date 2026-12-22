<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/handy_fav.png') }}">
    <title>Chats · {{ config('app.name', 'Handy Games') }}</title>
    <style>
        :root {
            --blue: #1877f2;
            --blue-dark: #0866ff;
            --blue-soft: #e7f3ff;
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e5e7eb;
            --panel: #fff;
            --soft: #f0f2f5;
            --bubble: #eef0f4;
            --green: #22c55e;
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            overflow: hidden;
            color: var(--ink);
            background: var(--panel);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        button, input, textarea { font: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        button { cursor: pointer; }
        a { color: inherit; text-decoration: none; }

        .messenger {
            display: grid;
            width: 100%;
            height: 100vh;
            grid-template-rows: 85px minmax(0, 1fr);
            background: var(--panel);
        }

        .topbar {
            display: grid;
            min-width: 0;
            grid-template-columns: 430px minmax(0, 1fr) auto;
            align-items: center;
            border-bottom: 1px solid var(--line);
            background: rgba(255, 255, 255, .98);
        }

        .brand-area {
            display: flex;
            align-items: center;
            height: 100%;
            padding: 0 36px;
        }

        .brand {
            display: grid;
            width: 52px;
            height: 52px;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            background: var(--blue);
            box-shadow: inset 0 -4px 0 rgba(0, 0, 0, .08);
            font-size: 37px;
            font-weight: 800;
            letter-spacing: -7px;
            line-height: 1;
            padding-right: 6px;
        }

        .main-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(18px, 4vw, 70px);
            height: 100%;
        }

        .nav-link {
            position: relative;
            display: grid;
            width: 52px;
            height: 100%;
            place-items: center;
            color: #596275;
            transition: color .15s ease;
        }

        .nav-link:hover, .nav-link.active { color: var(--blue); }
        .nav-link.active::after {
            position: absolute;
            right: 0;
            bottom: -1px;
            left: 0;
            height: 3px;
            border-radius: 3px 3px 0 0;
            background: var(--blue);
            content: "";
        }

        .top-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 17px;
            height: 100%;
            padding: 0 24px 0 10px;
        }

        .top-action {
            display: grid;
            width: 52px;
            height: 52px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            color: #273247;
            background: #f2f4f8;
        }

        .top-action.active {
            color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 1px #dbeafe, 0 0 0 7px #f8fbff;
        }

        .top-action svg { width: 24px; height: 24px; }

        .workspace {
            display: grid;
            min-width: 0;
            min-height: 0;
            grid-template-columns: 430px minmax(0, 1fr) 350px;
        }

        .workspace:not(.details-open) { grid-template-columns: 430px minmax(0, 1fr); }

        .sidebar, .chat-column, .details {
            min-width: 0;
            min-height: 0;
            background: var(--panel);
        }

        .sidebar { display: flex; flex-direction: column; border-right: 1px solid var(--line); }
        .sidebar-header { padding: 21px 24px 13px; }
        .sidebar-heading { display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .sidebar-heading h1 { margin: 0; color: #101828; font-size: 33px; line-height: 1; letter-spacing: -.045em; }
        .heading-actions { display: flex; gap: 11px; }
        .heading-menu { position: relative; }
        .chat-more-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            z-index: 20;
            min-width: 190px;
            padding: 6px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 14px 30px rgba(15, 23, 42, .16);
        }
        .chat-more-menu[hidden] { display: none; }
        .chat-more-menu a {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 11px;
            border-radius: 8px;
            color: var(--ink);
            font-size: 13px;
            font-weight: 650;
        }
        .chat-more-menu a:hover { color: var(--blue); background: var(--blue-soft); }
        .chat-tabs { display: flex; margin: 18px -24px 0; padding: 0 24px; border-bottom: 1px solid var(--line); }
        .chat-tab { position: relative; flex: 1; padding: 0 5px 12px; border: 0; color: #657086; background: transparent; font-size: 13px; font-weight: 650; }
        .chat-tab:hover, .chat-tab.active { color: var(--blue); }
        .chat-tab.active::after { position: absolute; right: 0; bottom: -1px; left: 0; height: 2px; border-radius: 2px 2px 0 0; background: var(--blue); content: ""; }
        .round-button {
            display: grid;
            width: 50px;
            height: 50px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            color: #101828;
            background: #f2f4f8;
        }
        .round-button:hover { background: #e8edf5; }
        .round-button svg { width: 25px; height: 25px; }

        .search-row { display: flex; align-items: center; gap: 7px; margin-top: 15px; }
        .search-box { position: relative; min-width: 0; flex: 1; }
        .search-box svg { position: absolute; top: 15px; left: 16px; color: #657086; }
        .search-box input {
            width: 100%;
            height: 51px;
            padding: 0 18px 0 47px;
            border: 0;
            border-radius: 28px;
            outline: 0;
            color: var(--ink);
            background: #f0f2f5;
            font-size: 16px;
        }
        .search-box input::placeholder { color: #647086; }
        .search-box input:focus { box-shadow: 0 0 0 2px #bfdbfe; }
        .search-submit { display: inline-flex; height: 42px; align-items: center; justify-content: center; gap: 6px; padding: 0 13px; border: 1px solid #cbd5e1; border-radius: 9px; color: #334155; background: #fff; font-size: 12px; font-weight: 700; }
        .search-submit svg { width: 17px; height: 17px; flex: 0 0 auto; }
        .search-submit:hover { border-color: #93c5fd; color: var(--blue); background: var(--blue-soft); }

        .conversation-list {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 0 7px 16px;
        }
        .conversation-list::-webkit-scrollbar, .messages::-webkit-scrollbar { width: 7px; }
        .conversation-list::-webkit-scrollbar-thumb, .messages::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }

        .conversation {
            position: relative;
            display: flex;
            width: 100%;
            align-items: flex-start;
            gap: 15px;
            padding: 13px 16px;
            border: 0;
            border-radius: 11px;
            color: inherit;
            text-align: left;
            background: transparent;
        }
        .conversation:hover { background: #f5f7fa; }
        .conversation.active { background: #e6f0ff; }
        .conversation.active::before {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 4px;
            border-radius: 4px;
            background: var(--blue);
            content: "";
        }
        .avatar-wrap { position: relative; flex: 0 0 auto; }
        .avatar {
            display: grid;
            width: 59px;
            height: 59px;
            place-items: center;
            overflow: hidden;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(135deg, #1877f2, #6a5df5);
            font-size: 19px;
            font-weight: 750;
            letter-spacing: -.03em;
        }
        .avatar.tone-1 { background: linear-gradient(135deg, #8b5cf6, #c084fc); }
        .avatar.tone-2 { background: linear-gradient(135deg, #0ea5e9, #2563eb); }
        .avatar.tone-3 { background: linear-gradient(135deg, #f59e0b, #ef4444); }
        .avatar.tone-4 { background: linear-gradient(135deg, #10b981, #059669); }
        .avatar.tone-5 { background: linear-gradient(135deg, #64748b, #334155); }
        .online-dot {
            position: absolute;
            right: 0;
            bottom: 1px;
            width: 16px;
            height: 16px;
            border: 3px solid #fff;
            border-radius: 50%;
            background: var(--green);
        }
        .person-copy { min-width: 0; flex: 1; }
        .person-top { display: flex; min-width: 0; align-items: center; gap: 8px; }
        .person-name, .preview { overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
        .person-name { color: #101828; font-size: 17px; font-weight: 700; }
        .time { margin-left: auto; flex: 0 0 auto; color: #5f6b80; font-size: 13px; }
        .preview { margin-top: 5px; color: #526078; font-size: 15px; }
        .status-badge { flex: 0 0 auto; padding: 2px 6px; border-radius: 5px; color: #087443; background: #dcfce7; font-size: 10px; font-weight: 800; text-transform: lowercase; }
        .status-badge.closed { color: #64748b; background: #e2e8f0; }
        .session-presence { display: flex; align-items: center; gap: 5px; margin-top: 5px; color: #64748b; font-size: 12px; }
        .presence-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--green); }
        .presence-dot.offline { background: #94a3b8; }
        .conversation.unread .person-name, .conversation.unread .preview { font-weight: 800; }
        .unread-count { min-width: 22px; padding: 3px 6px; border-radius: 12px; color: #fff; background: var(--blue); text-align: center; font-size: 11px; font-weight: 800; }
        .empty-list { padding: 42px 18px; color: var(--muted); text-align: center; font-size: 14px; }

        .chat-column { display: flex; flex-direction: column; border-right: 1px solid var(--line); }
        .chat-empty { display: grid; flex: 1; place-items: center; padding: 30px; color: var(--muted); text-align: center; }
        .chat-empty-card { max-width: 310px; }
        .empty-icon { display: grid; width: 76px; height: 76px; margin: 0 auto 18px; place-items: center; border-radius: 50%; color: var(--blue); background: var(--blue-soft); }
        .chat-empty h2 { margin: 0 0 8px; color: var(--ink); font-size: 22px; }
        .chat-empty p { margin: 0; font-size: 14px; }
        .chat-panel { display: flex; min-height: 0; height: 100%; flex-direction: column; }
        .chat-head { display: flex; min-height: 84px; align-items: center; gap: 13px; padding: 14px 23px; border-bottom: 1px solid var(--line); }
        .mobile-back-button { display: none; }
        .chat-head .avatar { width: 50px; height: 50px; font-size: 16px; }
        .chat-title { min-width: 0; }
        .chat-name { overflow: hidden; margin: 0; color: #101828; font-size: 22px; line-height: 1.1; text-overflow: ellipsis; white-space: nowrap; }
        .chat-meta { display: flex; align-items: center; gap: 8px; margin-top: 6px; overflow: hidden; color: #617087; font-size: 13px; text-overflow: ellipsis; white-space: nowrap; }
        .status-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--green); }
        .status-dot.offline { background: #94a3b8; }
        .chat-actions { display: flex; min-width: 0; align-items: center; margin-left: auto; gap: 8px; }
        .mobile-chat-actions { position: relative; display: none; }
        .mobile-chat-actions-menu { position: absolute; top: calc(100% + 7px); right: 0; z-index: 50; min-width: 190px; padding: 6px; border: 1px solid var(--line); border-radius: 11px; background: #fff; box-shadow: 0 12px 28px rgba(15, 23, 42, .18); }
        .mobile-chat-actions-menu[hidden] { display: none; }
        .mobile-chat-action-item { display: flex; width: 100%; align-items: center; gap: 9px; padding: 9px 10px; border: 0; border-radius: 7px; color: #334155; background: transparent; font-size: 12px; font-weight: 700; text-align: left; }
        .mobile-chat-action-item:hover { color: var(--blue); background: var(--blue-soft); }
        .mobile-chat-action-item.danger { color: #b42318; }
        .mobile-chat-action-item.danger:hover { background: #fff1f0; }
        .mobile-chat-action-item svg { width: 16px; height: 16px; flex: 0 0 auto; }
        .header-button { display: inline-flex; height: 36px; align-items: center; gap: 7px; padding: 0 12px; border: 1px solid #dbe3ef; border-radius: 8px; color: #475569; background: #f8fafc; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .header-button:hover { border-color: #93c5fd; color: var(--blue); background: var(--blue-soft); }
        .header-button.danger { border-color: #fee2e2; color: #b42318; background: #fff7f7; }
        .header-button.danger:hover { border-color: #fecaca; background: #fff1f0; }
        .header-button:disabled { cursor: not-allowed; opacity: .5; }
        .header-button svg { width: 14px; height: 14px; flex: 0 0 auto; }
        .chat-action {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            color: var(--blue);
            background: transparent;
        }
        .chat-action:hover { background: var(--blue-soft); }

        .messages { flex: 1; min-height: 0; overflow-y: auto; padding: 21px clamp(20px, 4vw, 70px) 28px; background: linear-gradient(#fff, #fcfdff); }
        .day-divider { margin: 0 auto 23px; color: #606c81; text-align: center; font-size: 16px; }
        .message-row { display: flex; align-items: flex-end; margin: 11px 0; gap: 10px; }
        .message-row.visitor { justify-content: flex-start; }
        .message-row.agent { justify-content: flex-end; }
        .message-row.system { justify-content: center; }
        .message-avatar { display: grid; width: 42px; height: 42px; flex: 0 0 auto; place-items: center; border-radius: 50%; color: #fff; background: #78a95a; font-size: 13px; font-weight: 800; }
        .message-content { max-width: min(650px, 78%); }
        .message-bubble { padding: 12px 18px; border-radius: 23px; color: #111827; background: var(--bubble); font-size: 18px; line-height: 1.35; white-space: pre-wrap; overflow-wrap: anywhere; }
        .message-row.agent .message-bubble { color: #fff; background: var(--blue); border-bottom-right-radius: 6px; }
        .message-row.visitor .message-bubble { border-bottom-left-radius: 6px; }
        .message-row.system .message-bubble { padding: 7px 12px; border-radius: 12px; color: var(--muted); background: var(--soft); font-size: 12px; }
        .message-time { margin: 4px 10px 0; color: #8994a7; font-size: 11px; }
        .message-row.agent .message-time { text-align: right; }
        .message-search { display: flex; align-items: center; gap: 8px; padding: 9px 22px; border-bottom: 1px solid var(--line); background: #f8fbff; }
        .message-search[hidden] { display: none; }
        .message-search input { min-width: 0; flex: 1; height: 34px; padding: 0 11px; border: 1px solid #cbd5e1; border-radius: 8px; outline: 0; color: var(--ink); background: #fff; font-size: 13px; }
        .message-search input:focus { border-color: #93c5fd; box-shadow: 0 0 0 2px #dbeafe; }
        .message-search button { height: 32px; padding: 0 9px; border: 1px solid #dbe3ef; border-radius: 7px; color: #475569; background: #fff; font-size: 12px; cursor: pointer; }
        .message-search button:hover { color: var(--blue); border-color: #93c5fd; background: var(--blue-soft); }
        .message-search-status { min-width: 55px; color: #64748b; font-size: 11px; text-align: center; white-space: nowrap; }
        .message-search-close { font-size: 18px !important; line-height: 1; }
        .message-row.search-target .message-bubble { animation: searchTargetPulse 2.4s ease-out; }
        @keyframes searchTargetPulse {
            0%, 100% { box-shadow: inherit; }
            12% { box-shadow: 0 0 0 4px rgba(36,107,254,.45), 0 8px 22px rgba(36,107,254,.28); }
            45% { box-shadow: 0 0 0 4px rgba(36,107,254,.3), 0 8px 22px rgba(36,107,254,.2); }
        }
        .message-status { display: inline-block; margin-left: 8px; color: #64748b; font-size: 12px; font-weight: 800; letter-spacing: -3px; line-height: 1; vertical-align: middle; }
        .message-row.agent .message-status { color: rgba(255,255,255,.78); }
        .message-row.agent .message-status.delivered { color: rgba(255,255,255,.96); }
        .message-row.agent .message-status.seen { color: #62d9ff; }
        .message-image { display: block; max-width: 280px; max-height: 280px; border-radius: 15px; }
        .message-file { display: inline-flex; align-items: center; gap: 8px; padding: 9px 11px; border: 1px solid rgba(100, 116, 139, .2); border-radius: 10px; color: #334155; background: rgba(255, 255, 255, .7); font-size: 14px; font-weight: 650; }
        .message-file:hover { color: var(--blue); background: #fff; }
        .message-caption { margin-top: 8px; white-space: pre-wrap; overflow-wrap: anywhere; }
        .message-content { position: relative; display: flex; flex-direction: column; }
        .message-row.visitor .message-content { align-items: flex-start; }
        .message-row.agent .message-content { align-items: flex-end; }
        .reply-by { margin: 0 10px 3px; color: #8994a7; font-size: 10px; font-weight: 650; }
        .message-reply { margin: -2px -4px 9px; padding: 7px 9px; border-left: 3px solid currentColor; border-radius: 7px; color: inherit; background: rgba(255,255,255,.16); font-size: 12px; line-height: 1.3; opacity: .9; }
        .message-row.visitor .message-reply { background: #e8eef8; }
        .message-reply strong, .message-reply span { display: block; }
        .message-reply span { margin-top: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .message-actions { position: absolute; z-index: 4; top: 50%; right: -42px; transform: translateY(-50%); }
        .message-actions-toggle { display: grid; width: 28px; height: 28px; place-items: center; padding: 0; border: 0; border-radius: 50%; color: #8994a7; background: transparent; font-size: 21px; line-height: 1; cursor: pointer; }
        .message-actions-toggle:hover, .message-actions-toggle[aria-expanded="true"] { color: var(--blue); background: var(--blue-soft); }
        .message-menu { position: absolute; top: 32px; right: 0; min-width: 125px; padding: 5px; border: 1px solid #dbe3ef; border-radius: 10px; background: #fff; box-shadow: 0 10px 24px rgba(15, 23, 42, .16); }
        .message-menu[hidden] { display: none; }
        .message-menu button { display: flex; width: 100%; align-items: center; gap: 8px; padding: 8px 9px; border: 0; border-radius: 7px; color: #334155; background: transparent; font-size: 12px; text-align: left; cursor: pointer; }
        .message-menu button > span:first-child { width: 14px; flex: 0 0 14px; color: #8793a6; text-align: center; }
        .message-menu button:hover { color: var(--blue); background: var(--blue-soft); }
        .message-menu button.delete-message:hover { color: #b42318; background: #fff1f0; }
        .message-row.reply-target .message-bubble { animation: replyTargetPulse 2.4s ease-out; }
        @keyframes replyTargetPulse {
            0%, 100% { box-shadow: inherit; }
            12% { box-shadow: 0 0 0 4px rgba(36,107,254,.45), 0 8px 22px rgba(36,107,254,.28); }
            45% { box-shadow: 0 0 0 4px rgba(240,68,157,.3), 0 8px 22px rgba(36,107,254,.2); }
        }

        .composer { display: flex; align-items: center; gap: 10px; padding: 14px 22px calc(18px + env(safe-area-inset-bottom)); border-top: 1px solid var(--line); }
        .composer-plus, .send {
            display: grid;
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            place-items: center;
            border: 0;
            border-radius: 50%;
        }
        .composer-plus { color: #fff; background: var(--blue); }
        .composer-plus:hover, .send:hover { background: var(--blue-dark); }
        .composer-box { display: flex; min-width: 0; flex: 1; align-items: center; border-radius: 24px; background: #f0f2f5; }
        .composer textarea { width: 100%; min-height: 46px; max-height: 120px; resize: none; padding: 12px 8px 11px 18px; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 16px; }
        .composer textarea::placeholder { color: #647086; }
        .composer-tools { display: flex; align-items: center; padding-right: 9px; gap: 7px; }
        .composer-tool { display: grid; width: 34px; height: 34px; place-items: center; border: 0; border-radius: 50%; color: #5b6678; background: transparent; }
        .composer-tool:hover { color: var(--blue); background: #e2e8f0; }
        .composer-tool:disabled, .composer-plus:disabled { cursor: not-allowed; opacity: .45; }
        .attachment-preview { display: flex; align-items: center; gap: 8px; padding: 8px 22px 0; color: #526078; font-size: 12px; }
        .attachment-preview[hidden] { display: none; }
        .attachment-preview span { max-width: min(520px, 70%); overflow: hidden; padding: 6px 9px; border: 1px solid #dbe3ef; border-radius: 8px; background: #f8fafc; text-overflow: ellipsis; white-space: nowrap; }
        .reply-preview { display: flex; align-items: center; gap: 8px; padding: 8px 22px 0; border-left: 3px solid var(--blue); color: #334155; background: #f8fbff; font-size: 12px; }
        .reply-preview[hidden] { display: none; }
        .reply-preview-copy { min-width: 0; flex: 1; }
        .reply-preview-copy strong, .reply-preview-copy span { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .reply-preview-copy span { margin-top: 2px; color: #64748b; }
        .reply-preview-close { width: 26px; height: 26px; border: 0; border-radius: 50%; color: #64748b; background: transparent; font-size: 18px; cursor: pointer; }
        .reply-preview-close:hover { color: var(--ink); background: #e2e8f0; }
        .attachment-preview button { display: grid; width: 24px; height: 24px; place-items: center; border: 0; border-radius: 50%; color: #64748b; background: #f1f5f9; }
        .attachment-preview button:hover { color: #b42318; background: #fee2e2; }
        .quick-question-tags { display: flex; align-items: center; gap: 7px; overflow-x: auto; padding: 8px 22px 9px; border-top: 1px solid var(--line); background: #fbfcfe; scrollbar-width: thin; }
        .quick-question-tags[hidden] { display: none; }
        .quick-question-tag { display: inline-flex; flex: 0 0 auto; align-items: center; gap: 6px; min-height: 42px; padding: 5px 12px 5px 7px; border: 1px solid #c7d2fe; border-radius: 999px; color: #4f46e5; background: #eef2ff; font-size: 12px; font-weight: 650; line-height: 1.2; white-space: nowrap; cursor: pointer; }
        .quick-question-tag:hover { border-color: var(--blue); color: #fff; background: var(--blue); }
        .quick-question-tag:disabled { cursor: wait; opacity: .55; }
        .quick-question-empty { flex: 0 0 auto; color: #64748b; font-size: 12px; }
        .quick-question-empty a { margin-left: 5px; color: var(--blue); font-weight: 750; text-decoration: underline; }
        .send { color: #fff; background: var(--blue); }
        .send:disabled { cursor: not-allowed; opacity: .45; }
        .error { display: none; padding: 8px 22px; color: #b42318; background: #fff1f0; font-size: 12px; }
        .error.show { display: block; }

        .settings-panel { flex: 1; padding: 24px; color: #526078; font-size: 13px; line-height: 1.5; }
        .settings-panel h2 { margin: 0 0 8px; color: #172033; font-size: 18px; }
        .settings-card { padding: 13px; border: 1px solid #dbeafe; border-radius: 12px; background: #f8fbff; }

        .details {
            position: relative;
            display: none;
            overflow-y: auto;
            border-left: 1px solid var(--line);
            background: #fbfcfe;
        }
        .workspace.details-open .details { display: block; }
        .details-close {
            position: absolute;
            z-index: 2;
            top: 14px;
            right: 14px;
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid #dbe3ef;
            border-radius: 50%;
            color: #475569;
            background: rgba(255, 255, 255, .94);
            font-size: 24px;
            line-height: 1;
        }
        .details-close:hover { color: var(--blue); background: var(--blue-soft); }
        .details-empty { display: grid; height: 0%; place-items: center; padding: 30px; color: var(--muted); text-align: center; }
        .details-content { min-height: 100%; }
        .profile-card { padding: 25px 20px 27px; text-align: center; }
        .profile-avatar-wrap { position: relative; display: inline-block; }
        .profile-avatar-large { width: 150px; height: 150px; font-size: 42px; box-shadow: 0 4px 18px rgba(15, 23, 42, .12); }
        .profile-avatar-wrap .online-dot { right: 5px; bottom: 8px; width: 29px; height: 29px; border-width: 5px; }
        .profile-name { margin: 17px 0 5px; color: #101828; font-size: 29px; letter-spacing: -.04em; }
        .profile-status { color: #657086; font-size: 18px; }
        .profile-email { max-width: 100%; margin: 5px 0 0; overflow: hidden; color: #8a95a8; font-size: 13px; text-overflow: ellipsis; white-space: nowrap; }
        .profile-edit-panel { margin: 0 21px 18px; padding: 14px; border: 1px solid #dbeafe; border-radius: 14px; background: #f8fbff; }
        .profile-edit-panel[hidden] { display: none; }
        .profile-edit-panel h3 { margin: 0 0 11px; color: var(--blue); font-size: 12px; letter-spacing: .08em; text-transform: uppercase; }
        .profile-edit-field { display: block; margin-top: 9px; color: #667085; font-size: 11px; font-weight: 700; }
        .profile-edit-field:first-of-type { margin-top: 0; }
        .profile-edit-field input { display: block; width: 100%; height: 34px; margin-top: 4px; padding: 0 9px; border: 1px solid #cbd5e1; border-radius: 7px; outline: 0; color: var(--ink); background: #fff; font-size: 12px; }
        .profile-edit-field input:focus { border-color: #93c5fd; box-shadow: 0 0 0 2px #dbeafe; }
        .profile-edit-actions { display: flex; gap: 7px; margin-top: 12px; }
        .profile-edit-actions button { flex: 1; min-height: 32px; padding: 0 9px; border: 1px solid #cbd5e1; border-radius: 7px; color: #475569; background: #fff; font-size: 12px; font-weight: 700; }
        .profile-edit-actions button.primary { border-color: var(--blue); color: #fff; background: var(--blue); }
        .profile-edit-actions button:hover { border-color: #93c5fd; color: var(--blue); background: var(--blue-soft); }
        .profile-edit-actions button.primary:hover { color: #fff; background: var(--blue-dark); }
        .profile-edit-actions button:disabled { cursor: wait; opacity: .6; }
        .form-details { margin: 0 21px 18px; padding: 14px; border: 1px solid #dbeafe; border-radius: 14px; background: #f8fbff; }
        .form-details h3 { margin: 0 0 11px; color: #1877f2; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; }
        .form-detail { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-top: 1px solid #e4efff; color: #667085; font-size: 12px; }
        .form-detail:first-of-type { border-top: 0; }
        .form-detail strong { color: #172033; font-size: 13px; font-weight: 650; text-align: right; word-break: break-word; }
        .details-actions { padding: 0 21px 19px; }
        .detail-action { display: flex; width: 100%; align-items: center; gap: 22px; padding: 12px 0; border: 0; color: #101828; background: transparent; font-size: 17px; text-align: left; }
        .detail-action svg { width: 25px; height: 25px; flex: 0 0 auto; color: #101828; }
        .detail-action:hover, .detail-action:hover svg { color: var(--blue); }
        .details-section { padding: 20px 24px; border-top: 1px solid var(--line); }
        .details-section h3 { display: flex; align-items: center; justify-content: space-between; margin: 0 0 17px; color: #101828; font-size: 19px; }
        .details-section h3 span { color: var(--blue); font-size: 14px; font-weight: 500; }
        .detail-card { display: flex; align-items: center; gap: 12px; color: #526078; font-size: 14px; }
        .detail-card + .detail-card { margin-top: 13px; }
        .detail-card-icon { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 8px; color: var(--blue); background: var(--blue-soft); }
        .detail-card strong { display: block; margin-bottom: 2px; color: #172033; font-size: 15px; font-weight: 600; }
        .detail-card small { color: #8a95a8; font-size: 12px; }
        .no-shared { color: #8a95a8; font-size: 13px; }

        @media (max-width: 1180px) {
            .topbar { grid-template-columns: 330px minmax(0, 1fr) auto; }
            .workspace { grid-template-columns: 330px minmax(0, 1fr) 290px; }
            .workspace:not(.details-open) { grid-template-columns: 330px minmax(0, 1fr); }
            .main-nav { gap: 15px; }
            .top-actions { gap: 8px; padding-right: 14px; }
            .profile-name { font-size: 24px; }
        }

        @media (max-width: 900px) {
            .topbar { grid-template-columns: 300px minmax(0, 1fr) auto; }
            .workspace, .workspace.details-open { grid-template-columns: 300px minmax(0, 1fr); }
            .details {
                position: fixed;
                z-index: 20;
                top: 85px;
                right: 0;
                bottom: 0;
                width: min(350px, calc(100vw - 300px));
                box-shadow: -8px 0 28px rgba(15, 23, 42, .12);
            }
            .top-actions { padding-right: 13px; }
            .top-actions .top-action:not(.active) { display: none; }
            .main-nav { gap: 10px; }
            .header-button { width: 38px; padding: 0; justify-content: center; }
            .header-button span { display: none; }
        }

        @media (max-width: 680px) {
            body { overflow: hidden; }
            .messenger { min-height: 100svh; height: 100dvh; grid-template-rows: 70px minmax(0, 1fr); }
            .topbar { position: relative; z-index: 40; grid-template-columns: 1fr; }
            .workspace, .workspace.details-open { position: relative; grid-template-columns: 1fr; }
            .brand-area { padding: 0 20px; }
            .brand { width: 42px; height: 42px; font-size: 30px; }
            .main-nav { display: none; }
            .top-actions { position: absolute; top: 0; right: 8px; height: 70px; gap: 4px; padding: 0; }
            .top-actions .top-action { width: 42px; height: 42px; }
            .top-actions .top-action:not(.active) { display: grid; }
            .sidebar { min-height: 0; height: 100%; border-right: 0; }
            /* On phones the conversation is a full-screen layer above the list.
               Keep it mounted so direct links with ?session=... also open
               reliably, even before the first refresh finishes. */
            .chat-column {
                position: fixed;
                z-index: 10;
                inset: 70px 0 0;
                display: flex;
                width: 100%;
                max-width: 100%;
                height: auto;
                border: 0;
                visibility: hidden;
                pointer-events: none;
                transform: translate3d(100%, 0, 0);
                transition: transform .2s ease, visibility 0s linear .2s;
            }
            .chat-column.open {
                visibility: visible;
                pointer-events: auto;
                transform: translate3d(0, 0, 0);
                transition-delay: 0s;
            }
            .details { top: 70px; width: min(360px, 100vw); }
            .chat-head { min-height: 64px; gap: 7px; padding: 10px 11px; }
            .mobile-back-button { display: grid; width: 30px; height: 36px; flex: 0 0 30px; place-items: center; padding: 0; border: 0; color: var(--blue); background: transparent; }
            .mobile-back-button svg { width: 24px; height: 24px; }
            .chat-head .avatar { width: 40px; height: 40px; font-size: 14px; }
            .chat-title { flex: 1; }
            .chat-name { font-size: 16px; }
            .chat-meta { gap: 5px; margin-top: 4px; font-size: 11px; }
            .chat-actions { flex: 0 0 auto; gap: 1px; }
            .chat-actions .header-button { display: none; }
            .chat-actions .chat-action { width: 32px; height: 34px; padding: 0; justify-content: center; }
            .chat-actions .chat-action svg { width: 18px; height: 18px; }
            .mobile-chat-actions { display: block; }
            .mobile-chat-actions .chat-action { display: grid; }
            .search-row { gap: 6px; }
            .search-submit { width: 42px; padding: 0; font-size: 0; }
            .search-submit svg { width: 18px; height: 18px; }
            .messages { padding: 18px 13px 24px; }
            .message-content { max-width: 83%; }
            .message-bubble { font-size: 16px; }
            .message-image { max-width: min(280px, 72vw); }
            .composer { padding: 10px 12px calc(14px + env(safe-area-inset-bottom)); }
            .composer-tools { display: none; }
            .sidebar-heading h1 { font-size: 29px; }
            .message-search { gap: 5px; padding: 8px 11px; }
            .message-search-status { min-width: 42px; }
        }

        @media (max-width: 420px) {
            .brand-area { padding: 0 14px; }
            .top-actions { right: 5px; }
            .sidebar-header { padding: 16px 14px 10px; }
            .chat-tabs { margin-right: -14px; margin-left: -14px; padding-right: 14px; padding-left: 14px; }
            .round-button { width: 42px; height: 42px; }
            .conversation { gap: 11px; padding: 11px 10px; }
            .avatar { width: 51px; height: 51px; font-size: 17px; }
            .person-name { font-size: 15px; }
            .preview { font-size: 13px; }
            .chat-actions #session-id-button,
            .chat-actions #call-button,
            .chat-actions #video-button { display: none; }
            .chat-head { gap: 5px; padding-right: 7px; padding-left: 7px; }
            .chat-head .avatar { width: 36px; height: 36px; font-size: 13px; }
            .chat-name { font-size: 15px; }
            .chat-meta { font-size: 10px; }
            .message-content { max-width: calc(100% - 38px); }
            .message-avatar { width: 32px; height: 32px; font-size: 11px; }
            .message-bubble { padding: 10px 13px; font-size: 15px; }
            .composer { gap: 7px; padding-right: 8px; padding-left: 8px; }
            .composer-plus, .send { width: 38px; height: 38px; }
        }

        /* Keep conversation details in a right-side drawer. The details panel
           should scroll internally, while the chat workspace stays fixed in
           the viewport instead of creating a page-level scroll area. */
        @media (min-width: 681px) {
            .workspace.details-open { grid-template-columns: 430px minmax(0, 1fr); }
            .workspace.details-open .chat-head { padding-right: 373px; }
            .workspace.details-open .details {
                position: fixed;
                z-index: 30;
                top: 85px;
                right: 0;
                bottom: 0;
                width: 350px;
                overflow-y: auto;
                box-shadow: -10px 0 30px rgba(15, 23, 42, .14);
            }
        }

        @media (min-width: 681px) and (max-width: 900px) {
            .workspace.details-open { grid-template-columns: 300px minmax(0, 1fr); }
            .workspace.details-open .details { width: min(350px, calc(100vw - 300px)); }
        }

        @media (min-width: 901px) and (max-width: 1180px) {
            .workspace.details-open { grid-template-columns: 330px minmax(0, 1fr); }
            .workspace.details-open .chat-head { padding-right: 313px; }
            .workspace.details-open .details { width: 290px; }
        }
    </style>
</head>
<body>
<div class="messenger">
    <header class="topbar">
        <div class="brand-area">
            <a class="brand" href="{{ route('admin.index') }}" aria-label="Admin home">A</a>
        </div>

        <nav class="main-nav" aria-label="Main navigation">
            <a class="nav-link" href="{{ route('admin.index') }}" title="Home" aria-label="Home">
                <svg width="31" height="31" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3.5 10.8 8.5-7 8.5 7M5.5 9.5v10h5v-6h3v6h5v-10"></path></svg>
            </a>
            <a class="nav-link" href="#" title="People" aria-label="People">
                <svg width="31" height="31" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"></circle><path stroke-linecap="round" d="M3.5 18.5c.6-3 2.4-4.5 5.5-4.5s4.9 1.5 5.5 4.5M16.5 6.5a2.6 2.6 0 1 1 0 5.2M16 14.1c2.6.2 4 1.7 4.5 4"></path></svg>
            </a>
            <a class="nav-link" href="#" title="Videos" aria-label="Videos">
                <svg width="31" height="31" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="4.5" width="17" height="14" rx="2"></rect><path stroke-linecap="round" stroke-linejoin="round" d="m10 8 5 3.5-5 3.5V8Z"></path><path stroke-linecap="round" d="M8 21h8"></path></svg>
            </a>
            <a class="nav-link" href="#" title="Marketplace" aria-label="Marketplace">
                <svg width="31" height="31" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linejoin="round" d="M4 10v9.5h16V10M3 9.5l1.5-5h15l1.5 5c0 1.1-.9 2-2 2s-2-.9-2-2c0 1.1-.9 2-2 2s-2-.9-2-2c0 1.1-.9 2-2 2s-2-.9-2-2c0 1.1-.9 2-2 2s-2-.9-2-2Z"></path><path stroke-linecap="round" d="M8 19.5v-5h8v5"></path></svg>
            </a>
            <a class="nav-link" href="#" title="Groups" aria-label="Groups">
                <svg width="31" height="31" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="9" r="3"></circle><path stroke-linecap="round" d="M6.5 19c.5-3.2 2.3-4.8 5.5-4.8s5 1.6 5.5 4.8M5.5 9.5a2.2 2.2 0 1 1 0 4.4M18.5 9.5a2.2 2.2 0 1 1 0 4.4M3.5 19c.2-1.8 1-3 2.5-3.7M20.5 19c-.2-1.8-1-3-2.5-3.7"></path></svg>
            </a>
        </nav>

        <div class="top-actions">
            <button class="top-action active" type="button" title="Messenger" aria-label="Messenger">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" fill="currentColor" d="M12 3.5a8.5 8.5 0 0 0-8.5 8.2c0 2.5 1.2 4.7 3 6.2v3.1l3-1.7c.8.2 1.6.4 2.5.4a8.5 8.5 0 1 0 0-17Z"></path><path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" d="m7.4 13 3-3 1.8 1.5 3.5-2.5-2.2 3.8-1.8-1.4L8.2 14Z"></path></svg>
            </button>
            <button id="notification-button" class="top-action" type="button" title="Enable chat notifications" aria-label="Enable chat notifications" aria-pressed="false">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"></path></svg>
            </button>
        </div>
    </header>

    <div class="workspace">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-heading">
                    <h1>Chats</h1>
                    <div class="heading-actions">
                        <a class="round-button" href="{{ route('admin.chat-emails.index') }}" title="Manage chat emails" aria-label="Manage chat emails">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 19h4l10.5-10.5a2.1 2.1 0 0 0-3-3L6 16v3ZM14.5 7.5l2 2"></path></svg>
                        </a>
                        <div class="heading-menu">
                            <button id="chat-more-button" class="round-button" type="button" title="More options" aria-label="More options" aria-expanded="false" aria-controls="chat-more-menu">
                                <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="12" r="1.8"></circle><circle cx="12" cy="12" r="1.8"></circle><circle cx="19" cy="12" r="1.8"></circle></svg>
                            </button>
                            <div id="chat-more-menu" class="chat-more-menu" hidden>
                                <a href="{{ route('admin.chat-quick-questions.index') }}">
                                    <i class="fa fa-tags" aria-hidden="true"></i>
                                    <span>Chat Options</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="chat-tabs" aria-label="Chat filters">
                    <button class="chat-tab active" type="button" data-status="open">Open</button>
                    <button class="chat-tab" type="button" data-status="all">All</button>
                    <button class="chat-tab" type="button" data-status="closed">Closed</button>
                    <button class="chat-tab" type="button" data-status="settings">Settings</button>
                </nav>
                <div class="search-row">
                    <div class="search-box">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><path stroke-linecap="round" d="m20 20-4-4"></path></svg>
                        <input id="search" type="search" placeholder="Search conversations..." autocomplete="off">
                    </div>
                    <button id="search-button" class="search-submit" type="button" title="Search conversations" aria-label="Search conversations"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><path stroke-linecap="round" d="m20 20-4-4"></path></svg><span>Search</span></button>
                </div>
            </div>
            <div id="conversation-list" class="conversation-list" aria-live="polite"></div>
            <div id="settings-panel" class="settings-panel" hidden>
                <div class="settings-card">
                    <h2>Chat settings</h2>
                    <p>Conversations refresh automatically while this inbox is open. Use the filters above to switch between open, all, and closed chats.</p>
                </div>
            </div>
        </aside>

        <main id="chat" class="chat-column{{ $selectedSession ? ' open' : '' }}" aria-hidden="{{ $selectedSession ? 'false' : 'true' }}">
            <section id="chat-empty" class="chat-empty" @if($selectedSession) hidden @endif>
            </section>

            <section id="chat-panel" class="chat-panel" @if(!$selectedSession) hidden @endif>
                <header class="chat-head">
                    <button id="mobile-back-button" class="mobile-back-button" type="button" title="Back to conversations" aria-label="Back to conversations"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"></path></svg></button>
                    <span id="chat-avatar" class="avatar"></span>
                    <div class="chat-title">
                        <h2 id="chat-name" class="chat-name"></h2>
                        <div class="chat-meta"><span id="chat-meta-ip">IP not recorded</span></div>
                    </div>
                    <div class="chat-actions">
                        <button id="session-id-button" class="header-button" type="button" title="Copy session ID"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="8" y="8" width="11" height="11" rx="2"></rect><path stroke-linecap="round" d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"></path></svg><span>Session ID</span></button>
                        <button id="header-search-button" class="header-button" type="button" title="Search in conversation"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="10.5" cy="10.5" r="6.5"></circle><path stroke-linecap="round" d="m16 16 4.5 4.5"></path></svg><span>Search</span></button>
                        <button id="call-button" class="header-button" type="button" title="Call visitor" aria-label="Call visitor"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5.5 4.5 8 3l3 5-2.3 1.8a14.3 14.3 0 0 0 5.5 5.5L16 13l5 3-1.5 2.5a2.5 2.5 0 0 1-2.8 1.2A17.8 17.8 0 0 1 4.3 7.3 2.5 2.5 0 0 1 5.5 4.5Z"></path></svg><span>Call</span></button>
                        <button id="video-button" class="header-button" type="button" title="Start video call" aria-label="Start video call"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="6" width="12" height="12" rx="2"></rect><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 10 5-3v10l-5-3"></path></svg><span>Video</span></button>
                        <button id="destroy-button" class="header-button danger" type="button" title="Destroy chat" aria-label="Destroy chat"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M9 7V4h6v3m-8 0 1 13h8l1-13M10 11v5M14 11v5"></path></svg><span>Destroy</span></button>
                        <button id="block-button" class="header-button danger" type="button" title="Block chat" aria-label="Block chat"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"></circle><path stroke-linecap="round" d="m5.7 5.7 12.6 12.6"></path></svg><span>Block Chat</span></button>
                        <button id="close-button" class="header-button danger" type="button" title="Close chat" aria-label="Close chat"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M5 12h14M13 6l6 6-6 6"></path></svg><span>Close Chat</span></button>
                        <div class="mobile-chat-actions">
                            <button id="mobile-chat-actions-button" class="chat-action" type="button" title="More chat actions" aria-label="More chat actions" aria-expanded="false" aria-controls="mobile-chat-actions-menu"><svg fill="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="12" r="1.8"></circle><circle cx="12" cy="12" r="1.8"></circle><circle cx="19" cy="12" r="1.8"></circle></svg></button>
                            <div id="mobile-chat-actions-menu" class="mobile-chat-actions-menu" hidden>
                                <button class="mobile-chat-action-item" type="button" data-mobile-action="session-id"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="8" y="8" width="11" height="11" rx="2"></rect><path stroke-linecap="round" d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"></path></svg><span>Copy session ID</span></button>
                                <button class="mobile-chat-action-item" type="button" data-mobile-action="search"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="10.5" cy="10.5" r="6.5"></circle><path stroke-linecap="round" d="m16 16 4.5 4.5"></path></svg><span>Search conversation</span></button>
                                <button class="mobile-chat-action-item" type="button" data-mobile-action="call"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5.5 4.5 8 3l3 5-2.3 1.8a14.3 14.3 0 0 0 5.5 5.5L16 13l5 3-1.5 2.5a2.5 2.5 0 0 1-2.8 1.2A17.8 17.8 0 0 1 4.3 7.3 2.5 2.5 0 0 1 5.5 4.5Z"></path></svg><span>Call visitor</span></button>
                                <button class="mobile-chat-action-item" type="button" data-mobile-action="video"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="6" width="12" height="12" rx="2"></rect><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 10 5-3v10l-5-3"></path></svg><span>Video call</span></button>
                                <button class="mobile-chat-action-item danger" type="button" data-mobile-action="destroy"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M9 7V4h6v3m-8 0 1 13h8l-1-13M10 11v5M14 11v5"></path></svg><span>Destroy chat</span></button>
                                <button class="mobile-chat-action-item danger" type="button" data-mobile-action="block"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"></circle><path stroke-linecap="round" d="m5.7 5.7 12.6 12.6"></path></svg><span>Block chat</span></button>
                                <button class="mobile-chat-action-item danger" type="button" data-mobile-action="close"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M5 12h14M13 6l6 6-6 6"></path></svg><span>Close chat</span></button>
                            </div>
                        </div>
                        <button id="details-toggle" class="chat-action" type="button" title="Show conversation details" aria-label="Show conversation details" aria-expanded="false"><svg width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path stroke-linecap="round" d="M12 10.5v5M12 7.5h.01"></path></svg></button>
                    </div>
                </header>
                <div id="error" class="error" role="alert"></div>
                <div id="message-search" class="message-search" hidden>
                    <input id="message-search-input" type="search" placeholder="Search in this conversation..." autocomplete="off">
                    <span id="message-search-status" class="message-search-status" aria-live="polite"></span>
                    <button id="message-search-previous" type="button" title="Previous match" aria-label="Previous match">↑</button>
                    <button id="message-search-next" type="button" title="Next match" aria-label="Next match">↓</button>
                    <button id="message-search-close" class="message-search-close" type="button" title="Close search" aria-label="Close search">×</button>
                </div>
                <div id="messages" class="messages"></div>
                <div id="reply-preview" class="reply-preview" hidden>
                    <div class="reply-preview-copy">
                        <strong id="reply-preview-title">Replying to message</strong>
                        <span id="reply-preview-text"></span>
                    </div>
                    <button id="reply-preview-close" class="reply-preview-close" type="button" aria-label="Cancel reply">&times;</button>
                </div>
                <div id="attachment-preview" class="attachment-preview" hidden></div>
                <div id="quick-question-tags" class="quick-question-tags" hidden aria-label="Quick questions"></div>
                <div class="composer">
                    <button id="add-file-button" class="composer-plus" type="button" title="Attach a file" aria-label="Attach a file"><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 5v14M5 12h14"></path></svg></button>
                    <div class="composer-box">
                        <textarea id="message-input" rows="1" placeholder="Type a message..." maxlength="5000"></textarea>
                        <div class="composer-tools">
                            <button class="composer-tool" type="button" title="Add emoji" aria-label="Add emoji"><svg width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"></circle><path stroke-linecap="round" d="M8.5 14.5a4.2 4.2 0 0 0 7 0M9 9.5h.01M15 9.5h.01"></path></svg></button>
                            <button id="image-button" class="composer-tool" type="button" title="Add image" aria-label="Add image"><svg width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="4" width="17" height="16" rx="2"></rect><circle cx="8.5" cy="9" r="1.3"></circle><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 17 4.5-4 3 2.5 2-2 5.5 4.5"></path></svg></button>
                            <button id="file-button" class="composer-tool" type="button" title="Attach file" aria-label="Attach file"><svg width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="m8.5 12.5 5.9-5.9a3 3 0 0 1 4.2 4.2l-7.5 7.5a4.5 4.5 0 0 1-6.4-6.4l7.2-7.2"></path></svg></button>
                        </div>
                    </div>
                    <button id="send-button" class="send" type="button" title="Send message" aria-label="Send message" disabled><svg width="21" height="21" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4 4 16 8-16 8 3-8-3-8Zm3 8h13"></path></svg></button>
                    <input id="chat-file-input" type="file" hidden accept="image/*,.avif,.bmp,.heic,.heif,.tif,.tiff,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip">
                </div>
            </section>
        </main>

        <aside class="details">
            <button id="details-close" class="details-close" type="button" title="Close details" aria-label="Close details">&times;</button>
            <div id="details-empty" class="details-empty"></div>
            <div id="details-content" class="details-content" hidden>
                <section class="profile-card">
                    <div class="profile-avatar-wrap"><span id="profile-avatar" class="avatar profile-avatar-large"></span><span id="profile-online" class="online-dot"></span></div>
                    <h2 id="profile-name" class="profile-name"></h2>
                    <div id="profile-status" class="profile-status"></div>
                    <p id="profile-email" class="profile-email"></p>
                </section>
                <section id="profile-edit-panel" class="profile-edit-panel" hidden>
                    <h3>Edit player profile</h3>
                    <label class="profile-edit-field">Full name<input id="profile-edit-name" type="text" maxlength="100" autocomplete="name"></label>
                    <label class="profile-edit-field">Email<input id="profile-edit-email" type="email" maxlength="150" autocomplete="email" required></label>
                    <label class="profile-edit-field">Phone<input id="profile-edit-number" type="text" maxlength="50" autocomplete="tel"></label>
                    <label class="profile-edit-field">Game ID<input id="profile-edit-game-id" type="text" maxlength="100"></label>
                    <label class="profile-edit-field">Facebook name<input id="profile-edit-facebook" type="text" maxlength="100"></label>
                    <div class="profile-edit-actions">
                        <button id="profile-edit-cancel" type="button">Cancel</button>
                        <button id="profile-edit-save" class="primary" type="button">Save changes</button>
                    </div>
                </section>
                <section class="form-details" aria-label="Registration form details">
                    <h3>Form details</h3>
                    <div class="form-detail"><span>Form ID</span><strong id="form-id">—</strong></div>
                    <div class="form-detail"><span>IP address</span><strong id="form-ip">—</strong></div>
                    <div class="form-detail"><span>Phone</span><strong id="form-number">—</strong></div>
                    <div class="form-detail"><span>Game ID</span><strong id="form-game-id">—</strong></div>
                    <div class="form-detail"><span>Facebook</span><strong id="form-facebook">—</strong></div>
                    <div class="form-detail"><span>Mail</span><strong id="form-mail">—</strong></div>
                    <div class="form-detail"><span>Balance</span><strong id="form-balance">—</strong></div>
                </section>
                <section class="details-actions" aria-label="Conversation actions">
                    <button id="detail-edit-profile-button" class="detail-action" type="button"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3"></circle><path stroke-linecap="round" d="M5.5 19c.5-3.2 2.7-5 6.5-5s6 1.8 6.5 5"></path></svg><span>Edit Profile</span></button>
                    <button id="detail-search-button" class="detail-action" type="button"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="10.5" cy="10.5" r="6.5"></circle><path stroke-linecap="round" d="m16 16 4.5 4.5"></path></svg><span>Search in Conversation</span></button>
                    <button class="detail-action" type="button"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"></path></svg><span>Mute Notifications</span></button>
                    <button id="detail-block-button" class="detail-action" type="button"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"></circle><path stroke-linecap="round" d="m5.7 5.7 12.6 12.6"></path></svg><span id="detail-block-label">Block</span></button>
                    <button id="detail-delete-button" class="detail-action" type="button"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M9 7V4h6v3m-8 0 1 13h8l1-13M10 11v5M14 11v5"></path></svg><span>Delete Chat</span></button>
                </section>
                <section class="details-section">
                    <h3>Conversation details <span>View all</span></h3>
                    <div class="detail-card"><span class="detail-card-icon"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v7a2.5 2.5 0 0 1-2.5 2.5H11l-4.5 3v-3h0A2.5 2.5 0 0 1 4 13.5v-7Z"></path></svg></span><span><strong id="detail-status">Open conversation</strong><small id="detail-created"></small></span></div>
                    <div class="detail-card"><span class="detail-card-icon"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z"></path><path stroke-linecap="round" d="m4.5 8 7.5 3 7.5-3M12 11v8"></path></svg></span><span><strong>Shared files</strong><small class="no-shared">No files shared yet</small></span></div>
                </section>
                <section class="details-section">
                    <h3>Shared Photos <span>See all</span></h3>
                    <div class="no-shared">Photos shared in this conversation will appear here.</div>
                </section>
            </div>
        </aside>
    </div>
</div>

<script>
    const state = {
        sessions: @json($sessions),
        activeId: @json(optional($selectedSession)->session_id),
        activeSession: @json($selectedSession),
        messages: @json($messages),
        status: @json($status),
        search: '',
        searchResultsLoaded: false,
        loading: false,
        detailsOpen: false,
        settingsOpen: false,
        pendingFile: null,
        quickQuestions: [],
        replyingTo: null,
        replyHighlightTimer: null,
        messageSearch: {
            query: '',
            matches: [],
            index: -1,
            highlightTimer: null,
        },
    };

    const urls = {
        index: @json(route('admin.chat')),
        sessions: @json(route('admin.chat.sessions')),
        messages: @json(route('admin.chat.messages', ['sessionId' => '__SESSION__'])),
        store: @json(route('admin.chat.messages.store', ['sessionId' => '__SESSION__'])),
        profile: @json(route('admin.chat.profile.update', ['sessionId' => '__SESSION__'])),
        quickQuestions: @json(route('admin.chat.quick-questions')),
        quickQuestionCreate: @json(route('admin.chat-quick-questions.create')),
        messageDelete: @json(route('admin.chat.message.destroy', ['sessionId' => '__SESSION__', 'messageId' => '__MESSAGE__'])),
        block: @json(route('admin.chat.block', ['sessionId' => '__SESSION__'])),
        close: @json(route('admin.chat.close', ['sessionId' => '__SESSION__'])),
        destroy: @json(route('admin.chat.destroy', ['sessionId' => '__SESSION__'])),
        pushConfig: @json(route('admin.chat.push.config')),
        pushSubscribe: @json(route('admin.chat.push.subscribe')),
        pushUnsubscribe: @json(route('admin.chat.push.unsubscribe')),
        serviceWorker: @json(rtrim(request()->getBaseUrl(), '/') . '/chat-service-worker.js'),
    };
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const list = document.getElementById('conversation-list');
    const chat = document.getElementById('chat');
    const empty = document.getElementById('chat-empty');
    const panel = document.getElementById('chat-panel');
    const messages = document.getElementById('messages');
    const input = document.getElementById('message-input');
    const sendButton = document.getElementById('send-button');
    const errorBox = document.getElementById('error');
    const searchInput = document.getElementById('search');
    const searchButton = document.getElementById('search-button');
    const settingsPanel = document.getElementById('settings-panel');
    const chatMoreButton = document.getElementById('chat-more-button');
    const chatMoreMenu = document.getElementById('chat-more-menu');
    const mobileChatActionsButton = document.getElementById('mobile-chat-actions-button');
    const mobileChatActionsMenu = document.getElementById('mobile-chat-actions-menu');
    const sessionIdButton = document.getElementById('session-id-button');
    const destroyButton = document.getElementById('destroy-button');
    const blockButton = document.getElementById('block-button');
    const closeButton = document.getElementById('close-button');
    const detailBlockButton = document.getElementById('detail-block-button');
    const detailBlockLabel = document.getElementById('detail-block-label');
    const detailDeleteButton = document.getElementById('detail-delete-button');
    const addFileButton = document.getElementById('add-file-button');
    const imageButton = document.getElementById('image-button');
    const fileButton = document.getElementById('file-button');
    const fileInput = document.getElementById('chat-file-input');
    const attachmentPreview = document.getElementById('attachment-preview');
    const quickQuestionTags = document.getElementById('quick-question-tags');
    const replyPreview = document.getElementById('reply-preview');
    const replyPreviewTitle = document.getElementById('reply-preview-title');
    const replyPreviewText = document.getElementById('reply-preview-text');
    const replyPreviewClose = document.getElementById('reply-preview-close');
    const workspace = document.querySelector('.workspace');
    const detailsPanel = document.querySelector('.details');
    const detailsEmpty = document.getElementById('details-empty');
    const detailsContent = document.getElementById('details-content');
    const detailsToggle = document.getElementById('details-toggle');
    const detailsClose = document.getElementById('details-close');
    const detailSearchButton = document.getElementById('detail-search-button');
    const detailEditProfileButton = document.getElementById('detail-edit-profile-button');
    const profileEditPanel = document.getElementById('profile-edit-panel');
    const profileEditName = document.getElementById('profile-edit-name');
    const profileEditEmail = document.getElementById('profile-edit-email');
    const profileEditNumber = document.getElementById('profile-edit-number');
    const profileEditGameId = document.getElementById('profile-edit-game-id');
    const profileEditFacebook = document.getElementById('profile-edit-facebook');
    const profileEditCancel = document.getElementById('profile-edit-cancel');
    const profileEditSave = document.getElementById('profile-edit-save');
    const messageSearch = document.getElementById('message-search');
    const messageSearchInput = document.getElementById('message-search-input');
    const messageSearchStatus = document.getElementById('message-search-status');
    const messageSearchPrevious = document.getElementById('message-search-previous');
    const messageSearchNext = document.getElementById('message-search-next');
    const messageSearchClose = document.getElementById('message-search-close');
    const notificationButton = document.getElementById('notification-button');
    const headerSearchButton = document.getElementById('header-search-button');
    const mobileBackButton = document.getElementById('mobile-back-button');
    const callButton = document.getElementById('call-button');
    const videoButton = document.getElementById('video-button');

    const notificationState = {
        audioContext: null,
        subscription: null,
        notificationsEnabled: false,
        unreadBySession: new Map(state.sessions.map(session => [session.session_id, Number(session.unread_count) || 0])),
    };

    const escapeHtml = (value) => String(value ?? '').replace(/[&<>'"]/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'
    }[character]));

    function initials(name) {
        return String(name || 'Visitor').trim().split(/\s+/).slice(0, 2).map(word => word[0]).join('').toUpperCase() || 'V';
    }

    function avatarTone(name) {
        return `tone-${String(name || '').split('').reduce((sum, character) => sum + character.charCodeAt(0), 0) % 6}`;
    }

    function parseChatDate(value) {
        const raw = String(value ?? '').trim();
        if (!raw) return null;
        const normalized = raw.includes('T') ? raw : raw.replace(' ', 'T');
        const hasTimezone = /(?:Z|[+-]\d{2}:?\d{2})$/i.test(normalized);
        const date = new Date(hasTimezone ? normalized : `${normalized}Z`);
        return Number.isNaN(date.getTime()) ? null : date;
    }

    function timeAgo(value) {
        if (!value) return '';
        const date = parseChatDate(value);
        if (!date) return '';
        const seconds = Math.max(0, Math.floor((Date.now() - date.getTime()) / 1000));
        if (seconds < 60) return 'now';
        if (seconds < 3600) return `${Math.floor(seconds / 60)}m`;
        if (seconds < 86400) return `${Math.floor(seconds / 3600)}h`;
        if (seconds < 2592000) return `${Math.floor(seconds / 86400)}d`;
        return date.toLocaleDateString([], { month: 'short', day: 'numeric' });
    }

    function fullTime(value) {
        if (!value) return '';
        const date = parseChatDate(value);
        return date ? date.toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' }) : '';
    }

    function visitorIsOnline(session) {
        if (!session) return false;
        if (Object.prototype.hasOwnProperty.call(session, 'visitor_online')) {
            return Number(session.visitor_online) === 1;
        }

        if (!session.last_presence) return false;
        const date = parseChatDate(session.last_presence);
        return Boolean(date) && Date.now() - date.getTime() < 60000;
    }

    function dateOnly(value) {
        if (!value) return '';
        const date = parseChatDate(value);
        return date ? date.toLocaleDateString() : '';
    }

    function primeNotificationAudio() {
        if (!notificationState.audioContext) {
            try {
                notificationState.audioContext = new (window.AudioContext || window.webkitAudioContext)();
            } catch (_) {
                return null;
            }
        }

        if (notificationState.audioContext.state === 'suspended') {
            notificationState.audioContext.resume().catch(() => {});
        }

        return notificationState.audioContext;
    }

    function playNotificationSound() {
        const context = primeNotificationAudio();
        if (!context) return;

        [[620, 0], [820, 0.11]].forEach(([frequency, delay]) => {
            const oscillator = context.createOscillator();
            const gain = context.createGain();
            oscillator.connect(gain);
            gain.connect(context.destination);
            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(frequency, context.currentTime + delay);
            gain.gain.setValueAtTime(0.001, context.currentTime + delay);
            gain.gain.exponentialRampToValueAtTime(0.18, context.currentTime + delay + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.001, context.currentTime + delay + 0.28);
            oscillator.start(context.currentTime + delay);
            oscillator.stop(context.currentTime + delay + 0.3);
        });
    }

    function visitorLabel(sessionId) {
        const session = sessionFor(sessionId);
        return session ? (session.form_full_name || session.visitor_name || session.visitor_email || 'Visitor') : 'Visitor';
    }

    function notifyVisitorMessages(newMessages, sessionId) {
        if (!newMessages.length) return;

        playNotificationSound();

        // The service worker handles background push notifications when push
        // is enabled. This page-level fallback covers localhost and setups
        // where VAPID keys have not been configured yet.
        if (document.hidden && notificationState.notificationsEnabled && !notificationState.subscription && 'Notification' in window && Notification.permission === 'granted') {
            const latest = newMessages[newMessages.length - 1];
            const body = latest.message || (latest.message_type === 'image' ? 'Sent a photo' : 'Sent an attachment');
            const notification = new Notification('New chat message', {
                body: `${visitorLabel(sessionId)}: ${body}`,
                icon: @json(rtrim(request()->getBaseUrl(), '/') . '/images/abgaming.jpeg'),
                tag: `chat-${sessionId}`,
            });
            notification.onclick = () => {
                window.focus();
                openSession(sessionId);
                notification.close();
            };
        }
    }

    function setNotificationButton(enabled, title) {
        notificationButton.classList.toggle('active', enabled);
        notificationButton.setAttribute('aria-pressed', enabled ? 'true' : 'false');
        notificationButton.title = title;
        notificationButton.setAttribute('aria-label', title);
    }

    function base64ToUint8Array(value) {
        const padding = '='.repeat((4 - value.length % 4) % 4);
        const normalized = (value + padding).replace(/-/g, '+').replace(/_/g, '/');
        const raw = window.atob(normalized);
        return Uint8Array.from([...raw].map(character => character.charCodeAt(0)));
    }

    async function enableAdminNotifications() {
        primeNotificationAudio();

        if (!('Notification' in window)) {
            setNotificationButton(true, 'Sound enabled; browser notifications are not supported');
            return;
        }

        const permission = Notification.permission === 'granted'
            ? 'granted'
            : await Notification.requestPermission();
        if (permission !== 'granted') {
            setError('Allow browser notifications to receive chat alerts.');
            return;
        }

        notificationState.notificationsEnabled = true;

        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            setNotificationButton(true, 'Sound enabled; Web Push is not supported by this browser');
            return;
        }

        try {
            const configResponse = await fetch(urls.pushConfig, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
            const pushConfig = await configResponse.json();
            if (!pushConfig.enabled || !pushConfig.public_key) {
                setNotificationButton(true, 'Sound enabled; server Web Push keys are not configured');
                setError('Sound is enabled. Add VAPID keys to .env for background push notifications.');
                return;
            }

            const registration = await navigator.serviceWorker.register(urls.serviceWorker, { scope: `${new URL(urls.serviceWorker, window.location.href).pathname.replace(/\/chat-service-worker\.js$/, '')}/` });
            let subscription = await registration.pushManager.getSubscription();
            if (!subscription) {
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: base64ToUint8Array(pushConfig.public_key),
                });
            }

            const subscriptionJson = subscription.toJSON();
            const subscribeResponse = await fetch(urls.pushSubscribe, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    endpoint: subscriptionJson.endpoint,
                    keys: subscriptionJson.keys,
                    contentEncoding: 'aes128gcm',
                }),
            });
            if (!subscribeResponse.ok) throw new Error('The server could not save this browser subscription.');

            notificationState.subscription = subscription;
            setNotificationButton(true, 'Chat notifications enabled');
            setError();
        } catch (error) {
            setNotificationButton(true, 'Sound enabled; Web Push setup failed');
            setError(error.message || 'Web Push could not be enabled in this browser.');
        }
    }

    async function disableAdminNotifications() {
        const subscription = notificationState.subscription;
        notificationState.notificationsEnabled = false;
        notificationState.subscription = null;
        setNotificationButton(false, 'Enable chat notifications');

        if (!subscription) return;

        try {
            const subscriptionJson = subscription.toJSON();
            await fetch(urls.pushUnsubscribe, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ endpoint: subscriptionJson.endpoint }),
            });
            await subscription.unsubscribe();
        } catch (_) {
            // The local state is still disabled; an expired subscription is
            // removed automatically when the next push is attempted.
        }
    }

    async function restoreExistingPushSubscription() {
        if (!('Notification' in window) || Notification.permission !== 'granted') return;
        if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;

        try {
            const registration = await navigator.serviceWorker.getRegistration(urls.serviceWorker);
            const subscription = registration ? await registration.pushManager.getSubscription() : null;
            if (subscription) {
                notificationState.subscription = subscription;
                notificationState.notificationsEnabled = true;
                setNotificationButton(true, 'Chat notifications enabled');
            }
        } catch (_) {
            // The explicit enable action will show a useful error if needed.
        }
    }

    function filteredSessions() {
        const search = state.search.trim().toLowerCase();
        if (!search || state.searchResultsLoaded) return state.sessions;
        return state.sessions.filter(session => !search
            || String(session.form_full_name || session.visitor_name || '').toLowerCase().includes(search)
            || String(session.visitor_email || '').toLowerCase().includes(search)
            || String(session.ip_address || '').toLowerCase().includes(search)
            || String(session.session_id || '').toLowerCase().includes(search)
            || String(session.last_message || '').toLowerCase().includes(search));
    }

    function renderSessions({ preserveScroll = true } = {}) {
        if (state.settingsOpen) return;
        const previousScrollTop = preserveScroll ? list.scrollTop : 0;
        const restoreScroll = () => {
            if (!preserveScroll) return;
            list.scrollTop = Math.min(previousScrollTop, Math.max(0, list.scrollHeight - list.clientHeight));
        };
        const visible = filteredSessions();
        if (!visible.length) {
            list.innerHTML = '<div class="empty-list">No conversations found.</div>';
            restoreScroll();
            return;
        }

        list.innerHTML = visible.map(session => {
            const active = session.session_id === state.activeId;
            const unread = Number(session.unread_count) > 0;
            const preview = session.last_message_type === 'image'
                ? 'Photo'
                : (session.last_message_type === 'file' ? 'File attachment' : (session.last_message || 'No messages yet'));
            const displayName = session.form_full_name || session.visitor_name || session.chat_display_name || 'Visitor';
            const online = visitorIsOnline(session);
            const presence = online
                ? (Number(session.is_viewing) ? 'Viewing' : 'Online')
                : 'Offline';
            const presenceClass = presence === 'Offline' ? ' offline' : '';
            const statusClass = session.status === 'closed' ? ' closed' : '';
            return `<button type="button" class="conversation${active ? ' active' : ''}${unread ? ' unread' : ''}" data-session-id="${escapeHtml(session.session_id)}">
                <span class="avatar-wrap"><span class="avatar ${avatarTone(displayName)}">${escapeHtml(initials(displayName))}</span>${online ? '<span class="online-dot"></span>' : ''}</span>
                <span class="person-copy"><span class="person-top"><span class="person-name">${escapeHtml(displayName)}</span><span class="status-badge${statusClass}">${escapeHtml(session.status || 'open')}</span><span class="time">${escapeHtml(timeAgo(session.last_activity || session.created_at))}</span></span><span class="preview">${escapeHtml(preview)}</span><span class="session-presence"><span class="presence-dot${presenceClass}"></span>${presence}</span></span>
                ${unread ? `<span class="unread-count">${Number(session.unread_count) > 99 ? '99+' : Number(session.unread_count)}</span>` : ''}
            </button>`;
        }).join('');
        restoreScroll();

        list.querySelectorAll('[data-session-id]').forEach(button => {
            button.addEventListener('click', () => openSession(button.dataset.sessionId));
        });
    }

    function setError(message = '') {
        errorBox.textContent = message;
        errorBox.classList.toggle('show', Boolean(message));
    }

    function responseError(data, fallback) {
        if (data && typeof data.message === 'string' && data.message.trim()) return data.message;
        if (data && typeof data.error === 'string' && data.error.trim()) return data.error;
        if (data && data.errors && typeof data.errors === 'object') {
            const firstError = Object.values(data.errors).flat()[0];
            if (firstError) return String(firstError);
        }
        return fallback;
    }

    async function deleteMessage(message) {
        if (!state.activeId || !message?.id || !window.confirm('Delete this message?')) return;

        const url = urls.messageDelete
            .replace('__SESSION__', encodeURIComponent(state.activeId))
            .replace('__MESSAGE__', encodeURIComponent(message.id));

        try {
            const response = await fetch(url, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(responseError(data, 'The message could not be deleted.'));
            state.messages = state.messages.filter(item => String(item.id) !== String(message.id));
            renderMessages();
            await refreshSessions();
        } catch (error) {
            setError(error.message);
        }
    }

    async function readJsonResponse(response, fallback) {
        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
            throw new Error(fallback);
        }
        const data = contentType.includes('application/json')
            ? await response.json()
            : {};
        if (!response.ok) throw new Error(responseError(data, fallback));
        return data;
    }

    async function loadQuickQuestions() {
        try {
            const response = await fetch(urls.quickQuestions, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });
            if (!response.ok) return;
            const data = await response.json();
            state.quickQuestions = Array.isArray(data.quick_questions)
                ? data.quick_questions.filter(item => item && item.id && item.question)
                : [];
            renderQuickQuestionTags();
        } catch (_) {
            // Quick tags are optional; the composer remains available if they fail to load.
        }
    }

    function renderQuickQuestionTags() {
        quickQuestionTags.innerHTML = '';
        quickQuestionTags.hidden = !state.activeId;
        if (quickQuestionTags.hidden) return;

        if (!state.quickQuestions.length) {
            const empty = document.createElement('span');
            empty.className = 'quick-question-empty';
            empty.textContent = 'No quick options yet.';
            const addLink = document.createElement('a');
            addLink.href = urls.quickQuestionCreate;
            addLink.textContent = 'Add option';
            empty.appendChild(addLink);
            quickQuestionTags.appendChild(empty);
            return;
        }

        state.quickQuestions.forEach(quickQuestion => {
            const tag = document.createElement('button');
            tag.type = 'button';
            tag.className = 'quick-question-tag';
            const label = document.createElement('span');
            label.textContent = quickQuestion.question;
            tag.appendChild(label);
            tag.title = `Send: ${quickQuestion.question}`;
            tag.addEventListener('click', async () => {
                if (tag.disabled || sessionFor()?.status === 'closed') return;
                tag.disabled = true;
                await sendMessage(quickQuestion.question, quickQuestion);
                tag.disabled = false;
                updateQuickQuestionTagsState();
            });
            quickQuestionTags.appendChild(tag);
        });
        updateQuickQuestionTagsState();
    }

    function updateQuickQuestionTagsState() {
        if (state.activeId && !quickQuestionTags.children.length) {
            renderQuickQuestionTags();
            return;
        }
        const closed = !state.activeId || sessionFor()?.status === 'closed';
        quickQuestionTags.hidden = !state.activeId;
        quickQuestionTags.querySelectorAll('.quick-question-tag').forEach(tag => {
            tag.disabled = closed;
        });
    }

    function sessionFor(id = state.activeId) {
        return state.sessions.find(session => session.session_id === id)
            || (state.activeSession && state.activeSession.session_id === id ? state.activeSession : null);
    }

    function updateComposerState(session = sessionFor()) {
        const closed = !session || session.status === 'closed';
        input.disabled = closed;
        addFileButton.disabled = closed;
        imageButton.disabled = closed;
        fileButton.disabled = closed;
        input.placeholder = closed ? 'Chat is closed' : 'Type a message...';
        sendButton.disabled = closed || (!input.value.trim() && !state.pendingFile) || !state.activeId;
    }

    function renderAttachmentPreview() {
        if (!state.pendingFile) {
            attachmentPreview.hidden = true;
            attachmentPreview.innerHTML = '';
            return;
        }

        attachmentPreview.hidden = false;
        attachmentPreview.innerHTML = `<span title="${escapeHtml(state.pendingFile.name)}">📎 ${escapeHtml(state.pendingFile.name)}</span><button type="button" aria-label="Remove attachment">×</button>`;
        attachmentPreview.querySelector('button').addEventListener('click', () => {
            state.pendingFile = null;
            fileInput.value = '';
            renderAttachmentPreview();
            updateComposerState();
        });
    }

    function messagePreviewText(message) {
        if (message && message.message) return String(message.message).replace(/\s+/g, ' ').trim();
        if (message && message.message_type === 'image') return 'Photo';
        if (message && message.message_type === 'file') return `📎 ${message.file_name || 'Attachment'}`;
        return 'Message';
    }

    function replyAuthorLabel(message) {
        return message && message.sender === 'agent'
            ? (message.user_name || (message.user_id ? `User #${message.user_id}` : 'Admin'))
            : visitorLabel(state.activeId);
    }

    function renderReplyPreview() {
        const message = state.replyingTo;
        replyPreview.hidden = !message;
        if (!message) {
            replyPreviewTitle.textContent = 'Replying to message';
            replyPreviewText.textContent = '';
            return;
        }
        replyPreviewTitle.textContent = `Replying to ${replyAuthorLabel(message)}`;
        replyPreviewText.textContent = messagePreviewText(message);
    }

    function setReplyingTo(message) {
        if (!message || message.sender === 'system') return;
        state.replyingTo = message;
        renderReplyPreview();
        highlightReplyTarget(message.id);
        input.focus();
    }

    function clearReply() {
        state.replyingTo = null;
        renderReplyPreview();
        clearReplyHighlight();
    }

    function highlightReplyTarget(messageId) {
        clearReplyHighlight();
        const target = Array.from(messages.querySelectorAll('.message-row'))
            .find(row => String(row.dataset.messageId) === String(messageId));
        if (!target) return;

        target.classList.add('reply-target');
        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        state.replyHighlightTimer = setTimeout(() => target.classList.remove('reply-target'), 2400);
    }

    function clearReplyHighlight() {
        if (state.replyHighlightTimer) {
            clearTimeout(state.replyHighlightTimer);
            state.replyHighlightTimer = null;
        }
        messages.querySelectorAll('.reply-target').forEach(row => row.classList.remove('reply-target'));
    }

    function clearMessageSearchHighlight() {
        if (state.messageSearch.highlightTimer) {
            clearTimeout(state.messageSearch.highlightTimer);
            state.messageSearch.highlightTimer = null;
        }
        messages.querySelectorAll('.search-target').forEach(row => row.classList.remove('search-target'));
    }

    function highlightMessageSearchMatch() {
        clearMessageSearchHighlight();
        const match = state.messageSearch.matches[state.messageSearch.index];
        if (!match) return;

        const target = Array.from(messages.querySelectorAll('.message-row'))
            .find(row => String(row.dataset.messageId) === String(match.id));
        if (!target) return;

        target.classList.add('search-target');
        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        state.messageSearch.highlightTimer = setTimeout(() => target.classList.remove('search-target'), 2400);
    }

    function updateMessageSearchStatus() {
        const { matches, index, query } = state.messageSearch;
        messageSearchStatus.textContent = !query
            ? ''
            : (matches.length ? `${index + 1} of ${matches.length}` : 'No matches');
        messageSearchPrevious.disabled = matches.length < 2;
        messageSearchNext.disabled = matches.length < 2;
    }

    function findMessageMatches() {
        const query = messageSearchInput.value.trim().toLowerCase();
        state.messageSearch.query = query;
        state.messageSearch.matches = query
            ? state.messages.filter(message => [message.message, message.file_name]
                .some(value => String(value || '').toLowerCase().includes(query)))
            : [];
        state.messageSearch.index = state.messageSearch.matches.length ? 0 : -1;
        updateMessageSearchStatus();
        highlightMessageSearchMatch();
    }

    function openMessageSearch() {
        if (!state.activeId) return;
        messageSearch.hidden = false;
        messageSearchInput.focus();
        messageSearchInput.select();
        findMessageMatches();
    }

    function closeMessageSearch() {
        messageSearch.hidden = true;
        messageSearchInput.value = '';
        state.messageSearch.query = '';
        state.messageSearch.matches = [];
        state.messageSearch.index = -1;
        updateMessageSearchStatus();
        clearMessageSearchHighlight();
    }

    function moveMessageSearchMatch(direction) {
        if (!state.messageSearch.matches.length) return;
        const total = state.messageSearch.matches.length;
        state.messageSearch.index = (state.messageSearch.index + direction + total) % total;
        updateMessageSearchStatus();
        highlightMessageSearchMatch();
    }

    function closeMessageMenus() {
        messages.querySelectorAll('.message-menu').forEach(menu => {
            menu.hidden = true;
            const toggle = menu.parentElement?.querySelector('.message-actions-toggle');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    }

    function createReplyQuote(message) {
        const reply = message && (message.reply_to || state.messages.find(item =>
            message.reply_to_id && String(item.id) === String(message.reply_to_id)
        ));
        if (!reply) return null;
        const quote = document.createElement('div');
        quote.className = 'message-reply';
        const author = document.createElement('strong');
        author.textContent = replyAuthorLabel(reply);
        const text = document.createElement('span');
        text.textContent = messagePreviewText(reply);
        quote.appendChild(author);
        quote.appendChild(text);
        return quote;
    }

    function updateActiveSession(session) {
        state.activeSession = session;
        const index = state.sessions.findIndex(item => item.session_id === session.session_id);
        if (index !== -1) state.sessions[index] = session;
    }

    function renderChatHeader(session) {
        const online = visitorIsOnline(session);
        const avatar = document.getElementById('chat-avatar');
        const displayName = session.form_full_name || session.visitor_name || session.chat_display_name || 'Visitor';
        const phoneNumber = String(session.form_number || session.chat_phone || '').trim();
        avatar.className = `avatar ${avatarTone(displayName)}`;
        avatar.textContent = initials(displayName);
        document.getElementById('chat-name').textContent = displayName;
        document.getElementById('chat-meta-ip').textContent = session.ip_address || 'IP not recorded';
        const blockButtonLabel = blockButton.querySelector('span');
        if (blockButtonLabel) blockButtonLabel.textContent = Number(session.is_blocked) ? 'Unblock Chat' : 'Block Chat';
        detailBlockLabel.textContent = Number(session.is_blocked) ? 'Unblock' : 'Block';
        const closeButtonLabel = closeButton.querySelector('span');
        if (closeButtonLabel) closeButtonLabel.textContent = session.status === 'closed' ? 'Reopen Chat' : 'Close Chat';
        callButton.title = phoneNumber ? `Call ${displayName}` : 'No phone number available';
        callButton.setAttribute('aria-label', callButton.title);
        updateComposerState(session);
        updateQuickQuestionTagsState();

        const profileAvatar = document.getElementById('profile-avatar');
        profileAvatar.className = `avatar profile-avatar-large ${avatarTone(displayName)}`;
        profileAvatar.textContent = initials(displayName);
        document.getElementById('profile-name').textContent = displayName;
        document.getElementById('profile-status').textContent = online ? 'Active now' : 'Offline';
        document.getElementById('profile-email').textContent = session.visitor_email || 'No email provided';
        document.getElementById('profile-online').style.display = online ? 'block' : 'none';
        document.getElementById('detail-status').textContent = `${session.status === 'closed' ? 'Closed' : 'Open'} conversation`;
        document.getElementById('detail-created').textContent = session.created_at ? `Started ${fullTime(session.created_at)}` : '';
        document.getElementById('form-id').textContent = session.form_id || 'Not matched';
        document.getElementById('form-ip').textContent = session.ip_address || 'Not recorded';
        document.getElementById('form-number').textContent = session.form_number || session.chat_phone || '—';
        document.getElementById('form-game-id').textContent = session.form_game_id || session.chat_game_id || '—';
        document.getElementById('form-facebook').textContent = session.form_facebook_name || session.chat_facebook_name || '—';
        document.getElementById('form-mail').textContent = session.form_mail || '—';
        document.getElementById('form-balance').textContent = session.form_balance ?? '—';
    }

    function setProfileEditOpen(open) {
        const isOpen = Boolean(open && state.activeId && sessionFor());
        profileEditPanel.hidden = !isOpen;
        detailEditProfileButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (!isOpen) return;

        const session = sessionFor();
        profileEditName.value = session.form_full_name || session.visitor_name || session.chat_display_name || '';
        profileEditEmail.value = session.visitor_email || '';
        profileEditNumber.value = session.form_number || session.chat_phone || '';
        profileEditGameId.value = session.form_game_id || session.chat_game_id || '';
        profileEditFacebook.value = session.form_facebook_name || session.chat_facebook_name || '';
        profileEditName.focus();
    }

    async function savePlayerProfile() {
        if (!state.activeId || !profileEditEmail.reportValidity()) return;

        profileEditSave.disabled = true;
        setError();
        try {
            const response = await fetch(urls.profile.replace('__SESSION__', encodeURIComponent(state.activeId)), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    full_name: profileEditName.value.trim(),
                    email: profileEditEmail.value.trim(),
                    number: profileEditNumber.value.trim(),
                    game_id: profileEditGameId.value.trim(),
                    facebook_name: profileEditFacebook.value.trim(),
                }),
            });
            const data = await readJsonResponse(response, 'The player profile could not be updated.');
            if (data.session) {
                updateActiveSession(data.session);
                renderChatHeader(data.session);
                renderSessions();
            }
            setProfileEditOpen(false);
        } catch (error) {
            setError(error.message);
        } finally {
            profileEditSave.disabled = false;
        }
    }

    function renderMessages({ scrollToBottom = null } = {}) {
        const previousScrollTop = messages.scrollTop;
        const distanceFromBottom = messages.scrollHeight - messages.scrollTop - messages.clientHeight;
        const wasNearBottom = messages.scrollHeight === 0 || distanceFromBottom <= 120;
        const shouldScrollToBottom = scrollToBottom === true || (scrollToBottom !== false && wasNearBottom);

        messages.innerHTML = '';
        if (!state.messages.length) {
            messages.innerHTML = '<div class="empty-list">No messages in this conversation yet.</div>';
            return;
        }

        const firstMessage = state.messages[0];
        const firstDate = firstMessage.created_at ? parseChatDate(firstMessage.created_at) : null;
        if (firstDate) {
            const divider = document.createElement('div');
            divider.className = 'day-divider';
            divider.textContent = firstDate.toLocaleDateString([], { weekday: 'short', month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });
            messages.appendChild(divider);
        }

        state.messages.forEach(message => {
            const row = document.createElement('div');
            row.className = `message-row ${message.sender || 'visitor'}`;
            row.dataset.messageId = message.id;
            if (message.sender === 'visitor') {
                const avatar = document.createElement('span');
                const visitorName = sessionFor()?.form_full_name || sessionFor()?.visitor_name;
                avatar.className = `message-avatar ${avatarTone(visitorName)}`;
                avatar.textContent = initials(visitorName);
                row.appendChild(avatar);
            }

            const content = document.createElement('div');
            content.className = 'message-content';
            if (message.sender === 'agent') {
                const replyBy = document.createElement('div');
                const displayName = message.user_name || (message.user_id ? `User #${message.user_id}` : 'Admin');
                const userId = message.user_id && message.user_name ? ` · User #${message.user_id}` : '';
                replyBy.className = 'reply-by';
                replyBy.textContent = `Reply by ${displayName}${userId}`;
                content.appendChild(replyBy);
            }
            const bubble = document.createElement('div');
            bubble.className = 'message-bubble';
            const replyQuote = createReplyQuote(message);
            if (replyQuote) bubble.appendChild(replyQuote);
            if (message.message_type === 'image' && message.file_url) {
                const image = document.createElement('img');
                image.className = 'message-image';
                image.src = message.file_url;
                image.alt = message.file_name || 'Uploaded image';
                image.loading = 'lazy';
                bubble.appendChild(image);
                if (message.message) {
                    const caption = document.createElement('div');
                    caption.className = 'message-caption';
                    caption.textContent = message.message;
                    bubble.appendChild(caption);
                }
            } else if (message.message_type === 'file' && message.file_url) {
                const link = document.createElement('a');
                link.className = 'message-file';
                link.href = message.file_url;
                link.target = '_blank';
                link.rel = 'noopener';
                link.download = message.file_name || '';
                link.textContent = `📎 ${message.file_name || 'Download file'}`;
                bubble.appendChild(link);
                if (message.message) {
                    const caption = document.createElement('div');
                    caption.className = 'message-caption';
                    caption.textContent = message.message;
                    bubble.appendChild(caption);
                }
            } else {
                bubble.appendChild(document.createTextNode(message.message || ''));
            }
            const timestamp = document.createElement('div');
            timestamp.className = 'message-time';
            timestamp.textContent = fullTime(message.created_at);
            if (message.sender === 'agent') {
                const status = document.createElement('span');
                const messageStatus = ['sent', 'delivered', 'seen'].includes(message.status)
                    ? message.status
                    : 'sent';
                status.className = `message-status ${messageStatus}`;
                status.textContent = messageStatus === 'sent' ? '✓' : '✓✓';
                status.title = messageStatus === 'seen'
                    ? 'Seen'
                    : (messageStatus === 'delivered' ? 'Delivered' : 'Sent');
                status.setAttribute('aria-label', status.title);
                bubble.appendChild(status);
            }
            content.appendChild(bubble);
            if (message.sender !== 'system') {
                const actions = document.createElement('div');
                actions.className = 'message-actions';

                const toggle = document.createElement('button');
                toggle.className = 'message-actions-toggle';
                toggle.type = 'button';
                toggle.textContent = '⋯';
                toggle.title = 'Message actions';
                toggle.setAttribute('aria-label', 'Message actions');
                toggle.setAttribute('aria-expanded', 'false');

                const menu = document.createElement('div');
                menu.className = 'message-menu';
                menu.hidden = true;

                const replyAction = document.createElement('button');
                replyAction.type = 'button';
                replyAction.innerHTML = '<span aria-hidden="true">↩</span><span>Reply</span>';
                replyAction.addEventListener('click', () => {
                    closeMessageMenus();
                    setReplyingTo(message);
                });

                const deleteAction = document.createElement('button');
                deleteAction.type = 'button';
                deleteAction.className = 'delete-message';
                deleteAction.innerHTML = '<span aria-hidden="true">⌫</span><span>Delete</span>';
                deleteAction.addEventListener('click', () => {
                    closeMessageMenus();
                    deleteMessage(message);
                });

                menu.append(replyAction, deleteAction);
                actions.append(toggle, menu);
                content.appendChild(actions);

                toggle.addEventListener('click', event => {
                    event.stopPropagation();
                    const open = menu.hidden;
                    closeMessageMenus();
                    menu.hidden = !open;
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
            content.appendChild(timestamp);
            row.appendChild(content);
            messages.appendChild(row);
        });

        // Refreshes happen in the background while the agent may be reading
        // older messages. Only follow the newest message when the agent was
        // already at the bottom; otherwise keep the exact reading position.
        if (shouldScrollToBottom) {
            messages.scrollTop = messages.scrollHeight;
        } else {
            messages.scrollTop = Math.min(previousScrollTop, Math.max(0, messages.scrollHeight - messages.clientHeight));
        }
        if (state.messageSearch.matches.length) highlightMessageSearchMatch();
    }

    function setDetailsOpen(open) {
        state.detailsOpen = Boolean(open && state.activeId);
        if (!state.detailsOpen) setProfileEditOpen(false);
        workspace.classList.toggle('details-open', state.detailsOpen);
        detailsPanel.setAttribute('aria-hidden', state.detailsOpen ? 'false' : 'true');
        detailsEmpty.hidden = state.detailsOpen;
        detailsContent.hidden = !state.detailsOpen;
        detailsToggle.classList.toggle('active', state.detailsOpen);
        detailsToggle.setAttribute('aria-expanded', state.detailsOpen ? 'true' : 'false');
        detailsToggle.title = state.detailsOpen ? 'Hide conversation details' : 'Show conversation details';
        detailsToggle.setAttribute('aria-label', detailsToggle.title);
    }

    function setChatOpen(open) {
        const isOpen = Boolean(open);
        chat.classList.toggle('open', isOpen);
        chat.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    }

    function showChat() {
        empty.hidden = true;
        panel.hidden = false;
        setChatOpen(true);
    }

    function showSettings(show) {
        state.settingsOpen = show;
        list.hidden = show;
        settingsPanel.hidden = !show;
    }

    function setActiveTab(status) {
        document.querySelectorAll('.chat-tab').forEach(tab => {
            tab.classList.toggle('active', tab.dataset.status === status);
        });
    }

    function sessionsUrl() {
        const query = new URLSearchParams({ status: state.status });
        if (state.search.trim()) query.set('search', state.search.trim());
        return `${urls.sessions}?${query.toString()}`;
    }

    async function openSession(id) {
        const session = sessionFor(id);
        if (!session) return;
        state.activeId = id;
        state.activeSession = session;
        state.messages = [];
        state.pendingFile = null;
        clearReply();
        closeMessageSearch();
        fileInput.value = '';
        renderAttachmentPreview();
        renderSessions();
        renderChatHeader(session);
        showChat();
        setError();
        history.replaceState({}, '', `${urls.index}?session=${encodeURIComponent(id)}`);
        renderMessages();

        try {
            const response = await fetch(urls.messages.replace('__SESSION__', encodeURIComponent(id)), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
            if (!response.ok) throw new Error('Unable to load this conversation.');
            const data = await response.json();
            state.messages = data.messages || [];
            const refreshed = data.session || sessionFor(id);
            if (refreshed) {
                updateActiveSession(refreshed);
                renderChatHeader(refreshed);
            }
            renderSessions();
            renderMessages();
        } catch (error) {
            setError(error.message);
        }
    }

    async function refreshSessions({ openMatch = false } = {}) {
        try {
            const response = await fetch(sessionsUrl(), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
            if (!response.ok) return null;
            const data = await response.json();
            const nextSessions = data.sessions || [];
            nextSessions.forEach(session => {
                const unread = Number(session.unread_count) || 0;
                const previousUnread = notificationState.unreadBySession.get(session.session_id) ?? 0;
                if (session.session_id !== state.activeId && unread > previousUnread) {
                    notifyVisitorMessages([{ message: session.last_message, message_type: session.last_message_type }], session.session_id);
                }
                notificationState.unreadBySession.set(session.session_id, unread);
            });
            state.sessions = nextSessions;
            state.searchResultsLoaded = Boolean(state.search.trim());
            if (!state.settingsOpen) renderSessions();
            if (state.activeId && sessionFor()) renderChatHeader(sessionFor());
            if (openMatch && state.search.trim() && nextSessions.length) {
                // Keep every matching conversation in the sidebar, but navigate
                // directly to the first matched chat just like a social inbox.
                await openSession(nextSessions[0].session_id);
            }
            return nextSessions;
        } catch (_) { /* The next poll will retry. */ }
        return null;
    }

    async function searchAndOpenMatch() {
        clearTimeout(searchTimer);
        const matches = await refreshSessions({ openMatch: true });
        if (state.search.trim() && matches && !matches.length) setError('No matching conversations found.');
    }

    async function refreshMessages() {
        if (!state.activeId || state.loading) return;
        state.loading = true;
        try {
            const response = await fetch(urls.messages.replace('__SESSION__', encodeURIComponent(state.activeId)), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
            if (!response.ok) return;
            const data = await response.json();
            const previousVisitorIds = new Set(state.messages.filter(message => message.sender === 'visitor').map(message => Number(message.id)));
            const nextMessages = data.messages || [];
            const newVisitorMessages = nextMessages.filter(message => message.sender === 'visitor' && !previousVisitorIds.has(Number(message.id)));
            if (newVisitorMessages.length) notifyVisitorMessages(newVisitorMessages, state.activeId);
            state.messages = nextMessages;
            if (data.session) {
                updateActiveSession(data.session);
                renderChatHeader(data.session);
            }
            renderMessages();
        } catch (_) { /* Keep the current conversation visible during short failures. */ }
        finally { state.loading = false; }
    }

    async function sendMessage(messageOverride = null, option = null) {
        // Click/touch handlers provide an Event object. Only a string is a
        // real quick-message override; otherwise read the composer value.
        const quickMessage = typeof messageOverride === 'string';
        const message = quickMessage ? String(messageOverride).trim() : input.value.trim();
        const file = quickMessage ? null : state.pendingFile;
        if (!state.activeId || (!message && !file) || sessionFor()?.status === 'closed') return;
        sendButton.disabled = true;
        setError();
        try {
            const body = new FormData();
            if (message) body.append('message', message);
            if (file) body.append('file', file, file.name);
            if (state.replyingTo) body.append('reply_to_id', state.replyingTo.id);
            if (option?.source === 'chat_question') body.append('chat_question_id', option.id);
            if (option?.source === 'quick_question') body.append('quick_question_id', option.id);

            const response = await fetch(urls.store.replace('__SESSION__', encodeURIComponent(state.activeId)), {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body,
            });
            const data = await readJsonResponse(response, file
                ? 'File could not be sent. Check the file type and size, then try again.'
                : 'Message could not be sent.');
            input.value = '';
            state.pendingFile = null;
            clearReply();
            fileInput.value = '';
            renderAttachmentPreview();
            state.messages.push(data.message);
            renderMessages({ scrollToBottom: true });
            await refreshSessions();
        } catch (error) {
            setError(error.message);
        } finally {
            updateComposerState();
            input.focus();
        }
    }

    async function runSessionAction(url, method = 'POST') {
        if (!state.activeId) return;
        setError();
        try {
            const response = await fetch(url.replace('__SESSION__', encodeURIComponent(state.activeId)), {
                method,
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'The chat action could not be completed.');
            if (data.session) updateActiveSession(data.session);
            if (data.session) renderChatHeader(data.session);
            renderSessions();
            await refreshMessages();
            await refreshSessions();
        } catch (error) {
            setError(error.message);
        }
    }

    function clearActiveChat() {
        state.activeId = null;
        state.activeSession = null;
        state.messages = [];
        panel.hidden = true;
        empty.hidden = false;
        setChatOpen(false);
        setDetailsOpen(false);
        input.value = '';
        state.pendingFile = null;
        clearReply();
        fileInput.value = '';
        renderAttachmentPreview();
        updateComposerState(null);
        updateQuickQuestionTagsState();
        history.replaceState({}, '', urls.index);
    }

    function callVisitor() {
        const session = sessionFor();
        const phoneNumber = String(session?.form_number || '').replace(/[^\d+]/g, '');
        if (!phoneNumber) {
            setError('No phone number is available for this visitor.');
            return;
        }
        window.location.href = `tel:${phoneNumber}`;
    }

    function startVideoCall() {
        setError('Video calling is not configured for this conversation.');
    }

    async function destroyActiveChat() {
        if (!state.activeId || !window.confirm('Destroy this chat permanently?')) return;
        const id = state.activeId;
        setError();
        try {
            const response = await fetch(urls.destroy.replace('__SESSION__', encodeURIComponent(id)), {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'The chat could not be destroyed.');
            state.sessions = state.sessions.filter(session => session.session_id !== id);
            clearActiveChat();
            renderSessions();
            await refreshSessions();
        } catch (error) {
            setError(error.message);
        }
    }

    function chooseFile(accept) {
        fileInput.accept = accept;
        fileInput.click();
    }

    addFileButton.addEventListener('click', () => chooseFile('image/*,.avif,.bmp,.heic,.heif,.tif,.tiff,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip'));
    imageButton.addEventListener('click', () => chooseFile('image/*,.avif,.bmp,.heic,.heif,.tif,.tiff'));
    fileButton.addEventListener('click', () => chooseFile('.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip'));
    fileInput.addEventListener('change', event => {
        const file = event.target.files[0];
        if (!file) return;
        if (file.size > 10 * 1024 * 1024) {
            fileInput.value = '';
            setError('Files must be 10 MB or smaller.');
            return;
        }
        setError();
        state.pendingFile = file;
        renderAttachmentPreview();
        updateComposerState();
    });

    let searchTimer;
    searchInput.addEventListener('input', event => {
        state.search = event.target.value;
        state.searchResultsLoaded = false;
        setError();
        renderSessions({ preserveScroll: false });
        clearTimeout(searchTimer);
        searchTimer = setTimeout(refreshSessions, 250);
    });
    searchInput.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchAndOpenMatch();
        }
    });
    searchButton.addEventListener('click', searchAndOpenMatch);
    chatMoreButton.addEventListener('click', event => {
        event.stopPropagation();
        const open = chatMoreMenu.hidden;
        chatMoreMenu.hidden = !open;
        chatMoreButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    mobileChatActionsButton.addEventListener('click', event => {
        event.stopPropagation();
        const open = mobileChatActionsMenu.hidden;
        mobileChatActionsMenu.hidden = !open;
        mobileChatActionsButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    mobileChatActionsMenu.addEventListener('click', event => {
        const item = event.target.closest('[data-mobile-action]');
        if (!item) return;

        mobileChatActionsMenu.hidden = true;
        mobileChatActionsButton.setAttribute('aria-expanded', 'false');
        const actions = {
            'session-id': sessionIdButton,
            search: headerSearchButton,
            call: callButton,
            video: videoButton,
            destroy: destroyButton,
            block: blockButton,
            close: closeButton,
        };
        actions[item.dataset.mobileAction]?.click();
    });
    document.addEventListener('click', event => {
        if (!chatMoreMenu.contains(event.target) && event.target !== chatMoreButton) {
            chatMoreMenu.hidden = true;
            chatMoreButton.setAttribute('aria-expanded', 'false');
        }
        if (!mobileChatActionsMenu.contains(event.target) && event.target !== mobileChatActionsButton) {
            mobileChatActionsMenu.hidden = true;
            mobileChatActionsButton.setAttribute('aria-expanded', 'false');
        }
    });
    document.querySelectorAll('.chat-tab').forEach(tab => tab.addEventListener('click', () => {
        const status = tab.dataset.status;
        setActiveTab(status);
        if (status === 'settings') {
            showSettings(true);
            return;
        }
        showSettings(false);
        state.status = status;
        refreshSessions();
    }));
    detailsToggle.addEventListener('click', () => setDetailsOpen(!state.detailsOpen));
    detailsClose.addEventListener('click', () => setDetailsOpen(false));
    detailEditProfileButton.addEventListener('click', () => setProfileEditOpen(profileEditPanel.hidden));
    profileEditCancel.addEventListener('click', () => setProfileEditOpen(false));
    profileEditSave.addEventListener('click', savePlayerProfile);
    mobileBackButton.addEventListener('click', () => {
        setDetailsOpen(false);
        setChatOpen(false);
    });
    headerSearchButton.addEventListener('click', openMessageSearch);
    callButton.addEventListener('click', callVisitor);
    videoButton.addEventListener('click', startVideoCall);
    detailSearchButton.addEventListener('click', openMessageSearch);
    messageSearchInput.addEventListener('input', findMessageMatches);
    messageSearchInput.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            moveMessageSearchMatch(event.shiftKey ? -1 : 1);
        }
        if (event.key === 'Escape') closeMessageSearch();
    });
    messageSearchPrevious.addEventListener('click', () => moveMessageSearchMatch(-1));
    messageSearchNext.addEventListener('click', () => moveMessageSearchMatch(1));
    messageSearchClose.addEventListener('click', closeMessageSearch);
    document.querySelector('.chat-head').addEventListener('click', event => {
        if (window.innerWidth <= 680 && event.target.closest('.chat-head') === event.currentTarget && !event.target.closest('button')) setChatOpen(false);
    });
    input.addEventListener('input', () => updateComposerState());
    input.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
        }
    });
    sendButton.addEventListener('click', () => sendMessage());
    replyPreviewClose.addEventListener('click', clearReply);
    notificationButton.addEventListener('click', () => {
        if (notificationState.notificationsEnabled && notificationState.subscription) {
            disableAdminNotifications();
        } else {
            enableAdminNotifications();
        }
    });
    document.addEventListener('click', () => primeNotificationAudio(), { once: true });
    document.addEventListener('click', closeMessageMenus);
    sessionIdButton.addEventListener('click', async () => {
        if (!state.activeId) return;
        try {
            await navigator.clipboard.writeText(state.activeId);
            const label = sessionIdButton.querySelector('span');
            label.textContent = 'Copied';
            setTimeout(() => { label.textContent = 'Session ID'; }, 1200);
        } catch (_) {
            setError('Unable to copy the session ID.');
        }
    });
    destroyButton.addEventListener('click', destroyActiveChat);
    blockButton.addEventListener('click', () => runSessionAction(urls.block));
    closeButton.addEventListener('click', () => runSessionAction(urls.close));
    detailBlockButton.addEventListener('click', () => runSessionAction(urls.block));
    detailDeleteButton.addEventListener('click', destroyActiveChat);

    setActiveTab(state.status);
    renderSessions();
    setDetailsOpen(false);
    loadQuickQuestions();
    if (state.activeId && sessionFor()) {
        renderChatHeader(sessionFor());
        showChat();
        renderMessages();
    }
    restoreExistingPushSubscription();
    setInterval(refreshSessions, 3000);
    setInterval(refreshMessages, 5000);
</script>
</body>
</html>
