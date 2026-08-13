<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageDeleted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $messageId;
    public $conversation_id;

    public function __construct($messageId, $conversationId)
    {
        $this->messageId = $messageId;
        $this->conversation_id = $conversationId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->conversation_id);
    }

    public function broadcastAs()
    {
        return 'message-deleted';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->messageId,
            'conversation_id' => $this->conversation_id,
        ];
    }
}