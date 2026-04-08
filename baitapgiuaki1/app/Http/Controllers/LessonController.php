<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function create(Request $request) {
        $courses = Course::all();
        $selected_course = $request->course_id; 
        return view('lessons.create', compact('courses', 'selected_course'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'video_url' => 'nullable|url',
        ]);

        Lesson::create($data);
        return redirect()->route('courses.show', $request->course_id)
                         ->with('success', 'Thêm bài giảng thành công!');
    }

    // HÀM XÓA BÀI GIẢNG (QUAN TRỌNG)
    public function destroy($id) {
        $lesson = Lesson::findOrFail($id);
        $course_id = $lesson->course_id; // Lưu lại ID khóa học để quay về đúng trang
        $lesson->delete();

        return redirect()->route('courses.show', $course_id)
                         ->with('success', 'Đã xóa bài giảng thành công!');
    }
}