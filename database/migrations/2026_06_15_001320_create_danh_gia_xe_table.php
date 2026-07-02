<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('danh_gia_xe', function (Blueprint $table) {
            $table->id('DanhGiaID');
            $table->unsignedBigInteger('XeID');
            $table->unsignedBigInteger('NhanVienID');
            $table->unsignedBigInteger('TiepNhanID')->nullable();
            $table->date('NgayDanhGia');
            $table->enum('TinhTrangNgoaiThat', ['Tot', 'Kha', 'CanSua'])->nullable();
            $table->enum('TinhTrangNoiThat', ['Tot', 'Kha', 'CanSua'])->nullable();
            $table->enum('TinhTrangDongCo', ['Tot', 'Kha', 'CanSua'])->nullable();
            $table->enum('TinhTrangHopSo', ['Tot', 'Kha', 'CanSua'])->nullable();
            $table->enum('TinhTrangGamBe', ['Tot', 'Kha', 'CanSua'])->nullable();
            $table->text('NhanXetTong')->nullable();
            $table->decimal('ChiPhiSuaChuaDuKien', 18, 2)->nullable();
            $table->decimal('ChiPhiDonDepDuKien', 18, 2)->nullable();
            $table->decimal('ChiPhiKhac', 18, 2)->nullable();
            $table->text('ChiTietChiPhi')->nullable();
            $table->decimal('GiaDinhGia', 18, 2)->nullable();
            $table->decimal('GiaKHMongMuon', 18, 2)->nullable();
            $table->decimal('GiaThoaThuan', 18, 2)->nullable();
            $table->enum('KetQuaDinhGia', ['DangXemXet', 'DongY', 'KhongDongY', 'DangThaoLuan'])->default('DangXemXet');
            $table->timestamps();

            $table->foreign('XeID')->references('XeID')->on('xe')->onDelete('cascade');
            $table->foreign('NhanVienID')->references('NhanVienID')->on('nhan_vien')->onDelete('cascade');
            $table->foreign('TiepNhanID')->references('TiepNhanID')->on('tiep_nhan')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('danh_gia_xe');
    }
};