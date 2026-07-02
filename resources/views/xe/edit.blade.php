@extends('layouts.app')

@section('title', 'Chỉnh Sửa Xe')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="fa-solid fa-pen-to-square text-danger me-2"></i>
        Chỉnh Sửa: {{ $xe->HangSanXuat }} {{ $xe->DongXe }}
    </h4>
    <a href="{{ route('xe.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Quay Lại
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
    <ul class="mb-0">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form action="{{ route('xe.update', $xe->XeID) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-4">

        {{-- Cột trái --}}
        <div class="col-md-8">

            {{-- Thông tin cơ bản --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i>Thông Tin Cơ Bản
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Hãng sản xuất <span class="text-danger">*</span></label>
                            <input type="text" name="HangSanXuat"
                                class="form-control @error('HangSanXuat') is-invalid @enderror"
                                value="{{ old('HangSanXuat', $xe->HangSanXuat) }}" required>
                            @error('HangSanXuat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Dòng xe</label>
                            <input type="text" name="DongXe" class="form-control"
                                value="{{ old('DongXe', $xe->DongXe) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Loại xe</label>
                            <select name="LoaiXe" class="form-select">
                                <option value="">-- Chọn loại --</option>
                                @foreach(['Sedan','SUV','Hatchback','Crossover','Bán tải','MPV','Coupe','Minivan'] as $loai)
                                <option value="{{ $loai }}" {{ old('LoaiXe', $xe->LoaiXe ?? '') == $loai ? 'selected' : '' }}>{{ $loai }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Năm sản xuất</label>
                            <input type="number" name="NamSanXuat" class="form-control"
                                value="{{ old('NamSanXuat', $xe->NamSanXuat) }}" min="1990" max="2026">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Biển số xe</label>
                            <input type="text" name="BienSo" class="form-control"
                                value="{{ old('BienSo', $xe->BienSo) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Số Km đã chạy</label>
                            <input type="number" name="SoKmDaChay" class="form-control"
                                value="{{ old('SoKmDaChay', $xe->SoKmDaChay) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Màu sắc</label>
                            <input type="text" name="MauSac" class="form-control"
                                value="{{ old('MauSac', $xe->MauSac) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Loại hộp số</label>
                            <select name="LoaiHopSo" class="form-select">
                                <option value="">-- Chọn --</option>
                                @foreach(['Số tự động','Số sàn','CVT','DCT'] as $hs)
                                <option value="{{ $hs }}" {{ old('LoaiHopSo', $xe->LoaiHopSo) == $hs ? 'selected' : '' }}>{{ $hs }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Nhiên liệu</label>
                            <select name="NhienLieu" class="form-select">
                                <option value="">-- Chọn --</option>
                                @foreach(['Xăng','Dầu','Hybrid','Điện'] as $nl)
                                <option value="{{ $nl }}" {{ old('NhienLieu', $xe->NhienLieu) == $nl ? 'selected' : '' }}>{{ $nl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Dung tích (lít)</label>
                            <input type="number" name="DungTichXiLanh" class="form-control" step="0.1"
                                value="{{ old('DungTichXiLanh', $xe->DungTichXiLanh) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Số khung (VIN)</label>
                            <input type="text" name="SoKhung" class="form-control"
                                value="{{ old('SoKhung', $xe->SoKhung) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Số máy</label>
                            <input type="text" name="SoMay" class="form-control"
                                value="{{ old('SoMay', $xe->SoMay) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Mô tả tình trạng xe</label>
                            <textarea name="MoTaTinhTrang" class="form-control" rows="3">{{ old('MoTaTinhTrang', $xe->MoTaTinhTrang) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Giá --}}
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-dollar-sign me-2"></i>Thông Tin Giá</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Giá KH mong muốn (đ)</label>
                            <input type="number" name="GiaMongMuon" class="form-control"
                                value="{{ old('GiaMongMuon', $xe->GiaMongMuon) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Giá nhập vào (đ)</label>
                            <input type="number" name="GiaNhap" class="form-control"
                                value="{{ old('GiaNhap', $xe->GiaNhap) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Giá bán ra (đ)</label>
                            <input type="number" name="GiaBan" class="form-control"
                                value="{{ old('GiaBan', $xe->GiaBan) }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ảnh --}}
            <div class="card">
                <div class="card-header"><i class="fas fa-images me-2"></i>Ảnh Xe</div>
                <div class="card-body">
                    {{-- Ảnh hiện tại --}}
                    @if(!empty($xe->DuongDanAnh))
                        @php
                            $imgs = json_decode($xe->DuongDanAnh, true);
                            if (!is_array($imgs)) {
                                $imgs = [];
                            }
                        @endphp
                        @if(count($imgs))
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($imgs as $img)
                            @php
                                $candidate = ltrim($img, '/');
                                if (file_exists(public_path($candidate))) {
                                    $path = $candidate;
                                } elseif (file_exists(public_path('img/' . basename($candidate)))) {
                                    $path = 'img/' . basename($candidate);
                                } elseif (file_exists(public_path('uploads/xe/' . basename($candidate)))) {
                                    $path = 'uploads/xe/' . basename($candidate);
                                } else {
                                    $path = 'img/default-car.svg';
                                }
                                $encodedImg = implode('/', array_map('rawurlencode', explode('/', $path)));
                            @endphp
                            <div class="position-relative">
                                <img src="{{ asset($encodedImg) }}" style="height:80px; width:100px; object-fit:cover; border-radius:6px;"
                                     onerror="this.onerror=null;this.src='{{ asset('img/default-car.svg') }}'">
                            </div>
                            @endforeach
                        </div>
                        <small class="text-muted d-block mb-2">Upload ảnh mới sẽ được thêm vào danh sách trên.</small>
                        @endif
                    @endif
                    <input type="file" name="DuongDanAnh[]" class="form-control"
                        accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" multiple>
                    @error('DuongDanAnh.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Cột phải --}}
        <div class="col-md-4">

            {{-- Trạng thái --}}
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-toggle-on me-2"></i>Trạng Thái Xe <span class="text-white">*</span></div>
                <div class="card-body">
                    <select name="TrangThaiXe" class="form-select @error('TrangThaiXe') is-invalid @enderror" required>
                        <option value="ChoBan" {{ old('TrangThaiXe', $xe->TrangThaiXe) == 'ChoBan' ? 'selected' : '' }}>Chờ Bán</option>
                        <option value="DangTrungBay" {{ old('TrangThaiXe', $xe->TrangThaiXe) == 'DangTrungBay' ? 'selected' : '' }}>Đang Trưng Bày</option>
                        <option value="DangSuaChua" {{ old('TrangThaiXe', $xe->TrangThaiXe) == 'DangSuaChua' ? 'selected' : '' }}>Đang Sửa Chữa</option>
                        <option value="DaBan" {{ old('TrangThaiXe', $xe->TrangThaiXe) == 'DaBan' ? 'selected' : '' }}>Đã Bán</option>
                        <option value="DaMua" {{ old('TrangThaiXe', $xe->TrangThaiXe) == 'DaMua' ? 'selected' : '' }}>Đã Mua</option>
                    </select>
                    @error('TrangThaiXe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Tình trạng --}}
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-wrench me-2"></i>Tình Trạng Xe</div>
                <div class="card-body">
                    <select name="TinhTrang" class="form-select">
                        <option value="">-- Chọn --</option>
                        <option value="Tot" {{ old('TinhTrang', $xe->TinhTrang) == 'Tot' ? 'selected' : '' }}>Tốt</option>
                        <option value="Kha" {{ old('TinhTrang', $xe->TinhTrang) == 'Kha' ? 'selected' : '' }}>Khá</option>
                        <option value="CanSuaChua" {{ old('TinhTrang', $xe->TinhTrang) == 'CanSuaChua' ? 'selected' : '' }}>Cần Sửa Chữa</option>
                        <option value="HongNang" {{ old('TinhTrang', $xe->TinhTrang) == 'HongNang' ? 'selected' : '' }}>Hỏng Nặng</option>
                    </select>
                </div>
            </div>

            {{-- Giấy tờ --}}
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-file-alt me-2"></i>Giấy Tờ Xe</div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="CoDangKyXe" value="1" id="dangky"
                            {{ old('CoDangKyXe', $xe->CoDangKyXe) ? 'checked' : '' }}>
                        <label class="form-check-label" for="dangky">Có đăng ký xe</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="CoDangKiemXe" value="1" id="dangkiem"
                            {{ old('CoDangKiemXe', $xe->CoDangKiemXe) ? 'checked' : '' }}>
                        <label class="form-check-label" for="dangkiem">Có đăng kiểm xe</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="CoBaoHiemXe" value="1" id="baohiem"
                            {{ old('CoBaoHiemXe', $xe->CoBaoHiemXe) ? 'checked' : '' }}>
                        <label class="form-check-label" for="baohiem">Có bảo hiểm xe</label>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Hạn đăng kiểm</label>
                        <input type="date" name="HanDangKiem" class="form-control form-control-sm"
                            value="{{ old('HanDangKiem', $xe->HanDangKiem) }}">
                    </div>
                    <div>
                        <label class="form-label small">Hạn bảo hiểm</label>
                        <input type="date" name="HanBaoHiem" class="form-control form-control-sm"
                            value="{{ old('HanBaoHiem', $xe->HanBaoHiem) }}">
                    </div>
                </div>
            </div>

            {{-- Phân công --}}
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-user me-2"></i>Phân Công</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nhân viên phụ trách</label>
                        <select name="NhanVienID" class="form-select form-select-sm">
                            <option value="">-- Chọn nhân viên --</option>
                            @foreach($nhanViens as $nv)
                            <option value="{{ $nv->NhanVienID }}"
                                {{ old('NhanVienID', $xe->NhanVienID) == $nv->NhanVienID ? 'selected' : '' }}>
                                {{ $nv->HoTen }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-medium">Khách hàng liên kết</label>
                        <select name="KhachHangID" class="form-select form-select-sm">
                            <option value="">-- Không có --</option>
                            @foreach($khachHangs as $kh)
                            <option value="{{ $kh->KhachHangID }}"
                                {{ old('KhachHangID', $xe->KhachHangID) == $kh->KhachHangID ? 'selected' : '' }}>
                                {{ $kh->HoTen }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-dark">
                <i class="fas fa-save me-2"></i> CẬP NHẬT XE
            </button>
            <a href="{{ route('xe.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                Hủy Bỏ
            </a>
        </div>
    </div>
</form>

@endsection
