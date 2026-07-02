<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giao_dich', function (Blueprint $table) {
            $table->id('GiaoDichID');
            $table->unsignedBigInteger('KhachHangMuaID')->nullable();
            $table->unsignedBigInteger('KhachHangBanID')->nullable();
            $table->unsignedBigInteger('XeID');
            $table->unsignedBigInteger('NhanVienID');
            $table->unsignedBigInteger('TiepNhanID')->nullable();
            $table->decimal('GiaTriGiaoDich', 18, 2);
            $table->decimal('TienCoc', 18, 2)->nullable();
            $table->date('NgayDatCoc')->nullable();
            $table->decimal('GiamGia', 18, 2)->default(0);
            $table->decimal('ThanhTienThucTe', 18, 2)->nullable();
            $table->enum('PhuongThucThanhToan', ['TienMat', 'ChuyenKhoan', 'TraGop', 'KetHop'])->default('TienMat');
            $table->text('ChiTietThanhToan')->nullable();
            $table->date('NgayGiaoDich');
            $table->date('NgayBanGiao')->nullable();
            $table->enum('LoaiGiaoDich', ['MuaVao', 'BanRa', 'TraGop']);
            $table->enum('TrangThaiGiaoDich', ['DatCoc', 'DangXuLy', 'HoanThanh', 'HuyBo', 'HoanCoc'])->default('DangXuLy');
            $table->text('LyDoHuy')->nullable();
            $table->text('HopDong')->nullable();
            $table->text('GiayToBanGiao')->nullable();
            $table->boolean('DaBanGiaoDangKy')->default(false);
            $table->boolean('DaBanGiaoDangKiem')->default(false);
            $table->boolean('DaBanGiaoBaoHiem')->default(false);
            $table->boolean('DaBanGiaoChiaKhoa')->default(false);
            $table->boolean('DaBanGiaoXe')->default(false);
            $table->text('GhiChuBanGiao')->nullable();
            $table->unsignedBigInteger('BaoHanhID')->nullable();
            $table->timestamps();

            $table->foreign('NhanVienID')->references('NhanVienID')->on('nhan_vien')->onDelete('cascade');
            $table->foreign('KhachHangMuaID')->references('KhachHangID')->on('khach_hang')->onDelete('set null');
            $table->foreign('KhachHangBanID')->references('KhachHangID')->on('khach_hang')->onDelete('set null');
            $table->foreign('XeID')->references('XeID')->on('xe')->onDelete('cascade');
            $table->foreign('TiepNhanID')->references('TiepNhanID')->on('tiep_nhan')->onDelete('set null');
            $table->foreign('BaoHanhID')->references('BaoHanhID')->on('bao_hanh')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('giao_dich');
    }
};