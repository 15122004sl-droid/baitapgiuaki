@extends('layouts.master')

@section('main-content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold m-0 text-primary">Thêm Học Viên Mới</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Họ tên</label>
                    <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="student@example.com" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Khóa học đăng ký</label>
                    <input type="text" name="course_name" class="form-control" placeholder="Laravel Backend" required>
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-success px-5 shadow-sm">Lưu học viên</button>
            <a href="{{ route('students.index') }}" class="btn btn-light px-4">Hủy</a>
        </form>
    </div>
</div>
@endsection