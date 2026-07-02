<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Xe; // Khai báo Model Xe chuẩn chỉnh ở đây

class XeSeeder extends Seeder
{
    public function run(): void
    {
        // Chạy factory để sinh 20 xe ngẫu nhiên
        Xe::factory(20)->create();

        echo "Created 20 sample cars using Factory!\n";
    }
}