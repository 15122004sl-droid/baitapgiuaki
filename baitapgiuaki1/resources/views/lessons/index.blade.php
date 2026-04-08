@extends('layouts.master')

@section('main-content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Quản lý bài học</h3>
        <a href="{{ route('lessons.create', ['course_id' => $course_id]) }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fa fa-plus-circle me-2"></i> Thêm bài học mới
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-check-circle fs-4 me-2"></i>
                <strong>{{ session('success') }}</strong>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <form action="{{ route('lessons.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-10">
                <select name="course_id" class="form-select border-0 bg-light" onchange="this.form.submit()">
                    <option value="">-- Tất cả khóa học --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ (isset($course_id) && $course_id == $c->id) ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100 rounded-3">Lọc</button>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" width="100">Thứ tự</th>
                        <th>Tiêu đề bài học</th>
                        <th>Khóa học</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lessons as $lesson)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#{{ $lesson->order }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $lesson->title }}</div>
                            <small class="text-muted"><i class="fa fa-video-camera me-1"></i> Video: {{ $lesson->video_url ?? 'N/A' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info rounded-pill px-3">
                                {{ $lesson->course->name }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('lessons.edit', $lesson->id) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                    <i class="fa fa-edit"></i>
                                </a>
                                
                                <form action="{{ route('lessons.destroy', $lesson->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa bài học này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                            <p class="text-muted">Chưa có bài học nào cho khóa học này.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .bg-info-subtle { background-color: #e0f7fa !important; color: #00838f !important; }
    .rounded-4 { border-radius: 1rem !important; }
    .table thead th { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
</style>
@endsection