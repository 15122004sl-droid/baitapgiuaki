@extends('layouts.master')

@section('main-content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Khóa học: {{ $course->name }}</h2>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary rounded-pill px-4">Quay lại</a>
    </div>

    <div class="row">
        <div class="col-md-9">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0">Quản lý Bài giảng</h5>
                    <a href="{{ route('lessons.create', ['course_id' => $course->id]) }}" class="btn btn-primary btn-sm px-3 shadow-sm">Thêm bài mới</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="bg-light">
                            <tr class="small text-uppercase">
                                <th class="text-center" style="width: 80px;">STT</th>
                                <th>Tiêu đề</th>
                                <th>Link Video</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($course->lessons as $index => $ls)
                            <tr>
                                <td class="text-center fw-bold text-secondary">{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $ls->title }}</td>
                                <td>
                                    @if($ls->video_url)
                                        <a href="{{ $ls->video_url }}" target="_blank" class="text-primary text-decoration-none">
                                            Xem video
                                        </a>
                                    @else
                                        <span class="text-muted small">Chưa có link</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('lessons.destroy', $ls->id) }}" method="POST" onsubmit="return confirm('Bạn muốn xóa bài này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0 border-0">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">Chưa có bài giảng nào.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <h6 class="text-secondary fw-bold mb-3">Tổng số học viên</h6>
                <div class="py-2">
                    <h1 class="display-3 fw-bold text-primary mb-0">{{ $course->enrollments_count ?? 0 }}</h1>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection