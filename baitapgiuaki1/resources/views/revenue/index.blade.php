@extends('layouts.master')

@section('main-content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Chi tiết Doanh thu</h3>
        <h4 class="text-success fw-bold">Tổng: {{ number_format($total_revenue) }}đ</h4>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Học viên</th>
                        <th>Khóa học</th>
                        <th>Số tiền đóng</th>
                        <th class="text-center">Ngày thu</th>
                        <th class="text-center">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td class="ps-4">{{ $student->name }}</td>
                        <td>{{ $student->course_name }}</td>
                        <td class="fw-bold text-dark">1.500.000đ</td>
                        <td class="text-center">{{ $student->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success">Đã thanh toán</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection