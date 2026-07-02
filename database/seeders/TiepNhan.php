<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiepNhan extends Seeder
{
    public function run(): void
    {
        DB::table('tiep_nhan')->insert([
            ['TiepNhanID'=>1,'KhachHangID'=>1,'NhanVienID'=>2,'ThoiGianTiepNhan'=>'2026-06-20 10:30:00','MucDich'=>'Mua','HangXeMongMuon'=>'Toyota','DongXeMongMuon'=>'Camry','NamSanXuatTuKhoang'=>2018,'NamSanXuatDenKhoang'=>2022,'NganSachTu'=>700000000,'NganSachDen'=>900000000,'LoaiHopSoMongMuon'=>'So tu dong','YeuCauKhac'=>'Xe mau den','XeGioiThieu'=>json_encode([1,2]),'DaLaiThu'=>true,'GhiChuTuVan'=>'KH hai long','KetQua'=>'CanNghiThem','NgayHenLai'=>'2026-06-25','LyDoTuChoi'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['TiepNhanID'=>2,'KhachHangID'=>2,'NhanVienID'=>3,'ThoiGianTiepNhan'=>'2026-06-21 14:00:00','MucDich'=>'Ban','HangXeMongMuon'=>null,'DongXeMongMuon'=>null,'NamSanXuatTuKhoang'=>null,'NamSanXuatDenKhoang'=>null,'NganSachTu'=>null,'NganSachDen'=>null,'LoaiHopSoMongMuon'=>null,'YeuCauKhac'=>'Ban SUV 2019','XeGioiThieu'=>null,'DaLaiThu'=>false,'GhiChuTuVan'=>'Tinh trang kha tot','KetQua'=>'DongYBan','NgayHenLai'=>null,'LyDoTuChoi'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['TiepNhanID'=>3,'KhachHangID'=>3,'NhanVienID'=>4,'ThoiGianTiepNhan'=>'2026-06-22 09:00:00','MucDich'=>'ThamKhao','HangXeMongMuon'=>'Ford','DongXeMongMuon'=>'Ranger','NamSanXuatTuKhoang'=>2017,'NamSanXuatDenKhoang'=>2021,'NganSachTu'=>500000000,'NganSachDen'=>700000000,'LoaiHopSoMongMuon'=>'So san','YeuCauKhac'=>'Tham khao ban tai','XeGioiThieu'=>json_encode([3]),'DaLaiThu'=>false,'GhiChuTuVan'=>'Chua quyet dinh','KetQua'=>'HenLaiLan2','NgayHenLai'=>'2026-06-28','LyDoTuChoi'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}