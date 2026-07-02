<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GiaoDichController extends Controller
{
    public function index()
    {
        $giaoDichs = DB::table('giao_dich')
            ->join('nhan_vien', 'giao_dich.NhanVienID', '=', 'nhan_vien.NhanVienID')
            ->join('xe', 'giao_dich.XeID', '=', 'xe.XeID')
            ->leftJoin('khach_hang as khMua', 'giao_dich.KhachHangMuaID', '=', 'khMua.KhachHangID')
            ->leftJoin('khach_hang as khBan', 'giao_dich.KhachHangBanID', '=', 'khBan.KhachHangID')
            ->select(
                'giao_dich.*',
                'nhan_vien.HoTen as TenNhanVien',
                'xe.HangSanXuat', 'xe.DongXe', 'xe.BienSo',
                'khMua.HoTen as TenKHMua',
                'khBan.HoTen as TenKHBan'
            )
            ->orderBy('giao_dich.NgayGiaoDich', 'desc')
            ->paginate(15);

        return view('giaodich.index', compact('giaoDichs'));
    }

    public function show($id)
    {
        $gd = DB::table('giao_dich')
            ->join('nhan_vien', 'giao_dich.NhanVienID', '=', 'nhan_vien.NhanVienID')
            ->join('xe', 'giao_dich.XeID', '=', 'xe.XeID')
            ->leftJoin('khach_hang as khMua', 'giao_dich.KhachHangMuaID', '=', 'khMua.KhachHangID')
            ->leftJoin('khach_hang as khBan', 'giao_dich.KhachHangBanID', '=', 'khBan.KhachHangID')
            ->leftJoin('bao_hanh', 'giao_dich.BaoHanhID', '=', 'bao_hanh.BaoHanhID')
            ->select(
                'giao_dich.*',
                'nhan_vien.HoTen as TenNhanVien',
                'xe.HangSanXuat', 'xe.DongXe', 'xe.BienSo', 'xe.NamSanXuat',
                'khMua.HoTen as TenKHMua', 'khMua.SoDienThoai as SdtKHMua',
                'khBan.HoTen as TenKHBan', 'khBan.SoDienThoai as SdtKHBan',
                'bao_hanh.NgayBatDau as BHBatDau', 'bao_hanh.NgayKetThuc as BHKetThuc'
            )
            ->where('giao_dich.GiaoDichID', $id)
            ->first();

        abort_if(!$gd, 404);
        return view('giaodich.show', compact('gd'));
    }

    public function create()
    {
        $xeList   = DB::table('xe')->where('TrangThaiXe', 'ChoBan')->get();
        $khList   = DB::table('khach_hang')->get();
        $nvList   = DB::table('nhan_vien')->get();
        $tnList   = DB::table('tiep_nhan')->get();
        return view('giaodich.create', compact('xeList', 'khList', 'nvList', 'tnList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'XeID'           => 'required|exists:xe,XeID',
            'NhanVienID'     => 'required|exists:nhan_vien,NhanVienID',
            'GiaTriGiaoDich' => 'required|numeric|min:0',
            'NgayGiaoDich'   => 'required|date',
            'LoaiGiaoDich'   => 'required|in:MuaVao,BanRa,TraGop',
        ]);

        DB::table('giao_dich')->insert([
            'KhachHangMuaID'     => $request->KhachHangMuaID ?: null,
            'KhachHangBanID'     => $request->KhachHangBanID ?: null,
            'XeID'               => $request->XeID,
            'NhanVienID'         => $request->NhanVienID,
            'TiepNhanID'         => $request->TiepNhanID ?: null,
            'GiaTriGiaoDich'     => $request->GiaTriGiaoDich,
            'TienCoc'            => $request->TienCoc,
            'NgayDatCoc'         => $request->NgayDatCoc,
            'GiamGia'            => $request->GiamGia ?? 0,
            'ThanhTienThucTe'    => $request->ThanhTienThucTe,
            'PhuongThucThanhToan'=> $request->PhuongThucThanhToan ?? 'TienMat',
            'ChiTietThanhToan'   => $request->ChiTietThanhToan,
            'NgayGiaoDich'       => $request->NgayGiaoDich,
            'NgayBanGiao'        => $request->NgayBanGiao,
            'LoaiGiaoDich'       => $request->LoaiGiaoDich,
            'TrangThaiGiaoDich'  => $request->TrangThaiGiaoDich ?? 'DangXuLy',
            'HopDong'            => $request->HopDong,
            'GhiChuBanGiao'      => $request->GhiChuBanGiao,
            'DaBanGiaoDangKy'    => $request->boolean('DaBanGiaoDangKy'),
            'DaBanGiaoDangKiem'  => $request->boolean('DaBanGiaoDangKiem'),
            'DaBanGiaoBaoHiem'   => $request->boolean('DaBanGiaoBaoHiem'),
            'DaBanGiaoChiaKhoa'  => $request->boolean('DaBanGiaoChiaKhoa'),
            'DaBanGiaoXe'        => $request->boolean('DaBanGiaoXe'),
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return redirect()->route('giaodich.index')->with('success', 'Tạo giao dịch thành công!');
    }

    public function edit($id)
    {
        $gd     = DB::table('giao_dich')->where('GiaoDichID', $id)->first();
        abort_if(!$gd, 404);
        $xeList = DB::table('xe')->get();
        $khList = DB::table('khach_hang')->get();
        $nvList = DB::table('nhan_vien')->get();
        $tnList = DB::table('tiep_nhan')->get();
        return view('giaodich.edit', compact('gd', 'xeList', 'khList', 'nvList', 'tnList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'XeID'           => 'required|exists:xe,XeID',
            'NhanVienID'     => 'required|exists:nhan_vien,NhanVienID',
            'GiaTriGiaoDich' => 'required|numeric|min:0',
            'NgayGiaoDich'   => 'required|date',
            'LoaiGiaoDich'   => 'required|in:MuaVao,BanRa,TraGop',
        ]);

        DB::table('giao_dich')->where('GiaoDichID', $id)->update([
            'KhachHangMuaID'     => $request->KhachHangMuaID ?: null,
            'KhachHangBanID'     => $request->KhachHangBanID ?: null,
            'XeID'               => $request->XeID,
            'NhanVienID'         => $request->NhanVienID,
            'TiepNhanID'         => $request->TiepNhanID ?: null,
            'GiaTriGiaoDich'     => $request->GiaTriGiaoDich,
            'TienCoc'            => $request->TienCoc,
            'NgayDatCoc'         => $request->NgayDatCoc,
            'GiamGia'            => $request->GiamGia ?? 0,
            'ThanhTienThucTe'    => $request->ThanhTienThucTe,
            'PhuongThucThanhToan'=> $request->PhuongThucThanhToan,
            'ChiTietThanhToan'   => $request->ChiTietThanhToan,
            'NgayGiaoDich'       => $request->NgayGiaoDich,
            'NgayBanGiao'        => $request->NgayBanGiao,
            'LoaiGiaoDich'       => $request->LoaiGiaoDich,
            'TrangThaiGiaoDich'  => $request->TrangThaiGiaoDich,
            'LyDoHuy'            => $request->LyDoHuy,
            'HopDong'            => $request->HopDong,
            'GhiChuBanGiao'      => $request->GhiChuBanGiao,
            'DaBanGiaoDangKy'    => $request->boolean('DaBanGiaoDangKy'),
            'DaBanGiaoDangKiem'  => $request->boolean('DaBanGiaoDangKiem'),
            'DaBanGiaoBaoHiem'   => $request->boolean('DaBanGiaoBaoHiem'),
            'DaBanGiaoChiaKhoa'  => $request->boolean('DaBanGiaoChiaKhoa'),
            'DaBanGiaoXe'        => $request->boolean('DaBanGiaoXe'),
            'updated_at'         => now(),
        ]);

        return redirect()->route('giaodich.index')->with('success', 'Cập nhật giao dịch thành công!');
    }

    public function destroy($id)
    {
        DB::table('giao_dich')->where('GiaoDichID', $id)->delete();
        return redirect()->route('giaodich.index')->with('success', 'Đã xóa giao dịch!');
    }
}
