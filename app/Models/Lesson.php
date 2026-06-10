<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lesson extends Model {
    protected $fillable = ['section_id','course_id','title','description','type','content','video_url','pdf_file','duration','order_no','is_preview','is_published'];
    protected $casts = ['is_preview' => 'boolean','is_published' => 'boolean'];
    public function section()  { return $this->belongsTo(Section::class); }
    public function course()   { return $this->belongsTo(Course::class); }
    public function progress() { return $this->hasMany(LessonProgress::class); }
    public function getVideoEmbedUrlAttribute(): ?string {
        if (!$this->content) return null;
        if (preg_match('/youtu\.?be(?:\.com)?\/(?:watch\?v=|embed\/|v\/|)([\w\-]{11})/', $this->content, $m))
            return "https://www.youtube.com/embed/{$m[1]}?rel=0";
        if (preg_match('/vimeo\.com\/(\d+)/', $this->content, $m))
            return "https://player.vimeo.com/video/{$m[1]}";
        return $this->content;
    }
}
