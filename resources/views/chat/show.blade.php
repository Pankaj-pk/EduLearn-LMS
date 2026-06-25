@extends('layouts.' . (auth()->user()->isAdmin() ? 'admin' : (auth()->user()->isInstructor() ? 'instructor' : 'student')))
@section('title', 'Conversation')
@section('content')

<style>
    .chat-container {
        height: calc(100vh - 200px);
        display: flex;
        flex-direction: column;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .chat-header {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        background: white;
    }
    
    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        background: #f8f9fa;
    }
    
    /* Message Wrapper */
    .message-wrapper {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
    }
    
    .message-wrapper.sent {
        align-items: flex-end;
    }
    
    .message-wrapper.received {
        align-items: flex-start;
    }
    
    /* Message Bubble */
    .message-bubble {
        max-width: 70%;
        padding: 10px 15px;
        border-radius: 18px;
        position: relative;
        word-wrap: break-word;
        transition: all 0.3s ease;
    }
    
    .message-sent {
        background: linear-gradient(135deg, #6C3EF4, #5328D4);
        color: white;
        border-bottom-right-radius: 4px;
    }
    
    .message-received {
        background: white;
        border: 1px solid #eee;
        color: #333;
        border-bottom-left-radius: 4px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    
    /* Message Actions (Hover to show) */
    .message-actions {
        position: absolute;
        top: -30px;
        right: 0;
        background: white;
        border-radius: 20px;
        padding: 4px 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        display: none;
        gap: 12px;
        z-index: 10;
    }
    
    .message-wrapper:hover .message-actions {
        display: flex;
    }
    
    .message-actions button {
        background: none;
        border: none;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .message-actions .edit-btn {
        color: #6C3EF4;
    }
    
    .message-actions .edit-btn:hover {
        color: #5328D4;
    }
    
    .message-actions .delete-btn {
        color: #dc3545;
    }
    
    .message-actions .delete-btn:hover {
        color: #b02a37;
    }
    
    .message-actions .reply-btn {
        color: #17a2b8;
    }
    
    .message-actions .reply-btn:hover {
        color: #0f6674;
    }
    
    /* Reply Preview */
    .reply-preview {
        background: rgba(0,0,0,0.05);
        padding: 6px 10px;
        border-radius: 12px;
        margin-bottom: 8px;
        font-size: 11px;
        border-left: 2px solid #6C3EF4;
    }
    
    .message-sent .reply-preview {
        background: rgba(255,255,255,0.15);
        border-left-color: #fff;
    }
    
    /* Message Info */
    .message-info {
        font-size: 10px;
        margin-top: 4px;
        opacity: 0.7;
        display: flex;
        gap: 8px;
    }
    
    /* Avatar */
    .message-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    /* Typing Indicator */
    .typing-indicator {
        display: inline-block;
        padding: 8px 15px;
        background: #e9ecef;
        border-radius: 20px;
        font-size: 12px;
    }
    
    .typing-indicator span {
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #6C3EF4;
        margin: 0 2px;
        animation: typing 1.4s infinite;
    }
    
    .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
    .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
    
    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); opacity: 0.5; }
        30% { transform: translateY(-5px); opacity: 1; }
    }
    
    /* Reply Indicator */
    .reply-indicator {
        background: #f8f9fa;
        border-left: 3px solid #6C3EF4;
        padding: 10px 15px;
        margin: 0 20px;
        border-radius: 8px;
        display: none;
    }
    
    /* Online Status */
    .online-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
    
    .online-dot.online {
        background: #4CAF50;
        box-shadow: 0 0 5px #4CAF50;
        animation: pulse 1.5s infinite;
    }
    
    .online-dot.offline {
        background: #9E9E9E;
    }
    
    @keyframes pulse {
        0% { opacity: 0.5; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1); }
        100% { opacity: 0.5; transform: scale(0.8); }
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .message-bubble {
            max-width: 85%;
        }
        
        .chat-header {
            padding: 10px 15px;
        }
        
        .chat-messages {
            padding: 15px;
        }
        
        .message-actions {
            top: -25px;
            padding: 2px 8px;
        }
        
        .message-actions button {
            font-size: 10px;
        }
    }
</style>

<div class="page-content">
    <div class="chat-container">
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('chat.index') }}" class="btn btn-sm btn-light d-md-none">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        @php
                            $recipient = null;
                            if(auth()->user()->isStudent()) {
                                $recipient = $conversation->instructor ?? $conversation->admin;
                            } elseif(auth()->user()->isInstructor()) {
                                $recipient = $conversation->user;
                            } else {
                                $recipient = $conversation->user ?? $conversation->instructor;
                            }
                        @endphp
                        <img src="{{ $recipient->avatar_url ?? asset('assets/images/default-avatar.svg') }}" 
                             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        <div>
                            <h6 class="mb-0">{{ $recipient->name ?? 'Support Team' }}</h6>
                            <small class="text-muted">
                                <span class="online-dot {{ $recipient && $recipient->is_online ? 'online' : 'offline' }}"></span>
                                @if($recipient && $recipient->is_online)
                                    Online
                                @else
                                    Last seen {{ $recipient->last_seen ?? 'recently' }}
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
                <div>
                    <span class="badge bg-{{ $conversation->status == 'open' ? 'success' : 'secondary' }}">
                        {{ ucfirst($conversation->status) }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Reply Indicator -->
        <div class="reply-indicator" id="replyIndicator">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-reply me-1"></i> Replying to <strong id="replyToName"></strong>
                    <div class="small text-muted" id="replyMessagePreview"></div>
                </div>
                <button type="button" class="btn btn-sm btn-link text-danger" id="cancelReplyBtn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <!-- Messages Area -->
        <div class="chat-messages" id="chatMessages">
            @foreach($conversation->messages as $msg)
            <div class="message-wrapper {{ $msg->sender_id == auth()->id() ? 'sent' : 'received' }}" 
                 data-message-id="{{ $msg->id }}" 
                 data-sender-id="{{ $msg->sender_id }}">
                
                <!-- Message Actions (Hover to show) -->
                <div class="message-actions">
                    @if($msg->sender_id == auth()->id())
                        <button class="edit-btn" onclick="editMessage({{ $msg->id }})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="delete-btn" onclick="deleteMessage({{ $msg->id }})">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    @endif
                    <button class="reply-btn" onclick="replyToMessage({{ $msg->id }}, '{{ $msg->sender->name }}', `{{ addslashes(Str::limit($msg->message, 50)) }}`)">
                        <i class="fas fa-reply"></i> Reply
                    </button>
                </div>
                
                <div class="d-flex gap-2">
                    @if($msg->sender_id != auth()->id())
                    <img src="{{ $msg->sender->avatar_url ?? asset('assets/images/default-avatar.svg') }}" 
                         class="message-avatar">
                    @endif
                    
                    <div class="message-bubble {{ $msg->sender_id == auth()->id() ? 'message-sent' : 'message-received' }}">
                        @if($msg->parent_id)
                        <div class="reply-preview">
                            <i class="fas fa-reply me-1"></i> Replying to <strong>{{ $msg->parent->sender->name ?? 'Unknown' }}</strong>
                            <div class="small">"{{ Str::limit($msg->parent->message ?? '', 40) }}"</div>
                        </div>
                        @endif
                        
                        <div class="message-text">{{ nl2br(e($msg->message)) }}</div>
                        
                        <div class="message-info">
                            <span>{{ $msg->created_at->format('h:i A') }}</span>
                            @if($msg->is_edited)
                                <span>(edited)</span>
                            @endif
                            @if($msg->sender_id == auth()->id() && $msg->is_read)
                                <span><i class="fas fa-check-double"></i> read</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Typing Indicator -->
        <div id="typingIndicator" class="px-3 py-2" style="display: none;">
            <div class="typing-indicator">
                <span></span><span></span><span></span> Someone is typing...
            </div>
        </div>
        
        <!-- Message Input -->
        <div class="chat-input-area p-3 bg-white border-top">
            <form id="chatForm" method="POST">
                @csrf
                <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
                <input type="hidden" name="parent_id" id="parentId" value="">
                <div class="input-group">
                    <input type="text" name="message" id="messageInput" class="form-control" 
                           placeholder="Type your message..." autocomplete="off" required>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
let typingTimeout = null;

function scrollToBottom() {
    const container = document.getElementById('chatMessages');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
}
scrollToBottom();

// Edit Message
function editMessage(id) {
    const messageDiv = $(`.message-wrapper[data-message-id="${id}"] .message-text`);
    const oldMessage = messageDiv.text();
    const newMessage = prompt('Edit your message:', oldMessage);
    
    if (newMessage && newMessage !== oldMessage) {
        $.ajax({
            url: '{{ url("/chat/message") }}/' + id,
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                message: newMessage
            },
            success: function() {
                location.reload();
            }
        });
    }
}

// Delete Message
function deleteMessage(id) {
    if (confirm('Delete this message?')) {
        $.ajax({
            url: '{{ url("/chat/message") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function() {
                $(`.message-wrapper[data-message-id="${id}"]`).fadeOut(300, function() {
                    $(this).remove();
                });
            }
        });
    }
}

// Reply to Message
function replyToMessage(id, name, messagePreview) {
    $('#parentId').val(id);
    $('#replyToName').text(name);
    $('#replyMessagePreview').text('"' + messagePreview + '"');
    $('#replyIndicator').show();
    $('#messageInput').focus();
}

// Cancel Reply
$('#cancelReplyBtn').on('click', function() {
    $('#parentId').val('');
    $('#replyIndicator').hide();
});

// Send Message
$('#chatForm').on('submit', function(e) {
    e.preventDefault();
    const form = $(this);
    const messageInput = $('#messageInput');
    const message = messageInput.val().trim();
    
    if (!message) return;
    
    $.ajax({
        url: '{{ route("chat.message") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            conversation_id: form.find('[name="conversation_id"]').val(),
            message: message,
            parent_id: $('#parentId').val()
        },
        success: function(response) {
            if (response.success) {
                location.reload();
            }
        },
        error: function() {
            alert('Failed to send message. Please try again.');
        }
    });
});

// Typing Indicator
let typingTimer;
$('#messageInput').on('keyup', function() {
    clearTimeout(typingTimer);
    $.post('{{ route("chat.typing", $conversation->id) }}', {
        _token: '{{ csrf_token() }}',
        is_typing: true,
        user_id: {{ auth()->id() }}
    });
    
    typingTimer = setTimeout(() => {
        $.post('{{ route("chat.typing", $conversation->id) }}', {
            _token: '{{ csrf_token() }}',
            is_typing: false,
            user_id: {{ auth()->id() }}
        });
    }, 1000);
});

// Auto refresh messages
setInterval(function() {
    $.get(window.location.href, function(data) {
        const newHtml = $(data).find('#chatMessages').html();
        const oldHtml = $('#chatMessages').html();
        if (newHtml !== oldHtml) {
            $('#chatMessages').html(newHtml);
            scrollToBottom();
        }
    });
}, 5000);
</script>

@endsection