<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#052e16">
    <meta name="description" content="Tanzania Maize AI — ask about maize varieties, planting seasons, pests, soils, and storage across Tanzania.">
    <title>Tanzania Maize AI</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23052e16'/%3E%3Cpath d='M16 5c4 3 5.5 7 5.5 11.5S19.5 25 16 27c-3.5-2-5.5-6-5.5-10.5S12 8 16 5z' fill='%23facc15'/%3E%3Cpath d='M16 27c-5-1-8.5-5-9.5-10 3 1.5 6 4.5 9.5 10zM16 27c5-1 8.5-5 9.5-10-3 1.5-6 4.5-9.5 10z' fill='%2322c55e'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Instrument+Serif:ital@1&display=swap" rel="stylesheet">

    <style>
        :root {
            --forest: #052e16;
            --green-900: #14532d;
            --green-800: #166534;
            --emerald: #15803d;
            --green-500: #22c55e;
            --mint-200: #bbf7d0;
            --mint-100: #dcfce7;
            --mint-50: #f0fdf4;
            --ink: #10251a;
            --ink-soft: #3f5a49;
            --radius-lg: 26px;
            --content-width: 760px;
            --ease: cubic-bezier(.22, .8, .24, 1);
            --font-sans: "Inter", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            --font-serif: "Instrument Serif", ui-serif, Georgia, "Times New Roman", serif;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            font-family: var(--font-sans);
            color: var(--ink);
            background: var(--forest);
            -webkit-font-smoothing: antialiased;
            overflow: hidden;
        }

        /* ---------- Background ---------- */
        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 45% at 50% -5%, rgba(74, 222, 128, .22), transparent 70%),
                linear-gradient(180deg,
                    #052e16 0%,
                    #073a1c 16%,
                    #14532d 34%,
                    #15803d 54%,
                    #5cc282 70%,
                    #bbf7d0 83%,
                    #dcfce7 92%,
                    #f0fdf4 100%);
        }

        #particles {
            position: fixed;
            inset: 0 0 auto 0;
            width: 100%;
            height: 68vh;
            z-index: 0;
            pointer-events: none;
            -webkit-mask-image: linear-gradient(180deg, #000 0%, #000 55%, transparent 100%);
                    mask-image: linear-gradient(180deg, #000 0%, #000 55%, transparent 100%);
        }

        /* ---------- Layout ---------- */
        .app {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            height: 100dvh;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px clamp(16px, 4vw, 40px);
            flex-shrink: 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.05rem;
            letter-spacing: -.01em;
        }

        .brand svg { width: 30px; height: 30px; flex-shrink: 0; }

        .new-chat {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .22);
            background: rgba(255, 255, 255, .08);
            color: #fff;
            font: 500 .875rem/1 var(--font-sans);
            cursor: pointer;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: background .2s, border-color .2s, transform .2s;
        }

        .new-chat:hover { background: rgba(255, 255, 255, .16); border-color: rgba(255, 255, 255, .35); }
        .new-chat:active { transform: scale(.97); }
        .new-chat:focus-visible { outline: 2px solid var(--mint-200); outline-offset: 2px; }

        .stage {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-bottom: 7vh;
            transition: padding .5s var(--ease);
        }

        /* ---------- Hero ---------- */
        .hero {
            text-align: center;
            padding: 0 20px;
            max-height: 420px;
            overflow: hidden;
            transition: opacity .35s var(--ease), transform .45s var(--ease), max-height .5s var(--ease), margin .5s var(--ease);
            margin-bottom: 36px;
        }

        .hero h1 {
            margin: 0;
            color: #fff;
            font-weight: 600;
            font-size: clamp(2.6rem, 7.2vw, 5rem);
            line-height: 1.02;
            letter-spacing: -.04em;
        }

        .hero h1 .line { display: block; }

        .hero h1 em {
            font-family: var(--font-serif);
            font-style: italic;
            font-weight: 400;
            font-size: 1.12em;
            letter-spacing: -.01em;
            background: linear-gradient(180deg, #ffffff 10%, var(--mint-200) 100%);
            -webkit-background-clip: text;
                    background-clip: text;
            color: transparent;
        }

        .hero p {
            margin: 22px auto 0;
            max-width: 520px;
            color: rgba(240, 253, 244, .82);
            font-size: clamp(1rem, 2vw, 1.125rem);
            line-height: 1.55;
        }

        /* ---------- Thread ---------- */
        .thread {
            flex: 0 1 0;
            min-height: 0;
            overflow-y: auto;
            opacity: 0;
            scroll-behavior: smooth;
            transition: flex-grow .55s var(--ease), opacity .4s ease .1s;
            -webkit-mask-image: linear-gradient(180deg, transparent 0, #000 28px, #000 calc(100% - 16px), transparent 100%);
                    mask-image: linear-gradient(180deg, transparent 0, #000 28px, #000 calc(100% - 16px), transparent 100%);
            scrollbar-width: thin;
            scrollbar-color: rgba(20, 83, 45, .35) transparent;
        }

        .thread-inner {
            max-width: var(--content-width);
            margin: 0 auto;
            padding: 28px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .msg {
            display: flex;
            gap: 10px;
            animation: msg-in .35s var(--ease) both;
        }

        .msg.user { justify-content: flex-end; }

        .avatar {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .92);
            box-shadow: 0 2px 8px rgba(5, 46, 22, .18);
            margin-top: 2px;
        }

        .avatar svg { width: 18px; height: 18px; }

        .bubble {
            max-width: min(85%, 640px);
            padding: 12px 16px;
            border-radius: 20px;
            font-size: .975rem;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .msg.user .bubble {
            background: linear-gradient(180deg, var(--green-900) 0%, var(--forest) 100%);
            color: #fff;
            border: 1px solid rgba(187, 247, 208, .22);
            border-bottom-right-radius: 6px;
            box-shadow: 0 6px 18px rgba(5, 46, 22, .22);
            white-space: pre-wrap;
        }

        .msg.assistant .bubble {
            background: linear-gradient(180deg, rgba(255, 255, 255, .94) 0%, rgba(240, 253, 244, .9) 100%);
            color: var(--ink);
            border: 1px solid rgba(255, 255, 255, .7);
            border-top-left-radius: 6px;
            box-shadow: 0 8px 24px rgba(5, 46, 22, .12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .bubble > :first-child { margin-top: 0; }
        .bubble > :last-child { margin-bottom: 0; }
        .bubble p { margin: 0 0 .7em; }
        .bubble ul, .bubble ol { margin: 0 0 .7em; padding-left: 1.3em; }
        .bubble li { margin: .2em 0; }
        .bubble li::marker { color: var(--emerald); }
        .bubble h4 { margin: .9em 0 .4em; font-size: 1rem; font-weight: 600; color: var(--green-900); }
        .bubble strong { font-weight: 600; color: #0b2e18; }
        .bubble code {
            font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
            font-size: .875em;
            background: var(--mint-100);
            padding: .1em .35em;
            border-radius: 5px;
        }

        .msg.error .bubble {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            background: rgba(255, 255, 255, .94);
            color: #7f1d1d;
            border: 1px solid #fecaca;
            border-top-left-radius: 6px;
            box-shadow: 0 8px 24px rgba(127, 29, 29, .08);
        }

        .msg.error .icon {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #fee2e2;
            color: #b91c1c;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: .75rem;
            margin-top: 2px;
        }

        .thinking .bubble {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--ink-soft);
            font-size: .9rem;
        }

        .dots { display: inline-flex; gap: 4px; }
        .dots span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--emerald);
            animation: dot 1.2s ease-in-out infinite;
        }
        .dots span:nth-child(2) { animation-delay: .15s; }
        .dots span:nth-child(3) { animation-delay: .3s; }

        /* ---------- Composer ---------- */
        .composer-wrap {
            flex-shrink: 0;
            padding: 0 16px;
        }

        .composer {
            max-width: var(--content-width);
            margin: 0 auto;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            padding: 10px 10px 10px 22px;
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, .8);
            box-shadow: 0 24px 60px -12px rgba(5, 46, 22, .45), 0 2px 6px rgba(5, 46, 22, .08);
            transition: box-shadow .25s, transform .25s;
        }

        .composer:focus-within {
            box-shadow: 0 24px 60px -12px rgba(5, 46, 22, .5), 0 0 0 4px rgba(34, 197, 94, .28);
        }

        .composer textarea {
            flex: 1;
            min-height: 44px;
            max-height: 200px;
            padding: 11px 0;
            border: 0;
            outline: 0;
            resize: none;
            background: transparent;
            color: var(--ink);
            font: 400 1rem/1.5 var(--font-sans);
        }

        .composer textarea::placeholder { color: #7a8f81; }

        .send {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--emerald);
            color: #fff;
            cursor: pointer;
            transition: background .2s, transform .15s, opacity .2s;
        }

        .send svg { width: 20px; height: 20px; }
        .send:hover:not(:disabled) { background: var(--green-800); }
        .send:active:not(:disabled) { transform: scale(.94); }
        .send:focus-visible { outline: 2px solid var(--green-500); outline-offset: 2px; }
        .send:disabled { opacity: .4; cursor: not-allowed; }

        .disclaimer {
            max-width: var(--content-width);
            margin: 0 auto;
            text-align: center;
            font-size: .75rem;
            color: rgba(20, 83, 45, .72);
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height .4s var(--ease), opacity .3s, padding .4s var(--ease);
        }

        .sr-only {
            position: absolute;
            width: 1px; height: 1px;
            padding: 0; margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* ---------- Chat state ---------- */
        body.is-chat .stage { justify-content: flex-end; padding-bottom: 0; }

        body.is-chat .hero {
            opacity: 0;
            transform: translateY(-24px);
            max-height: 0;
            margin-bottom: 0;
            pointer-events: none;
        }

        body.is-chat .thread { flex-grow: 1; opacity: 1; }

        body.is-chat .disclaimer {
            max-height: 76px;
            opacity: 1;
            padding: 10px 0 max(14px, env(safe-area-inset-bottom));
        }

        /* ---------- Animations ---------- */
        @keyframes msg-in {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: none; }
        }

        @keyframes dot {
            0%, 80%, 100% { opacity: .25; transform: translateY(0); }
            40% { opacity: 1; transform: translateY(-3px); }
        }

        @media (max-width: 560px) {
            .header { padding-top: 16px; padding-bottom: 16px; }
            .brand { font-size: .95rem; }
            .bubble { max-width: 88%; }
            .avatar { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <div class="bg" aria-hidden="true"></div>
    <canvas id="particles" aria-hidden="true"></canvas>

    <div class="app">
        <header class="header">
            <a href="{{ request()->getBaseUrl() ?: '/' }}" class="brand" aria-label="Tanzania Maize AI home">
                <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path d="M16 4.5c4.2 3 5.8 7.2 5.8 11.8S19.8 24.8 16 27c-3.8-2.2-5.8-6.1-5.8-10.7S11.8 7.5 16 4.5z" fill="#facc15"/>
                    <path d="M16 6.5v19M13 10.5c2 .8 4 .8 6 0M12.4 14.5c2.4.9 4.8.9 7.2 0M12.4 18.5c2.4.9 4.8.9 7.2 0M13 22.3c2 .8 4 .8 6 0" stroke="#ca8a04" stroke-width="1" stroke-linecap="round"/>
                    <path d="M16 27.5c-5.4-.9-9.4-5.1-10.5-10.6 3.6 1.5 7.2 4.9 10.5 10.6z" fill="#4ade80"/>
                    <path d="M16 27.5c5.4-.9 9.4-5.1 10.5-10.6-3.6 1.5-7.2 4.9-10.5 10.6z" fill="#22c55e"/>
                </svg>
                <span>Tanzania Maize AI</span>
            </a>

            <button type="button" class="new-chat" id="newChat">
                <span aria-hidden="true">+</span> New Chat
            </button>
        </header>

        <main class="stage">
            <section class="hero" id="hero">
                <h1>
                    <span class="line">Maize farming,</span>
                    <span class="line"><em>powered by AI</em></span>
                </h1>
                <p>Ask about maize varieties, planting seasons, pests, soils, and storage across Tanzania.</p>
            </section>

            <section class="thread" id="thread" aria-live="polite" aria-label="Conversation">
                <div class="thread-inner" id="threadInner"></div>
            </section>

            <div class="composer-wrap">
                <form class="composer" id="composer" novalidate>
                    <label for="question" class="sr-only">Ask your maize farming question</label>
                    <textarea
                        id="question"
                        name="question"
                        rows="1"
                        maxlength="5000"
                        placeholder="Ask your maize farming question..."
                        autocomplete="off"
                    ></textarea>
                    <button type="submit" class="send" id="sendBtn" aria-label="Send question" disabled>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 19V5M5 12l7-7 7 7"/>
                        </svg>
                    </button>
                </form>
                <p class="disclaimer">AI advice can be wrong. Confirm important decisions with your local extension officer.</p>
            </div>
        </main>
    </div>

    <template id="assistantAvatar">
        <div class="avatar" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none">
                <path d="M16 4.5c4.2 3 5.8 7.2 5.8 11.8S19.8 24.8 16 27c-3.8-2.2-5.8-6.1-5.8-10.7S11.8 7.5 16 4.5z" fill="#facc15"/>
                <path d="M16 27.5c-5.4-.9-9.4-5.1-10.5-10.6 3.6 1.5 7.2 4.9 10.5 10.6z" fill="#4ade80"/>
                <path d="M16 27.5c5.4-.9 9.4-5.1 10.5-10.6-3.6 1.5-7.2 4.9-10.5 10.6z" fill="#16a34a"/>
            </svg>
        </div>
    </template>

    <script>
    (() => {
        'use strict';

        const LEGACY_STORAGE_KEY = 'maize_ai_conversation_uuid';
        const BASE_PATH = @json(request()->getBaseUrl());
        const ASK_URL = `${BASE_PATH}/api/maize/ask`;
        const HISTORY_URL = `${BASE_PATH}/api/maize/history`;
        const NEW_CHAT_URL = `${BASE_PATH}/api/maize/new`;
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const REQUEST_TIMEOUT_MS = 100000;
        const UUID_RE = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i;

        const body = document.body;
        const thread = document.getElementById('thread');
        const threadInner = document.getElementById('threadInner');
        const form = document.getElementById('composer');
        const input = document.getElementById('question');
        const sendBtn = document.getElementById('sendBtn');
        const newChatBtn = document.getElementById('newChat');
        const avatarTpl = document.getElementById('assistantAvatar');

        let pending = false;
        let generation = 0;     // bumps on "New Chat" so stale responses are ignored
        let controller = null;  // AbortController for the in-flight request

        let activeUuid = @json($activeConversationUuid ?? null);
        let forceNewChat = false;

        // Remove any legacy localStorage UUID from older versions so old chats never auto-load.
        try { localStorage.removeItem(LEGACY_STORAGE_KEY); } catch {}

        /* ---------- Rendering helpers ---------- */
        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderInline(text) {
            return text.split(/(`[^`]+`)/g).map((part) => {
                if (part.startsWith('`') && part.endsWith('`') && part.length >= 2) {
                    return `<code>${part.slice(1, -1)}</code>`;
                }
                return part
                    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                    .replace(/__(.+?)__/g, '<strong>$1</strong>')
                    .replace(/(^|[^*])\*(?!\s)([^*]+?)\*(?!\*)/g, '$1<em>$2</em>');
            }).join('');
        }

        // Minimal, safe Markdown → HTML (input is escaped first).
        function renderMarkdown(text) {
            const lines = escapeHtml(text).replace(/\r\n?/g, '\n').split('\n');
            let html = '';
            let para = [];
            let listType = null;

            const flushPara = () => {
                if (para.length) {
                    html += '<p>' + para.map(renderInline).join('<br>') + '</p>';
                    para = [];
                }
            };
            const closeList = () => {
                if (listType) { html += `</${listType}>`; listType = null; }
            };
            const openList = (type) => {
                if (listType !== type) { closeList(); html += `<${type}>`; listType = type; }
            };

            for (const raw of lines) {
                const line = raw.trimEnd();
                let m;

                if (!line.trim()) { flushPara(); closeList(); continue; }

                if ((m = line.match(/^\s*#{1,6}\s+(.*)$/))) {
                    flushPara(); closeList();
                    html += `<h4>${renderInline(m[1])}</h4>`;
                } else if ((m = line.match(/^\s*[-*•]\s+(.*)$/))) {
                    flushPara(); openList('ul');
                    html += `<li>${renderInline(m[1])}</li>`;
                } else if ((m = line.match(/^\s*\d+[.)]\s+(.*)$/))) {
                    flushPara(); openList('ol');
                    html += `<li>${renderInline(m[1])}</li>`;
                } else {
                    closeList();
                    para.push(line);
                }
            }
            flushPara();
            closeList();
            return html;
        }

        function scrollToBottom() {
            requestAnimationFrame(() => { thread.scrollTop = thread.scrollHeight; });
        }

        function createRow(kind) {
            const row = document.createElement('div');
            row.className = `msg ${kind}`;
            if (kind !== 'user') row.appendChild(avatarTpl.content.cloneNode(true));
            const bubble = document.createElement('div');
            bubble.className = 'bubble';
            row.appendChild(bubble);
            return { row, bubble };
        }

        function addMessage(role, text) {
            const isUser = role === 'user';
            const { row, bubble } = createRow(isUser ? 'user' : 'assistant');
            if (isUser) {
                bubble.textContent = text;
            } else {
                bubble.innerHTML = renderMarkdown(text);
            }
            threadInner.appendChild(row);
            scrollToBottom();
            return row;
        }

        function addThinking(label = 'Thinking...') {
            const { row, bubble } = createRow('assistant thinking');
            bubble.innerHTML = '<span class="dots" aria-hidden="true"><span></span><span></span><span></span></span>';
            bubble.appendChild(document.createTextNode(label));
            threadInner.appendChild(row);
            scrollToBottom();
            return row;
        }

        function addError(text) {
            const { row, bubble } = createRow('error');
            row.setAttribute('role', 'alert');
            const icon = document.createElement('span');
            icon.className = 'icon';
            icon.textContent = '!';
            const msg = document.createElement('span');
            msg.textContent = text;
            bubble.append(icon, msg);
            threadInner.appendChild(row);
            scrollToBottom();
            return row;
        }

        /* ---------- View state ---------- */
        function setChatView(on) {
            body.classList.toggle('is-chat', on);
        }

        function updateSendState() {
            sendBtn.disabled = pending || input.value.trim().length === 0;
        }

        function autosize() {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 200) + 'px';
        }

        function setInput(value) {
            input.value = value;
            autosize();
            updateSendState();
        }

        /* ---------- Networking ---------- */
        async function request(url, options = {}) {
            controller = new AbortController();
            const timer = setTimeout(() => controller.abort('timeout'), REQUEST_TIMEOUT_MS);
            try {
                const res = await fetch(url, {
                    ...options,
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(CSRF_TOKEN ? { 'X-CSRF-TOKEN': CSRF_TOKEN } : {}),
                        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                        ...(options.headers || {}),
                    },
                });
                let data = null;
                try { data = await res.json(); } catch { data = null; }
                return { res, data };
            } finally {
                clearTimeout(timer);
            }
        }

        function postAsk(question, uuid, isNewChat = false) {
            return request(ASK_URL, {
                method: 'POST',
                body: JSON.stringify({
                    question,
                    conversation_uuid: uuid || null,
                    new_chat: Boolean(isNewChat),
                }),
            });
        }

        function firstValidationError(data) {
            if (data && data.errors) {
                const first = Object.values(data.errors)[0];
                if (Array.isArray(first) && first.length) return first[0];
            }
            return data && data.message ? data.message : null;
        }

        function errorMessageFor(res, data) {
            const status = res.status;

            if (status === 429) {
                const retry = parseInt(res.headers.get('Retry-After') || '', 10);
                const wait = Number.isFinite(retry) && retry > 0
                    ? `about ${retry} second${retry === 1 ? '' : 's'}`
                    : 'a minute';
                return `You're asking questions too quickly. Please wait ${wait} and try again.`;
            }

            if (status === 422) {
                return firstValidationError(data) || 'Please check your question and try again.';
            }

            if (status >= 500) {
                // Only show messages written by our controller (success === false), never raw server errors.
                if (data && data.success === false && data.message) return data.message;
                return 'The AI service is having trouble right now. Please try again in a moment.';
            }

            if (data && data.success === false && data.message) return data.message;
            return `Something went wrong (error ${status}). Please try again.`;
        }

        /* ---------- Actions ---------- */
        async function sendQuestion(question) {
            const gen = generation;
            pending = true;
            updateSendState();
            setChatView(true);

            addMessage('user', question);
            const thinking = addThinking();

            try {
                const startFresh = forceNewChat;
                forceNewChat = false;
                let uuid = startFresh ? null : activeUuid;
                let { res, data } = await postAsk(question, uuid, startFresh);
                if (gen !== generation) return;

                // Saved conversation no longer exists on the server: start fresh and retry once.
                if (res.status === 422 && data && data.errors && data.errors.conversation_uuid && uuid) {
                    activeUuid = null;
                    ({ res, data } = await postAsk(question, null, true));
                    if (gen !== generation) return;
                }

                if (data && typeof data.conversation_uuid === 'string' && UUID_RE.test(data.conversation_uuid)) {
                    activeUuid = data.conversation_uuid;
                }

                thinking.remove();

                if (res.ok && data && data.success && typeof data.answer === 'string') {
                    addMessage('assistant', data.answer);
                } else {
                    addError(errorMessageFor(res, data));
                    if (!input.value.trim()) setInput(question);
                }
            } catch (err) {
                if (gen !== generation) return;
                thinking.remove();
                const timedOut = controller && controller.signal.aborted;
                addError(timedOut
                    ? 'The request took too long. Please try again.'
                    : 'Network error. Please check your internet connection and try again.');
                if (!input.value.trim()) setInput(question);
            } finally {
                if (gen === generation) {
                    pending = false;
                    controller = null;
                    updateSendState();
                    input.focus({ preventScroll: true });
                }
            }
        }

        async function loadHistory() {
            const uuid = activeUuid;
            if (!uuid) return;
            if (!UUID_RE.test(uuid)) { activeUuid = null; return; }

            const gen = generation;
            pending = true;
            updateSendState();
            setChatView(true);
            const loading = addThinking('Loading your conversation...');

            try {
                const { res, data } = await request(`${HISTORY_URL}/${encodeURIComponent(uuid)}`);
                if (gen !== generation) return;
                loading.remove();

                if (res.status === 404) {
                    activeUuid = null;
                    setChatView(false);
                    return;
                }

                if (!res.ok || !data || !data.success || !Array.isArray(data.messages)) {
                    addError('We couldn\'t load your previous conversation. Please try again later, or start a New Chat.');
                    return;
                }

                if (data.messages.length === 0) {
                    setChatView(false);
                    return;
                }

                thread.style.scrollBehavior = 'auto';
                for (const m of data.messages) {
                    addMessage(m.role === 'assistant' ? 'assistant' : 'user', m.message || '');
                }
                scrollToBottom();
                requestAnimationFrame(() => { thread.style.scrollBehavior = ''; });
            } catch {
                if (gen !== generation) return;
                loading.remove();
                addError('Network error while loading your conversation. Check your connection, or start a New Chat.');
            } finally {
                if (gen === generation) {
                    pending = false;
                    controller = null;
                    updateSendState();
                }
            }
        }

        function newChat() {
            generation++;
            if (controller) { controller.abort(); controller = null; }
            activeUuid = null;
            forceNewChat = true;
            fetch(NEW_CHAT_URL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(CSRF_TOKEN ? { 'X-CSRF-TOKEN': CSRF_TOKEN } : {}),
                },
            }).catch(() => {});
            pending = false;
            setInput('');
            setChatView(false);

            const gen = generation;
            setTimeout(() => {
                if (gen === generation && !body.classList.contains('is-chat')) threadInner.replaceChildren();
            }, 500);

            input.focus({ preventScroll: true });
        }

        /* ---------- Events ---------- */
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const question = input.value.trim();
            if (pending || !question) return;

            // A new conversation after "New Chat" starts with a clean thread.
            if (!body.classList.contains('is-chat')) threadInner.replaceChildren();

            setInput('');
            sendQuestion(question);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
                e.preventDefault();
                if (typeof form.requestSubmit === 'function') form.requestSubmit();
                else form.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        });

        input.addEventListener('input', () => { autosize(); updateSendState(); });
        newChatBtn.addEventListener('click', newChat);

        loadHistory();
        input.focus({ preventScroll: true });
    })();

    /* ---------- Background particles ---------- */
    (() => {
        const canvas = document.getElementById('particles');
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let particles = [];
        let width = 0, height = 0, dpr = 1, raf = null;

        function resize() {
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = canvas.clientWidth;
            height = canvas.clientHeight;
            canvas.width = width * dpr;
            canvas.height = height * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            const count = Math.round(Math.min(90, (width * height) / 14000));
            particles = Array.from({ length: count }, () => ({
                x: Math.random() * width,
                y: Math.random() * height,
                r: Math.random() * 1.4 + 0.4,
                vx: (Math.random() - 0.5) * 0.08,
                vy: -(Math.random() * 0.12 + 0.03),
                a: Math.random() * 0.5 + 0.15,
                phase: Math.random() * Math.PI * 2,
                green: Math.random() < 0.45,
            }));
        }

        function draw(t = 0) {
            ctx.clearRect(0, 0, width, height);
            for (const p of particles) {
                if (!reduceMotion) {
                    p.x += p.vx;
                    p.y += p.vy;
                    if (p.y < -4) { p.y = height + 4; p.x = Math.random() * width; }
                    if (p.x < -4) p.x = width + 4;
                    if (p.x > width + 4) p.x = -4;
                }
                const twinkle = reduceMotion ? 1 : 0.65 + 0.35 * Math.sin(t / 1400 + p.phase);
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = p.green
                    ? `rgba(187, 247, 208, ${p.a * twinkle})`
                    : `rgba(255, 255, 255, ${p.a * twinkle})`;
                ctx.shadowColor = 'rgba(187, 247, 208, .6)';
                ctx.shadowBlur = p.r * 4;
                ctx.fill();
            }
            if (!reduceMotion) raf = requestAnimationFrame(draw);
        }

        resize();
        draw();

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                cancelAnimationFrame(raf);
                resize();
                draw();
            }, 150);
        });

        document.addEventListener('visibilitychange', () => {
            if (reduceMotion) return;
            if (document.hidden) cancelAnimationFrame(raf);
            else raf = requestAnimationFrame(draw);
        });
    })();
    </script>
</body>
</html>
