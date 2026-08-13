<?php
/**
 * FILE: app/Models/ChatConversation.php
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatConversation extends Model
{
    protected $table = 'chat_conversations';

    protected $fillable = [
        'user_id', 'instructor_id', 'admin_id', 'subject', 'status', 'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id', 'id')->orderBy('created_at', 'asc');
    }

    public function lastMessage()
    {
        return $this->hasOne(ChatMessage::class, 'conversation_id', 'id')->latestOfMany();
    }

    public function unreadMessagesCount()
    {
        return $this->messages()
            ->where('is_read', false)
            ->where('sender_id', '!=', auth()->id())
            ->count();
    }

    /**
     * Group all messages by calendar day, useful for date separators.
     * Returns: ['2026-06-30' => Collection<ChatMessage>, ...]
     */
    public function messagesGroupedByDate()
    {
        return $this->messages->groupBy(fn($msg) => $msg->created_at->format('Y-m-d'));
    }
}