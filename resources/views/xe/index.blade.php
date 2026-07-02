@extends('layouts.app')

@section('title', 'Mua bán xe cũ')

@section('content')

{{-- Thanh tìm kiếm --}}
<div class="card p-4 shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <h5 class="fw-bold mb-3 text-dark">
        <i class="fa-solid fa-sliders text-danger me-2"></i> Tìm kiếm chiếc xe phù hợp với bạn
    </h5>
    <form action="{{ route('xe.index') }}" method="GET">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control bg-light border-start-0 ps-0"
                        placeholder="Nhập hãng xe, dòng xe, biển số..."
                        value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-lg-3 col-md-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="kiemdinh" name="kiemdinh" value="1"
                        {{ isset($isKiemDinh) && $isKiemDinh ? 'checked' : '' }}>
                    <label class="form-check-label" for="kiemdinh">Chỉ xe đã kiểm định</label>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 d-grid">
                <button type="submit" class="btn btn-red fw-bold py-2">
                    <i class="fa-solid fa-search me-1"></i> TÌM KIẾM NGAY
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Tiêu đề danh sách --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold text-dark mb-0">Tin đăng bán xe mới nhất</h4>
    <div class="d-flex align-items-center gap-3">
        <span class="text-muted small">Tổng cộng: <strong>{{ count($dsXe) }}</strong> tin đăng</span>
        <a href="{{ route('xe.create') }}" class="btn btn-red btn-sm">
            <i class="fas fa-plus me-1"></i> Thêm Xe
        </a>
    </div>
</div>

{{-- Danh sách xe --}}
<div class="row g-3">
    @forelse($dsXe as $xe)
        @php
            $defaultImage = 'img/default-car.svg';
            $imagePath = $defaultImage;
            if (!empty($xe->DuongDanAnh)) {
                $images = json_decode($xe->DuongDanAnh, true);
                if (is_array($images) && count($images)) {
                    foreach ($images as $image) {
                        if (!$image) continue;
                        $candidate = ltrim($image, '/');
                        if (file_exists(public_path($candidate))) {
                            $imagePath = $candidate;
                            break;
                        }
                        $fallback = 'img/' . basename($candidate);
                        if (file_exists(public_path($fallback))) {
                            $imagePath = $fallback;
                            break;
                        }
                        $uploadsFallback = 'uploads/xe/' . basename($candidate);
                        if (file_exists(public_path($uploadsFallback))) {
                            $imagePath = $uploadsFallback;
                            break;
                        }
                    }
                }
            }
            $encodedImagePath = implode('/', array_map('rawurlencode', explode('/', ltrim($imagePath, '/'))));
            $tenDayDu   = trim(($xe->HangSanXuat ?? '') . ' ' . ($xe->DongXe ?? 'Ô tô'));
            $giaHienThi = $xe->GiaBan ? number_format($xe->GiaBan, 0, ',', '.') . ' ₫' : 'Liên hệ';
            $kiemDinhLabel = $xe->CoDangKiemXe ? 'Đã kiểm định' : 'Chưa kiểm định';
            $kiemDinhClass = $xe->CoDangKiemXe ? 'bg-success' : 'bg-secondary';
        @endphp

        <div class="col-md-6 col-lg-4">
            <div class="card car-card h-100 shadow-sm bg-white" style="border-radius: 10px; overflow: hidden;">

                {{-- Ảnh xe --}}
                <div class="position-relative bg-light d-flex align-items-center justify-content-center"
                     style="height: 210px; padding: 10px;">
                    <span class="position-absolute top-0 start-0 m-2 badge {{ $kiemDinhClass }}">
                        <i class="fa-solid fa-circle-check me-1"></i>{{ $kiemDinhLabel }}
                    </span>
                    <span class="position-absolute top-0 end-0 m-2 badge bg-secondary opacity-75">
                        {{ $xe->LoaiXe ?? 'Ô tô' }}
                    </span>
                    <img src="{{ asset($encodedImagePath) }}" alt="{{ $tenDayDu }}"
                         style="max-height: 100%; max-width: 100%; object-fit: contain;"
                         onerror="this.onerror=null;this.src='{{ asset('img/default-car.svg') }}'">
                </div>

                {{-- Thông tin xe --}}
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold text-dark text-truncate mb-2">
                            Cần bán {{ $tenDayDu }} năm {{ $xe->NamSanXuat ?? 'N/A' }} chính chủ
                        </h6>
                        <div class="price fs-5 mb-2">{{ $giaHienThi }}</div>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-calendar me-1"></i>{{ $xe->NamSanXuat ?? 'N/A' }}
                            </span>
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-gears me-1"></i>{{ $xe->LoaiHopSo ?? 'N/A' }}
                            </span>
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-gas-pump me-1"></i>{{ $xe->NhienLieu ?? 'N/A' }}
                            </span>
                        </div>
                    </div>

                    <div class="border-top pt-2">
                        <div class="d-flex justify-content-between align-items-center mb-2 text-muted small">
                            <span>
                                <i class="fa-solid fa-location-dot me-1"></i>
                                Biển số: <strong class="text-dark">{{ $xe->BienSo ?? 'N/A' }}</strong>
                            </span>
                            @php
                                $badges = ['ChoBan'=>'success','DaBan'=>'secondary','DangTrungBay'=>'primary','DangSuaChua'=>'warning','DaMua'=>'info'];
                                $labels = ['ChoBan'=>'Chờ Bán','DaBan'=>'Đã Bán','DangTrungBay'=>'Trưng Bày','DangSuaChua'=>'Sửa Chữa','DaMua'=>'Đã Mua'];
                            @endphp
                            <span class="badge bg-{{ $badges[$xe->TrangThaiXe] ?? 'secondary' }}">
                                {{ $labels[$xe->TrangThaiXe] ?? $xe->TrangThaiXe }}
                            </span>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-danger w-100 fw-bold btn-sm py-2"
                                data-bs-toggle="modal" data-bs-target="#modalXe{{ $xe->XeID }}"
                                style="border-radius: 6px;">
                                <i class="fa-solid fa-eye me-1"></i> Xem Chi Tiết
                            </button>
                            @php
                                $isAdminView = session('admin_logged_in');
                                $isOwnerView = Auth::guard('web')->check() && Auth::guard('web')->user()->UserID === $xe->UserID;
                                $canEdit = $isAdminView || $isOwnerView;
                            @endphp
                            @if($canEdit)
                                <a href="{{ route('xe.edit', $xe->XeID) }}" class="btn btn-outline-warning btn-sm py-2 px-3">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('xe.destroy', $xe->XeID) }}" method="POST"
                                      onsubmit="return confirm('Xóa xe này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-3">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal chi tiết --}}
        <div class="modal fade" id="modalXe{{ $xe->XeID }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                    <div class="modal-header bg-danger text-white py-3">
                        <h5 class="modal-title fw-bold">
                            <i class="fa-solid fa-car me-2"></i> THÔNG TIN CHI TIẾT
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-5 text-center mb-3 mb-md-0">
                                <div class="p-2 border rounded bg-light d-flex align-items-center justify-content-center h-100"
                                     style="min-height: 220px;">
                                    <img src="{{ asset($encodedImagePath) }}" class="img-fluid" alt="{{ $tenDayDu }}"
                                         style="max-height: 200px; object-fit: contain;"
                                         onerror="this.onerror=null;this.src='{{ asset('img/default-car.svg') }}'">
                                </div>
                            </div>
                            <div class="col-md-7">
                                <h4 class="fw-bold text-dark mb-1">{{ $tenDayDu }}</h4>
                                <h3 class="price mb-3">Giá: {{ $giaHienThi }}</h3>
                                <table class="table table-hover table-striped border align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted" style="width:40%">Hãng xe</th>
                                            <td class="fw-bold">{{ $xe->HangSanXuat }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Dòng xe</th>
                                            <td>{{ $xe->DongXe ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Loại xe</th>
                                            <td>{{ $xe->LoaiXe ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Năm sản xuất</th>
                                            <td><strong>{{ $xe->NamSanXuat ?? 'N/A' }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Biển số</th>
                                            <td class="text-danger fw-bold">{{ $xe->BienSo ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Số Km</th>
                                            <td>{{ $xe->SoKmDaChay ? number_format($xe->SoKmDaChay,0,',','.') . ' km' : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Hộp số</th>
                                            <td>{{ $xe->LoaiHopSo ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Nhiên liệu</th>
                                            <td>{{ $xe->NhienLieu ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Kiểm định</th>
                                            <td>
                                                <span class="badge {{ $kiemDinhClass }}">{{ $kiemDinhLabel }}</span>
                                                @if($xe->HanDangKiem)
                                                    <small class="text-muted ms-1">đến {{ $xe->HanDangKiem }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">NV phụ trách</th>
                                            <td>{{ $xe->TenNhanVien ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="bg-warning-subtle border border-warning p-3 rounded d-flex align-items-center justify-content-between mt-3">
                                    <div>
                                        <div class="small text-muted fw-medium">Liên hệ xem xe:</div>
                                        <div class="fw-bold text-danger fs-5">0911 224 567</div>
                                    </div>
                                    <a href="tel:0911224567" class="btn btn-danger fw-bold px-3">
                                        <i class="fa-solid fa-phone-flip me-1"></i> Gọi ngay
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                        @if($canEdit)
                            <a href="{{ route('xe.edit', $xe->XeID) }}" class="btn btn-warning btn-sm px-4">
                                <i class="fas fa-edit me-1"></i> Chỉnh Sửa
                            </a>
                        @else
                            <div></div>
                        @endif
                        <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Thoát</button>
                    </div>
                </div>
            </div>
        </div>

    @empty
        <div class="col-12 text-center py-5 bg-white border rounded">
            <i class="fa-solid fa-folder-open text-muted fs-1 mb-3"></i>
            <h5 class="text-secondary fw-medium">Không tìm thấy xe nào phù hợp!</h5>
            <a href="{{ route('xe.index') }}" class="btn btn-danger btn-sm mt-2">
                <i class="fas fa-list me-1"></i> Xem tất cả
            </a>
        </div>
    @endforelse
</div>

@endsection
