@extends('layouts.student')

@section('title', 'Chat')

@section('content')
<div class="page-content" style="padding:0;">
    <div class="chat-wrapper" style="display:flex; height: calc(100vh - 70px); background:#f0f2f5; border-radius:0; overflow:hidden;">

        {{-- SIDEBAR --}}
        <div class="chat-sidebar" id="chatSidebar" style="width:340px; background:#fff; border-right:1px solid #e9ecef; display:flex; flex-direction:column; flex-shrink:0;">

            <div style="padding:16px 20px; border-bottom:1px solid #f0f0f0;">
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <h5 style="font-weight:800; margin:0;">
                        <i class="fas fa-comment-dots" style="color:#6C3EF4;"></i> Messages
                        <span id="totalUnreadBadge" style="background:#6C3EF4; color:#fff; border-radius:50%; padding:2px 8px; font-size:11px; margin-left:6px; display:none;">0</span>
                    </h5>
                    <button id="refreshChatBtn" style="background:none; border:none; color:#6C3EF4; cursor:pointer;">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <div style="padding:10px 16px; border-bottom:1px solid #f0f0f0; background:#fafafa;">
                <select id="newConversationUser" class="form-select" style="border-radius:10px; border:1px solid #e0e0e0; font-size:13px; padding:6px 12px;">
                    <option value="">+ Start new conversation...</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}">
                            {{ $u->name }}
                            <span style="color:#999; font-size:11px;">
                                ({{ $u->role }})
                                @if ($u->is_online)
                                    <span style="color:#4CAF50;">● Online</span>
                                @endif
                            </span>
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="padding:8px 16px; border-bottom:1px solid #f0f0f0;">
                <div style="position:relative;">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#999; font-size:13px;"></i>
                    <input type="text" id="searchConversation" placeholder="Search conversations..." style="width:100%; padding:6px 12px 6px 34px; border:1px solid #e0e0e0; border-radius:10px; font-size:13px; outline:none;">
                </div>
            </div>

            <div class="conversation-list" style="flex:1; overflow-y:auto; padding:8px 0;">
                @forelse($conversations as $conv)
                    @php
                        $otherUser = null;
                        if (auth()->user()->role === 'student') {
                            $otherUser = $conv->instructor ?? $conv->admin;
                        } elseif (auth()->user()->role === 'instructor') {
                            $otherUser = $conv->user ?? $conv->admin;
                        } elseif (auth()->user()->role === 'admin') {
                            $otherUser = $conv->user ?? $conv->instructor;
                        }
                        if (!$otherUser) {
                            if ($conv->user && $conv->user->id != auth()->id()) {
                                $otherUser = $conv->user;
                            } elseif ($conv->instructor && $conv->instructor->id != auth()->id()) {
                                $otherUser = $conv->instructor;
                            } elseif ($conv->admin && $conv->admin->id != auth()->id()) {
                                $otherUser = $conv->admin;
                            }
                        }
                        $avatarUrl = $otherUser ? $otherUser->avatar_url : asset('assets/images/default-avatar.svg');
                        $otherName = $otherUser ? $otherUser->name : 'Unknown';
                        $isOnline = $otherUser ? ($otherUser->is_online ?? false) : false;
                    @endphp

                    <div class="conversation-item" data-id="{{ $conv->id }}" onclick="loadConversation({{ $conv->id }})"
                        style="display:flex; align-items:center; padding:10px 16px; cursor:pointer; transition:all 0.2s; border-left:3px solid transparent;">

                        <div style="position:relative; margin-right:12px; flex-shrink:0;">
                            <img src="{{ $avatarUrl }}" style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:2px solid #fff;">
                            <div style="position:absolute; bottom:0; right:0; width:10px; height:10px; border-radius:50%; background:{{ $isOnline ? '#4CAF50' : '#999' }}; border:2px solid #fff;"></div>
                        </div>

                        <div style="flex:1; min-width:0;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-weight:600; font-size:14px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $otherName }}</span>
                                <span style="font-size:10px; color:#999; flex-shrink:0; margin-left:8px;">{{ $conv->last_message_at ? $conv->last_message_at->diffForHumans() : '' }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:13px; color:#666; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:120px;">{{ $conv->lastMessage ? $conv->lastMessage->message : 'No messages yet' }}</span>
                                @php $unread = $conv->unreadMessagesCount(); @endphp
                                @if ($unread > 0)
                                    <span style="background:#6C3EF4; color:#fff; border-radius:50%; padding:1px 7px; font-size:10px; font-weight:600; flex-shrink:0; margin-left:8px;">{{ $unread }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="text-align:center; padding:40px 20px; color:#999;">
                        <i class="fas fa-comment-slash" style="font-size:32px; margin-bottom:10px; opacity:0.3;"></i>
                        <p style="font-size:14px;">No conversations yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- CHAT AREA --}}
        <div class="chat-area" style="flex:1; display:flex; flex-direction:column; background:#f8f9fa;">

<div class="chat-header" style="padding:10px 20px; background:#fff; border-bottom:1px solid #e9ecef; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
    
    {{-- Left Side - User Info --}}
    <div style="display:flex; align-items:center; gap:10px;">
        <button id="sidebarBackBtn" style="display:none; background:none; border:none; color:#6C3EF4; font-size:18px; cursor:pointer; padding:4px 8px;">
            <i class="fas fa-arrow-left"></i>
        </button>
        <div style="position:relative;">
            <img src="{{ asset('assets/images/default-avatar.svg') }}" id="chatAvatar" style="width:36px; height:36px; border-radius:50%; object-fit:cover; border:2px solid #fff;">
            <div id="chatOnlineDot" style="position:absolute; bottom:0; right:0; width:10px; height:10px; border-radius:50%; background:#999; border:2px solid #fff;"></div>
        </div>
        <div>
            <h6 id="chatUserName" style="margin:0; font-weight:600; font-size:14px;">Select a conversation</h6>
            <span id="chatUserStatus" style="font-size:11px; color:#999;"><i class="fas fa-circle" style="font-size:6px;"></i> Offline</span>
        </div>
    </div>

    {{-- 🔥 Call Buttons --}}
    <div style="display:flex; align-items:center; gap:6px;">
        @php
            $otherUser = null;
            $currentUserId = auth()->id();
            
            if (isset($conv) && isset($conv->user) && isset($conv->instructor)) {
                if ($conv->user_id != $currentUserId) {
                    $otherUser = $conv->user;
                } elseif ($conv->instructor_id != $currentUserId) {
                    $otherUser = $conv->instructor;
                } elseif ($conv->admin_id != $currentUserId) {
                    $otherUser = $conv->admin;
                }
            } elseif (isset($otherUserFromLoad) && $otherUserFromLoad) {
                $otherUser = $otherUserFromLoad;
            }
        @endphp

        @if($otherUser && $otherUser->id)
            <button onclick="initiateCall({{ $otherUser->id }}, 'video')" 
                    style="background:#28a745; color:#fff; border:none; padding:6px 14px; border-radius:8px; font-weight:600; cursor:pointer; font-size:13px; transition:0.3s;"
                    onmouseenter="this.style.background='#1e7e34';"
                    onmouseleave="this.style.background='#28a745';">
                <i class="fas fa-video"></i> Video
            </button>
            <button onclick="initiateCall({{ $otherUser->id }}, 'audio')" 
                    style="background:#6C3EF4; color:#fff; border:none; padding:6px 14px; border-radius:8px; font-weight:600; cursor:pointer; font-size:13px; transition:0.3s;"
                    onmouseenter="this.style.background='#4A1FB8';"
                    onmouseleave="this.style.background='#6C3EF4';">
                <i class="fas fa-phone"></i> Audio
            </button>
        @endif
    </div>

    {{-- Right Side - Actions --}}
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; gap:6px; background:#f0f0f0; border-radius:20px; padding:4px 12px; transition:0.3s;">
            <i class="fas fa-search" style="color:#999; font-size:13px;"></i>
            <input type="text" id="searchMessageInput" placeholder="Search messages..." 
                   style="background:transparent; border:none; outline:none; font-size:13px; padding:6px 4px; width:130px; transition:0.3s;">
            <button id="searchClearBtn" style="background:none; border:none; color:#999; cursor:pointer; display:none; font-size:12px;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <button id="clearChatBtn" style="background:none; border:none; color:#dc3545; cursor:pointer; font-size:16px; display:none; padding:6px 8px; border-radius:50%; transition:0.3s;" 
                title="Clear all messages" onmouseenter="this.style.background='#fce4ec';" onmouseleave="this.style.background='transparent';">
            <i class="fas fa-trash-alt"></i>
        </button>
        <span id="typingIndicator" style="font-size:12px; color:#6C3EF4; font-weight:500; display:none;">
            <i class="fas fa-ellipsis-h"></i> Typing...
        </span>
    </div>
</div>

            <div id="replyIndicatorBar" style="display:none; padding:8px 16px; background:#f0edff; border-top:2px solid #6C3EF4; font-size:13px; align-items:center; justify-content:space-between;">
                <span><i class="fas fa-reply" style="color:#6C3EF4;"></i> Replying to: <strong id="replyText">...</strong></span>
                <button id="cancelReplyBtn" style="background:none; border:none; color:#dc3545; cursor:pointer; font-size:14px;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="chat-messages" id="chatMessages" style="flex:1; overflow-y:auto; padding:16px 20px; background:#f8f9fa;">
                <div style="text-align:center; padding:60px 20px; color:#999;">
                    <i class="fas fa-comment" style="font-size:48px; margin-bottom:12px; opacity:0.2;"></i>
                    <h5 style="color:#666; font-size:16px;">No conversation selected</h5>
                </div>
            </div>


            
            <div class="chat-input" style="padding:10px 16px; background:#fff; border-top:1px solid #e9ecef; display:flex; gap:8px; align-items:flex-end;">
                <label for="fileUpload" style="cursor:pointer; padding:8px; border-radius:50%; transition:all 0.2s; color:#6C3EF4;">
                    <i class="fas fa-paperclip" style="font-size:16px;"></i>
                    <input type="file" id="fileUpload" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip,.rar" style="display:none;">
                </label>

                <div id="filePreviewContainer" style="display:flex; flex-wrap:wrap; gap:4px; padding:2px 0;"></div>

                <textarea id="messageInput" rows="1" placeholder="Type a message..." style="flex:1; border:1px solid #e0e0e0; border-radius:10px; padding:8px 14px; resize:none; font-size:14px; outline:none; transition:0.3s; max-height:100px; min-height:38px;"
                    onfocus="this.style.borderColor='#6C3EF4';" onblur="this.style.borderColor='#e0e0e0';"></textarea>

                <button id="sendMessageBtn" style="padding:8px 20px; background:#6C3EF4; color:#fff; border:none; border-radius:10px; font-weight:600; font-size:14px; transition:all 0.3s; cursor:pointer; white-space:nowrap;"
                    onmouseenter="this.style.background='#4A1FB8';" onmouseleave="this.style.background='#6C3EF4';">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="imageModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); z-index:9999; cursor:pointer; align-items:center; justify-content:center;" onclick="closeImageModal()">
    <img id="modalImage" src="" alt="Full size image" style="max-width:90%; max-height:90%; object-fit:contain; border-radius:8px; box-shadow:0 10px 40px rgba(0,0,0,0.3);">
    <button onclick="event.stopPropagation(); closeImageModal()" style="position:absolute; top:20px; right:30px; background:none; border:none; color:#fff; font-size:32px; cursor:pointer;">&times;</button>
</div>

<style>
.conversation-item:hover { background: #f8f9fa; }
.conversation-item.active { background: #f0edff; border-left-color: #6C3EF4; }
.message { max-width: 75%; margin-bottom: 12px; display: flex; align-items: flex-end; gap: 8px; animation: fadeIn 0.3s ease; }
.message.sent { margin-left: auto; flex-direction: row-reverse; }
.message.received { margin-right: auto; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.message .bubble { padding: 8px 14px; border-radius: 14px; word-wrap: break-word; position: relative; box-shadow: 0 1px 4px rgba(0,0,0,0.04); display: inline-block; max-width: 100%; }
.message.sent .bubble { background: #6C3EF4; color: #fff; border-bottom-right-radius: 4px; }
.message.received .bubble { background: #fff; color: #333; border-bottom-left-radius: 4px; }
.message .bubble .message-text { margin: 0; line-height: 1.4; font-size: 14px; word-wrap: break-word; }
.message .bubble .message-time { font-size: 9px; opacity: 0.6; margin-top: 3px; display: block; }
.message.sent .bubble .message-time { text-align: right; }
.message .avatar { width: 28px; height: 28px; border-radius: 50%; object-fit: cover; flex-shrink: 0; border: 1px solid #e9ecef; }
.message .attachments { margin-top: 6px; display: flex; flex-wrap: wrap; gap: 6px; }
.message .attachments .attachment-image { max-width: 180px; max-height: 180px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
.message .attachments .attachment-image:hover { transform: scale(1.02); }
.message .attachments .attachment-file { display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; }
.message.sent .attachments .attachment-file { background: rgba(255,255,255,0.12); color: #fff; }
.message.received .attachments .attachment-file { background: #f0f0f0; color: #6C3EF4; }
.chat-messages::-webkit-scrollbar { width: 4px; }
.chat-messages::-webkit-scrollbar-track { background: #f0f0f0; border-radius: 10px; }
.chat-messages::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
.conversation-list::-webkit-scrollbar { width: 3px; }
.conversation-list::-webkit-scrollbar-track { background: transparent; }
.conversation-list::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }

.reply-indicator { font-size: 11px; color: #6C3EF4; margin-bottom: 4px; padding: 4px 10px; background: #f0edff; border-radius: 6px; display: inline-block; border-left: 3px solid #6C3EF4; cursor: pointer; }
.reply-indicator:hover { background: #e0d8ff; }

.message-edit-input { width: 100%; border: 2px solid #6C3EF4; border-radius: 8px; padding: 6px 10px; font-size: 14px; outline: none; background: #fff; color: #333; }
.message-edit-actions { display: flex; gap: 6px; margin-top: 6px; }
.message-edit-actions button { padding: 4px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
.message-edit-actions .save-edit { background: #28a745; color: #fff; }
.message-edit-actions .cancel-edit { background: #dc3545; color: #fff; }

.file-preview { display: inline-block; margin: 2px; position: relative; border: 1px solid #ddd; border-radius: 6px; padding: 3px; background: #fff; }
.file-preview img { max-width: 40px; max-height: 40px; border-radius: 4px; }
.file-preview .remove-file { position: absolute; top: -6px; right: -6px; background: #dc3545; color: #fff; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; }

.read-status { font-size: 10px; font-weight: 500; margin-left: 4px; }
.read-status .sent { color: #999; }
.read-status .read { color: #4CAF50; }

@media (max-width: 768px) {
    .chat-wrapper { flex-direction: column !important; height: calc(100vh - 56px) !important; }
    .chat-sidebar { width: 100% !important; height: 100% !important; border-right: none !important; border-bottom: 1px solid #e9ecef !important; display: flex !important; }
    .chat-sidebar.hidden { display: none !important; }
    .chat-area { height: 100% !important; display: flex !important; }
    #sidebarBackBtn { display: block !important; }
    .message { max-width: 90% !important; }
    .chat-messages { padding: 12px 14px !important; }
    .chat-input { padding: 6px 10px !important; flex-wrap: wrap !important; }
    .chat-input textarea { font-size: 14px !important; min-height: 34px !important; }
    .chat-input button { padding: 6px 14px !important; font-size: 13px !important; }
    .conversation-item { padding: 8px 12px !important; }
    .conversation-item img { width: 34px !important; height: 34px !important; }
    .chat-header { padding: 6px 14px !important; }
    .chat-header img { width: 30px !important; height: 30px !important; }
    .message .attachments .attachment-image { max-width: 130px !important; max-height: 130px !important; }
    #searchMessageInput { width: 80px !important; }
}
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentConversation = null;
let currentUserId = {{ auth()->id() }};
let replyingTo = null;
let pollingInterval = null;
let echoChannel = null;
let typingTimeout = null; // 🔥 FIX: Added typingTimeout variable

// ===== Load Conversation =====
function loadConversation(id) {
    currentConversation = id;
    $('.conversation-item').removeClass('active');
    $('.conversation-item[data-id="' + id + '"]').addClass('active');
    
    $('#clearChatBtn').show();

    if (window.innerWidth <= 768) {
        $('#chatSidebar').addClass('hidden');
        $('#sidebarBackBtn').show();
    }

    $.ajax({
        url: '{{ url("/chat/conversation") }}/' + id,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                var conv = response.conversation;
                var messages = response.messages;

                var otherUser = null;
                var currentUserId = {{ auth()->id() }};
                if (conv.user && conv.user.id != currentUserId) otherUser = conv.user;
                else if (conv.instructor && conv.instructor.id != currentUserId) otherUser = conv.instructor;
                else if (conv.admin && conv.admin.id != currentUserId) otherUser = conv.admin;

                if (otherUser) {
                    $('#chatUserName').text(otherUser.name);
                    $('#chatAvatar').attr('src', otherUser.avatar_url);
                    var isOnline = otherUser.is_online || false;
                    $('#chatOnlineDot').css('background', isOnline ? '#4CAF50' : '#999');
                    $('#chatUserStatus').html('<i class="fas fa-circle" style="font-size:6px;"></i> ' + (isOnline ? 'Online' : 'Offline'));
                }

                renderMessages(messages);
                markAsRead();
                startPolling();
                listenForPusherEvents();
            }
        },
        error: function(xhr) {
            console.error('Error loading conversation:', xhr);
        }
    });
}

// ===== Render Messages =====
function renderMessages(messages) {
    var html = '';
    var lastDate = '';

    if (messages.length === 0) {
        html = `<div style="text-align:center; padding:30px 20px; color:#999;"><i class="fas fa-smile" style="font-size:32px; margin-bottom:8px; opacity:0.3;"></i><p>No messages yet. Say hello! 👋</p></div>`;
    } else {
        messages.forEach(function(msg) {
            var isSent = msg.sender_id == currentUserId;
            var msgDate = new Date(msg.created_at_full);
            var dateStr = msgDate.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });

            if (dateStr !== lastDate) {
                html += `<div style="text-align:center; margin:12px 0 8px;"><span style="background:#e9ecef; padding:2px 14px; border-radius:20px; font-size:10px; color:#666;">${dateStr}</span></div>`;
                lastDate = dateStr;
            }

            var readReceipt = '';
            if (isSent) {
                if (msg.is_read) {
                    readReceipt = ' <span class="read-status"><i class="fas fa-check-double" style="color:#4CAF50;"></i> <span style="color:#4CAF50;">Read</span></span>';
                } else {
                    readReceipt = ' <span class="read-status"><i class="fas fa-check" style="color:#999;"></i> <span style="color:#999;">Sent</span></span>';
                }
            }

            var attachmentsHtml = '';
            if (msg.attachments && msg.attachments.length > 0) {
                attachmentsHtml += '<div class="attachments">';
                msg.attachments.forEach(function(att) {
                    var fileUrl = att.file_url || '';
                    if (fileUrl && fileUrl.startsWith('/')) fileUrl = window.location.origin + fileUrl;
                    if (att.is_image) {
                        attachmentsHtml += `<img src="${fileUrl}" class="attachment-image" alt="${att.file_name}" onclick="event.stopPropagation(); openImageModal('${fileUrl}')" onerror="this.style.display='none';">`;
                    } else {
                        attachmentsHtml += `<a href="/chat/download/${att.id}" class="attachment-file"><i class="fas fa-file"></i> ${att.file_name}</a>`;
                    }
                });
                attachmentsHtml += '</div>';
            }

            var editedBadge = msg.is_edited ? ' <span style="font-size:8px; opacity:0.5;">(edited)</span>' : '';

            var senderDisplay = msg.sender_name;
            var senderRole = msg.sender_role || 'student';
            var roleLabel = '';
            
            if (senderRole === 'admin') {
                roleLabel = '<span style="color:#dc3545; font-weight:600; font-size:11px;"> (Admin)</span>';
            } else if (senderRole === 'instructor') {
                roleLabel = '<span style="color:#6C3EF4; font-weight:600; font-size:11px;"> (Instructor)</span>';
            } else {
                roleLabel = '<span style="color:#28a745; font-weight:600; font-size:11px;"> (Student)</span>';
            }

            var youLabel = isSent ? ' <span style="color:#6C3EF4; font-weight:600; font-size:11px;">(You)</span>' : '';

            var senderHtml = `
                <div style="font-size:12px; font-weight:600; color:#555; margin-bottom:2px; ${isSent ? 'text-align:right; width:100%;' : ''}">
                    ${escapeHtml(senderDisplay)}
                    ${roleLabel}
                    ${youLabel}
                </div>
            `;

            var replyHtml = '';
            if (msg.parent_id && msg.parent_message) {
                var parentSender = msg.parent_sender || 'User';
                replyHtml = `
                    <div class="reply-indicator" onclick="highlightMessage(${msg.parent_id})">
                        <i class="fas fa-reply" style="color:#6C3EF4;"></i> 
                        <span style="font-weight:500; color:#333;">
                            ${escapeHtml(parentSender)}: ${escapeHtml(msg.parent_message.substring(0, 50))}${msg.parent_message.length > 50 ? '...' : ''}
                        </span>
                    </div>
                `;
            }

            html += `
                <div class="message ${isSent ? 'sent' : 'received'}" data-id="${msg.id}" data-parent="${msg.parent_id || ''}">
                    ${!isSent ? `<img src="${msg.sender_avatar}" class="avatar">` : ''}
                    <div class="bubble-wrapper" style="display:flex; flex-direction:column; align-items:${isSent ? 'flex-end' : 'flex-start'}; max-width:100%; flex:1; min-width:0;">
                        ${senderHtml}
                        ${replyHtml}
                        <div class="bubble" style="display:inline-block; max-width:100%; word-wrap:break-word; padding:8px 14px; border-radius:14px; background:${isSent ? '#6C3EF4' : '#fff'}; color:${isSent ? '#fff' : '#333'}; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
                            ${msg.message ? `<p class="message-text">${escapeHtml(msg.message)}${editedBadge}</p>` : ''}
                            ${attachmentsHtml}
                            <span class="message-time">
                                ${msg.created_at}
                                ${readReceipt}
                            </span>
                        </div>
                        ${isSent ? `
                            <div class="message-actions-sent" style="display:flex; gap:6px; margin-top:4px; justify-content:flex-end; opacity:0; transition:opacity 0.2s;">
                                <button class="reply-btn" data-id="${msg.id}" style="background:#f0edff; border:none; color:#6C3EF4; font-size:11px; padding:2px 10px; border-radius:6px; cursor:pointer;">
                                    <i class="fas fa-reply"></i> Reply
                                </button>
                                <button class="edit-msg-btn" data-id="${msg.id}" style="background:#f0edff; border:none; color:#6C3EF4; font-size:11px; padding:2px 10px; border-radius:6px; cursor:pointer;">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="delete-msg-btn" data-id="${msg.id}" style="background:#fce4ec; border:none; color:#dc3545; font-size:11px; padding:2px 10px; border-radius:6px; cursor:pointer;">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </div>
                        ` : `
                            <div class="message-actions-received" style="display:flex; gap:6px; margin-top:4px; opacity:0; transition:opacity 0.2s;">
                                <button class="reply-btn" data-id="${msg.id}" style="background:#f0edff; border:none; color:#6C3EF4; font-size:11px; padding:2px 10px; border-radius:6px; cursor:pointer;">
                                    <i class="fas fa-reply"></i> Reply
                                </button>
                            </div>
                        `}
                    </div>
                </div>
            `;
        });
    }

    $('#chatMessages').html(html);
    scrollToBottom();
    bindMessageActions();
}

// ===== Bind Message Actions =====
function bindMessageActions() {
    $('.message.sent').hover(
        function() { $(this).find('.message-actions-sent').css('opacity', '1'); },
        function() { $(this).find('.message-actions-sent').css('opacity', '0'); }
    );
    $('.message.received').hover(
        function() { $(this).find('.message-actions-received').css('opacity', '1'); },
        function() { $(this).find('.message-actions-received').css('opacity', '0'); }
    );

    $('.reply-btn').off('click').on('click', function(e) {
        e.stopPropagation();
        var msgId = $(this).data('id');
        var $message = $(this).closest('.message');
        var msgText = $message.find('.message-text').text().trim();

        replyingTo = msgId;
        $('#messageInput').focus();
        $('#messageInput').attr('placeholder', 'Replying to: ' + msgText.substring(0, 40) + '...');

        highlightMessage(msgId);

        $('#replyIndicatorBar').show().html(`
            <span><i class="fas fa-reply" style="color:#6C3EF4;"></i> Replying to: <strong>${escapeHtml(msgText.substring(0, 50))}${msgText.length > 50 ? '...' : ''}</strong></span>
            <button id="cancelReplyBtn" style="background:none; border:none; color:#dc3545; cursor:pointer; font-size:14px;">
                <i class="fas fa-times"></i>
            </button>
        `);
    });

    $(document).on('click', '#cancelReplyBtn', cancelReply);
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && replyingTo) cancelReply();
    });

    $('.edit-msg-btn').off('click').on('click', function(e) {
        e.stopPropagation();
        var msgId = $(this).data('id');
        var $message = $(this).closest('.message');
        var currentText = $message.find('.message-text').text().replace('(edited)', '').trim();
        var $bubble = $message.find('.bubble');

        $message.find('.message-text').hide();
        $bubble.find('.edit-container').remove();

        var editHtml = `
            <div class="edit-container" style="margin-top:4px;">
                <input type="text" class="message-edit-input" value="${escapeHtml(currentText)}" data-id="${msgId}">
                <div class="message-edit-actions">
                    <button class="save-edit" data-id="${msgId}"><i class="fas fa-check"></i> Save</button>
                    <button class="cancel-edit" data-id="${msgId}"><i class="fas fa-times"></i> Cancel</button>
                </div>
            </div>
        `;
        $bubble.append(editHtml);
        $bubble.find('.message-edit-input').focus().select();
    });

    $(document).off('click', '.save-edit').on('click', '.save-edit', function(e) {
        e.stopPropagation();
        var msgId = $(this).data('id');
        var $container = $(this).closest('.edit-container');
        var newText = $container.find('.message-edit-input').val().trim();
        var $message = $container.closest('.message');

        if (newText && newText.length > 0) {
            $.ajax({
                url: '{{ url("/chat/message") }}/' + msgId,
                method: 'PUT',
                data: { message: newText, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) loadConversation(currentConversation);
                },
                error: function(xhr) {
                    console.error('Error editing message:', xhr);
                    alert('Failed to edit message.');
                }
            });
        } else {
            $container.remove();
            $message.find('.message-text').show();
        }
    });

    $(document).off('click', '.cancel-edit').on('click', '.cancel-edit', function(e) {
        e.stopPropagation();
        var $container = $(this).closest('.edit-container');
        var $message = $container.closest('.message');
        $container.remove();
        $message.find('.message-text').show();
    });

    $(document).off('keypress', '.message-edit-input').on('keypress', '.message-edit-input', function(e) {
        if (e.key === 'Enter') $(this).closest('.edit-container').find('.save-edit').click();
        if (e.key === 'Escape') $(this).closest('.edit-container').find('.cancel-edit').click();
    });

    $('.delete-msg-btn').off('click').on('click', function(e) {
        e.stopPropagation();
        var msgId = $(this).data('id');
        Swal.fire({
            title: 'Delete Message?',
            text: 'Are you sure you want to delete this message?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("/chat/message") }}/' + msgId,
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) loadConversation(currentConversation);
                    },
                    error: function(xhr) {
                        console.error('Error deleting message:', xhr);
                        alert('Failed to delete message.');
                    }
                });
            }
        });
    });
}

// ===== Start Polling =====
function startPolling() {
    if (pollingInterval) {
        clearInterval(pollingInterval);
    }

    pollingInterval = setInterval(function() {
        if (currentConversation) {
            $.ajax({
                url: '{{ url("/chat/conversation") }}/' + currentConversation,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        var currentCount = $('#chatMessages .message').length;
                        var newCount = response.messages.length;
                        
                        if (newCount > currentCount) {
                            console.log('📩 New message via polling!');
                            renderMessages(response.messages);
                            scrollToBottom();
                            updateUnreadCount();
                        } else {
                            updateReadStatus(response.messages);
                        }
                    }
                },
                error: function() {}
            });
        }
    }, 3000);
}

// ===== Update Read Status =====
function updateReadStatus(messages) {
    messages.forEach(function(msg) {
        if (msg.sender_id == currentUserId) {
            var $message = $('.message[data-id="' + msg.id + '"]');
            if ($message.length) {
                var $time = $message.find('.message-time');
                if ($time.length) {
                    if (msg.is_read) {
                        if (!$time.find('.fa-check-double').length) {
                            $time.html(function(index, html) {
                                html = html.replace('fa-check', 'fa-check-double');
                                html = html.replace('#999', '#4CAF50');
                                html = html.replace('Sent', 'Read');
                                html = html.replace('style="color:#999;"', 'style="color:#4CAF50;"');
                                return html;
                            });
                        }
                    }
                }
            }
        }
    });
}

// ===== Send Message =====
function sendMessage() {
    var message = $('#messageInput').val().trim();
    var files = $('#fileUpload')[0].files;

    if (!message && files.length === 0) return;
    if (!currentConversation) {
        alert('Please select a conversation first.');
        return;
    }

    var formData = new FormData();
    formData.append('conversation_id', currentConversation);
    if (message) formData.append('message', message);
    if (replyingTo) {
        formData.append('parent_id', replyingTo);
        replyingTo = null;
        $('#messageInput').attr('placeholder', 'Type a message...');
        $('#replyIndicatorBar').hide();
    }
    if (files) {
        for (var i = 0; i < files.length; i++) {
            formData.append('attachments[]', files[i]);
        }
    }

    $('#sendMessageBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

    $.ajax({
        url: '{{ route("chat.send") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        success: function(response) {
            if (response.success) {
                $('#messageInput').val('');
                $('#fileUpload').val('');
                $('#filePreviewContainer').empty();
                loadConversation(currentConversation);
                updateUnreadCount();
            }
            $('#sendMessageBtn').prop('disabled', false).html('<i class="fas fa-paper-plane"></i>');
        },
        error: function(xhr) {
            console.error('❌ Error:', xhr);
            alert('Failed to send message.');
            $('#sendMessageBtn').prop('disabled', false).html('<i class="fas fa-paper-plane"></i>');
        }
    });
}

// ===== Clear Conversation =====
function clearConversation() {
    if (!currentConversation) return;
    
    Swal.fire({
        title: 'Clear All Messages?',
        text: 'This will delete all messages in this conversation. This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, clear all!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ url("/chat/conversation") }}/' + currentConversation + '/clear',
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        loadConversation(currentConversation);
                        Swal.fire('Cleared!', 'All messages have been deleted.', 'success');
                    }
                },
                error: function(xhr) {
                    console.error('Error clearing conversation:', xhr);
                    alert('Failed to clear conversation.');
                }
            });
        }
    });
}

// ===== Search Messages =====
function searchMessages() {
    var query = $('#searchMessageInput').val().trim();
    
    if (!query || query.length < 1) {
        $('#searchClearBtn').hide();
        if (currentConversation) {
            loadConversation(currentConversation);
        }
        return;
    }
    
    if (!currentConversation) {
        alert('Please select a conversation first.');
        return;
    }
    
    $('#searchClearBtn').show();
    
    $.ajax({
        url: '{{ route("chat.search") }}',
        method: 'GET',
        data: {
            conversation_id: currentConversation,
            query: query,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                var html = '';
                
                if (response.count === 0) {
                    html = `
                        <div style="text-align:center; padding:30px 20px; color:#999;">
                            <i class="fas fa-search" style="font-size:32px; margin-bottom:8px; opacity:0.3;"></i>
                            <p>No messages found for "<strong>${escapeHtml(query)}</strong>"</p>
                            <button onclick="loadConversation(currentConversation)" 
                                    style="margin-top:12px; background:#6C3EF4; color:#fff; border:none; padding:8px 20px; border-radius:8px; cursor:pointer;">
                                Clear search
                            </button>
                        </div>
                    `;
                } else {
                    html = `
                        <div style="text-align:center; margin:12px 0 8px;">
                            <span style="background:#6C3EF4; color:#fff; padding:4px 16px; border-radius:20px; font-size:12px;">
                                <i class="fas fa-search"></i> ${response.count} result(s) for "<strong>${escapeHtml(query)}</strong>"
                            </span>
                            <button onclick="loadConversation(currentConversation)" 
                                    style="margin-left:8px; background:none; border:none; color:#6C3EF4; cursor:pointer; font-size:12px; text-decoration:underline;">
                                Clear search
                            </button>
                        </div>
                    `;
                    
                    response.messages.forEach(function(msg) {
                        var highlightedMsg = highlightSearchTerm(msg.message, query);
                        
                        var senderRole = msg.sender_role || 'student';
                        var roleLabel = '';
                        if (senderRole === 'admin') {
                            roleLabel = '<span style="color:#dc3545; font-weight:600; font-size:11px;"> (Admin)</span>';
                        } else if (senderRole === 'instructor') {
                            roleLabel = '<span style="color:#6C3EF4; font-weight:600; font-size:11px;"> (Instructor)</span>';
                        } else {
                            roleLabel = '<span style="color:#28a745; font-weight:600; font-size:11px;"> (Student)</span>';
                        }
                        
                        html += `
                            <div class="message received" data-id="${msg.id}" style="margin-bottom:12px; cursor:pointer;" 
                                 onclick="highlightMessage(${msg.id})">
                                <img src="${msg.sender_avatar}" class="avatar">
                                <div>
                                    <div style="font-size:12px; font-weight:600; color:#555; margin-bottom:2px;">
                                        ${escapeHtml(msg.sender_name)} ${roleLabel}
                                    </div>
                                    <div class="bubble" style="background:#fff; padding:8px 14px; border-radius:14px; box-shadow:0 1px 4px rgba(0,0,0,0.04); border-left:3px solid #6C3EF4;">
                                        <p class="message-text" style="margin:0; line-height:1.4; font-size:14px;">${highlightedMsg}</p>
                                        <span class="message-time" style="font-size:9px; opacity:0.6; margin-top:3px; display:block;">${msg.created_at}</span>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                }
                
                $('#chatMessages').html(html);
                scrollToBottom();
            }
        },
        error: function(xhr) {
            console.error('Search error:', xhr);
            alert('Failed to search messages.');
        }
    });
}

// ===== Highlight Search Term =====
function highlightSearchTerm(text, query) {
    if (!text || !query) return escapeHtml(text);
    var escapedText = escapeHtml(text);
    var escapedQuery = escapeHtml(query);
    var regex = new RegExp('(' + escapedQuery.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
    return escapedText.replace(regex, '<span style="background:#FFD700; padding:0 2px; border-radius:2px; font-weight:bold;">$1</span>');
}

// ===== Highlight Message =====
function highlightMessage(messageId) {
    $('.message').css({ 'border': '', 'box-shadow': '', 'background': '' });
    var $target = $('.message[data-id="' + messageId + '"]');
    if ($target.length) {
        $('html, body').animate({ scrollTop: $target.offset().top - 100 }, 500);
        $target.find('.bubble').css({
            'border': '3px solid #6C3EF4',
            'box-shadow': '0 0 30px rgba(108, 62, 244, 0.3)',
            'background': '#f0edff'
        });
        setTimeout(function() {
            $target.find('.bubble').css({ 'border': '', 'box-shadow': '', 'background': '' });
        }, 4000);
    }
}

// ===== Cancel Reply =====
function cancelReply() {
    replyingTo = null;
    $('#messageInput').attr('placeholder', 'Type a message...');
    $('#replyIndicatorBar').hide();
    $('.message .bubble').css({ 'border': '', 'box-shadow': '', 'background': '' });
}

// ===== Mark Messages as Read =====
function markAsRead() {
    if (!currentConversation) return;
    
    var hasUnread = false;
    $('.message.received .message-time').each(function() {
        var $time = $(this);
        if ($time.find('.fa-check-double').length === 0) {
            hasUnread = true;
        }
    });
    
    if (!hasUnread) {
        return;
    }
    
    $.ajax({
        url: '{{ route("chat.mark.read") }}',
        method: 'POST',
        data: { 
            conversation_id: currentConversation, 
            _token: '{{ csrf_token() }}' 
        },
        success: function(response) {
            if (response.success) {
                $('.message.received .message-time').each(function() {
                    var $time = $(this);
                    if ($time.find('.fa-check-double').length === 0) {
                        var html = $time.html();
                        html = html.replace('fa-check', 'fa-check-double');
                        html = html.replace('#999', '#4CAF50');
                        html = html.replace('Sent', 'Read');
                        html = html.replace('style="color:#999;"', 'style="color:#4CAF50;"');
                        $time.html(html);
                    }
                });
                updateUnreadCount();
            }
        },
        error: function() {}
    });
}

function updateUnreadCount() {
    $.ajax({
        url: '{{ route("chat.unread") }}',
        method: 'GET',
        success: function(response) {
            var badge = $('#totalUnreadBadge');
            if (response.unread_count > 0) {
                badge.text(response.unread_count).show();
            } else {
                badge.hide();
            }
        }
    });
}

function scrollToBottom() {
    var container = document.getElementById('chatMessages');
    if (container) container.scrollTop = container.scrollHeight;
}

function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function openImageModal(imageUrl) {
    var modal = document.getElementById('imageModal');
    var modalImg = document.getElementById('modalImage');
    modal.style.display = 'flex';
    modalImg.src = imageUrl;
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// ===== Listen for Pusher Events (Real-time Edit & Delete) =====
function listenForPusherEvents() {
    if (echoChannel) {
        try {
            echoChannel.stopListening();
        } catch(e) {
            console.log('Channel already stopped');
        }
    }
    
    if (!currentConversation) return;
    
    try {
        echoChannel = window.Echo.private('chat.' + currentConversation)
            .listen('.message-edited', function(data) {
                console.log('✏️ Message edited:', data);
                updateMessageInUI(data);
            })
            .listen('.message-deleted', function(data) {
                console.log('🗑️ Message deleted:', data);
                removeMessageFromUI(data.id);
            })
            .listen('.user-typing', function(data) {
                console.log('⌨️ User typing:', data);
                if (data.user_id != currentUserId) {
                    $('#typingIndicator').text(data.user_name + ' is typing...').show();
                    clearTimeout(window.typingTimeout);
                    window.typingTimeout = setTimeout(function() {
                        $('#typingIndicator').hide();
                    }, 2000);
                }
            });
            
        console.log('✅ Pusher listeners attached for chat.' + currentConversation);
    } catch(e) {
        console.error('Pusher error:', e);
    }
}

// ===== Send Typing Indicator =====
function sendTypingIndicator() {
    if (!currentConversation) return;
    
    $.ajax({
        url: '{{ route("chat.typing") }}',
        method: 'POST',
        data: {
            conversation_id: currentConversation,
            _token: '{{ csrf_token() }}'
        },
        error: function() {}
    });
}

// ===== Update Message in UI (Real-time Edit) =====
function updateMessageInUI(data) {
    var $message = $('.message[data-id="' + data.id + '"]');
    if ($message.length) {
        var $text = $message.find('.message-text');
        if ($text.length) {
            $text.html(escapeHtml(data.message) + ' <span style="font-size:8px; opacity:0.5;">(edited)</span>');
        }
        var $time = $message.find('.message-time');
        if ($time.length && data.edited_at) {
            var currentHtml = $time.html();
            if (!currentHtml.includes('(edited)')) {
                $time.html(currentHtml + ' <span style="font-size:8px; opacity:0.5;">(edited)</span>');
            }
        }
    } else {
        loadConversation(currentConversation);
    }
}

// ===== Remove Message from UI (Real-time Delete) =====
function removeMessageFromUI(messageId) {
    var $message = $('.message[data-id="' + messageId + '"]');
    if ($message.length) {
        $message.fadeOut(300, function() {
            $(this).remove();
        });
    } else {
        loadConversation(currentConversation);
    }
}

// ===== Document Ready =====
$(document).ready(function() {
    console.log('✅ Chat system initialized');

    @if ($conversations->isNotEmpty())
        loadConversation({{ $conversations->first()->id }});
    @endif

    // Send message
    $('#sendMessageBtn').click(sendMessage);
    $('#messageInput').keypress(function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // New conversation
    $('#newConversationUser').change(function() {
        var userId = $(this).val();
        if (!userId) return;
        $.ajax({
            url: '{{ route("chat.start") }}',
            method: 'POST',
            data: { user_id: userId, _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) window.location.href = '{{ route("chat.index") }}';
            },
            error: function() { alert('Failed to start conversation.'); }
        });
    });

    // Refresh chat
    $('#refreshChatBtn').click(function() {
        if (currentConversation) loadConversation(currentConversation);
    });

    // 🔥 TYPING INDICATOR - FIXED
    $('#messageInput').on('keydown', function() {
        if (currentConversation) {
            clearTimeout(typingTimeout);
            sendTypingIndicator();
        }
    });

    // Search conversations
    $('#searchConversation').on('keyup', function() {
        var search = $(this).val().toLowerCase();
        $('.conversation-item').each(function() {
            var name = $(this).find('span:first').text().toLowerCase();
            $(this).toggle(name.includes(search));
        });
    });

    // Search messages
    $('#searchMessageInput').on('keyup', function(e) {
        if (e.key === 'Enter') {
            searchMessages();
        }
        if ($(this).val().trim() === '') {
            $('#searchClearBtn').hide();
            if (currentConversation) {
                loadConversation(currentConversation);
            }
        } else {
            $('#searchClearBtn').show();
        }
    });

    $('#searchClearBtn').click(function() {
        $('#searchMessageInput').val('');
        $(this).hide();
        if (currentConversation) {
            loadConversation(currentConversation);
        }
    });

    // Clear chat button
    $('#clearChatBtn').click(clearConversation);

    // Mobile back button
    $('#sidebarBackBtn').click(function() {
        $('#chatSidebar').removeClass('hidden');
        $(this).hide();
    });

    // File upload preview
    $('#fileUpload').change(function() {
        var files = this.files;
        var container = $('#filePreviewContainer');
        container.empty();
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            var reader = new FileReader();
            reader.onload = function(e) {
                container.append(`
                    <div class="file-preview">
                        <img src="${e.target.result}">
                        <span class="remove-file" data-index="${i}">×</span>
                    </div>
                `);
            };
            reader.readAsDataURL(file);
        }
    });

    $(document).on('click', '.remove-file', function() {
        var index = $(this).data('index');
        var dt = new DataTransfer();
        var files = $('#fileUpload')[0].files;
        for (var i = 0; i < files.length; i++) {
            if (i !== index) dt.items.add(files[i]);
        }
        $('#fileUpload')[0].files = dt.files;
        $(this).closest('.file-preview').remove();
    });

    updateUnreadCount();
    setInterval(updateUnreadCount, 30000);

    $(window).resize(function() {
        if (window.innerWidth > 768) {
            $('#chatSidebar').removeClass('hidden');
            $('#sidebarBackBtn').hide();
        }
    });
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeImageModal();
});


</script>
@endpush
@endsection