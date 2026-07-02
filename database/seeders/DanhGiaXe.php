<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhGiaXe extends Seeder
{
    public function run(): void
    {
        DB::table('danh_gia_xe')->insert([
            ['DanhGiaID'=>1,'XeID'=>1,'NhanVienID'=>3,'TiepNhanID'=>2,'NgayDanhGia'=>'2026-06-20','TinhTrangNgoaiThat'=>'Tot','TinhTrangNoiThat'=>'Kha','TinhTrangDongCo'=>'Tot','TinhTrangHopSo'=>'Tot','TinhTrangGamBe'=>'Kha','NhanXetTong'=>'Xe con kha moi, chi can don dep noi that.','ChiPhiSuaChuaDuKien'=>5000000,'ChiPhiDonDepDuKien'=>2000000,'ChiPhiKhac'=>null,'ChiTietChiPhi'=>'Thay dau, ve sinh noi that','GiaDinhGia'=>400000000,'GiaKHMongMuon'=>450000000,'GiaThoaThuan'=>420000000,'KetQuaDinhGia'=>'DongY','created_at'=>now(),'updated_at'=>now()],
            ['DanhGiaID'=>2,'XeID'=>2,'NhanVienID'=>2,'TiepNhanID'=>1,'NgayDanhGia'=>'2026-06-21','TinhTrangNgoaiThat'=>'CanSua','TinhTrangNoiThat'=>'Kha','TinhTrangDongCo'=>'Kha','TinhTrangHopSo'=>'Tot','TinhTrangGamBe'=>'CanSua','NhanXetTong'=>'Xe co vai hu hong nho can sua chua.','ChiPhiSuaChuaDuKien'=>15000000,'ChiPhiDonDepDuKien'=>3000000,'ChiPhiKhac'=>2000000,'ChiTietChiPhi'=>'Son lai ngoai that, thay giam xoc','GiaDinhGia'=>500000000,'GiaKHMongMuon'=>550000000,'GiaThoaThuan'=>null,'KetQuaDinhGia'=>'DangThaoLuan','created_at'=>now(),'updated_at'=>now()],
            ['DanhGiaID'=>3,'XeID'=>3,'NhanVienID'=>4,'TiepNhanID'=>3,'NgayDanhGia'=>'2026-06-22','TinhTrangNgoaiThat'=>'Kha','TinhTrangNoiThat'=>'Tot','TinhTrangDongCo'=>'Tot','TinhTrangHopSo'=>'Kha','TinhTrangGamBe'=>'Tot','NhanXetTong'=>'Xe van hanh on dinh, chi can kiem tra them hop so.','ChiPhiSuaChuaDuKien'=>8000000,'ChiPhiDonDepDuKien'=>2500000,'ChiPhiKhac'=>null,'ChiTietChiPhi'=>'Kiem tra hop so, thay dau','GiaDinhGia'=>600000000,'GiaKHMongMuon'=>650000000,'GiaThoaThuan'=>620000000,'KetQuaDinhGia'=>'DongY','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
