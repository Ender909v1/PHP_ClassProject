<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GiaoDich extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('giao_dich')->insert([
            [
                'GiaoDichID' => 1,
                'KhachHangMuaID' => 1,
                'KhachHangBanID' => 2,
                'XeID' => 1,
                'NhanVienID' => 2,
                'TiepNhanID' => 1,
                'GiaTriGiaoDich' => 450000000,
                'TienCoc' => 50000000,
                'NgayDatCoc' => '2026-06-20',
                'GiamGia' => 20000000,
                'ThanhTienThucTe' => 430000000,
                'PhuongThucThanhToan' => 'ChuyenKhoan',
                'ChiTietThanhToan' => 'Thanh toán qua ngân hàng Vietcombank',
                'NgayGiaoDich' => '2026-06-22',
                'NgayBanGiao' => '2026-06-25',
                'LoaiGiaoDich' => 'BanRa',
                'TrangThaiGiaoDich' => 'HoanThanh',
                'LyDoHuy' => null,
                'HopDong' => 'contracts/hopdong_gd1.pdf',
                'GiayToBanGiao' => json_encode(['Đăng ký xe','Đăng kiểm']),
                'DaBanGiaoDangKy' => true,
                'DaBanGiaoDangKiem' => true,
                'DaBanGiaoBaoHiem' => true,
                'DaBanGiaoChiaKhoa' => true,
                'DaBanGiaoXe' => true,
                'GhiChuBanGiao' => 'KH đã nhận xe đầy đủ giấy tờ',
                'BaoHanhID' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'GiaoDichID' => 2,
                'KhachHangMuaID' => 3,
                'KhachHangBanID' => null,
                'XeID' => 2,
                'NhanVienID' => 3,
                'TiepNhanID' => 2,
                'GiaTriGiaoDich' => 550000000,
                'TienCoc' => 100000000,
                'NgayDatCoc' => '2026-06-21',
                'GiamGia' => 0,
                'ThanhTienThucTe' => 550000000,
                'PhuongThucThanhToan' => 'TraGop',
                'ChiTietThanhToan' => 'Trả góp qua ngân hàng BIDV, kỳ hạn 24 tháng',
                'NgayGiaoDich' => '2026-06-23',
                'NgayBanGiao' => null,
                'LoaiGiaoDich' => 'BanRa',
                'TrangThaiGiaoDich' => 'DangXuLy',
                'LyDoHuy' => null,
                'HopDong' => 'contracts/hopdong_gd2.pdf',
                'GiayToBanGiao' => null,
                'DaBanGiaoDangKy' => false,
                'DaBanGiaoDangKiem' => false,
                'DaBanGiaoBaoHiem' => false,
                'DaBanGiaoChiaKhoa' => false,
                'DaBanGiaoXe' => false,
                'GhiChuBanGiao' => 'Đang chờ hoàn tất thủ tục trả góp',
                'BaoHanhID' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'GiaoDichID' => 3,
                'KhachHangMuaID' => null,
                'KhachHangBanID' => 2,
                'XeID' => 3,
                'NhanVienID' => 4,
                'TiepNhanID' => 3,
                'GiaTriGiaoDich' => 600000000,
                'TienCoc' => null,
                'NgayDatCoc' => null,
                'GiamGia' => 5000000,
                'ThanhTienThucTe' => 595000000,
                'PhuongThucThanhToan' => 'TienMat',
                'ChiTietThanhToan' => 'Thanh toán trực tiếp tại showroom',
                'NgayGiaoDich' => '2026-06-24',
                'NgayBanGiao' => '2026-06-26',
                'LoaiGiaoDich' => 'MuaVao',
                'TrangThaiGiaoDich' => 'HoanThanh',
                'LyDoHuy' => null,
                'HopDong' => 'contracts/hopdong_gd3.pdf',
                'GiayToBanGiao' => json_encode(['Giấy kiểm định khí thải']),
                'DaBanGiaoDangKy' => true,
                'DaBanGiaoDangKiem' => true,
                'DaBanGiaoBaoHiem' => false,
                'DaBanGiaoChiaKhoa' => true,
                'DaBanGiaoXe' => true,
                'GhiChuBanGiao' => 'Xe đã được nhập kho',
                'BaoHanhID' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
