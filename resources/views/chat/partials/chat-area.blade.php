@php
    $user = auth()->user();
    if ($user->isStudent()) {
        $recipient = $conversation->instructor ?? $conversation->admin;
    } elseif ($user->isInstructor()) {
        $recipient = $conversation->user ?? $conversation->admin;
    } else {
        $recipient = $conversation->user ?? $conversation->instructor;
    }
@endphp

<style>
    /* All prefixed cmsg- to avoid conflicts */
    #caRoot {
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        background: #fff;
    }

    /* Header */
    .ca-hdr {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 17px;
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        flex-shrink: 0;
    }

    .ca-hdr-l {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ca-hdr-av {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ede9fe;
    }

    .ca-hdr-name {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
        line-height: 1.3;
    }

    .ca-hdr-role {
        font-size: 11px;
        font-weight: 400;
        color: #6c757d;
    }

    .ca-online {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 2px;
    }

    .ca-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .ca-dot.on {
        background: #22c55e;
        animation: caPulse 1.5s infinite;
    }

    .ca-dot.off {
        background: #9ca3af;
    }

    .ca-online-txt {
        font-size: 11px;
        color: #6c757d;
    }

    @keyframes caPulse {

        0%,
        100% {
            opacity: .5;
            transform: scale(.8)
        }

        50% {
            opacity: 1;
            transform: scale(1)
        }
    }

    .ca-back-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #e9ecef;
        background: #f8f9fa;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        color: #6c757d;
    }

    .ca-back-btn:hover {
        background: #ede9fe;
        color: #6C3EF4;
    }

    /* Admin badge strip */
    .ca-admin-strip {
        background: #f0ecff;
        border-bottom: 1px solid #ddd6fe;
        padding: 7px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
        font-size: 12px;
        color: #6C3EF4;
    }

    .ca-toggle-btn {
        padding: 4px 14px;
        border-radius: 20px;
        border: 1px solid #6C3EF4;
        background: #fff;
        color: #6C3EF4;
        font-size: 11px;
        cursor: pointer;
        transition: all .2s;
    }

    .ca-toggle-btn:hover {
        background: #6C3EF4;
        color: #fff;
    }

    /* Reply bar */
    .ca-reply-bar {
        display: none;
        background: #f5f3ff;
        border-left: 3px solid #6C3EF4;
        padding: 9px 14px;
        margin: 0 14px 5px;
        border-radius: 10px;
        flex-shrink: 0;
        font-size: 12px;
    }

    .ca-reply-x {
        float: right;
        background: none;
        border: none;
        color: #dc3545;
        cursor: pointer;
        font-size: 14px;
        line-height: 1;
        padding: 0;
    }

    /* Scroll */
    #caScroll {
        flex: 1;
        overflow-y: auto;
        padding: 16px 13px;
        display: flex;
        flex-direction: column;
        gap: 13px;
        background: #f8f7ff;
    }

    /* File preview bar */
    #caFileBar {
        display: none;
        flex-wrap: wrap;
        gap: 8px;
        padding: 8px 13px;
        background: #f0ecff;
        border-top: 1px solid #ddd6fe;
        flex-shrink: 0;
    }

    .ca-pi {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        border: 1px solid #c4b5fd;
        border-radius: 10px;
        padding: 5px 28px 5px 8px;
        font-size: 11px;
        max-width: 180px;
    }

    .ca-pi img {
        width: 34px;
        height: 34px;
        object-fit: cover;
        border-radius: 6px;
    }

    .ca-pi-name {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100px;
    }

    .ca-pi-rm {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #dc3545;
        cursor: pointer;
        font-size: 12px;
        padding: 0;
        line-height: 1;
    }

    /* Input area */
    .ca-input {
        display: flex;
        flex-direction: column;
        background: #fff;
        border-top: 1px solid #e9ecef;
        padding: 10px 12px 12px;
        flex-shrink: 0;
        position: relative;
    }

    .ca-input-row {
        display: flex;
        align-items: flex-end;
        gap: 7px;
    }

    .ca-ic {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid #e9ecef;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        font-size: 15px;
        color: #6c757d;
        transition: .2s;
    }

    .ca-ic:hover {
        background: #ede9fe;
        color: #6C3EF4;
        border-color: #c4b5fd;
    }

    #caTa {
        flex: 1;
        border: 1px solid #e9ecef;
        border-radius: 22px;
        padding: 9px 15px;
        font-size: 14px;
        resize: none;
        overflow: hidden;
        min-height: 42px;
        max-height: 120px;
        outline: none;
        transition: border-color .2s;
        background: #f8f7ff;
        font-family: inherit;
    }

    #caTa:focus {
        border-color: #6C3EF4;
        background: #fff;
    }

    #caSend {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #6C3EF4, #5328D4);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        font-size: 15px;
        transition: transform .15s, box-shadow .15s;
        box-shadow: 0 3px 10px rgba(108, 62, 244, .35);
    }

    #caSend:hover {
        transform: scale(1.07);
    }

    #caSend:disabled {
        opacity: .6;
        transform: none;
        cursor: not-allowed;
    }

    /* Emoji */
    #caEmoji {
        position: absolute;
        bottom: 66px;
        left: 12px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .13);
        padding: 10px;
        display: none;
        z-index: 300;
        width: 270px;
    }

    .ca-eg {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 4px;
    }

    .ca-eb {
        font-size: 20px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 5px;
        border-radius: 8px;
    }

    .ca-eb:hover {
        background: #f0ecff;
    }

    /* Messages */
    .cmsg-wrapper {
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .cmsg-sent {
        align-items: flex-end;
    }

    .cmsg-received {
        align-items: flex-start;
    }

    .cmsg-actions {
        position: absolute;
        top: -35px;
        background: #fff;
        border-radius: 20px;
        padding: 5px 11px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, .12);
        display: none;
        gap: 8px;
        z-index: 50;
        white-space: nowrap;
    }

    .cmsg-sent .cmsg-actions {
        right: 0;
    }

    .cmsg-received .cmsg-actions {
        left: 0;
    }

    .cmsg-wrapper:hover .cmsg-actions {
        display: flex;
    }

    .cmsg-actions button {
        background: none;
        border: none;
        font-size: 11px;
        cursor: pointer;
        padding: 3px 8px;
        border-radius: 6px;
        color: #6C3EF4;
    }

    .cmsg-actions button.del {
        color: #dc3545;
    }

    .cmsg-actions button:hover {
        background: #f0ecff;
    }

    .cmsg-actions button.del:hover {
        background: #fff0f0;
    }

    .cmsg-bubble {
        max-width: 72%;
        padding: 10px 14px;
        border-radius: 20px;
        word-break: break-word;
    }

    .cmsg-sent-bubble {
        background: linear-gradient(135deg, #6C3EF4, #5328D4);
        color: #fff;
        border-bottom-right-radius: 4px;
    }

    .cmsg-recv-bubble {
        background: #fff;
        border: 1px solid #e9ecef;
        color: #222;
        border-bottom-left-radius: 4px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
    }

    .cmsg-who {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
        flex-wrap: wrap;
    }

    .cmsg-av {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        object-fit: cover;
    }

    .cmsg-name {
        font-size: 11px;
        font-weight: 700;
    }

    .cmsg-role,
    .cmsg-you {
        font-size: 10px;
        opacity: .75;
    }

    .cmsg-sent-bubble .cmsg-name {
        color: rgba(255, 255, 255, .95);
    }

    .cmsg-sent-bubble .cmsg-role,
    .cmsg-sent-bubble .cmsg-you {
        color: rgba(255, 255, 255, .7);
    }

    .cmsg-recv-bubble .cmsg-name,
    .cmsg-recv-bubble .cmsg-role {
        color: #6C3EF4;
    }

    .cmsg-quote {
        background: rgba(0, 0, 0, .07);
        padding: 5px 10px;
        border-radius: 8px;
        border-left: 2px solid #6C3EF4;
        font-size: 11px;
        margin-bottom: 7px;
        opacity: .85;
    }

    .cmsg-sent-bubble .cmsg-quote {
        background: rgba(255, 255, 255, .18);
        border-left-color: rgba(255, 255, 255, .7);
    }

    .cmsg-txt {
        font-size: 13px;
        line-height: 1.55;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .cmsg-time {
        font-size: 10px;
        margin-top: 5px;
        opacity: .65;
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .cmsg-atts {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-top: 8px;
    }

    /* Image attachment */
    .cmsg-img-box {
        border-radius: 12px;
        overflow: hidden;
        cursor: zoom-in;
        max-width: 240px;
        background: rgba(0, 0, 0, .06);
        line-height: 0;
        position: relative;
    }

    .cmsg-img-box.broken {
        background: #f3f4f6;
        padding: 16px;
        border-radius: 12px;
    }

    .cmsg-img {
        width: 100%;
        max-height: 210px;
        object-fit: cover;
        display: block;
        border-radius: 12px;
        transition: opacity .2s;
    }

    .cmsg-img:hover {
        opacity: .88;
    }

    .cmsg-img-broken-msg {
        display: none;
        font-size: 12px;
        color: #999;
        text-align: center;
        padding: 12px;
    }

    .cmsg-img-box.broken .cmsg-img-broken-msg {
        display: block;
    }

    .cmsg-dl-img {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 20px;
        text-decoration: none !important;
        margin-top: 4px;
    }

    .cmsg-dl-img.sent {
        background: rgba(255, 255, 255, .22);
        color: #fff;
    }

    .cmsg-dl-img.recv {
        background: rgba(108, 62, 244, .1);
        color: #6C3EF4;
        border: 1px solid rgba(108, 62, 244, .18);
    }

    .cmsg-dl-img:hover {
        opacity: .82;
    }

    /* File card */
    .cmsg-file {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 12px;
        min-width: 180px;
        max-width: 270px;
    }

    .cmsg-file-s {
        background: rgba(255, 255, 255, .18);
        border: 1px solid rgba(255, 255, 255, .28);
    }

    .cmsg-file-r {
        background: rgba(108, 62, 244, .06);
        border: 1px solid rgba(108, 62, 244, .15);
    }

    .cmsg-ficon {
        font-size: 22px;
        flex-shrink: 0;
    }

    .cmsg-finfo {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .cmsg-fname {
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cmsg-file-s .cmsg-fname {
        color: #fff;
    }

    .cmsg-fsize {
        font-size: 10px;
        opacity: .65;
        margin-top: 1px;
    }

    .cmsg-fdl {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        flex-shrink: 0;
        font-size: 13px;
        transition: all .2s;
    }

    .cmsg-fdl.s {
        background: rgba(255, 255, 255, .2);
        color: #fff;
    }

    .cmsg-fdl.s:hover {
        background: rgba(255, 255, 255, .35);
    }

    .cmsg-fdl.r {
        background: rgba(108, 62, 244, .12);
        color: #6C3EF4;
    }

    .cmsg-fdl.r:hover {
        background: rgba(108, 62, 244, .22);
    }

    /* Lightbox */
    #caLb {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .88);
        z-index: 9999;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    #caLb.open {
        display: flex;
    }

    #caLb img {
        max-width: 90vw;
        max-height: 78vh;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .5);
        object-fit: contain;
    }

    .ca-lb-x {
        position: absolute;
        top: 16px;
        right: 20px;
        color: #fff;
        font-size: 28px;
        cursor: pointer;
        background: none;
        border: none;
        opacity: .8;
        line-height: 1;
    }

    .ca-lb-x:hover {
        opacity: 1;
    }

    .ca-lb-fn {
        color: rgba(255, 255, 255, .75);
        font-size: 12px;
        margin-top: 12px;
        word-break: break-all;
        max-width: 80vw;
        text-align: center;
    }

    .ca-lb-dl {
        color: #fff;
        font-size: 13px;
        text-decoration: none;
        background: rgba(255, 255, 255, .12);
        padding: 6px 18px;
        border-radius: 20px;
        margin-top: 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .ca-lb-dl:hover {
        background: rgba(255, 255, 255, .22);
        color: #fff;
    }

    @media(max-width:768px) {
        .cmsg-bubble {
            max-width: 88%;
        }

        #caScroll {
            padding: 11px 9px;
        }

        .cmsg-img-box {
            max-width: 196px;
        }

        .cmsg-file {
            min-width: 148px;
        }
    }
</style>

{{-- Lightbox --}}
<div id="caLb">
    <button class="ca-lb-x" onclick="cmsgLbClose()"><i class="fas fa-times"></i></button>
    <img id="caLbImg" src="" alt="">
    <div class="ca-lb-fn" id="caLbName"></div>
    <a id="caLbDl" href="#" class="ca-lb-dl"><i class="fas fa-download"></i> Download</a>
</div>

<div id="caRoot">

    {{-- Header --}}
    <div class="ca-hdr">
        <div class="ca-hdr-l">
            <button id="caBackBtn" class="ca-back-btn"><i class="fas fa-arrow-left"></i></button>
            @php
                $rl =
                    ['admin' => 'Admin', 'instructor' => 'Instructor', 'student' => 'Student'][
                        $recipient->role ?? ''
                    ] ?? '';
            @endphp
            <img class="ca-hdr-av" src="{{ $recipient->avatar_url ?? asset('assets/images/default-avatar.svg') }}"
                alt="">
            <div>
                <p class="ca-hdr-name">
                    {{ $recipient->name ?? 'Support' }}
                    <span class="ca-hdr-role">({{ $rl }})</span>
                </p>
                <div class="ca-online">
                    <span class="ca-dot {{ $recipient && $recipient->is_online ? 'on' : 'off' }}"></span>
                    <span class="ca-online-txt">{{ $recipient && $recipient->is_online ? 'Online' : 'Offline' }}</span>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-{{ $conversation->status == 'open' ? 'success' : 'secondary' }}" id="caStatusBadge">
                {{ ucfirst($conversation->status) }}
            </span>
            @if (auth()->user()->isAdmin())
                <button class="ca-toggle-btn" id="caToggleBtn" onclick="caToggleStatus({{ $conversation->id }})">
                    {{ $conversation->status == 'open' ? 'Close' : 'Reopen' }}
                </button>
            @endif
        </div>
    </div>

    {{-- Admin info strip --}}
    @if (auth()->user()->isAdmin())
        <div class="ca-admin-strip">
            <span>
                <i class="fas fa-eye me-1"></i>
                Viewing: <strong>{{ $conversation->user?->name ?? '?' }}</strong>
                ↔ <strong>{{ $conversation->instructor?->name ?? 'Admin' }}</strong>
                @if ($conversation->subject)
                    &nbsp;·&nbsp; Subject: {{ $conversation->subject }}
                @endif
            </span>
        </div>
    @endif

    {{-- Reply bar --}}
    <div class="ca-reply-bar" id="caReplyBar">
        <button class="ca-reply-x" onclick="caReplyCancel()"><i class="fas fa-times"></i></button>
        <i class="fas fa-reply me-1" style="color:#6C3EF4;"></i>
        Replying to <strong id="caReplyName"></strong>
        <div style="font-size:11px;color:#888;margin-top:2px;" id="caReplyPrev"></div>
    </div>

    {{-- Messages --}}
    <div id="caScroll">
        @foreach ($conversation->messages as $msg)
            @include('chat.partials.message', ['msg' => $msg])
        @endforeach
    </div>

    {{-- File preview --}}
    <div id="caFileBar"></div>

    {{-- Input --}}
    <div class="ca-input">
        <div class="ca-input-row">
            <button class="ca-ic" id="caEmojiBtn" title="Emoji"><i class="far fa-smile-wink"></i></button>
            <button class="ca-ic" id="caAttBtn" title="Attach file"><i class="fas fa-paperclip"></i></button>
            <input type="file" id="caFileInp" multiple
                accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip,.rar" style="display:none;">
            <textarea id="caTa" rows="1" placeholder="Type a message…"></textarea>
            <button id="caSend"><i class="fas fa-paper-plane"></i></button>
        </div>
        <div id="caEmoji">
            <div class="ca-eg" id="caEG"></div>
        </div>
    </div>
</div>

<script>
    (function() {
        // ── URLs ────────────────────────────────────────────────────────────
        const URL_SEND = '{{ route('chat.send') }}';
        const URL_CONV = '{{ route('chat.conversation', $conversation->id) }}';
        const URL_EDIT_BASE = '{{ route('chat.message.edit', ['id' => 0]) }}'.replace('/0', '');
        const URL_DEL_BASE = '{{ route('chat.message.delete', ['id' => 0]) }}'.replace('/0', '');
        const URL_TOGGLE =
            '{{ auth()->user()->isAdmin() ? route('admin.chat.toggle', ['id' => $conversation->id]) : '' }}';
        const CONV_ID = {{ $conversation->id }};
        const _T = '{{ csrf_token() }}';
        let replyId = null,
            files = [];

        // ── Scroll ──────────────────────────────────────────────────────────
        const scroll = () => {
            const el = document.getElementById('caScroll');
            if (el) el.scrollTop = el.scrollHeight;
        };
        scroll();

        // ── Mobile back ─────────────────────────────────────────────────────
        const syncBack = () => {
            const b = document.getElementById('caBackBtn');
            if (b) b.style.display = window.innerWidth <= 768 ? 'flex' : 'none';
        };
        syncBack();
        window.addEventListener('resize', syncBack);
        document.getElementById('caBackBtn').onclick = () => {
            ['chatSidebar', 'admSidebar'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.classList.add('show');
            });
            ['sidebarOverlay', 'admOverlay'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.display = 'block';
                    el.classList.add('show');
                }
            });
        };

        // ── Textarea auto-grow ──────────────────────────────────────────────
        const ta = document.getElementById('caTa');
        ta.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // ── File attach ─────────────────────────────────────────────────────
        document.getElementById('caAttBtn').onclick = () => document.getElementById('caFileInp').click();
        document.getElementById('caFileInp').addEventListener('change', function() {
            Array.from(this.files).forEach(f => {
                if (files.length >= 5) {
                    alert('Max 5 files.');
                    return;
                }
                if (f.size > 10 * 1024 * 1024) {
                    alert(f.name + ' > 10 MB');
                    return;
                }
                files.push(f);
            });
            renderPrev();
            this.value = '';
        });

        function renderPrev() {
            const bar = document.getElementById('caFileBar');
            bar.innerHTML = '';
            if (!files.length) {
                bar.style.display = 'none';
                return;
            }
            bar.style.display = 'flex';
            files.forEach((f, i) => {
                const d = document.createElement('div');
                d.className = 'ca-pi';
                d.innerHTML = (f.type.startsWith('image/') ? `<img src="${URL.createObjectURL(f)}">` :
                        `<i class="fas fa-file fa-lg" style="color:#8b5cf6;"></i>`) +
                    `<span class="ca-pi-name">${esc(f.name)}</span>` +
                    `<button class="ca-pi-rm" onclick="caRmFile(${i})"><i class="fas fa-times"></i></button>`;
                bar.appendChild(d);
            });
        }
        window.caRmFile = i => {
            files.splice(i, 1);
            renderPrev();
        };

        // ── Send ────────────────────────────────────────────────────────────
        function doSend() {
            const txt = ta.value.trim();
            if (!txt && !files.length) return;
            const fd = new FormData();
            fd.append('_token', _T);
            fd.append('conversation_id', CONV_ID);
            fd.append('message', txt);
            if (replyId) fd.append('parent_id', replyId);
            files.forEach(f => fd.append('attachments[]', f));
            const btn = document.getElementById('caSend');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            fetch(URL_SEND, {
                    method: 'POST',
                    body: fd
                })
                .then(r => {
                    if (!r.ok) return r.json().then(e => {
                        throw new Error(e.message || 'HTTP ' + r
                            .status);
                    });
                    return r.json();
                })
                .then(res => {
                    if (res.success) {
                        document.getElementById('caScroll').insertAdjacentHTML('beforeend', res.message_html);
                        ta.value = '';
                        ta.style.height = 'auto';
                        replyId = null;
                        files = [];
                        renderPrev();
                        document.getElementById('caReplyBar').style.display = 'none';
                        scroll();
                    } else {
                        alert(res.message || 'Failed to send.');
                    }
                })
                .catch(e => alert('Error: ' + e.message))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i>';
                });
        }
        document.getElementById('caSend').onclick = doSend;
        ta.addEventListener('keydown', e => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                doSend();
            }
        });

        // ── Edit ────────────────────────────────────────────────────────────
        window.editMsg = (id, old) => {
            const n = prompt('Edit message:', old);
            if (!n || n === old) return;

            fetch(URL_EDIT_BASE + id, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': _T,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        message: n
                    })
                })
                .then(r => {
                    if (!r.ok) {
                        return r.text().then(text => {
                            throw new Error('Server returned: ' + text.substring(0, 100));
                        });
                    }
                    return r.json();
                })
                .then(res => {
                    if (res.success) {
                        const el = document.querySelector(`.cmsg-wrapper[data-id="${id}"] .cmsg-txt`);
                        if (el) el.innerHTML = res.new_message;
                        const timeEl = document.querySelector(`.cmsg-wrapper[data-id="${id}"] .cmsg-time`);
                        if (timeEl && !timeEl.innerHTML.includes('(edited)')) {
                            timeEl.innerHTML = timeEl.innerHTML + ' <span>(edited)</span>';
                        }
                    } else {
                        alert(res.message || 'Edit failed.');
                    }
                })
                .catch(e => {
                    console.error('Edit error:', e);
                    alert('Edit failed: ' + e.message);
                });
        };

        // ── Delete ──────────────────────────────────────────────────────────
        window.deleteMsg = id => {
            if (!confirm('Delete this message?')) return;

            fetch(URL_DEL_BASE + id, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': _T,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                .then(r => {
                    if (!r.ok) {
                        return r.text().then(text => {
                            throw new Error('Server returned: ' + text.substring(0, 100));
                        });
                    }
                    return r.json();
                })
                .then(res => {
                    if (res.success) {
                        const el = document.querySelector(`.cmsg-wrapper[data-id="${id}"]`);
                        if (el) {
                            el.style.opacity = '0';
                            el.style.transition = 'opacity .3s';
                            setTimeout(() => el.remove(), 300);
                        }
                    } else {
                        alert(res.message || 'Delete failed.');
                    }
                })
                .catch(e => {
                    console.error('Delete error:', e);
                    alert('Delete failed: ' + e.message);
                });
        };

        // ── Reply ───────────────────────────────────────────────────────────
        window.replyMsg = (id, name, prev) => {
            replyId = id;
            document.getElementById('caReplyName').textContent = name;
            document.getElementById('caReplyPrev').textContent = prev;
            document.getElementById('caReplyBar').style.display = 'block';
            ta.focus();
        };
        window.caReplyCancel = () => {
            replyId = null;
            document.getElementById('caReplyBar').style.display = 'none';
        };

        // ── Lightbox ────────────────────────────────────────────────────────
        window.cmsgLbOpen = (url, name) => {
            document.getElementById('caLbImg').src = url;
            document.getElementById('caLbName').textContent = name;
            const dl = document.getElementById('caLbDl');
            dl.href = url;
            dl.download = name;
            document.getElementById('caLb').classList.add('open');
        };
        window.cmsgLbClose = () => document.getElementById('caLb').classList.remove('open');
        document.getElementById('caLb').onclick = e => {
            if (e.target === document.getElementById('caLb'))
                cmsgLbClose();
        };

        // ── Admin toggle status ────────────────────────────────────────────
        window.caToggleStatus = id => {
            if (!URL_TOGGLE) return;
            fetch(URL_TOGGLE, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': _T,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        const badge = document.getElementById('caStatusBadge');
                        const tbtn = document.getElementById('caToggleBtn');
                        if (res.status === 'open') {
                            badge.className = 'badge bg-success';
                            badge.textContent = 'Open';
                            if (tbtn) tbtn.textContent = 'Close';
                        } else {
                            badge.className = 'badge bg-secondary';
                            badge.textContent = 'Closed';
                            if (tbtn) tbtn.textContent = 'Reopen';
                        }
                    }
                });
        };

        // ── Emoji ───────────────────────────────────────────────────────────
        const emojis = ['😀', '😊', '😂', '❤️', '👍', '🎉', '🔥', '✅', '🙏', '😍', '😎', '🤔', '😢', '🥳', '😡',
            '😭', '🥰', '😱', '💯', '⭐', '👋', '🤝', '💪', '🎯', '📚'
        ];
        const eg = document.getElementById('caEG');
        emojis.forEach(em => {
            const b = document.createElement('button');
            b.className = 'ca-eb';
            b.textContent = em;
            b.onclick = () => {
                ta.value += em;
                ta.focus();
                document.getElementById('caEmoji').style.display = 'none';
            };
            eg.appendChild(b);
        });
        document.getElementById('caEmojiBtn').onclick = e => {
            e.stopPropagation();
            const p = document.getElementById('caEmoji');
            p.style.display = p.style.display === 'block' ? 'none' : 'block';
        };
        document.addEventListener('click', e => {
            if (!e.target.closest('#caEmojiBtn,#caEmoji')) document.getElementById('caEmoji').style
                .display = 'none';
        });

        // ── AUTO-REFRESH ────────────────────────────────────────────────────
        let lastMessageId = 0;
        const lastMsgEl = document.querySelector('#caScroll .cmsg-wrapper:last-child');
        if (lastMsgEl) {
            const idAttr = lastMsgEl.getAttribute('data-id');
            if (idAttr) lastMessageId = parseInt(idAttr) || 0;
        }

        setInterval(() => {
            const currentScroll = document.getElementById('caScroll');
            if (!currentScroll) return;

            fetch(URL_CONV, {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.ok ? r.json() : null)
                .then(res => {
                    if (!res || !res.success) return;
                    const tmp = document.createElement('div');
                    tmp.innerHTML = res.html;
                    const newScroll = tmp.querySelector('#caScroll');
                    if (!newScroll) return;
                    const curScroll = document.getElementById('caScroll');
                    if (!curScroll) return;
                    const newMessages = newScroll.querySelectorAll('.cmsg-wrapper');
                    const currentMessages = curScroll.querySelectorAll('.cmsg-wrapper');
                    if (newMessages.length > currentMessages.length) {
                        const existingIds = new Set();
                        currentMessages.forEach(el => {
                            const id = el.getAttribute('data-id');
                            if (id) existingIds.add(parseInt(id));
                        });
                        let newContent = '';
                        let highestId = lastMessageId;
                        newMessages.forEach(el => {
                            const id = parseInt(el.getAttribute('data-id'));
                            if (id && !existingIds.has(id) && id > lastMessageId) {
                                newContent += el.outerHTML;
                                if (id > highestId) highestId = id;
                            }
                        });
                        if (newContent) {
                            curScroll.insertAdjacentHTML('beforeend', newContent);
                            lastMessageId = highestId;
                            scroll();
                        }
                    }
                })
                .catch(() => {});
        }, 5000);

        function esc(s) {
            return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
    })();
</script>
