@extends('layouts.master')

@section('main-content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">Tổng quan hệ thống Quản lý</h3>
    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="{{ route('courses.index') }}" class="text-decoration-none">
                <div class="card bg-primary text-white border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><p class="mb-0 opacity-75 small">Tổng Khóa học</p><h2 class="fw-bold mb-0">{{ $totalCourses }}</h2></div>
                        <i class="fa fa-book fa-2x opacity-25"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('enrollments.index') }}" class="text-decoration-none">
                <div class="card bg-success text-white border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><p class="mb-0 opacity-75 small">Tổng Học viên</p><h2 class="fw-bold mb-0">{{ $totalStudents }}</h2></div>
                        <i class="fa fa-graduation-cap fa-2x opacity-25"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('courses.index') }}" class="text-decoration-none">
                <div class="card bg-warning text-dark border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><p class="mb-0 opacity-75 small">Tổng doanh thu</p><h2 class="fw-bold mb-0">{{ number_format($totalRevenue) }}đ</h2></div>
                        <i class="fa fa-money fa-2x opacity-25"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ $hotCourse ? route('courses.show', $hotCourse->id) : '#' }}" class="text-decoration-none">
                <div class="card bg-danger text-white border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="max-width: 80%"><p class="mb-0 opacity-75 small">Khóa học HOT nhất</p><h5 class="fw-bold text-truncate mb-0">{{ $hotCourse->name ?? 'N/A' }}</h5></div>
                        <i class="fa fa-fire fa-2x opacity-25"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white p-3 border-0"><h6 class="fw-bold mb-0 text-primary">Khóa học mới cập nhật</h6></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light small">
                    <tr><th class="ps-3">Tên khóa học</th><th>Ngày tạo</th><th class="text-center">Hành động</th></tr>
                </thead>
                <tbody>
                    @foreach($recentCourses as $course)
                    <tr>
                        <td class="fw-bold ps-3">{{ $course->name }}</td>
                        <td class="text-muted small">{{ $course->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Chi tiết</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>.hover-card { transition: 0.3s; } .hover-card:hover { transform: translateY(-5px); filter: brightness(1.1); }</style>
@endsection