<?php
// namespace App\Models;
// use Illuminate\Database\Eloquent\Model;
// class Review extends Model {
//     protected $fillable = ['user_id','course_id','rating','review_text','is_approved'];
//     protected $casts = ['is_approved' => 'boolean'];
//     public function user()   { return $this->belongsTo(User::class); }
//     public function course() { return $this->belongsTo(Course::class); }
// }


namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Review extends Model {
    protected $fillable = ['user_id','course_id','rating','review_text','is_approved'];
    protected $casts = ['is_approved' => 'boolean'];

    public function user()   { return $this->belongsTo(User::class); }
    public function course() { return $this->belongsTo(Course::class); }

    // Scope for approved reviews
    public function scopeApproved($query) {
        return $query->where('is_approved', true);
    }
}