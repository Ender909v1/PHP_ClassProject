<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Hiển thị danh sách xe chờ duyệt & lịch sử
    public function index()
    {
        // Kiểm tra admin login
        if (!session('admin_logged_in')) {
            return redirect()->route('login');
        }

        // Danh sách xe chờ duyệt
        $dsXeChoDuyet = DB::table('xe')
            ->leftJoin('users', 'xe.UserID', '=', 'users.UserID')
            ->select('xe.*', 'users.HoTen as TenNguoiDang', 'users.Email as EmailNguoiDang', 'users.SDT as SDTNguoiDang')
            ->where('xe.TrangThaiDuyet', 'ChoDuyet')
            ->orderBy('xe.created_at', 'desc')
            ->get();

        // Lịch sử duyệt
        $lichSuDuyet = DB::table('xe')
            ->leftJoin('users', 'xe.UserID', '=', 'users.UserID')
            ->select('xe.*', 'users.HoTen as TenNguoiDang', 'users.Email as EmailNguoiDang')
            ->whereIn('xe.TrangThaiDuyet', ['DaDuyet', 'TuChoi'])
            ->orderBy('xe.updated_at', 'desc')
            ->limit(50)
            ->get();

        // Danh sách tài khoản người dùng
        $dsNguoiDung = DB::table('users')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.quanly', compact('dsXeChoDuyet', 'lichSuDuyet', 'dsNguoiDung'));
    }

    // Duyệt xe
    public function approve($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login');
        }

        $xe = DB::table('xe')->where('XeID', $id)->first();
        if (!$xe) return redirect()->route('admin.quanly')->withErrors(['Không tìm thấy xe.']);

        DB::table('xe')->where('XeID', $id)->update([
            'TrangThaiDuyet' => 'DaDuyet',
            'NguoiDuyet'     => 'admin',
            'NgayDuyet'      => now(),
            'updated_at'      => now(),
        ]);

        // Tạo thông báo cho người đăng
        if ($xe->UserID) {
            $tenXe = ($xe->HangSanXuat ?? '') . ' ' . ($xe->DongXe ?? '') . ' (' . ($xe->BienSo ?? 'N/A') . ')';
            DB::table('thong_bao')->insert([
                'UserID'    => $xe->UserID,
                'TieuDe'    => 'Tin đăng đã được duyệt',
                'NoiDung'   => 'Xe ' . trim($tenXe) . ' của bạn đã được admin duyệt thành công và hiển thị trên trang chủ.',
                'Loai'      => 'duyet_xe',
                'XeID'      => $id,
                'DaXem'     => false,
                'created_at'=> now(),
                'updated_at'=> now(),
            ]);
        }

        $user = $xe->UserID ? DB::table('users')->where('UserID', $xe->UserID)->first() : null;

        return redirect()->route('admin.quanly')->with('success',
            'Đã duyệt xe #' . $id . ' thành công!' .
            ($user ? ' (Người đăng: ' . $user->HoTen . ' - ' . $user->Email . ')' : '')
        );
    }

    // Từ chối xe
    public function reject(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('login');
        }

        $request->validate(['ly_do' => 'nullable|string|max:500']);

        $xe = DB::table('xe')->where('XeID', $id)->first();
        if (!$xe) return redirect()->route('admin.quanly')->withErrors(['Không tìm thấy xe.']);

        DB::table('xe')->where('XeID', $id)->update([
            'TrangThaiDuyet' => 'TuChoi',
            'NguoiDuyet'     => 'admin',
            'NgayTuChoi'     => now(),
            'updated_at'      => now(),
        ]);

        // Tạo thông báo cho người đăng
        if ($xe->UserID) {
            $tenXe = ($xe->HangSanXuat ?? '') . ' ' . ($xe->DongXe ?? '') . ' (' . ($xe->BienSo ?? 'N/A') . ')';
            $lyDoText = $request->ly_do ? ' Lý do: ' . $request->ly_do : ' Không có lý do cụ thể.';
            DB::table('thong_bao')->insert([
                'UserID'    => $xe->UserID,
                'TieuDe'    => 'Tin đăng bị từ chối',
                'NoiDung'   => 'Xe ' . trim($tenXe) . ' của bạn đã bị admin từ chối.' . $lyDoText,
                'Loai'      => 'tu_choi',
                'XeID'      => $id,
                'DaXem'     => false,
                'created_at'=> now(),
                'updated_at'=> now(),
            ]);
        }

        $user = $xe->UserID ? DB::table('users')->where('UserID', $xe->UserID)->first() : null;
        $lyDo = $request->ly_do ? ' Lý do: ' . $request->ly_do : '';

        return redirect()->route('admin.quanly')->with('success',
            'Đã từ chối xe #' . $id . '!' . $lyDo .
            ($user ? ' (Người đăng: ' . $user->HoTen . ' - ' . $user->Email . ')' : '')
        );
    }
}