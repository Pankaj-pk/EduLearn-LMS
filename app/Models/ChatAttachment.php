<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ChatAttachment extends Model
{
    protected $table = 'chat_attachments';

    protected $fillable = [
        'message_id', 'file_name', 'file_path', 'file_type', 'file_extension', 'file_size',
    ];

    // ── Relationships ─────────────────────────────────────────────────

    public function message()
    {
        return $this->belongsTo(ChatMessage::class, 'message_id');
    }

    // ── Accessors ─────────────────────────────────────────────────────

    /**
     * Returns a fully qualified public URL.
     * file_path is stored relative to the 'public' disk, e.g. "chat/filename.pdf"
     * This resolves to  /storage/chat/filename.pdf  after  php artisan storage:link
     */
    public function getFileUrlAttribute(): string
    {
        // Storage::disk('public')->url() returns the correct public URL on all environments
        return Storage::disk('public')->url($this->file_path);
    }

    /** True when the file is a displayable image. */
    public function getIsImageAttribute(): bool
    {
        return in_array(strtolower($this->file_extension), [
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg',
        ]);
    }

    /** Human-readable file size. */
    public function getFileSizeFormattedAttribute(): string
    {
        $s = $this->file_size;
        if ($s < 1024)    return $s . ' B';
        if ($s < 1048576) return round($s / 1024, 1) . ' KB';
        return round($s / 1048576, 1) . ' MB';
    }

    /** FontAwesome icon class. */
    public function getIconAttribute(): string
    {
        $map = [
            'jpg'  => 'fa-file-image', 'jpeg' => 'fa-file-image',
            'png'  => 'fa-file-image', 'gif'  => 'fa-file-image',
            'webp' => 'fa-file-image', 'svg'  => 'fa-file-image',
            'pdf'  => 'fa-file-pdf',
            'xls'  => 'fa-file-excel', 'xlsx' => 'fa-file-excel',
            'csv'  => 'fa-file-csv',
            'doc'  => 'fa-file-word',  'docx' => 'fa-file-word',
            'txt'  => 'fa-file-alt',
            'zip'  => 'fa-file-archive','rar' => 'fa-file-archive',
            'mp4'  => 'fa-file-video', 'mov'  => 'fa-file-video',
            'mp3'  => 'fa-file-audio', 'wav'  => 'fa-file-audio',
        ];
        return $map[strtolower($this->file_extension)] ?? 'fa-file';
    }

    /** Bootstrap color name for badges/icons. */
    public function getColorAttribute(): string
    {
        $map = [
            'jpg'  => 'danger',  'jpeg' => 'danger',  'png' => 'info',
            'gif'  => 'warning', 'svg'  => 'primary',
            'pdf'  => 'danger',
            'xls'  => 'success', 'xlsx' => 'success', 'csv' => 'success',
            'doc'  => 'primary', 'docx' => 'primary',
            'zip'  => 'dark',    'rar'  => 'dark',
            'mp4'  => 'info',    'mp3'  => 'info',
        ];
        return $map[strtolower($this->file_extension)] ?? 'secondary';
    }
}