@extends('layouts.master')

@section('main-content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h3 class="fw-bold mb-4">Thêm bài giảng mới</h3>

        <form action="{{ route('lessons.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="fw-bold small text-uppercase">Chọn khóa học</label>
                <select name="course_id" class="form-select border-0 bg-light mt-2">
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ isset($selected_course) && $selected_course == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="fw-bold small text-uppercase">Tiêu đề bài giảng</label>
                <input type="text" name="title" class="form-control border-0 bg-light mt-2" placeholder="Nhập tên bài học..." required>
            </div>

            <div class="mb-4">
                <label class="fw-bold small text-uppercase">Link Video (Youtube)</label>
                <input type="url" name="video_url" class="form-control border-0 bg-light mt-2" placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4">Lưu bài giảng</button>
                <a href="{{ route('courses.index') }}" class="btn btn-light rounded-pill px-4">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection