<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiep_nhan', function (Blueprint $table) {
            $table->id('TiepNhanID');
            $table->unsignedBigInteger('KhachHangID');
            $table->unsignedBigInteger('NhanVienID');
            $table->dateTime('ThoiGianTiepNhan');
            $table->enum('MucDich', ['Mua', 'Ban', 'ThamKhao', 'BaoTri']);
            $table->string('HangXeMongMuon')->nullable();
            $table->string('DongXeMongMuon')->nullable();
            $table->integer('NamSanXuatTuKhoang')->nullable();
            $table->integer('NamSanXuatDenKhoang')->nullable();
            $table->decimal('NganSachTu', 18, 2)->nullable();
            $table->decimal('NganSachDen', 18, 2)->nullable();
            $table->string('LoaiHopSoMongMuon', 30)->nullable();
            $table->text('YeuCauKhac')->nullable();
            $table->text('XeGioiThieu')->nullable();
            $table->boolean('DaLaiThu')->default(false);
            $table->text('GhiChuTuVan')->nullable();
            $table->enum('KetQua', ['DangTuVan', 'CanNghiThem', 'DongYMua', 'DongYBan', 'KhongDongY', 'HenLaiLan2', 'DaChuyenGiaoDich'])->default('DangTuVan');
            $table->date('NgayHenLai')->nullable();
            $table->text('LyDoTuChoi')->nullable();
            $table->timestamps();

            $table->foreign('KhachHangID')->references('KhachHangID')->on('khach_hang')->onDelete('cascade'); // Đã sửa từ khac_hhang thành khach_hang
            $table->foreign('NhanVienID')->references('NhanVienID')->on('nhan_vien')->onDelete('cascade');  // Đã sửa từ nhanvien thành nhan_vien
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiep_nhan');
    }
};