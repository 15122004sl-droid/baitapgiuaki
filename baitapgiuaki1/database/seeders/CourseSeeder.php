<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo hoặc cập nhật Khóa học 1
        $course1 = Course::updateOrCreate(
            ['slug' => 'lap-trinh-php-laravel-tu-co-ban-den-nang-cao'], // Điều kiện kiểm tra trùng
            [
                'name' => 'Lập trình PHP Laravel từ cơ bản đến nâng cao',
                'description' => 'Khóa học dành cho sinh viên thực tập tại VOTC.',
                'price' => 500000,
                'image' => 'laravel_course.png',
                'status' => 'published',
            ]
        );

        // 2. Tạo hoặc cập nhật Khóa học 2
        $course2 = Course::updateOrCreate(
            ['slug' => 'thiet-ke-giao-dien-voi-flutter'],
            [
                'name' => 'Thiết kế giao diện với Flutter',
                'description' => 'Hướng dẫn xây dựng UI hiện đại, Glassmorphism.',
                'price' => 750000,
                'image' => 'flutter_course.png',
                'status' => 'published',
            ]
        );

        // 3. Xóa dữ liệu cũ của Lessons/Enrollments để tránh trùng lặp khi seed lại
        Lesson::whereIn('course_id', [$course1->id, $course2->id])->delete();
        Enrollment::whereIn('course_id', [$course1->id, $course2->id])->delete();

        // 4. Tạo lại Bài học mẫu
        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Hướng dẫn cài đặt môi trường XAMPP và Composer',
            'content' => 'Nội dung bài học về cấu hình C:\xampp3\...',
            'order' => 1,
        ]);

        // 5. Tạo lại Lượt đăng ký mẫu
        Enrollment::create([
            'course_id' => $course1->id,
            'student_name' => 'Nguyễn Văn A',
            'student_email' => 'vana@example.com',
        ]);
    }
}