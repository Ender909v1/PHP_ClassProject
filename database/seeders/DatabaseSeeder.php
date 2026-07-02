<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            NhanVien::class,    // 1. không phụ thuộc ai
            KhachHang::class,   // 2. không phụ thuộc ai
            CongTy::class,      // 3. không phụ thuộc ai
            Xe::class,          // 4. cần NhanVien + KhachHang
            TiepNhan::class,    // 5. cần KhachHang + NhanVien
            DanhGiaXe::class,   // 6. cần Xe + NhanVien + TiepNhan
            BaoHanh::class,     // 7. cần Xe
            GiaoDich::class,    // 8. cần tất cả trên
            BaoTriSuaChua::class, // 9. cần GiaoDich
            LichSuTrang::class, // 10. cuối cùng
        ]);
    }
}