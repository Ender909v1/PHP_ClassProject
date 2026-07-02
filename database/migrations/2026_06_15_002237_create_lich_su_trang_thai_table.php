<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lichsu_trangthai', function (Blueprint $table) {
            $table->id('LichSuID');
            $table->string('LoaiDoiTuong', 30);
            $table->unsignedBigInteger('DoiTuongID');
            $table->string('TrangThaiCu', 50)->nullable();
            $table->string('TrangThaiMoi', 50);
            $table->unsignedBigInteger('NhanVienID')->nullable();
            $table->text('GhiChu')->nullable();
            $table->timestamp('ThoiGian')->useCurrent();

            $table->foreign('NhanVienID')->references('NhanVienID')->on('nhan_vien')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lichsu_trangthai');
    }
};