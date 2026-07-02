<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('xe', function (Blueprint $table) {
            if (!Schema::hasColumn('xe', 'LoaiXe')) {
                $table->string('LoaiXe', 100)->nullable()->after('DongXe');
            }
        });
    }

    public function down(): void
    {
        Schema::table('xe', function (Blueprint $table) {
            if (Schema::hasColumn('xe', 'LoaiXe')) {
                $table->dropColumn('LoaiXe');
            }
        });
    }
};
