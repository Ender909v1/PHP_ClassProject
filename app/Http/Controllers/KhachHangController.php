<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KhachHangController extends Controller
{
    public function index()
    {
        $khachHangs = DB::table('khach_hang')
            ->orderBy('KhachHangID', 'desc')
            ->paginate(15);

        return view('khachhang.index', compact('khachHangs'));
    }

    public function show($id)
    {
        $kh = DB::table('khach_hang')->where('KhachHangID', $id)->first();
        abort_if(!$kh, 404);

        // Lịch sử giao dịch của KH
        $giaoDichs = DB::table('giao_dich')
            ->join('xe', 'giao_dich.XeID', '=', 'xe.XeID')
            ->select('giao_dich.*', 'xe.HangSanXuat', 'xe.DongXe', 'xe.BienSo')
            ->where('giao_dich.KhachHangMuaID', $id)
            ->orWhere('giao_dich.KhachHangBanID', $id)
            ->get();

        return view('khachhang.show', compact('kh', 'giaoDichs'));
    }

    public function create()
    {
        return view('khachhang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'HoTen'         => 'required|string|max:100',
            'SoDienThoai'   => 'nullable|string|max:15',
            'LoaiKhachHang' => 'required|in:Mua,Ban,ThamKhao',
        ]);

        DB::table('khach_hang')->insert([
            'HoTen'            => $request->HoTen,
            'NgaySinh'         => $request->NgaySinh,
            'CCCD'             => $request->CCCD ?: null,
            'DiaChi'           => $request->DiaChi,
            'SoDienThoai'      => $request->SoDienThoai,
            'Email'            => $request->Email,
            'LoaiKhachHang'    => $request->LoaiKhachHang,
            'NhuCauKhachHang'  => $request->NhuCauKhachHang,
            'NguonTiepCan'     => $request->NguonTiepCan,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect()->route('khachhang.index')->with('success', 'Thêm khách hàng thành công!');
    }

    public function edit($id)
    {
        $kh = DB::table('khach_hang')->where('KhachHangID', $id)->first();
        abort_if(!$kh, 404);
        return view('khachhang.edit', compact('kh'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'HoTen'         => 'required|string|max:100',
            'LoaiKhachHang' => 'required|in:Mua,Ban,ThamKhao',
        ]);

        DB::table('khach_hang')->where('KhachHangID', $id)->update([
            'HoTen'           => $request->HoTen,
            'NgaySinh'        => $request->NgaySinh,
            'CCCD'            => $request->CCCD ?: null,
            'DiaChi'          => $request->DiaChi,
            'SoDienThoai'     => $request->SoDienThoai,
            'Email'           => $request->Email,
            'LoaiKhachHang'   => $request->LoaiKhachHang,
            'NhuCauKhachHang' => $request->NhuCauKhachHang,
            'NguonTiepCan'    => $request->NguonTiepCan,
            'updated_at'      => now(),
        ]);

        return redirect()->route('khachhang.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        DB::table('khach_hang')->where('KhachHangID', $id)->delete();
        return redirect()->route('khachhang.index')->with('success', 'Đã xóa khách hàng!');
    }
}
