@extends('layouts.master')

@section('main-content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Quản lý Khóa học</h2>
        <a href="{{ route('courses.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus me-1"></i> Thêm mới
        </a>
    </div>

    {{-- Bộ lọc và Tìm kiếm --}}
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <form action="{{ route('courses.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group bg-light rounded-pill px-3">
                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-0 bg-transparent" placeholder="Tìm tên khóa học..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select border-0 bg-light rounded-pill">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="Công khai" {{ request('status') == 'Công khai' ? 'selected' : '' }}>Công khai</option>
                    <option value="Nháp" {{ request('status') == 'Nháp' ? 'selected' : '' }}>Nháp</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100 rounded-pill shadow-sm">Lọc dữ liệu</button>
            </div>
        </form>
    </div>

    {{-- Bảng danh sách khóa học --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr class="text-secondary small">
                        <th class="ps-4">ẢNH</th>
                        <th>TÊN KHÓA HỌC</th>
                        <th>GIÁ TIỀN</th>
                        <th>TRẠNG THÁI</th>
                        <th class="text-center pe-4">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td class="ps-4">
                            @if($course->image)
                                {{-- Hiển thị ảnh từ thư mục storage/courses --}}
                                <img src="{{ asset('storage/' . $course->image) }}" width="70" height="50" class="rounded object-fit-cover shadow-sm">
                            @else
                                <div class="bg-light rounded text-center d-flex align-items-center justify-content-center" style="width: 70px; height: 50px;">
                                    <i class="fas fa-image text-muted opacity-50"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $course->name }}</div>
                            <small class="text-muted"><i class="fas fa-play-circle me-1"></i>{{ $course->lessons_count }} bài giảng</small>
                        </td>
                        <td>
                            <span class="text-primary fw-bold">{{ number_format($course->price) }}đ</span>
                        </td>
                        <td>
                            @if($course->status == 'Công khai')
                                <span class="badge bg-success-subtle text-success rounded-pill px-3">Công khai</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Bản nháp</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            {{-- Nút Vàng: Xem chi tiết & Quản lý bài giảng --}}
                            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-sm btn-light text-warning shadow-sm border mx-1" title="Chi tiết bài giảng">
                                <i class="fas fa-book-open"></i>
                            </a>
                            
                            {{-- Nút Xanh: Chỉnh sửa khóa học --}}
                            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-light text-primary shadow-sm border mx-1" title="Sửa khóa học">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            {{-- Nút Đỏ: Xóa khóa học --}}
                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                                @csrf 
                                @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger shadow-sm border mx-1" onclick="return confirm('Bạn có chắc chắn muốn xóa khóa học này?')" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-search fa-2x mb-3 d-block opacity-25"></i>
                            Không tìm thấy khóa học nào phù hợp.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection