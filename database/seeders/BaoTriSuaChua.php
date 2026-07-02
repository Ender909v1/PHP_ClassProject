<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaoTriSuaChua extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('bao_tri_sua_chua')->insert([
            [
                'BaoTriID' => 1,
                'XeID' => 1,
                'NhanVienID' => 3,
                'KhachHangID' => null,
                'GiaoDichID' => 1,
                'LoaiBaoTri' => 'ChuanBiBanRa',
                'NgayTiepNhan' => '2026-06-18',
                'NgayThucHien' => '2026-06-19',
                'NgayTraXe' => '2026-06-20',
                'NoiDung' => 'Vệ sinh toàn bộ xe, kiểm tra động cơ và hộp số trước khi bán.',
                'VatTuSuDung' => json_encode(['Dầu nhớt', 'Dung dịch vệ sinh nội thất']),
                'ChiPhiVatTu' => 2000000,
                'ChiPhiNhanCong' => 1500000,
                'TongChiPhi' => 3500000,
                'GiaTriGiamGia' => 0,
                'ThanhToan' => 3500000,
                'TrangThaiThanhToan' => 'DaThanhToan',
                'GiaBaoGia' => 3500000,
                'TrangThaiThoa' => 'DongY',
                'GhiChu' => 'Xe đã sẵn sàng để trưng bày.',
                'TrangThaiBaoTri' => 'HoanThanh',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'BaoTriID' => 2,
                'XeID' => 2,
                'NhanVienID' => 4,
                'KhachHangID' => 1,
                'GiaoDichID' => null,
                'LoaiBaoTri' => 'DichVuKhach',
                'NgayTiepNhan' => '2026-06-19',
                'NgayThucHien' => '2026-06-20',
                'NgayTraXe' => '2026-06-22',
                'NoiDung' => 'Thay thế má phanh và kiểm tra hệ thống gầm bệ.',
                'VatTuSuDung' => json_encode(['Má phanh', 'Dầu phanh']),
                'ChiPhiVatTu' => 5000000,
                'ChiPhiNhanCong' => 3000000,
                'TongChiPhi' => 8000000,
                'GiaTriGiamGia' => 500000,
                'ThanhToan' => 7500000,
                'TrangThaiThanhToan' => 'ThanhToanMot',
                'GiaBaoGia' => 8000000,
                'TrangThaiThoa' => 'DangThaoLuan',
                'GhiChu' => 'KH muốn xem xét thêm trước khi đồng ý.',
                'TrangThaiBaoTri' => 'DangThucHien',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'BaoTriID' => 3,
                'XeID' => 3,
                'NhanVienID' => 2,
                'KhachHangID' => 2,
                'GiaoDichID' => 3,
                'LoaiBaoTri' => 'BaoHanhSauBan',
                'NgayTiepNhan' => '2026-06-15',
                'NgayThucHien' => '2026-06-16',
                'NgayTraXe' => '2026-06-17',
                'NoiDung' => 'Bảo hành hộp số và thay dầu động cơ.',
                'VatTuSuDung' => json_encode(['Dầu động cơ', 'Lọc dầu']),
                'ChiPhiVatTu' => 3000000,
                'ChiPhiNhanCong' => 2000000,
                'TongChiPhi' => 5000000,
                'GiaTriGiamGia' => 0,
                'ThanhToan' => 0, // bảo hành nên KH không phải trả
                'TrangThaiThanhToan' => 'ChuaThanhToan',
                'GiaBaoGia' => null,
                'TrangThaiThoa' => 'DongY',
                'GhiChu' => 'Xe được bảo hành miễn phí theo hợp đồng.',
                'TrangThaiBaoTri' => 'HoanThanh',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
