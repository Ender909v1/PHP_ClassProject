<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ThongBaoController extends Controller
{
    // Hiển thị danh sách thông báo
    public function index()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $user = Auth::guard('web')->user();
        $thongBaos = DB::table('thong_bao')
            ->where('UserID', $user->UserID)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('auth.thongbao', compact('thongBaos'));
    }

    // Đánh dấu đã xem một thông báo
    public function markRead($id)
    {
        DB::table('thong_bao')->where('ThongBaoID', $id)->update([
            'DaXem' => true,
            'updated_at' => now(),
        ]);
        return back();
    }

    // Đánh dấu tất cả đã xem
    public function markAllRead()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $user = Auth::guard('web')->user();
        DB::table('thong_bao')
            ->where('UserID', $user->UserID)
            ->where('DaXem', false)
            ->update([
                'DaXem' => true,
                'updated_at' => now(),
            ]);
        return back();
    }
}