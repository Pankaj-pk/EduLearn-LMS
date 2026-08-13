<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMessage extends Model
{
    use SoftDeletes;

    protected $table = 'chat_messages';

    protected $fillable = [
        'conversation_id', 'sender_id', 'message', 'parent_id',
        'is_read', 'read_at', 'is_edited', 'edited_at',
    ];

    protected $casts = [
        'is_read'   => 'boolean',
        'is_edited' => 'boolean',
        'read_at'   => 'datetime',
        'edited_at' => 'datetime',
    ];

    // ── Relationships ─────────────────────────────────────────────────────

    public function conversation()
    {
        return $this->belongsTo(ChatConversation::class, 'conversation_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function parent()
    {
        return $this->belongsTo(ChatMessage::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(ChatMessage::class, 'parent_id');
    }

    public function attachments()
    {
        return $this->hasMany(ChatAttachment::class, 'message_id');
    }
}

