<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xe', function (Blueprint $table) {
            $table->id('XeID');
            $table->string('HangSanXuat');
            $table->string('DongXe')->nullable();
            $table->string('MauSac')->nullable();
            $table->year('NamSanXuat')->nullable();
            $table->date('NgayXuatXuong')->nullable();
            $table->integer('SoKmDaChay')->nullable();
            $table->decimal('DungTichXiLanh', 4, 1)->nullable();
            $table->string('LoaiHopSo', 20)->nullable();
            $table->string('NhienLieu', 20)->nullable();
            $table->string('MauNgoaiThat', 50)->nullable();
            $table->string('MauNoiThat', 50)->nullable();
            $table->string('BienSo', 15)->nullable();
            $table->string('SoKhung', 30)->nullable();
            $table->string('SoMay', 30)->nullable();
            $table->enum('TinhTrang', ['Tot', 'Kha', 'CanSuaChua', 'HongNang'])->nullable();
            $table->text('MoTaTinhTrang')->nullable();
            $table->boolean('CoDangKyXe')->default(false);
            $table->boolean('CoDangKiemXe')->default(false);
            $table->boolean('CoBaoHiemXe')->default(false);
            $table->date('HanDangKiem')->nullable();
            $table->date('HanBaoHiem')->nullable();
            $table->text('GiayToKhac')->nullable();
            $table->decimal('GiaMongMuon', 18, 2)->nullable();
            $table->decimal('GiaNhap', 18, 2)->nullable();
            $table->decimal('GiaBan', 18, 2)->nullable();
            $table->enum('TrangThaiXe', ['ChoBan', 'DaBan', 'DaMua', 'DangSuaChua', 'DangTrungBay'])->default('ChoBan');
            $table->text('DuongDanAnh')->nullable();
            $table->unsignedBigInteger('KhachHangID')->nullable();
            $table->unsignedBigInteger('NhanVienID')->nullable();
            $table->timestamps();

            $table->foreign('NhanVienID')->references('NhanVienID')->on('nhan_vien')->onDelete('set null');
            $table->foreign('KhachHangID')->references('KhachHangID')->on('khach_hang')->onDelete('set null'); // Đã sửa từ khachhang thành khach_hang
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xe');
    }
};