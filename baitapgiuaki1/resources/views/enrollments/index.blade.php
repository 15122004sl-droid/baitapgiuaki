@extends('layouts.master')
@section('main-content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Quản lý học viên theo khóa</h2>
        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addStudentModal">+ Thêm học viên mới</button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <form action="{{ route('enrollments.index') }}" method="GET" class="row align-items-end">
            <div class="col-md-8">
                <label class="small fw-bold mb-2 text-secondary">Chọn khóa học để xem học viên:</label>
                <select name="course_id" class="form-select border-0 bg-light" onchange="this.form.submit()">
                    <option value="">-- Tất cả khóa học --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <table class="table align-middle">
            <thead class="text-secondary small">
                <tr><th>HỌ TÊN</th><th>EMAIL</th><th>KHÓA HỌC</th><th class="text-center">THAO TÁC</th></tr>
            </thead>
            <tbody>
                @foreach($enrollments as $item)
                <tr>
                    <td class="fw-bold">{{ $item->student_name }}</td>
                    <td>{{ $item->student_email }}</td>
                    <td class="text-primary">{{ $item->course->name }}</td>
                    <td class="text-center">
                        <a href="{{ route('enrollments.edit', $item->id) }}" class="btn btn-sm text-primary border-0"><i class="fas fa-edit"></i></a>
                        
                        <form action="{{ route('enrollments.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm text-danger border-0" onclick="return confirm('Xóa?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('enrollments.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <h5 class="fw-bold mb-4">Đăng ký học viên mới</h5>
                    <div class="mb-3"><label class="small fw-bold">HỌ TÊN</label><input type="text" name="student_name" class="form-control" required></div>
                    <div class="mb-3"><label class="small fw-bold">EMAIL</label><input type="email" name="student_email" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="small fw-bold">KHÓA HỌC</label>
                        <select name="course_id" class="form-select" required>
                            @foreach($courses as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 mt-3">Xác nhận thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection