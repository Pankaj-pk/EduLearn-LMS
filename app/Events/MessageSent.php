<?php
/**
 * FILE: app/Events/MessageSent.php
 * Broadcasts a new chat message to all participants in real time via Pusher.
 */

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $conversationId;
    public int $messageId;
    public string $html;
    public int $senderId;

    public function __construct(int $conversationId, int $messageId, string $html, int $senderId)
    {
        $this->conversationId = $conversationId;
        $this->messageId      = $messageId;
        $this->html           = $html;
        $this->senderId       = $senderId;
    }

    /**
     * Each conversation gets its own private channel.
     * Channel name: chat.conversation.{id}
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.conversation.' . $this->conversationId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'message_id'      => $this->messageId,
            'html'            => $this->html,
            'sender_id'       => $this->senderId,
            'conversation_id' => $this->conversationId,
        ];
    }
}