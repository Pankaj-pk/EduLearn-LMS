<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CallAccepted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $callerId;
    public $calleeId;
    public $callId;

    public function __construct($callerId, $calleeId, $callId)
    {
        $this->callerId = $callerId;
        $this->calleeId = $calleeId;
        $this->callId = $callId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->callerId);
    }

    public function broadcastAs()
    {
        return 'call-accepted';
    }

    public function broadcastWith()
    {
        return [
            'caller_id' => $this->callerId,
            'callee_id' => $this->calleeId,
            'call_id' => $this->callId,
        ];
    }
}