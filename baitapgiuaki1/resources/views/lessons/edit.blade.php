@extends('layouts.master')
@section('main-content')
<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold mb-4">Chỉnh sửa bài giảng</h4>
        <form action="{{ route('lessons.update', $lesson->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="small fw-bold">TIÊU ĐỀ BÀI GIẢNG</label>
                <input type="text" name="title" class="form-control" value="{{ $lesson->title }}" required>
            </div>

            <div class="mb-3">
                <label class="small fw-bold text-danger">LINK YOUTUBE (Dán link tại đây)</label>
                <input type="url" name="video_url" class="form-control" 
                       value="{{ $lesson->video_url }}" placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <div class="mb-3">
                <label class="small fw-bold">THUỘC KHÓA HỌC</label>
                <select name="course_id" class="form-select">
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ $lesson->course_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Lưu bài giảng</button>
                <a href="{{ route('courses.index') }}" class="btn btn-light rounded-pill px-4">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection