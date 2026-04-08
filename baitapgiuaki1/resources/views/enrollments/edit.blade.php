@extends('layouts.master')
@section('main-content')
<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold mb-4">Chỉnh sửa thông tin học viên</h4>
        <form action="{{ route('enrollments.update', $enrollment->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Họ tên học viên</label>
                <input type="text" name="student_name" class="form-control" value="{{ $enrollment->student_name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Email liên hệ</label>
                <input type="email" name="student_email" class="form-control" value="{{ $enrollment->student_email }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Khóa học đăng ký</label>
                <select name="course_id" class="form-select" required>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ $enrollment->course_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4 rounded-pill">Lưu thay đổi</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-light px-4 rounded-pill">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection