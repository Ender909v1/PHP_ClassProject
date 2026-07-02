<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichSuTrang extends Seeder
{
    public function run(): void
    {
        DB::table('lichsu_trangthai')->insert([
            ['LichSuID'=>1,'LoaiDoiTuong'=>'GiaoDich','DoiTuongID'=>1,'TrangThaiCu'=>'DangXuLy','TrangThaiMoi'=>'HoanThanh','NhanVienID'=>2,'GhiChu'=>'Giao dich hoan tat','ThoiGian'=>now()],
            ['LichSuID'=>2,'LoaiDoiTuong'=>'TiepNhan','DoiTuongID'=>3,'TrangThaiCu'=>'DangTuVan','TrangThaiMoi'=>'HenLaiLan2','NhanVienID'=>4,'GhiChu'=>'KH hen lai tuan sau','ThoiGian'=>now()],
            ['LichSuID'=>3,'LoaiDoiTuong'=>'Xe','DoiTuongID'=>2,'TrangThaiCu'=>'ChoBan','TrangThaiMoi'=>'DangTrungBay','NhanVienID'=>3,'GhiChu'=>'Xe dua vao showroom','ThoiGian'=>now()],
            ['LichSuID'=>4,'LoaiDoiTuong'=>'BaoTri','DoiTuongID'=>1,'TrangThaiCu'=>'DangXuLy','TrangThaiMoi'=>'HoanThanh','NhanVienID'=>3,'GhiChu'=>'Hoan tat bao tri','ThoiGian'=>now()],
        ]);
    }
}