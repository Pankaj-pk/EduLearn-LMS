<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model {
    protected $fillable = ['name','slug','icon','description','is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function courses() { return $this->hasMany(Course::class); }
    public function publishedCourses() { return $this->hasMany(Course::class)->where('status','published'); }
}
