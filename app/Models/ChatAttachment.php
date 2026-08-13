<?php
/**
 * FILE: app/Models/ChatAttachment.php
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ChatAttachment extends Model
{
    protected $table = 'chat_attachments';

    protected $fillable = [
        'message_id', 'file_name', 'file_path', 'file_type', 'file_extension', 'file_size',
    ];

    public function message()
    {
        return $this->belongsTo(ChatMessage::class, 'message_id');
    }

    public function getFileUrlAttribute(): string
    {
        if (empty($this->file_path)) {
            return '';
        }
        
        // 🔥 FIX: Generate correct URL for storage files
        $path = 'storage/' . $this->file_path;
        return asset($path);
    }

    public function getIsImageAttribute(): bool
    {
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'ico', 'jfif', 'avif', 'tiff'];
        return in_array(strtolower($this->file_extension), $imageExtensions);
    }

    public function getIsPdfAttribute(): bool
    {
        return strtolower($this->file_extension) === 'pdf';
    }

    public function getIsDocumentAttribute(): bool
    {
        $docExtensions = ['doc', 'docx', 'txt', 'rtf', 'odt'];
        return in_array(strtolower($this->file_extension), $docExtensions);
    }

    public function getIsSpreadsheetAttribute(): bool
    {
        $spreadsheetExtensions = ['xls', 'xlsx', 'csv', 'ods'];
        return in_array(strtolower($this->file_extension), $spreadsheetExtensions);
    }

    public function getFileIconAttribute(): string
    {
        $ext = strtolower($this->file_extension);
        
        $icons = [
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'xls' => 'fa-file-excel',
            'xlsx' => 'fa-file-excel',
            'csv' => 'fa-file-csv',
            'txt' => 'fa-file-alt',
            'zip' => 'fa-file-archive',
            'rar' => 'fa-file-archive',
            '7z' => 'fa-file-archive',
            'mp4' => 'fa-file-video',
            'mov' => 'fa-file-video',
            'avi' => 'fa-file-video',
            'mp3' => 'fa-file-audio',
            'wav' => 'fa-file-audio',
            'jpg' => 'fa-file-image',
            'jpeg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'gif' => 'fa-file-image',
            'svg' => 'fa-file-image',
            'webp' => 'fa-file-image',
            'jfif' => 'fa-file-image',
        ];
        
        return $icons[$ext] ?? 'fa-file';
    }

    public function getFileColorAttribute(): string
    {
        $ext = strtolower($this->file_extension);
        
        $colors = [
            'pdf' => '#dc3545',
            'doc' => '#2b5797',
            'docx' => '#2b5797',
            'xls' => '#217346',
            'xlsx' => '#217346',
            'csv' => '#217346',
            'txt' => '#6c757d',
            'zip' => '#ffc107',
            'rar' => '#ffc107',
            '7z' => '#ffc107',
            'mp4' => '#6f42c1',
            'mov' => '#6f42c1',
            'avi' => '#6f42c1',
            'mp3' => '#fd7e14',
            'wav' => '#fd7e14',
            'jpg' => '#28a745',
            'jpeg' => '#28a745',
            'png' => '#28a745',
            'gif' => '#28a745',
            'svg' => '#28a745',
            'webp' => '#28a745',
            'jfif' => '#28a745',
        ];
        
        return $colors[$ext] ?? '#6c757d';
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $s = (int)$this->file_size;
        if ($s < 1024) {
            return $s . ' B';
        } elseif ($s < 1048576) {
            return round($s / 1024, 1) . ' KB';
        } elseif ($s < 1073741824) {
            return round($s / 1048576, 1) . ' MB';
        } else {
            return round($s / 1073741824, 1) . ' GB';
        }
    }
}