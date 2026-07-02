<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thong_bao', function (Blueprint $table) {
            $table->id('ThongBaoID');
            $table->unsignedBigInteger('UserID')->nullable(); // null = gửi cho tất cả
            $table->string('TieuDe');
            $table->text('NoiDung')->nullable();
            $table->string('Loai')->default('he_thong'); // 'he_thong', 'duyet_xe', 'tu_choi'
            $table->unsignedBigInteger('XeID')->nullable(); // liên kết đến xe
            $table->boolean('DaXem')->default(false);
            $table->timestamps();

            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('cascade');
            $table->foreign('XeID')->references('XeID')->on('xe')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thong_bao');
    }
};