<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TiepNhanController extends Controller
{
    public function index()
    {
        $tiepNhans = DB::table('tiep_nhan')
            ->join('khach_hang', 'tiep_nhan.KhachHangID', '=', 'khach_hang.KhachHangID')
            ->join('nhan_vien', 'tiep_nhan.NhanVienID', '=', 'nhan_vien.NhanVienID')
            ->select('tiep_nhan.*', 'khach_hang.HoTen as TenKhachHang', 'nhan_vien.HoTen as TenNhanVien')
            ->orderBy('tiep_nhan.ThoiGianTiepNhan', 'desc')
            ->paginate(15);

        return view('tiepnhan.index', compact('tiepNhans'));
    }

    public function show($id)
    {
        $tn = DB::table('tiep_nhan')
            ->join('khach_hang', 'tiep_nhan.KhachHangID', '=', 'khach_hang.KhachHangID')
            ->join('nhan_vien', 'tiep_nhan.NhanVienID', '=', 'nhan_vien.NhanVienID')
            ->select('tiep_nhan.*', 'khach_hang.HoTen as TenKhachHang', 'nhan_vien.HoTen as TenNhanVien')
            ->where('tiep_nhan.TiepNhanID', $id)
            ->first();

        abort_if(!$tn, 404);
        return view('tiepnhan.show', compact('tn'));
    }

    public function create()
    {
        $khList = DB::table('khach_hang')->get();
        $nvList = DB::table('nhan_vien')->get();
        return view('tiepnhan.create', compact('khList', 'nvList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'KhachHangID'      => 'required|exists:khach_hang,KhachHangID',
            'NhanVienID'       => 'required|exists:nhan_vien,NhanVienID',
            'ThoiGianTiepNhan' => 'required|date',
            'MucDich'          => 'required|in:Mua,Ban,ThamKhao,BaoTri',
        ]);

        DB::table('tiep_nhan')->insert([
            'KhachHangID'         => $request->KhachHangID,
            'NhanVienID'          => $request->NhanVienID,
            'ThoiGianTiepNhan'    => $request->ThoiGianTiepNhan,
            'MucDich'             => $request->MucDich,
            'HangXeMongMuon'      => $request->HangXeMongMuon,
            'DongXeMongMuon'      => $request->DongXeMongMuon,
            'NamSanXuatTuKhoang'  => $request->NamSanXuatTuKhoang,
            'NamSanXuatDenKhoang' => $request->NamSanXuatDenKhoang,
            'NganSachTu'          => $request->NganSachTu,
            'NganSachDen'         => $request->NganSachDen,
            'LoaiHopSoMongMuon'   => $request->LoaiHopSoMongMuon,
            'YeuCauKhac'          => $request->YeuCauKhac,
            'DaLaiThu'            => $request->boolean('DaLaiThu'),
            'GhiChuTuVan'         => $request->GhiChuTuVan,
            'KetQua'              => $request->KetQua ?? 'DangTuVan',
            'NgayHenLai'          => $request->NgayHenLai,
            'LyDoTuChoi'          => $request->LyDoTuChoi,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        return redirect()->route('tiepnhan.index')->with('success', 'Thêm tiếp nhận thành công!');
    }

    public function edit($id)
    {
        $tn     = DB::table('tiep_nhan')->where('TiepNhanID', $id)->first();
        abort_if(!$tn, 404);
        $khList = DB::table('khach_hang')->get();
        $nvList = DB::table('nhan_vien')->get();
        return view('tiepnhan.edit', compact('tn', 'khList', 'nvList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'KhachHangID' => 'required|exists:khach_hang,KhachHangID',
            'NhanVienID'  => 'required|exists:nhan_vien,NhanVienID',
            'MucDich'     => 'required|in:Mua,Ban,ThamKhao,BaoTri',
        ]);

        DB::table('tiep_nhan')->where('TiepNhanID', $id)->update([
            'KhachHangID'         => $request->KhachHangID,
            'NhanVienID'          => $request->NhanVienID,
            'ThoiGianTiepNhan'    => $request->ThoiGianTiepNhan,
            'MucDich'             => $request->MucDich,
            'HangXeMongMuon'      => $request->HangXeMongMuon,
            'DongXeMongMuon'      => $request->DongXeMongMuon,
            'NamSanXuatTuKhoang'  => $request->NamSanXuatTuKhoang,
            'NamSanXuatDenKhoang' => $request->NamSanXuatDenKhoang,
            'NganSachTu'          => $request->NganSachTu,
            'NganSachDen'         => $request->NganSachDen,
            'LoaiHopSoMongMuon'   => $request->LoaiHopSoMongMuon,
            'YeuCauKhac'          => $request->YeuCauKhac,
            'DaLaiThu'            => $request->boolean('DaLaiThu'),
            'GhiChuTuVan'         => $request->GhiChuTuVan,
            'KetQua'              => $request->KetQua,
            'NgayHenLai'          => $request->NgayHenLai,
            'LyDoTuChoi'          => $request->LyDoTuChoi,
            'updated_at'          => now(),
        ]);

        return redirect()->route('tiepnhan.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        DB::table('tiep_nhan')->where('TiepNhanID', $id)->delete();
        return redirect()->route('tiepnhan.index')->with('success', 'Đã xóa!');
    }
}
