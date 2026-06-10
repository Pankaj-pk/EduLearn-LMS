<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Quiz extends Model {
    protected $fillable = ['course_id','lesson_id','title','description','time_limit','passing_marks','max_attempts','shuffle_questions','is_published'];
    protected $casts = ['shuffle_questions' => 'boolean','is_published' => 'boolean'];
    public function course()    { return $this->belongsTo(Course::class); }
    public function lesson()    { return $this->belongsTo(Lesson::class); }
    public function questions() { return $this->hasMany(Question::class)->orderBy('order_no'); }
    public function attempts()  { return $this->hasMany(QuizAttempt::class); }
}
