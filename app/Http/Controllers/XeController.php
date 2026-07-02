<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class XeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $isKiemDinh = $request->boolean('kiemdinh');

        $dsXe = DB::table('xe')
            ->leftJoin('nhan_vien', 'xe.NhanVienID', '=', 'nhan_vien.NhanVienID')
            ->leftJoin('khach_hang', 'xe.KhachHangID', '=', 'khach_hang.KhachHangID')
            ->select('xe.*', 'nhan_vien.HoTen as TenNhanVien', 'khach_hang.HoTen as TenKhachHang')
            ->where('xe.TrangThaiDuyet', 'DaDuyet') // Only show approved cars
            ->when($search, function($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('xe.HangSanXuat', 'LIKE', "%{$search}%")
                      ->orWhere('xe.DongXe', 'LIKE', "%{$search}%")
                      ->orWhere('xe.LoaiXe', 'LIKE', "%{$search}%")
                      ->orWhere('xe.MauSac', 'LIKE', "%{$search}%")
                      ->orWhere('xe.BienSo', 'LIKE', "%{$search}%")
                      ->orWhere('xe.SoKhung', 'LIKE', "%{$search}%")
                      ->orWhere('xe.SoMay', 'LIKE', "%{$search}%");
                });
            })
            ->when($isKiemDinh, function($query) {
                return $query->where('xe.CoDangKiemXe', true);
            })
            ->orderBy('xe.XeID', 'desc')
            ->get();

        return view('xe.index', compact('dsXe', 'search', 'isKiemDinh'));
    }

    public function show($id)
    {
        $xe = DB::table('xe')
            ->leftJoin('nhan_vien', 'xe.NhanVienID', '=', 'nhan_vien.NhanVienID')
            ->leftJoin('khach_hang', 'xe.KhachHangID', '=', 'khach_hang.KhachHangID')
            ->select('xe.*', 'nhan_vien.HoTen as TenNhanVien', 'khach_hang.HoTen as TenKhachHang')
            ->where('xe.XeID', $id)
            ->first();

        abort_if(!$xe, 404);
        return view('xe.show', compact('xe'));
    }

    public function create()
    {
        // Yêu cầu đăng nhập để đăng tin
        $isUserLoggedIn = Auth::guard('web')->check();
        $isAdminLoggedIn = session('admin_logged_in');
        if (!$isUserLoggedIn && !$isAdminLoggedIn) {
            return redirect()->route('login');
        }

        $nhanViens  = DB::table('nhan_vien')->get();
        $khachHangs = DB::table('khach_hang')->get();
        return view('xe.create', compact('nhanViens', 'khachHangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'HangSanXuat'   => 'required|string|max:100',
            'TrangThaiXe'   => 'required|in:ChoBan,DaBan,DaMua,DangSuaChua,DangTrungBay',
            'LoaiXe'        => 'nullable|string|max:50',
            'DuongDanAnh'   => 'array|nullable',
            'DuongDanAnh.*' => 'image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'HanDangKiem'   => 'nullable|date',
            'HanBaoHiem'    => 'nullable|date',
        ]);

        $uploadPath = public_path('uploads/xe');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $uploadedImages = [];
        if ($request->hasFile('DuongDanAnh')) {
            foreach ($request->file('DuongDanAnh') as $image) {
                if ($image && $image->isValid()) {
                    $filename = uniqid('car_', true) . '.' . $image->extension();
                    $image->move($uploadPath, $filename);
                    $uploadedImages[] = 'uploads/xe/' . $filename;
                }
            }
        }

        // Determine if posted by a logged-in user (needs approval) or admin/employee (auto-approved)
        $isUserPost = Auth::guard('web')->check();
        $isAdminPost = session('admin_logged_in');
        $trangThaiDuyet = ($isAdminPost || !$isUserPost) ? 'DaDuyet' : 'ChoDuyet';
        $nhanVienID = $request->NhanVienID ?: null;
        $khachHangID = $request->KhachHangID ?: null;

        DB::table('xe')->insert([
            'HangSanXuat'    => $request->HangSanXuat,
            'DongXe'         => $request->DongXe,
            'LoaiXe'         => $request->LoaiXe,
            'MauSac'         => $request->MauSac,
            'NamSanXuat'     => $request->NamSanXuat,
            'NgayXuatXuong'  => $request->NgayXuatXuong,
            'SoKmDaChay'     => $request->SoKmDaChay,
            'DungTichXiLanh' => $request->DungTichXiLanh,
            'LoaiHopSo'      => $request->LoaiHopSo,
            'NhienLieu'      => $request->NhienLieu,
            'MauNgoaiThat'   => $request->MauNgoaiThat,
            'MauNoiThat'     => $request->MauNoiThat,
            'BienSo'         => $request->BienSo,
            'SoKhung'        => $request->SoKhung,
            'SoMay'          => $request->SoMay,
            'TinhTrang'      => $request->TinhTrang,
            'MoTaTinhTrang'  => $request->MoTaTinhTrang,
            'CoDangKyXe'     => $request->boolean('CoDangKyXe'),
            'CoDangKiemXe'   => $request->boolean('CoDangKiemXe'),
            'CoBaoHiemXe'    => $request->boolean('CoBaoHiemXe'),
            'HanDangKiem'    => $request->HanDangKiem,
            'HanBaoHiem'     => $request->HanBaoHiem,
            'GiayToKhac'     => $request->GiayToKhac,
            'DuongDanAnh'    => count($uploadedImages) ? json_encode($uploadedImages) : null,
            'GiaMongMuon'    => $request->GiaMongMuon,
            'GiaNhap'        => $request->GiaNhap,
            'GiaBan'         => $request->GiaBan,
            'TrangThaiXe'    => $request->TrangThaiXe,
            'TrangThaiDuyet' => $trangThaiDuyet,
            'UserID'         => $isUserPost ? Auth::guard('web')->user()->UserID : null,
            'KhachHangID'    => $khachHangID,
            'NhanVienID'     => $nhanVienID,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $message = $isUserPost
            ? 'Đăng tin thành công! Tin của bạn đang chờ admin duyệt.'
            : 'Thêm xe thành công!';

        return redirect()->route('xe.index')->with('success', $message);
    }

    public function edit($id)
    {
        $xe = DB::table('xe')->where('XeID', $id)->first();
        abort_if(!$xe, 404);

        // Chỉ chủ sở hữu hoặc admin mới được sửa
        $isAdmin = session('admin_logged_in');
        $isOwner = Auth::guard('web')->check() && Auth::guard('web')->user()->UserID === $xe->UserID;
        if (!$isAdmin && !$isOwner) {
            return redirect()->route('xe.index')->withErrors(['Bạn không có quyền chỉnh sửa xe này.']);
        }

        $nhanViens  = DB::table('nhan_vien')->get();
        $khachHangs = DB::table('khach_hang')->get();
        return view('xe.edit', compact('xe', 'nhanViens', 'khachHangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'HangSanXuat'   => 'required|string|max:100',
            'TrangThaiXe'   => 'required|in:ChoBan,DaBan,DaMua,DangSuaChua,DangTrungBay',
            'LoaiXe'        => 'nullable|string|max:50',
            'DuongDanAnh'   => 'array|nullable',
            'DuongDanAnh.*' => 'image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'HanDangKiem'   => 'nullable|date',
            'HanBaoHiem'    => 'nullable|date',
        ]);

        $xe = DB::table('xe')->where('XeID', $id)->first();
        abort_if(!$xe, 404);

        // Chỉ chủ sở hữu hoặc admin mới được cập nhật
        $isAdmin = session('admin_logged_in');
        $isOwner = Auth::guard('web')->check() && Auth::guard('web')->user()->UserID === $xe->UserID;
        if (!$isAdmin && !$isOwner) {
            return redirect()->route('xe.index')->withErrors(['Bạn không có quyền cập nhật xe này.']);
        }

        $uploadPath = public_path('uploads/xe');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $existingImages = $xe->DuongDanAnh ? json_decode($xe->DuongDanAnh, true) : [];
        $uploadedImages = [];
        if ($request->hasFile('DuongDanAnh')) {
            foreach ($request->file('DuongDanAnh') as $image) {
                if ($image && $image->isValid()) {
                    $filename = uniqid('car_', true) . '.' . $image->extension();
                    $image->move($uploadPath, $filename);
                    $uploadedImages[] = 'uploads/xe/' . $filename;
                }
            }
        }

        $allImages = array_values(array_filter(array_merge($existingImages ?? [], $uploadedImages)));

        DB::table('xe')->where('XeID', $id)->update([
            'HangSanXuat'    => $request->HangSanXuat,
            'DongXe'         => $request->DongXe,
            'LoaiXe'         => $request->LoaiXe,
            'MauSac'         => $request->MauSac,
            'NamSanXuat'     => $request->NamSanXuat,
            'NgayXuatXuong'  => $request->NgayXuatXuong,
            'SoKmDaChay'     => $request->SoKmDaChay,
            'DungTichXiLanh' => $request->DungTichXiLanh,
            'LoaiHopSo'      => $request->LoaiHopSo,
            'NhienLieu'      => $request->NhienLieu,
            'MauNgoaiThat'   => $request->MauNgoaiThat,
            'MauNoiThat'     => $request->MauNoiThat,
            'BienSo'         => $request->BienSo,
            'SoKhung'        => $request->SoKhung,
            'SoMay'          => $request->SoMay,
            'TinhTrang'      => $request->TinhTrang,
            'MoTaTinhTrang'  => $request->MoTaTinhTrang,
            'CoDangKyXe'     => $request->boolean('CoDangKyXe'),
            'CoDangKiemXe'   => $request->boolean('CoDangKiemXe'),
            'CoBaoHiemXe'    => $request->boolean('CoBaoHiemXe'),
            'HanDangKiem'    => $request->HanDangKiem,
            'HanBaoHiem'     => $request->HanBaoHiem,
            'GiayToKhac'     => $request->GiayToKhac,
            'DuongDanAnh'    => count($allImages) ? json_encode($allImages) : null,
            'GiaMongMuon'    => $request->GiaMongMuon,
            'GiaNhap'        => $request->GiaNhap,
            'GiaBan'         => $request->GiaBan,
            'TrangThaiXe'    => $request->TrangThaiXe,
            'KhachHangID'    => $request->KhachHangID ?: null,
            'NhanVienID'     => $request->NhanVienID ?: null,
            'updated_at'     => now(),
        ]);

        return redirect()->route('xe.index')->with('success', 'Cập nhật xe thành công!');
    }

    public function destroy($id)
    {
        $xe = DB::table('xe')->where('XeID', $id)->first();
        abort_if(!$xe, 404);

        // Chỉ chủ sở hữu hoặc admin mới được xóa
        $isAdmin = session('admin_logged_in');
        $isOwner = Auth::guard('web')->check() && Auth::guard('web')->user()->UserID === $xe->UserID;
        if (!$isAdmin && !$isOwner) {
            return redirect()->route('xe.index')->withErrors(['Bạn không có quyền xóa xe này.']);
        }

        DB::table('xe')->where('XeID', $id)->delete();
        return redirect()->route('xe.index')->with('success', 'Đã xóa xe!');
    }
}