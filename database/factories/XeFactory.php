<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class XeFactory extends Factory
{
    public function definition(): array
    {
        $hangXe = $this->faker->randomElement(['Toyota', 'Honda', 'Mazda', 'Hyundai', 'Kia', 'Ford']);
        $dongXe = $this->faker->randomElement(['Sedan', 'SUV', 'Hatchback', 'Bán tải']);
        
        return [
            // Sinh ngẫu nhiên dữ liệu khớp với các trường trong Model Xe của bạn
            'HangSanXuat'  => $hangXe,
            'DongXe'       => $dongXe,
            'TenXe'        => $hangXe . ' ' . $this->faker->randomElement(['Vios', 'Civic', 'CX-5', 'Accent', 'Ranger']),
            'NamSanXuat'   => $this->faker->numberBetween(2015, 2025),
            'SoKmDaChay'   => $this->faker->numberBetween(10000, 150000),
            'NhienLieu'    => $this->faker->randomElement(['Xăng', 'Dầu', 'Hybrid']),
            'GiaBan'       => $this->faker->numberBetween(300000000, 900000000), // Giá từ 300tr đến 900tr VNĐ
            'TrangThaiXe'  => $this->faker->randomElement(['ChoBan', 'DaBan', 'DangTrungBay']),
            'BienSo'       => $this->faker->bothify('##?-#####'), // Ví dụ: 51F-12345
            
            // Nếu database yêu cầu khóa ngoại nhân viên / khách hàng (giả định đã có dữ liệu ở các bảng đó)
            'NhanVienID'   => $this->faker->numberBetween(1, 3), 
            'KhachHangID'  => $this->faker->numberBetween(1, 5), 
        ];
    }
}