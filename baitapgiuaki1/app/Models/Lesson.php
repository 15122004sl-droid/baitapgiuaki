<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    // Cho phép lưu các cột này vào SQL
    protected $fillable = ['title', 'course_id', 'content', 'video_url'];

    public function course() {
        return $this->belongsTo(Course::class);
    }
}