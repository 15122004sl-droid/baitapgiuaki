@extends('layouts.master')
@section('main-content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 mx-auto" style="max-width: 700px;">
        <h4 class="fw-bold mb-4 text-center">Chỉnh sửa Khóa học</h4>
        <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Tên khóa học</label>
                <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Giá (đ)</label>
                    <input type="number" name="price" class="form-control" value="{{ $course->price }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="Công khai" {{ $course->status == 'Công khai' ? 'selected' : '' }}>Công khai</option>
                        <option value="Bản nháp" {{ $course->status == 'Bản nháp' ? 'selected' : '' }}>Bản nháp</option>
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Ảnh khóa học</label>
                <input type="file" name="image_upload" class="form-control mb-2">
                @if($course->image)
                    <img src="{{ asset('storage/' . $course->image) }}" width="150" class="rounded border">
                @endif
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Lưu thay đổi</button>
        </form>
    </div>
</div>
@endsection