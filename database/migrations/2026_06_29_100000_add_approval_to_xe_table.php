<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('xe', function (Blueprint $table) {
            // User who posted this listing
            $table->unsignedBigInteger('UserID')->nullable()->after('NhanVienID');
            // Approval status: 'ChoDuyet' = pending, 'DaDuyet' = approved, 'TuChoi' = rejected
            $table->enum('TrangThaiDuyet', ['ChoDuyet', 'DaDuyet', 'TuChoi'])->default('ChoDuyet')->after('TrangThaiXe');
            // Admin who approved/rejected
            $table->string('NguoiDuyet')->nullable()->after('TrangThaiDuyet');
            // Timestamps
            $table->timestamp('NgayDuyet')->nullable()->after('NguoiDuyet');
            $table->timestamp('NgayTuChoi')->nullable()->after('NgayDuyet');
            // Foreign key
            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('xe', function (Blueprint $table) {
            $table->dropForeign(['UserID']);
            $table->dropColumn(['UserID', 'TrangThaiDuyet', 'NguoiDuyet', 'NgayDuyet', 'NgayTuChoi']);
        });
    }
};