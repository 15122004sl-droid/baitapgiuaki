<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;

/*
|--------------------------------------------------------------------------
| Web Routes - VOTC Admin Pro (Sạch & Chuẩn)
|--------------------------------------------------------------------------
*/

// 1. Trang chủ Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. Quản lý Khóa học (Đầy đủ Index, Create, Store, Show, Edit, Update, Destroy)
Route::resource('courses', CourseController::class);

// Thêm route khôi phục nếu bạn dùng Soft Delete (Tùy chọn)
Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');

// 3. Quản lý Học viên (Đầy đủ Index, Create, Store, Edit, Update, Destroy)
Route::resource('enrollments', EnrollmentController::class);

// 4. Quản lý Bài học
Route::resource('lessons', LessonController::class);

/* LƯU Ý: 
   Sử dụng Route::resource sẽ tự động tạo ra các đường dẫn chuẩn:
   - GET /enrollments          => index (Danh sách + Tìm kiếm)
   - POST /enrollments         => store (Lưu học viên mới)
   - GET /enrollments/{id}/edit => edit (Trang sửa học viên)
   - PUT /enrollments/{id}      => update (Cập nhật học viên vào SQL)
   - DELETE /enrollments/{id}   => destroy (Xóa học viên)
*/