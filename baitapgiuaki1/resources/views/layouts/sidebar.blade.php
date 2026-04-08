<div class="bg-white" id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
        <i class="fas fa-graduation-cap me-2"></i> VOTC Academy
    </div>
    
    <div class="list-group list-group-flush my-3">
        <a href="{{ route('dashboard') }}" 
           class="list-group-item list-group-item-action bg-transparent second-text {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>

        <a href="{{ route('courses.index') }}" 
           class="list-group-item list-group-item-action bg-transparent second-text {{ request()->routeIs('courses.*') ? 'active fw-bold' : '' }}">
            <i class="fas fa-book me-2"></i> Quản lý Khóa học
        </a>

        <a href="{{ route('enrollments.index') }}" 
           class="list-group-item list-group-item-action bg-transparent second-text {{ request()->routeIs('enrollments.*') ? 'active fw-bold' : '' }}">
            <i class="fas fa-user-graduate me-2"></i> Học viên đăng ký
        </a>

        <a href="{{ route('courses.index', ['trashed' => 1]) }}" 
           class="list-group-item list-group-item-action bg-transparent second-text {{ request()->fullUrlIs(route('courses.index', ['trashed' => 1])) ? 'active fw-bold text-danger' : '' }}">
            <i class="fas fa-trash-alt me-2"></i> Thùng rác khóa học
        </a>

        <div class="border-top my-3"></div>

        <a href="#" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold">
            <i class="fas fa-power-off me-2"></i> Đăng xuất
        </a>
    </div>
</div>

<style>
    #sidebar-wrapper {
        min-height: 100vh;
        width: 250px;
        transition: margin 0.25s ease-out;
    }
    .list-group-item {
        border: none;
        padding: 1.2rem 1.5rem;
    }
    .list-group-item.active {
        background-color: #f8f9fa !important;
        color: #0d6efd !important;
        border-right: 5px solid #0d6efd;
    }
    .second-text {
        color: #5c5c5c;
    }
    .second-text:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
    }
</style>