<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhanVien extends Seeder
{
    public function run(): void
    {
        DB::table('nhan_vien')->insert([ // ← nhanvien không có dấu _
            ['NhanVienID'=>1,'VaiTro'=>'QuanLy','HoTen'=>'Nguyen Van A','NgaySinh'=>'1985-04-12','CCCD'=>'012345678901','DiaChi'=>'123 Le Loi Q1','SoDienThoai'=>'0901234567','created_at'=>now(),'updated_at'=>now()],
            ['NhanVienID'=>2,'VaiTro'=>'TuVan','HoTen'=>'Tran Thi B','NgaySinh'=>'1990-07-20','CCCD'=>'098765432109','DiaChi'=>'456 Nguyen Trai Q5','SoDienThoai'=>'0912345678','created_at'=>now(),'updated_at'=>now()],
            ['NhanVienID'=>3,'VaiTro'=>'KyThuat','HoTen'=>'Le Van C','NgaySinh'=>'1995-01-15','CCCD'=>'123456789012','DiaChi'=>'789 CMT8 Q10','SoDienThoai'=>'0923456789','created_at'=>now(),'updated_at'=>now()],
            ['NhanVienID'=>4,'VaiTro'=>'LeTan','HoTen'=>'Pham Thi D','NgaySinh'=>'1998-11-05','CCCD'=>'234567890123','DiaChi'=>'321 Dien Bien Phu','SoDienThoai'=>'0934567890','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}