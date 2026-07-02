<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\XeController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\GiaoDichController;
use App\Http\Controllers\TiepNhanController;
use App\Http\Controllers\DichVuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ThongBaoController;

// ===== Authentication =====
Route::get('login', [AuthController::class, 'showForm'])->name('login');
Route::post('login/user', [AuthController::class, 'userLogin'])->name('auth.user.login');
Route::post('login/user/register', [AuthController::class, 'userRegister'])->name('auth.user.register');
Route::post('login/admin', [AuthController::class, 'adminLogin'])->name('auth.admin.login');
Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::post('profile/update', [AuthController::class, 'updateProfile'])->name('auth.profile.update');

// ===== Admin management =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('quan-ly', [AdminController::class, 'index'])->name('quanly');
    Route::post('approve/{id}', [AdminController::class, 'approve'])->name('approve');
    Route::post('reject/{id}', [AdminController::class, 'reject'])->name('reject');
});

// ===== Notifications =====
Route::prefix('thong-bao')->name('thongbao.')->group(function () {
    Route::get('/', [ThongBaoController::class, 'index'])->name('index');
    Route::post('xem-tat-ca', [ThongBaoController::class, 'markAllRead'])->name('markAllRead');
    Route::post('xem/{id}', [ThongBaoController::class, 'markRead'])->name('markRead');
});

// Trang chủ
Route::get('/', [XeController::class, 'index'])->name('home');
Route::get('dich-vu', [DichVuController::class, 'index'])->name('dichvu.index');

// Quản lý Xe
Route::resource('xe', XeController::class);

// Quản lý Nhân Viên
Route::resource('nhanvien', NhanVienController::class);

// Quản lý Khách Hàng
Route::resource('khachhang', KhachHangController::class);

// Quản lý Giao Dịch
Route::resource('giaodich', GiaoDichController::class);

// Quản lý Tiếp Nhận
Route::resource('tiepnhan', TiepNhanController::class);
