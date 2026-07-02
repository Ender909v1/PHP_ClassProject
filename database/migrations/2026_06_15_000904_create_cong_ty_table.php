<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cong_ty', function (Blueprint $table) {
            $table->id('CongTyID');
            $table->string('TenCongTy');
            $table->string('DiaChi');
            $table->string('SoDienThoai', 15);
            $table->string('DichVuHoTro')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cong_ty');
    }
};