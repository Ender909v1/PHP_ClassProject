<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nhan_vien', function (Blueprint $table) {
            $table->id('NhanVienID');
            $table->string('VaiTro', 20)->nullable()->comment('QuanLy/TuVan/KyThuat/LeTan');
            $table->string('HoTen');
            $table->date('NgaySinh')->nullable();
            $table->string('CCCD', 12)->unique();
            $table->string('DiaChi')->nullable();
            $table->string('SoDienThoai', 15)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nhan_vien');
    }
};