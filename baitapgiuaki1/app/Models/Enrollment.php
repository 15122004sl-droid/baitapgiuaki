<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = ['student_name', 'student_email', 'course_id'];

    // QUAN TRỌNG: Định nghĩa quan hệ với Course để hiển thị tên khóa học
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}