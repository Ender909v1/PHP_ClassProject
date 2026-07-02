<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bao_hanh', function (Blueprint $table) {
            $table->id('BaoHanhID');
            $table->unsignedBigInteger('XeID');
            $table->date('NgayBatDau');
            $table->date('NgayKetThuc');
            $table->integer('SoThangBaoHanh')->nullable();
            $table->integer('SoKmBaoHanh')->nullable();
            $table->text('DieuKhoanBaoHanh')->nullable();
            $table->text('NgoaiLeBaoHanh')->nullable();
            $table->enum('TrangThai', ['HieuLuc', 'HetHan', 'HuyBo'])->default('HieuLuc');
            $table->timestamps();

            $table->foreign('XeID')->references('XeID')->on('xe')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bao_hanh');
    }
};