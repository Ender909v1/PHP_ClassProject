<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachHang extends Seeder
{
    public function run(): void
    {
        DB::table('khach_hang')->insert([
            ['KhachHangID'=>1,'HoTen'=>'Nguyen Van E','NgaySinh'=>'1988-02-10','CCCD'=>'345678901234','DiaChi'=>'12 Nguyen Hue Q1','SoDienThoai'=>'0945678901','Email'=>'e@example.com','LoaiKhachHang'=>'Mua','NhuCauKhachHang'=>'Sedan 500tr','NguonTiepCan'=>'Facebook','created_at'=>now(),'updated_at'=>now()],
            ['KhachHangID'=>2,'HoTen'=>'Tran Thi F','NgaySinh'=>'1992-09-25','CCCD'=>'456789012345','DiaChi'=>'34 Ly Thuong Kiet Q3','SoDienThoai'=>'0956789012','Email'=>'f@example.com','LoaiKhachHang'=>'Ban','NhuCauKhachHang'=>'Ban SUV 2019','NguonTiepCan'=>'Zalo','created_at'=>now(),'updated_at'=>now()],
            ['KhachHangID'=>3,'HoTen'=>'Le Van G','NgaySinh'=>'1985-12-01','CCCD'=>null,'DiaChi'=>'56 Phan Dang Luu BT','SoDienThoai'=>'0967890123','Email'=>'g@example.com','LoaiKhachHang'=>'ThamKhao','NhuCauKhachHang'=>'Tham khao ban tai','NguonTiepCan'=>'Gioi thieu','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}