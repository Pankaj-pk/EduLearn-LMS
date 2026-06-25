@foreach($conversations as $conv)
@php
    $otherUser = null;
    if(auth()->user()->isStudent()) {
        $otherUser = $conv->instructor ?? $conv->admin;
    } elseif(auth()->user()->isInstructor()) {
        $otherUser = $conv->user;
    } else {
        $otherUser = $conv->user ?? $conv->instructor;
    }
    $unreadCount = $conv->unreadMessagesCount();
    $lastMsg = $conv->lastMessage ? Str::limit($conv->lastMessage->message, 40) : 'No messages';
    $lastTime = $conv->last_message_at ? $conv->last_message_at->diffForHumans() : $conv->created_at->diffForHumans();
@endphp
<div class="chat-user-item" data-id="{{ $conv->id }}">
    <div class="chat-user-avatar">
        <img src="{{ $otherUser->avatar_url ?? asset('assets/images/default-avatar.svg') }}">
        <div class="online-dot {{ $otherUser && $otherUser->is_online ? 'online' : 'offline' }}"></div>
    </div>
    <div class="chat-user-info">
        <h6>
            {{ $otherUser->name ?? 'Unknown' }}
            <span class="chat-time">{{ $lastTime }}</span>
        </h6>
        <p>
            {{ $lastMsg }}
            @if($unreadCount > 0)
                <span class="unread-badge">{{ $unreadCount }}</span>
            @endif
        </p>
    </div>
</div>
@endforeach