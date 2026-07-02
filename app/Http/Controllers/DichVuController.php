<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DichVuController extends Controller
{
    public function index()
    {
        $services = [
            [
                'icon' => 'fa-solid fa-car-burst',
                'title' => 'Kiểm định xe ô tô',
                'description' => 'Kiểm tra toàn diện máy, thân vỏ, khung gầm và hồ sơ xe để đảm bảo xe đủ điều kiện bán.',
            ],
            [
                'icon' => 'fa-solid fa-tools',
                'title' => 'Bảo dưỡng & sửa chữa',
                'description' => 'Dịch vụ thay dầu, bảo dưỡng định kỳ và sửa chữa nhanh chóng ngay tại showroom.',
            ],
            [
                'icon' => 'fa-solid fa-file-signature',
                'title' => 'Tư vấn định giá xe',
                'description' => 'Định giá xe cũ chính xác theo thị trường hiện tại với đội ngũ chuyên gia giàu kinh nghiệm.',
            ],
            [
                'icon' => 'fa-solid fa-pen-to-square',
                'title' => 'Đăng tin bán xe & marketing',
                'description' => 'Đăng tin chuyên nghiệp, cung cấp hình ảnh và nội dung để tăng hiệu quả bán xe.',
            ],
        ];

        return view('dichvu.index', compact('services'));
    }
}
