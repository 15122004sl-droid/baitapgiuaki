@extends('layouts.master')

@section('main-content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold mb-4 text-primary">Chỉnh sửa Học viên</h4>
        
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label class="form-label fw-bold">Họ tên</label>
                <input type="text" name="name" class="form-control rounded-3" value="{{ $student->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control rounded-3" value="{{ $student->email }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Khóa học đăng ký</label>
                <select name="course_id" class="form-select rounded-3" required>
                    <option value="">-- Chọn lại khóa học --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ $student->course_id == $course->id ? 'selected' : '' }}>
                            {{ $course->name }} ({{ number_format($course->price) }}đ)
                        </option>
                    @endforeach
                </select>
                <div class="form-text mt-2 text-muted">
                    Hệ thống sẽ tự động cập nhật doanh thu Dashboard dựa trên giá của khóa học bạn chọn.
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm fw-bold">Lưu thay đổi</button>
                <a href="{{ route('students.index') }}" class="btn btn-light ms-2 px-4 rounded-pill">Hủy bỏ</a>
            </div>
        </form>
    </div>
</div>
@endsection