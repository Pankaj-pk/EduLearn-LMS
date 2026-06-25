@php
    $user = auth()->user();
    if ($user->isStudent())        $otherUser = $conv->instructor ?? $conv->admin;
    elseif ($user->isInstructor()) $otherUser = $conv->user ?? $conv->admin;
    else                           $otherUser = $conv->user ?? $conv->instructor;
    if (!$otherUser) return;

    $unread   = $conv->unreadMessagesCount();
    $lastMsg  = $conv->lastMessage ? \Str::limit($conv->lastMessage->message, 38) : 'No messages';
    $lastTime = $conv->last_message_at ? $conv->last_message_at->diffForHumans() : $conv->created_at->diffForHumans();
    $roleMap  = ['admin'=>'Admin','instructor'=>'Instructor','student'=>'Student'];
    $roleDisp = $roleMap[$otherUser->role??''] ?? '';
@endphp
<div class="chat-user-item" data-conversation-id="{{ $conv->id }}">
    <div class="chat-user-avatar">
        <img src="{{ $otherUser->avatar_url ?? asset('assets/images/default-avatar.svg') }}" alt="">
        <div class="online-dot {{ $otherUser->is_online ? 'online' : 'offline' }}"></div>
    </div>
    <div class="chat-user-info">
        <h6>
            <div>{{ $otherUser->name }}<span class="user-role">({{ $roleDisp }})</span></div>
            <span class="chat-time">{{ $lastTime }}</span>
        </h6>
        <p>
            {{ $lastMsg }}
            @if($unread > 0)<span class="unread-badge">{{ $unread }}</span>@endif
        </p>
    </div>
</div>