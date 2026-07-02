<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('khach_hang', function (Blueprint $table) {
            $table->id('KhachHangID');
            $table->string('HoTen');
            $table->date('NgaySinh')->nullable();
            $table->string('CCCD', 12)->unique()->nullable();
            $table->string('DiaChi')->nullable();
            $table->string('SoDienThoai', 15)->nullable();
            $table->string('Email', 100)->nullable();
            $table->enum('LoaiKhachHang', ['Mua', 'Ban', 'ThamKhao'])->comment('Mua/Ban/ThamKhao');
            $table->text('NhuCauKhachHang')->nullable();
            $table->string('NguonTiepCan', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khach_hang');
    }
};