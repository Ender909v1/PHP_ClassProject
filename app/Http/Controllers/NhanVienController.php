<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NhanVienController extends Controller
{
    public function index()
    {
        $nhanViens = DB::table('nhan_vien')
            ->orderBy('NhanVienID', 'desc')
            ->paginate(15);

        return view('nhanvien.index', compact('nhanViens'));
    }

    public function show($id)
    {
        $nv = DB::table('nhan_vien')->where('NhanVienID', $id)->first();
        abort_if(!$nv, 404);
        return view('nhanvien.show', compact('nv'));
    }

    public function create()
    {
        return view('nhanvien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'HoTen'  => 'required|string|max:100',
            'CCCD'   => 'required|string|max:12|unique:nhan_vien,CCCD',
            'VaiTro' => 'nullable|in:QuanLy,TuVan,KyThuat,LeTan',
        ]);

        DB::table('nhan_vien')->insert([
            'VaiTro'      => $request->VaiTro,
            'HoTen'       => $request->HoTen,
            'NgaySinh'    => $request->NgaySinh,
            'CCCD'        => $request->CCCD,
            'DiaChi'      => $request->DiaChi,
            'SoDienThoai' => $request->SoDienThoai,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->route('nhanvien.index')->with('success', 'Thêm nhân viên thành công!');
    }

    public function edit($id)
    {
        $nv = DB::table('nhan_vien')->where('NhanVienID', $id)->first();
        abort_if(!$nv, 404);
        return view('nhanvien.edit', compact('nv'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'HoTen'  => 'required|string|max:100',
            'CCCD'   => 'required|string|max:12|unique:nhan_vien,CCCD,' . $id . ',NhanVienID',
            'VaiTro' => 'nullable|in:QuanLy,TuVan,KyThuat,LeTan',
        ]);

        DB::table('nhan_vien')->where('NhanVienID', $id)->update([
            'VaiTro'      => $request->VaiTro,
            'HoTen'       => $request->HoTen,
            'NgaySinh'    => $request->NgaySinh,
            'CCCD'        => $request->CCCD,
            'DiaChi'      => $request->DiaChi,
            'SoDienThoai' => $request->SoDienThoai,
            'updated_at'  => now(),
        ]);

        return redirect()->route('nhanvien.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        DB::table('nhan_vien')->where('NhanVienID', $id)->delete();
        return redirect()->route('nhanvien.index')->with('success', 'Đã xóa nhân viên!');
    }
}
