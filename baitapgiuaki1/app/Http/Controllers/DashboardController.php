<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;

class DashboardController extends Controller
{
   public function index()
{
    $totalCourses = \App\Models\Course::count();
    $totalStudents = \App\Models\Enrollment::count();
    $totalRevenue = \App\Models\Course::sum('price');
    $recentCourses = \App\Models\Course::latest()->take(5)->get();
    
    // Lấy khóa học có nhiều học viên nhất
    $hotCourse = \App\Models\Course::withCount('enrollments')
                  ->orderBy('enrollments_count', 'desc')
                  ->first();

    return view('dashboard', compact('totalCourses', 'totalStudents', 'totalRevenue', 'recentCourses', 'hotCourse'));
}
}