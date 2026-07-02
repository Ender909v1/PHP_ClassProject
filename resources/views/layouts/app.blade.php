<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sàn Giao Dịch Ô Tô Cũ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-custom { background-color: #ee4d2d; }
        .btn-search-custom { background-color: #f05d40; border: none; color: white; }
        .btn-search-custom:hover { background-color: #d64326; color: white; }
        .car-card { transition: all 0.3s ease; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; }
        .car-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.12) !important; border-color: #ee4d2d; }
        .price-text { color: #f05d40; font-size: 1.25rem; font-weight: 700; }
        .spec-badge { background-color: #f8f9fa; color: #6c757d; border: 1px solid #e9ecef; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
        .service-card { border: 1px solid #e9ecef; border-radius: 14px; background: #fff; transition: transform .3s ease, box-shadow .3s ease; }
        .service-card:hover { transform: translateY(-6px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center fs-4" href="{{ route('xe.index') }}">
            <i class="fa-solid fa-car-on me-2"></i> CHỢ XE CŨ VIỆT NAM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-medium">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('xe.index') && !request('kiemdinh') ? 'active' : '' }}" href="{{ route('xe.index') }}">Mua bán xe</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('xe.index') && request('kiemdinh') ? 'active' : '' }}" href="{{ route('xe.index', ['kiemdinh' => 1]) }}">Xe đã kiểm định</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dichvu.index') ? 'active' : '' }}" href="{{ route('dichvu.index') }}">Dịch vụ</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('xe.create') ? 'active' : '' }}" href="{{ route('xe.create') }}">Đăng tin bán xe</a></li>
                @if(session('admin_logged_in'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.quanly') ? 'active' : '' }}" href="{{ route('admin.quanly') }}"><i class="fa-solid fa-shield-halved me-1"></i> Quản lý</a></li>
                @endif
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('xe.create') }}" class="btn btn-light btn-sm fw-bold px-3 py-2 text-danger" style="border-radius: 20px;">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Đăng tin bán xe
                </a>

                @php
                    $isUserLoggedIn = Auth::guard('web')->check();
                    $isAdminLoggedIn = session('admin_logged_in');
                    $isLoggedIn = $isUserLoggedIn || $isAdminLoggedIn;
                @endphp

                @if ($isLoggedIn)
                    {{-- Notification Bell --}}
                    @if ($isUserLoggedIn)
                        @php
                            $userNotifCount = DB::table('thong_bao')
                                ->where('UserID', Auth::guard('web')->user()->UserID)
                                ->where('DaXem', false)
                                ->count();
                        @endphp
                        <a href="{{ route('thongbao.index') }}" class="btn btn-light btn-sm position-relative rounded-circle d-flex align-items-center justify-content-center"
                           style="width: 38px; height: 38px; border-radius: 50% !important;">
                            <i class="fa-regular fa-bell" style="color: #ee4d2d;"></i>
                            @if($userNotifCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                                    {{ $userNotifCount }}
                                </span>
                            @endif
                        </a>
                    @endif

                    {{-- User Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px; border-radius: 50% !important;"
                                data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user" style="color: #ee4d2d;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius: 12px; min-width: 220px;">
                            @if ($isUserLoggedIn)
                                @php $user = Auth::guard('web')->user(); @endphp
                                <li class="dropdown-header text-dark fw-bold">
                                    <i class="fa-solid fa-user me-1"></i> {{ $user->HoTen }}
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
                                        <i class="fa-solid fa-pen-to-square me-2"></i> Chỉnh sửa thông tin
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('auth.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i> Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            @elseif ($isAdminLoggedIn)
                                <li class="dropdown-header text-dark fw-bold">
                                    <i class="fa-solid fa-user-shield me-1"></i> Admin
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('auth.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i> Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-bold px-3 py-2" style="border-radius: 20px;">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Đăng nhập
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>

<div class="container py-2">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @yield('content')
</div>

{{-- Profile Modal --}}
@if (Auth::guard('web')->check())
    @php $user = Auth::guard('web')->user(); @endphp
    <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-danger text-white py-3" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-pen me-2"></i> Chỉnh sửa thông tin</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('auth.profile.update') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Họ và Tên</label>
                            <input type="text" name="HoTen" class="form-control" value="{{ $user->HoTen }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Địa chỉ</label>
                            <input type="text" name="DiaChi" class="form-control" value="{{ $user->DiaChi }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email</label>
                            <input type="email" name="Email" class="form-control" value="{{ $user->Email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Số điện thoại</label>
                            <input type="text" name="SDT" class="form-control" value="{{ $user->SDT }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Mật khẩu mới <span class="text-muted">(để trống nếu không đổi)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu mới">
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 py-3">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger px-4 fw-bold">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
