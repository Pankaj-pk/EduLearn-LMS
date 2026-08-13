<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEdited implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $conversation_id;

    public function __construct(ChatMessage $message)
    {
        $this->message = $message;
        $this->conversation_id = $message->conversation_id;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->conversation_id);
    }

    public function broadcastAs()
    {
        return 'message-edited';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'message' => $this->message->message,
            'is_edited' => $this->message->is_edited,
            'edited_at' => $this->message->edited_at ? $this->message->edited_at->format('h:i A') : null,
            'conversation_id' => $this->conversation_id,
        ];
    }
}