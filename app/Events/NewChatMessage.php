<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewChatMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $sender;
    public $attachments;
    public $conversation_id;

    public function __construct(ChatMessage $message)
    {
        $this->message = $message;
        $this->sender = $message->sender;
        $this->attachments = $message->attachments;
        $this->conversation_id = $message->conversation_id; // 🔥 Add this
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->conversation_id);
    }

    public function broadcastAs()
    {
        return 'new-message';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->conversation_id,
            'message' => $this->message->message,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->sender->name,
            'sender_avatar' => $this->sender->avatar_url,
            'is_read' => $this->message->is_read,
            'is_edited' => $this->message->is_edited,
            'created_at' => $this->message->created_at->format('h:i A'),
            'created_at_full' => $this->message->created_at->format('F d, Y h:i A'),
            'attachments' => $this->attachments->map(function ($attachment) {
                return [
                    'id' => $attachment->id,
                    'file_name' => $attachment->file_name,
                    'file_url' => $attachment->file_url,
                    'file_type' => $attachment->file_type,
                    'file_extension' => $attachment->file_extension,
                    'file_size_formatted' => $attachment->file_size_formatted,
                    'is_image' => $attachment->is_image,
                ];
            }),
        ];
    }
}