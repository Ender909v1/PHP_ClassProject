@extends('layouts.app')

@section('title', 'Quản lý duyệt tin đăng')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-danger text-white py-3" style="border-radius: 12px 12px 0 0;">
                <h4 class="mb-0 fw-bold"><i class="fa-solid fa-clipboard-list me-2"></i> Quản lý duyệt tin đăng</h4>
            </div>
            <div class="card-body p-4">
                {{-- Tab navigation --}}
                <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                            <i class="fa-solid fa-clock me-1"></i> Chờ duyệt
                            <span class="badge bg-danger ms-1">{{ count($dsXeChoDuyet) }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
                            <i class="fa-solid fa-history me-1"></i> Lịch sử duyệt
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
                            <i class="fa-solid fa-users me-1"></i> Người dùng
                            <span class="badge bg-info ms-1">{{ count($dsNguoiDung) }}</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="adminTabsContent">
                    {{-- Tab chờ duyệt --}}
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">
                        @if(count($dsXeChoDuyet) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Xe</th>
                                            <th>Biển số</th>
                                            <th>Giá</th>
                                            <th>Người đăng</th>
                                            <th>Liên hệ</th>
                                            <th>Ngày đăng</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($dsXeChoDuyet as $index => $xe)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <strong>{{ $xe->HangSanXuat }} {{ $xe->DongXe }}</strong>
                                                    <br><small class="text-muted">{{ $xe->NamSanXuat ?? 'N/A' }}</small>
                                                </td>
                                                <td>{{ $xe->BienSo ?? 'N/A' }}</td>
                                                <td class="fw-bold text-danger">
                                                    {{ $xe->GiaBan ? number_format($xe->GiaBan, 0, ',', '.') . ' ₫' : 'Liên hệ' }}
                                                </td>
                                                <td>
                                                    @if($xe->TenNguoiDang)
                                                        <span class="fw-semibold">{{ $xe->TenNguoiDang }}</span>
                                                        <br><small class="text-muted">{{ $xe->EmailNguoiDang }}</small>
                                                    @else
                                                        <span class="text-muted">Không có</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($xe->SDTNguoiDang)
                                                        <a href="tel:{{ $xe->SDTNguoiDang }}" class="text-decoration-none">
                                                            <i class="fa-solid fa-phone me-1"></i>{{ $xe->SDTNguoiDang }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">---</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small>{{ $xe->created_at ? date('d/m/Y H:i', strtotime($xe->created_at)) : '---' }}</small>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <form action="{{ route('admin.approve', $xe->XeID) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-success btn-sm fw-bold" onclick="return confirm('Duyệt xe này?')">
                                                                <i class="fa-solid fa-check me-1"></i> Duyệt
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-danger btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $xe->XeID }}">
                                                            <i class="fa-solid fa-xmark me-1"></i> Từ chối
                                                        </button>
                                                    </div>

                                                    {{-- Modal từ chối --}}
                                                    <div class="modal fade" id="rejectModal{{ $xe->XeID }}" tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                                                <div class="modal-header bg-danger text-white py-3" style="border-radius: 16px 16px 0 0;">
                                                                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-ban me-2"></i> Từ chối duyệt xe</h5>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <form action="{{ route('admin.reject', $xe->XeID) }}" method="POST">
                                                                    @csrf
                                                                    <div class="modal-body p-4">
                                                                        <p class="mb-3"><strong>Xe:</strong> {{ $xe->HangSanXuat }} {{ $xe->DongXe }} ({{ $xe->BienSo ?? 'N/A' }})</p>
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-semibold">Lý do từ chối <span class="text-muted">(không bắt buộc)</span></label>
                                                                            <textarea name="ly_do" class="form-control" rows="3" placeholder="Nhập lý do từ chối..."></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer bg-light border-0 py-3">
                                                                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Hủy</button>
                                                                        <button type="submit" class="btn btn-danger px-4 fw-bold">Xác nhận từ chối</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fa-solid fa-check-circle text-success fs-1 mb-3"></i>
                                <h5 class="text-muted">Không có tin đăng nào chờ duyệt!</h5>
                                <p class="text-muted">Tất cả tin đăng đã được xử lý.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Tab lịch sử --}}
                    <div class="tab-pane fade" id="history" role="tabpanel">
                        @if(count($lichSuDuyet) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Xe</th>
                                            <th>Người đăng</th>
                                            <th>Trạng thái</th>
                                            <th>Người duyệt</th>
                                            <th>Thời gian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lichSuDuyet as $index => $xe)
                                            @php
                                                $ngayXuLy = $xe->TrangThaiDuyet === 'DaDuyet' ? $xe->NgayDuyet : $xe->NgayTuChoi;
                                                $badgeClass = $xe->TrangThaiDuyet === 'DaDuyet' ? 'bg-success' : 'bg-danger';
                                                $label = $xe->TrangThaiDuyet === 'DaDuyet' ? 'Đã duyệt' : 'Từ chối';
                                            @endphp
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <strong>{{ $xe->HangSanXuat }} {{ $xe->DongXe }}</strong>
                                                    <br><small class="text-muted">{{ $xe->BienSo ?? 'N/A' }}</small>
                                                </td>
                                                <td>
                                                    @if($xe->TenNguoiDang)
                                                        {{ $xe->TenNguoiDang }}
                                                        <br><small class="text-muted">{{ $xe->EmailNguoiDang }}</small>
                                                    @else
                                                        <span class="text-muted">---</span>
                                                    @endif
                                                </td>
                                                <td><span class="badge {{ $badgeClass }}">{{ $label }}</span></td>
                                                <td>{{ $xe->NguoiDuyet ?? 'admin' }}</td>
                                                <td>
                                                    <small>{{ $ngayXuLy ? date('d/m/Y H:i', strtotime($ngayXuLy)) : '---' }}</small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fa-solid fa-inbox text-muted fs-1 mb-3"></i>
                                <h5 class="text-muted">Chưa có lịch sử duyệt!</h5>
                            </div>
                        @endif
                    </div>
                    {{-- Tab người dùng --}}
                    <div class="tab-pane fade" id="users" role="tabpanel">
                        @if(count($dsNguoiDung) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>UserID</th>
                                            <th>Họ và Tên</th>
                                            <th>Email</th>
                                            <th>SĐT</th>
                                            <th>Địa chỉ</th>
                                            <th>Mật khẩu</th>
                                            <th>Ngày tạo</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($dsNguoiDung as $user)
                                            <tr>
                                                <td><span class="badge bg-secondary">#{{ $user->UserID }}</span></td>
                                                <td class="fw-semibold">{{ $user->HoTen }}</td>
                                                <td>{{ $user->Email }}</td>
                                                <td>{{ $user->SDT }}</td>
                                                <td class="text-muted small">{{ $user->DiaChi }}</td>
                                                <td>
                                                    <span class="badge bg-warning text-dark" style="cursor: pointer;"
                                                          onclick="alert('Mật khẩu: {{ $user->MatKhauText ?? '(mã hóa)' }}')">
                                                        <i class="fa-solid fa-eye me-1"></i>Xem
                                                    </span>
                                                </td>
                                                <td><small>{{ $user->created_at ? date('d/m/Y', strtotime($user->created_at)) : '---' }}</small></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-info" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#userInfo{{ $user->UserID }}">
                                                        <i class="fa-solid fa-chevron-down"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr class="collapse" id="userInfo{{ $user->UserID }}">
                                                <td colspan="8" class="bg-light">
                                                    <div class="p-3 row">
                                                        <div class="col-md-6">
                                                            <h6 class="fw-bold"><i class="fa-solid fa-user me-1"></i> Thông tin chi tiết</h6>
                                                            <table class="table table-sm table-borderless mb-0">
                                                                <tr><td class="text-muted" style="width:120px;">Họ và Tên:</td><td class="fw-bold">{{ $user->HoTen }}</td></tr>
                                                                <tr><td class="text-muted">Email:</td><td>{{ $user->Email }}</td></tr>
                                                                <tr><td class="text-muted">Số điện thoại:</td><td>{{ $user->SDT }}</td></tr>
                                                                <tr><td class="text-muted">Địa chỉ:</td><td>{{ $user->DiaChi }}</td></tr>
                                                                <tr><td class="text-muted">Ngày tạo:</td><td>{{ $user->created_at ? date('H:i - d/m/Y', strtotime($user->created_at)) : '---' }}</td></tr>
                                                                <tr><td class="text-muted">Cập nhật:</td><td>{{ $user->updated_at ? date('H:i - d/m/Y', strtotime($user->updated_at)) : '---' }}</td></tr>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6 class="fw-bold text-danger"><i class="fa-solid fa-key me-1"></i> Thông tin bảo mật</h6>
                                                            <table class="table table-sm table-borderless mb-0">
                                                                <tr>
                                                                    <td class="text-muted" style="width:120px;">UserID:</td>
                                                                    <td><span class="badge bg-secondary">{{ $user->UserID }}</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-muted">Mật khẩu (hash):</td>
                                                                    <td><code>{{ $user->password }}</code></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-muted">Mật khẩu (text):</td>
                                                                    <td>
                                                                        <span class="fw-bold text-danger">
                                                                            @if($user->MatKhauText)
                                                                                {{ $user->MatKhauText }}
                                                                            @else
                                                                                <span class="text-muted">(mật khẩu cũ, không lưu text)</span>
                                                                            @endif
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fa-solid fa-users-slash text-muted fs-1 mb-3"></i>
                                <h5 class="text-muted">Chưa có người dùng nào!</h5>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
