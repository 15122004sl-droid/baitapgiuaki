<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request) {
        $courses = Course::all();
        $query = Enrollment::with('course');

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $enrollments = $query->latest()->get();
        return view('enrollments.index', compact('enrollments', 'courses'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'student_name' => 'required',
            'student_email' => 'required|email',
            'course_id' => 'required|exists:courses,id'
        ]);
        Enrollment::create($data);
        return redirect()->back()->with('success', 'Thêm học viên mới thành công!');
    }

    // Trang sửa học viên
    public function edit($id) {
        $enrollment = Enrollment::findOrFail($id);
        $courses = Course::all();
        return view('enrollments.edit', compact('enrollment', 'courses'));
    }

    // Cập nhật thông tin học viên vào SQL
    public function update(Request $request, $id) {
        $enrollment = Enrollment::findOrFail($id);
        $data = $request->validate([
            'student_name' => 'required',
            'student_email' => 'required|email',
            'course_id' => 'required|exists:courses,id'
        ]);
        
        $enrollment->update($data);
        return redirect()->route('enrollments.index')->with('success', 'Cập nhật học viên thành công!');
    }

    public function destroy($id) {
        Enrollment::findOrFail($id)->delete();
        return redirect()->back();
    }
}