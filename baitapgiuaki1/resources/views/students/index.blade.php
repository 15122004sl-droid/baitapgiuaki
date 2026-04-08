@extends('layouts.master')

@section('main-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Quản lý Học viên</h3>
    <a href="{{ route('students.create') }}" class="btn btn-success px-4 shadow-sm rounded-pill">
        <i class="fa fa-user-plus me-1"></i> Thêm học viên
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Họ tên</th>
                    <th>Email</th>
                    <th>Khóa học đăng ký</th>
                    <th class="text-center">Ngày gia nhập</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td class="ps-4 fw-bold">{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td><span class="badge bg-info-subtle text-info">{{ $student->course_name }}</span></td>
                    <td class="text-center">{{ $student->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-light text-primary">
                            <i class="fa fa-edit"></i>
                        </a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Bạn có chắc muốn xóa học viên này?')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Chưa có học viên nào trong hệ thống.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="card-footer bg-white border-0">
        {{ $students->links() }}
    </div>
    @endif
</div>
@endsection