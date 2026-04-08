@extends('layouts.master')
@section('main-content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 mx-auto" style="max-width: 600px;">
        <h4 class="fw-bold mb-4">Thêm học viên mới</h4>
        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Tên học viên</label>
                <input type="text" name="student_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="student_email" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Khóa học</label>
                <select name="course_id" class="form-select" required>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Lưu thông tin</button>
        </form>
    </div>
</div>
@endsection