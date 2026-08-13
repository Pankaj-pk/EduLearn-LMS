<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class IncomingCall implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $callerId;
    public $callerName;
    public $callerAvatar;
    public $callType;
    public $callId;
    public $receiverId; // 🔥 NEW — this is who the call must ring for

    public function __construct($callerId, $callerName, $callerAvatar, $callType, $callId, $receiverId)
    {
        $this->callerId = $callerId;
        $this->callerName = $callerName;
        $this->callerAvatar = $callerAvatar;
        $this->callType = $callType;
        $this->callId = $callId;
        $this->receiverId = $receiverId;
    }

    public function broadcastOn()
    {
        // 🔥 FIXED: must broadcast on the RECEIVER's channel, not the caller's
        return new PrivateChannel('user.' . $this->receiverId);
    }

    public function broadcastAs()
    {
        return 'incoming-call';
    }

    public function broadcastWith()
    {
        return [
            'caller_id' => $this->callerId,
            'caller_name' => $this->callerName,
            'caller_avatar' => $this->callerAvatar,
            'call_type' => $this->callType,
            'call_id' => $this->callId,
        ];
    }
}