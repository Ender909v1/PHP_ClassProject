<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bao_tri_sua_chua', function (Blueprint $table) {
            $table->id('BaoTriID');
            $table->unsignedBigInteger('XeID');
            $table->unsignedBigInteger('NhanVienID');
            $table->unsignedBigInteger('KhachHangID')->nullable();
            $table->unsignedBigInteger('GiaoDichID')->nullable();
            $table->enum('LoaiBaoTri', ['ChuanBiBanRa', 'BaoHanhSauBan', 'DichVuKhach'])->default('ChuanBiBanRa');
            $table->date('NgayTiepNhan')->nullable();
            $table->date('NgayThucHien');
            $table->date('NgayTraXe')->nullable();
            $table->text('NoiDung');
            $table->text('VatTuSuDung')->nullable();
            $table->decimal('ChiPhiVatTu', 18, 2)->default(0);
            $table->decimal('ChiPhiNhanCong', 18, 2)->default(0);
            $table->decimal('TongChiPhi', 18, 2)->default(0);
            $table->decimal('GiaTriGiamGia', 18, 2)->default(0);
            $table->decimal('ThanhToan', 18, 2)->default(0);
            $table->enum('TrangThaiThanhToan', ['ChuaThanhToan', 'DaThanhToan', 'ThanhToanMot'])->default('ChuaThanhToan');
            $table->decimal('GiaBaoGia', 18, 2)->nullable();
            $table->enum('TrangThaiThoa', ['DangBaoGia', 'DongY', 'KhongDongY', 'DangThaoLuan'])->default('DangBaoGia');
            $table->text('GhiChu')->nullable();
            $table->enum('TrangThaiBaoTri', ['TiepNhan', 'DangThucHien', 'HoanThanh', 'HuyBo'])->default('TiepNhan');
            $table->timestamps();

            $table->foreign('NhanVienID')->references('NhanVienID')->on('nhan_vien')->onDelete('cascade');
            $table->foreign('XeID')->references('XeID')->on('xe')->onDelete('cascade');
            $table->foreign('KhachHangID')->references('KhachHangID')->on('khach_hang')->onDelete('set null');
            $table->foreign('GiaoDichID')->references('GiaoDichID')->on('giao_dich')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bao_tri_sua_chua');
    }
};