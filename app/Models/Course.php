<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','category_id','title','slug','description','short_description',
        'thumbnail','preview_video','price','discount_price','level','language',
        'duration','total_lessons','requirements','what_you_learn','is_free',
        'is_featured','status','rejection_reason','total_enrolled','total_reviews','average_rating',
    ];

    protected $casts = [
        'is_free'     => 'boolean',
        'is_featured' => 'boolean',
        'price'       => 'decimal:2',
        'discount_price' => 'decimal:2',
        'average_rating' => 'decimal:2',
    ];

    public function instructor()   { return $this->belongsTo(User::class, 'user_id'); }
    public function category()     { return $this->belongsTo(Category::class); }
    public function sections()     { return $this->hasMany(Section::class)->orderBy('order_no'); }
    public function lessons()      { return $this->hasMany(Lesson::class); }
    public function enrollments()  { return $this->hasMany(Enrollment::class); }
    public function reviews()      { return $this->hasMany(Review::class)->where('is_approved', true); }
    public function quizzes()      { return $this->hasMany(Quiz::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function wishlists()    { return $this->hasMany(Wishlist::class); }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->is_free) return 0;
        return $this->discount_price > 0 ? (float)$this->discount_price : (float)$this->price;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (empty($this->thumbnail) || $this->thumbnail === 'default_course.jpg') {
            return asset('assets/images/course-placeholder.svg');
        }
        return asset('uploads/thumbnails/' . $this->thumbnail);
    }

    public function getFormattedDurationAttribute(): string
    {
        $m = $this->duration;
        if ($m < 60) return "{$m}m";
        $h = floor($m / 60); $r = $m % 60;
        return $r > 0 ? "{$h}h {$r}m" : "{$h}h";
    }

    public function scopePublished($q)  { return $q->where('status', 'published'); }
    public function scopeFeatured($q)   { return $q->where('is_featured', true); }
    public function scopeFree($q)       { return $q->where('is_free', true); }
    public function scopePaid($q)       { return $q->where('is_free', false); }
}
