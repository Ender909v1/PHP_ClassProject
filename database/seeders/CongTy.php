<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CongTy extends Seeder
{
    public function run(): void
    {
        DB::table('cong_ty')->insert([ // ← congty
            ['CongTyID'=>1,'TenCongTy'=>'Cong ty TNHH Oto ABC','DiaChi'=>'123 Nguyen Van Linh Q7','SoDienThoai'=>'02812345678','DichVuHoTro'=>'Bao duong, sua chua','created_at'=>now(),'updated_at'=>now()],
            ['CongTyID'=>2,'TenCongTy'=>'Cong ty CP Xe Hoi XYZ','DiaChi'=>'456 Tran Hung Dao Q1','SoDienThoai'=>'02887654321','DichVuHoTro'=>'Tu van mua xe','created_at'=>now(),'updated_at'=>now()],
            ['CongTyID'=>3,'TenCongTy'=>'Showroom Oto 123','DiaChi'=>'789 Le Van Sy Q3','SoDienThoai'=>'02823456789','DichVuHoTro'=>'Trung bay ban xe','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}