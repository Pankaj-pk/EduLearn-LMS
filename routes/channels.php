<?php

use App\Models\ChatConversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    $conv = ChatConversation::find($conversationId);
    if (!$conv) return false;

    // Admin can access any chat channel
    if ($user->role === 'admin') return true;

    // Check if user is participant
    return $conv->user_id === $user->id
        || $conv->instructor_id === $user->id
        || $conv->admin_id === $user->id;
});

// 🔥 ADDED — required for call events (IncomingCall, CallAccepted, CallRejected, CallEnded)
Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});