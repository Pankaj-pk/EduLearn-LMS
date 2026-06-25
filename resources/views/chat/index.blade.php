@extends('layouts.' . (auth()->user()->isAdmin() ? 'admin' : (auth()->user()->isInstructor() ? 'instructor' : 'student')))
@section('title', 'Messages')
@section('content')
    <style>
        * {
            box-sizing: border-box;
        }

        .chat-wrap {
            display: flex;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
            height: calc(100vh - 140px);
            position: relative;
        }

        .chat-sb {
            width: 320px;
            background: #fff;
            border-right: 1px solid #e9ecef;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: all .3s;
        }

        .chat-sb-hdr {
            padding: 17px 18px;
            background: linear-gradient(135deg, #6C3EF4, #5328D4);
            color: #fff;
            flex-shrink: 0;
        }

        .chat-sb-hdr h5 {
            margin: 0;
            font-weight: 700;
        }

        .chat-sb-hdr p {
            margin: 3px 0 0;
            font-size: 12px;
            opacity: .8;
        }

        .chat-new-btn {
            margin: 13px;
            padding: 11px;
            background: linear-gradient(135deg, #6C3EF4, #5328D4);
            color: #fff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            width: calc(100% - 26px);
            transition: all .2s;
        }

        .chat-new-btn:hover {
            transform: translateY(-1px);
        }

        .chat-search {
            padding: 13px;
            border-bottom: 1px solid #e9ecef;
        }

        .chat-list {
            flex: 1;
            overflow-y: auto;
        }

        .chat-user-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: .2s;
        }

        .chat-user-item:hover {
            background: #f8f9fa;
        }

        .chat-user-item.active {
            background: #EEF2FF;
            border-left: 3px solid #6C3EF4;
        }

        .chat-user-avatar {
            position: relative;
            flex-shrink: 0;
        }

        .chat-user-avatar img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }

        .online-dot {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .online-dot.online {
            background: #4CAF50;
        }

        .online-dot.offline {
            background: #9E9E9E;
        }

        .chat-user-info {
            flex: 1;
            min-width: 0;
        }

        .chat-user-info h6 {
            margin: 0 0 3px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            gap: 4px;
            flex-wrap: wrap;
        }

        .chat-user-info p {
            margin: 0;
            font-size: 12px;
            color: #6c757d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-time {
            font-size: 10px;
            color: #adb5bd;
        }

        .unread-badge {
            background: #dc3545;
            color: #fff;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 10px;
        }

        .user-role {
            font-size: 10px;
            color: #6c757d;
            margin-left: 3px;
        }

        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #f8f7ff;
        }

        .chat-empty {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 36px;
            color: #9ca3af;
        }

        .chat-empty i {
            font-size: 60px;
            margin-bottom: 16px;
            opacity: .4;
        }

        .chat-loading {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }

        .sb-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            z-index: 1040;
        }

        @media(max-width:768px) {
            .chat-wrap {
                height: calc(100vh - 100px);
            }

            .chat-sb {
                position: fixed;
                left: -100%;
                top: 0;
                width: 85%;
                max-width: 320px;
                height: 100%;
                z-index: 1050;
                border-radius: 0;
            }

            .chat-sb.show {
                left: 0;
            }

            .chat-main {
                width: 100%;
                height: 100%;
            }

            .sb-overlay.show {
                display: block;
            }

            .mob-show-btn {
                display: block !important;
            }
        }

        @media(min-width:769px) {
            .mob-show-btn {
                display: none !important;
            }

            .sb-overlay {
                display: none !important;
            }
        }
    </style>

    <div class="page-content">
        <div class="chat-wrap">
            {{-- Sidebar --}}
            <div class="chat-sb" id="chatSidebar">
                <div class="chat-sb-hdr">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5><i class="fas fa-comments me-2"></i>Messages</h5>
                            <p>Your conversations</p>
                        </div>
                        <button id="closeSidebarBtn" class="btn btn-sm d-md-none"
                            style="background:rgba(255,255,255,.2);color:#fff;border:none;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <button class="chat-new-btn" id="newMsgBtn">
                    <i class="fas fa-plus me-2"></i> New Message
                </button>

                <div class="chat-search">
                    <input type="text" id="searchChat" class="form-control form-control-sm" placeholder="Search…">
                </div>

                <div class="chat-list" id="chatList">
                    @forelse($conversations as $conv)
                        @include('chat.partials.conversation-item', ['conv' => $conv])
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-2 d-block opacity-50"></i>
                            No conversations yet
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Main --}}
            <div class="chat-main" id="chatMain">
                @if (isset($conversation) && $conversation)
                    @include('chat.partials.chat-area', compact('conversation', 'recipient'))
                @else
                    <div class="chat-empty">
                        <i class="fas fa-comment-dots"></i>
                        <h5 style="color:#6c757d;">No conversation selected</h5>
                        <p>Click a conversation to open it</p>
                        <button class="btn btn-primary btn-sm mt-2 mob-show-btn" id="showSbBtn" style="display:none;">
                            <i class="fas fa-list me-1"></i> Show Conversations
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="sb-overlay" id="sidebarOverlay"></div>

    {{-- New Message Modal --}}
    <div id="nmBg" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;"></div>
    <div id="nmModal"
        style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:20px;width:92%;max-width:450px;z-index:2001;box-shadow:0 20px 60px rgba(0,0,0,.2);">
        <div
            style="padding:17px 20px;border-bottom:1px solid #eee;display:flex;justify-content:space-between;align-items:center;">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2" style="color:#6C3EF4;"></i>New Message</h5>
            <button onclick="closeNm()"
                style="background:none;border:none;font-size:20px;color:#999;cursor:pointer;">&times;</button>
        </div>
        <div style="padding:18px 20px;">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Send to</label>
                <select id="nmRecipient" class="form-select form-select-sm">
                    <option value="">Select recipient…</option>
                    @if (auth()->user()->isStudent())
                        @foreach ($availableUsers['instructors'] ?? [] as $u)
                            <option value="{{ $u->id }}">👨‍🏫 {{ $u->name }} (Instructor)</option>
                        @endforeach
                        @if (isset($availableUsers['admin']))
                            <option value="{{ $availableUsers['admin']->id }}">👑 {{ $availableUsers['admin']->name }}
                                (Admin)</option>
                        @endif
                    @elseif(auth()->user()->isInstructor())
                        @foreach ($availableUsers['students'] ?? [] as $u)
                            <option value="{{ $u->id }}">👨‍🎓 {{ $u->name }} (Student)</option>
                        @endforeach
                        @if (isset($availableUsers['admin']))
                            <option value="{{ $availableUsers['admin']->id }}">👑 {{ $availableUsers['admin']->name }}
                                (Admin)</option>
                        @endif
                    @else
                        @foreach ($availableUsers['students'] ?? [] as $u)
                            <option value="{{ $u->id }}">👨‍🎓 {{ $u->name }} (Student)</option>
                        @endforeach
                        @foreach ($availableUsers['instructors'] ?? [] as $u)
                            <option value="{{ $u->id }}">👨‍🏫 {{ $u->name }} (Instructor)</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Subject</label>
                <input type="text" id="nmSubject" class="form-control form-control-sm" placeholder="Subject…">
            </div>
            <div class="mb-0">
                <label class="form-label fw-semibold small">Message</label>
                <textarea id="nmMsg" rows="4" class="form-control form-control-sm" placeholder="Type your message…"></textarea>
            </div>
        </div>
        <div style="padding:13px 20px;border-top:1px solid #eee;display:flex;gap:8px;justify-content:flex-end;">
            <button class="btn btn-sm btn-light" onclick="closeNm()">Cancel</button>
            <button class="btn btn-sm btn-primary" id="nmSendBtn"><i class="fas fa-paper-plane me-1"></i>Send</button>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        const CURL = {
            send: '{{ route('chat.send') }}',
            conv: '{{ url(route('chat.conversation', ['id' => 0], false)) }}'.replace('/0', '/')
        };
        const _T = '{{ csrf_token() }}';

        // Search
        $('#searchChat').on('keyup', function() {
            const t = $(this).val().toLowerCase();
            $('.chat-user-item').each(function() {
                $(this).toggle($(this).text().toLowerCase().includes(t));
            });
        });

        // Load conversation
        function loadConv(id, el) {
            $('.chat-user-item').removeClass('active');
            if (el) $(el).addClass('active');
            $('#chatMain').html('<div class="chat-loading"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
            $.ajax({
                url: CURL.conv + id,
                type: 'GET',
                success(res) {
                    if (res.success) {
                        $('#chatMain').html(res.html);
                        if (window.innerWidth <= 768) {
                            $('#chatSidebar').removeClass('show');
                            $('#sidebarOverlay').removeClass('show');
                        }
                    } else {
                        $('#chatMain').html(
                            `<div class="chat-empty"><i class="fas fa-exclamation-triangle text-danger"></i><h5>Error</h5><p>${res.message}</p></div>`
                            );
                    }
                },
                error(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || xhr.statusText || 'Unknown error';
                    $('#chatMain').html(
                        `<div class="chat-empty"><i class="fas fa-exclamation-triangle text-danger"></i><h5>Error ${xhr.status}</h5><p>${msg}</p></div>`
                        );
                }
            });
        }

        $(document).on('click', '.chat-user-item', function() {
            loadConv($(this).data('conversation-id'), this);
        });

        // Modal helpers
        function openNm() {
            $('#nmModal,#nmBg').show();
        }

        function closeNm() {
            $('#nmModal,#nmBg').hide();
        }
        $('#newMsgBtn').on('click', openNm);
        $('#nmBg').on('click', closeNm);

        // Send new message
        $('#nmSendBtn').on('click', function() {
            const rid = $('#nmRecipient').val(),
                msg = $('#nmMsg').val().trim();
            if (!rid || !msg) {
                alert('Select recipient and enter a message.');
                return;
            }
            const $b = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Sending…');
            const fd = new FormData();
            fd.append('_token', _T);
            fd.append('recipient_id', rid);
            fd.append('subject', $('#nmSubject').val());
            fd.append('message', msg);
            fetch(CURL.send, {
                    method: 'POST',
                    body: fd
                })
                .then(r => r.json()).then(res => {
                    if (res.success) {
                        location.reload();
                    } else {
                        alert(res.message || 'Failed.');
                        $b.prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i>Send');
                    }
                }).catch(e => {
                    alert('Error: ' + e.message);
                    $b.prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i>Send');
                });
        });

        // Mobile sidebar
        $('#showSbBtn').on('click', () => {
            $('#chatSidebar').addClass('show');
            $('#sidebarOverlay').addClass('show');
        });
        $('#closeSidebarBtn,#sidebarOverlay').on('click', () => {
            $('#chatSidebar').removeClass('show');
            $('#sidebarOverlay').removeClass('show');
        });
        $(window).on('resize', () => {
            if (window.innerWidth > 768) {
                $('#chatSidebar').removeClass('show');
                $('#sidebarOverlay').removeClass('show');
            }
        });
// Wrap the pre-selected conversation code with null check
@if (isset($conversation) && $conversation)
    $(function() {
        const el = $(`.chat-user-item[data-conversation-id="{{ $conversation->id }}"]`);
        if (el.length) {
            loadConv({{ $conversation->id }}, el[0]);
        } else {
            // If no element found, load anyway
            loadConv({{ $conversation->id }}, null);
        }
    });
@endif
    </script>
@endsection
