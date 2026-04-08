<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request) {
        $query = Course::withCount('lessons');

        // Tìm kiếm theo tên
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $courses = $query->latest()->get();
        return view('courses.index', compact('courses'));
    }

    public function create() {
        return view('courses.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required',
            'description' => 'nullable|string',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image_upload')) {
            // Lưu ảnh vào storage/public/courses
            $data['image'] = $request->file('image_upload')->store('courses', 'public');
        }

        Course::create($data);
        return redirect()->route('courses.index')->with('success', 'Thêm khóa học thành công!');
    }

    public function show($id) {
        // Trang quản lý bài giảng (Ảnh có nút vàng)
        $course = Course::with('lessons')->withCount('enrollments')->findOrFail($id);
        return view('courses.show', compact('course'));
    }

    public function edit($id) {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id) {
        $course = Course::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required',
            'description' => 'nullable|string',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image_upload')) {
            // Xóa ảnh cũ để tránh rác server
            if ($course->image) { Storage::disk('public')->delete($course->image); }
            $data['image'] = $request->file('image_upload')->store('courses', 'public');
        }

        // Fix lỗi Data Truncated: Đảm bảo dữ liệu status khớp với database
        $course->update($data);
        return redirect()->route('courses.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id) {
        $course = Course::findOrFail($id);
        if ($course->image) { Storage::disk('public')->delete($course->image); }
        $course->delete();
        return redirect()->route('courses.index');
    }
}