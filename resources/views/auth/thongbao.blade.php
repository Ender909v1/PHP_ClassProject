<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo - Quản Lý Xe Cũ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .notif-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: all 0.2s;
            border-left: 5px solid transparent;
        }
        .notif-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .notif-card.card-duyet {
            border-left-color: #28a745;
        }
        .notif-card.card-tu_choi {
            border-left-color: #dc3545;
            background: #fff5f5;
        }
        .notif-card.card-he_thong {
            border-left-color: #17a2b8;
        }
        .notif-card.card-da_xem {
            opacity: 0.65;
        }
        .notif-time {
            font-size: 12px;
            color: #999;
            white-space: nowrap;
        }
        .notif-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container py-4" style="max-width: 700px;">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1"><i class="fa-solid fa-bell me-2" style="color: #ee4d2d;"></i> Thông báo</h3>
                @php $unreadCount = $thongBaos->where('DaXem', false)->count(); @endphp
                <small class="text-muted">
                    @if($unreadCount > 0)
                        {{ $unreadCount }} thông báo chưa đọc
                    @else
                        Không có thông báo mới
                    @endif
                </small>
            </div>
            <div class="d-flex gap-2">
                @if($unreadCount > 0)
                    <form action="{{ route('thongbao.markAllRead') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-bold">
                            <i class="fa-solid fa-check-double me-1"></i> Đã đọc tất cả
                        </button>
                    </form>
                @endif
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Quay lại
                </a>
            </div>
        </div>

        {{-- Danh sách thông báo dạng card --}}
        @forelse($thongBaos as $tb)
            @php
                $cardClass = 'card-' . ($tb->Loai ?? 'he_thong');
                if ($tb->DaXem) $cardClass .= ' card-da_xem';

                // Nhãn trạng thái
                if ($tb->Loai === 'duyet_xe') {
                    $badgeClass = 'bg-success';
                    $badgeIcon = 'fa-check';
                    $badgeText = 'Đã duyệt';
                } elseif ($tb->Loai === 'tu_choi') {
                    $badgeClass = 'bg-danger';
                    $badgeIcon = 'fa-xmark';
                    $badgeText = 'Bị từ chối';
                } else {
                    $badgeClass = 'bg-info';
                    $badgeIcon = 'fa-info';
                    $badgeText = 'Hệ thống';
                }

                $time = $tb->created_at ? date('H:i - d/m/Y', strtotime($tb->created_at)) : '';
            @endphp
            <div class="notif-card {{ $cardClass }} p-3 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="d-flex gap-3 flex-grow-1">
                        {{-- Icon trái --}}
                        <div class="mt-1">
                            <span class="badge {{ $badgeClass }} p-2 rounded-circle" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid {{ $badgeIcon }}"></i>
                            </span>
                        </div>
                        {{-- Nội dung --}}
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $tb->TieuDe }}</h6>
                                    <p class="mb-1 text-muted small">{{ $tb->NoiDung }}</p>
                                </div>
                                <span class="notif-badge {{ $badgeClass }} ms-2">{{ $badgeText }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="notif-time">
                                    <i class="fa-regular fa-clock me-1"></i>{{ $time }}
                                </small>
                                @if(!$tb->DaXem)
                                    <form action="{{ route('thongbao.markRead', $tb->ThongBaoID) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
                                            <i class="fa-regular fa-circle-check me-1"></i>Đã đọc
                                        </button>
                                    </form>
                                @else
                                    <small class="text-muted"><i class="fa-regular fa-circle-check me-1"></i>Đã xem</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <div class="mb-3">
                    <div class="bg-light d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 80px; height: 80px;">
                        <i class="fa-regular fa-bell-slash text-muted fs-1"></i>
                    </div>
                </div>
                <h5 class="text-muted fw-bold">Chưa có thông báo</h5>
                <p class="text-muted small">Bạn sẽ nhận được thông báo khi admin duyệt hoặc từ chối tin đăng của bạn.</p>
                <a href="{{ route('home') }}" class="btn btn-danger btn-sm fw-bold px-4 mt-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> Về trang chủ
                </a>
            </div>
        @endforelse
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>