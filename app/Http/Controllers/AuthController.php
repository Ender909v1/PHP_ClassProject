<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Hiển thị trang đăng nhập / đăng ký
    public function showForm()
    {
        return view('auth.login');
    }

    // Xử lý đăng nhập User
    public function userLogin(Request $request)
    {
        $request->validate([
            'Email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'Email'    => $request->Email,
            'password' => $request->password,
        ];

        if (Auth::guard('web')->attempt($credentials, $request->filled('remember'))) {
            return redirect()->intended(route('home'));
        }

        // Check if email exists to determine if it's email or password error
        $userExists = User::where('Email', $request->Email)->exists();

        if (!$userExists) {
            return back()->withErrors([
                'Email' => 'Email không tồn tại trong hệ thống.',
            ])->onlyInput('Email');
        }

        return back()->withErrors([
            'password' => 'Mật khẩu không đúng.',
        ])->onlyInput('Email');
    }

    // Xử lý đăng ký User
    public function userRegister(Request $request)
    {
        $request->validate([
            'HoTen'    => 'required|string|max:255',
            'DiaChi'   => 'required|string|max:255',
            'Email'    => 'required|email|unique:users,Email',
            'SDT'      => 'required|string|max:20',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'HoTen'       => $request->HoTen,
            'DiaChi'      => $request->DiaChi,
            'Email'       => $request->Email,
            'SDT'         => $request->SDT,
            'password'    => Hash::make($request->password),
            'MatKhauText' => $request->password,
        ]);

        Auth::guard('web')->login($user);

        return redirect()->intended(route('home'));
    }

    // Xử lý đăng nhập Admin (fixed: admin / 123)
    public function adminLogin(Request $request)
    {
        $request->validate([
            'Ten'      => 'required|string',
            'password' => 'required',
        ]);

        if ($request->Ten === 'admin' && $request->password === '123') {
            session(['admin_logged_in' => true, 'admin_name' => 'admin']);
            return redirect()->intended(route('home'));
        }

        if ($request->Ten !== 'admin') {
            return back()->withErrors([
                'Ten' => 'Tên đăng nhập không đúng.',
            ])->onlyInput('Ten');
        }

        return back()->withErrors([
            'password' => 'Mật khẩu không đúng.',
        ])->onlyInput('Ten');
    }

    // Cập nhật thông tin User
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'HoTen'  => 'required|string|max:255',
            'DiaChi' => 'required|string|max:255',
            'SDT'    => 'required|string|max:20',
            'Email'  => 'required|email|unique:users,Email,' . $user->UserID . ',UserID',
        ]);

        $user->update([
            'HoTen'  => $request->HoTen,
            'DiaChi' => $request->DiaChi,
            'SDT'    => $request->SDT,
            'Email'  => $request->Email,
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    // Đăng xuất
    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->forget(['admin_logged_in', 'admin_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}