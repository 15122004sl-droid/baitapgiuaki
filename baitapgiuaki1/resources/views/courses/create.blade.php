@extends('layouts.master')

@section('main-content')
<div class="container-fluid py-4">
    {{-- Breadcrumb để định hướng trang --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('courses.index') }}" class="text-decoration-none">Khóa học</a></li>
            <li class="breadcrumb-item active">Thêm mới</li>
        </ol>
    </nav>

    {{-- Hiển thị thông báo lỗi Validation nếu nhập thiếu hoặc sai định dạng ảnh --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm rounded-4 border-0">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="fw-bold m-0 text-primary">Tạo Khóa Học Mới</h5>
        </div>
        <div class="card-body p-4">
            {{-- QUAN TRỌNG: Phải có enctype="multipart/form-data" để gửi file ảnh lên server --}}
            <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tên khóa học</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2 @error('name') is-invalid @enderror" 
                                   placeholder="Nhập tên khóa học..." value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mô tả ngắn</label>
                            <textarea name="description" class="form-control bg-light border-0" rows="6" placeholder="Mô tả nội dung khóa học...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Giá tiền (VNĐ)</label>
                            <input type="number" name="price" class="form-control bg-light border-0 py-2 @error('price') is-invalid @enderror" 
                                   value="{{ old('price', 0) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Trạng thái</label>
                            <select name="status" class="form-select bg-light border-0 py-2">
                                <option value="Công khai" {{ old('status') == 'Công khai' ? 'selected' : '' }}>Công khai</option>
                                <option value="Nháp" {{ old('status') == 'Nháp' ? 'selected' : '' }}>Bản nháp</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ảnh đại diện (Thumbnail)</label>
                            {{-- Tên input image_upload phải khớp với Controller --}}
                            <input type="file" name="image_upload" class="form-control bg-light border-0 py-2" accept="image/*">
                            <small class="text-muted mt-1 d-block">Định dạng: jpg, png. Tối đa 2MB.</small>
                        </div>
                    </div>
                </div>
                <hr class="my-4">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('courses.index') }}" class="btn btn-light px-4 rounded-pill">Hủy</a>
                    <button type="submit" class="btn btn-primary px-5 shadow rounded-pill">Lưu khóa học</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection