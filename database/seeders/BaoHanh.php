<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaoHanh extends Seeder
{
    public function run(): void
    {
        DB::table('bao_hanh')->insert([
            ['BaoHanhID'=>1,'XeID'=>1,'NgayBatDau'=>'2026-06-01','NgayKetThuc'=>'2027-06-01','SoThangBaoHanh'=>12,'SoKmBaoHanh'=>20000,'DieuKhoanBaoHanh'=>'Bao hanh dong co, hop so, he thong dien trong 12 thang hoac 20,000 km.','NgoaiLeBaoHanh'=>'Khong ap dung cho hao mon tu nhien, tai nan.','TrangThai'=>'HieuLuc','created_at'=>now(),'updated_at'=>now()],
            ['BaoHanhID'=>2,'XeID'=>2,'NgayBatDau'=>'2025-01-15','NgayKetThuc'=>'2026-01-15','SoThangBaoHanh'=>12,'SoKmBaoHanh'=>15000,'DieuKhoanBaoHanh'=>'Bao hanh toan bo he thong truyen dong va noi that.','NgoaiLeBaoHanh'=>'Khong bao hanh doi voi cac hu hong do nguoi dung gay ra.','TrangThai'=>'HetHan','created_at'=>now(),'updated_at'=>now()],
            ['BaoHanhID'=>3,'XeID'=>3,'NgayBatDau'=>'2026-03-10','NgayKetThuc'=>'2028-03-10','SoThangBaoHanh'=>24,'SoKmBaoHanh'=>30000,'DieuKhoanBaoHanh'=>'Bao hanh he thong gam be, dong co, hop so trong 24 thang hoac 30,000 km.','NgoaiLeBaoHanh'=>'Khong bao hanh cho cac phu kien ngoai.','TrangThai'=>'HieuLuc','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
