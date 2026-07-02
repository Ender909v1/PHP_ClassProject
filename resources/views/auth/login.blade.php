<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Quản Lý Xe Cũ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 480px;
            padding: 40px 35px;
            position: relative;
            overflow: hidden;
        }
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ee4d2d, #f05d40, #764ba2);
        }
        .auth-title {
            font-size: 26px;
            font-weight: 800;
            color: #333;
            text-align: center;
            margin-bottom: 5px;
        }
        .auth-subtitle {
            text-align: center;
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }
        .switch-group {
            display: flex;
            background: #f0f0f0;
            border-radius: 50px;
            padding: 4px;
            margin-bottom: 25px;
            position: relative;
        }
        .switch-btn {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
            color: #666;
            z-index: 1;
        }
        .switch-btn.active {
            background: #ee4d2d;
            color: #fff;
            box-shadow: 0 4px 15px rgba(238, 77, 45, 0.3);
        }
        .switch-btn:hover:not(.active) {
            color: #333;
        }
        .role-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        .role-btn {
            padding: 8px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #ddd;
            background: #fff;
            color: #666;
        }
        .role-btn.active {
            border-color: #ee4d2d;
            background: #fff5f2;
            color: #ee4d2d;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 16px;
            border: 2px solid #e8e8e8;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #ee4d2d;
            box-shadow: 0 0 0 3px rgba(238, 77, 45, 0.1);
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            border: 2px solid #e8e8e8;
            border-right: none;
            background: #f8f9fa;
            color: #888;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }
        .btn-submit {
            background: linear-gradient(135deg, #ee4d2d, #f05d40);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            font-size: 16px;
            color: #fff;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(238, 77, 45, 0.4);
        }
        .form-section {
            display: none;
        }
        .form-section.active {
            display: block;
        }
        .brand-text {
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            color: #aaa;
        }
        .brand-text strong {
            color: #ee4d2d;
        }
        .error-text {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        {{-- Logo / Brand --}}
        <div class="brand-text">
            <i class="fa-solid fa-car-on fs-2" style="color: #ee4d2d;"></i>
            <div class="auth-title">CHỢ XE CŨ VIỆT NAM</div>
            <div class="auth-subtitle">Đăng nhập để trải nghiệm tốt hơn</div>
        </div>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="alert alert-danger py-2 small" style="border-radius: 10px;">
                @foreach ($errors->all() as $error)
                    <div><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Hidden error display area for inline errors --}}
        <div id="loginError" class="error-text mb-3" style="display: none; text-align: center; font-weight: 600;"></div>

        {{-- Login / Sign In Switch --}}
        <div class="switch-group">
            <button type="button" class="switch-btn active" id="switchLogin" onclick="toggleForm('login')">Đăng nhập</button>
            <button type="button" class="switch-btn" id="switchSignin" onclick="toggleForm('signin')">Tạo tài khoản</button>
        </div>

        {{-- User / Admin Role Switch --}}
        <div class="role-group">
            <button type="button" class="role-btn active" id="roleUser" onclick="toggleRole('user')">User</button>
            <button type="button" class="role-btn" id="roleAdmin" onclick="toggleRole('admin')">Admin</button>
        </div>

        {{-- ========== USER LOGIN FORM ========== --}}
        <div class="form-section active" id="userLoginForm">
            <form action="{{ route('auth.user.login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="Email" class="form-control @error('Email') is-invalid @enderror" placeholder="Nhập email" value="{{ old('Email') }}" required>
                    </div>
                    @error('Email')
                        <div class="error-text"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Mật khẩu</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="userLoginPassword" class="form-control @error('password') is-invalid @enderror" placeholder="Nhập mật khẩu" required>
                        <button type="button" class="input-group-text" onclick="togglePassword('userLoginPassword', this)" style="cursor: pointer; border-left: none; border-radius: 0 10px 10px 0; background: #f8f9fa;">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-text"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</div>
                    @enderror
                </div>
                <div id="userLoginBtnError" class="error-text mb-2" style="text-align: center; font-weight: 600;"></div>
                <button type="submit" class="btn-submit">ĐĂNG NHẬP</button>
            </form>
        </div>

        {{-- ========== USER SIGNIN (REGISTER) FORM ========== --}}
        <div class="form-section" id="userSigninForm">
            <form action="{{ route('auth.user.register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Họ và Tên</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="HoTen" class="form-control" placeholder="Nhập họ và tên" value="{{ old('HoTen') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Địa chỉ</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                        <input type="text" name="DiaChi" class="form-control" placeholder="Nhập địa chỉ" value="{{ old('DiaChi') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="Email" class="form-control" placeholder="Nhập email" value="{{ old('Email') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Số điện thoại</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                        <input type="text" name="SDT" class="form-control" placeholder="Nhập số điện thoại" value="{{ old('SDT') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Mật khẩu</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="userSigninPassword" class="form-control" placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)" required>
                        <button type="button" class="input-group-text" onclick="togglePassword('userSigninPassword', this)" style="cursor: pointer; border-left: none; border-radius: 0 10px 10px 0; background: #f8f9fa;">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-submit">TẠO TÀI KHOẢN</button>
            </form>
        </div>

        {{-- ========== ADMIN LOGIN FORM ========== --}}
        <div class="form-section" id="adminLoginForm">
            <form action="{{ route('auth.admin.login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tên đăng nhập</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user-shield"></i></span>
                        <input type="text" name="Ten" class="form-control @error('Ten') is-invalid @enderror" placeholder="Nhập tên đăng nhập" value="{{ old('Ten') }}" required>
                    </div>
                    @error('Ten')
                        <div class="error-text"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Mật khẩu</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="adminLoginPassword" class="form-control @error('password') is-invalid @enderror" placeholder="Nhập mật khẩu" required>
                        <button type="button" class="input-group-text" onclick="togglePassword('adminLoginPassword', this)" style="cursor: pointer; border-left: none; border-radius: 0 10px 10px 0; background: #f8f9fa;">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-text"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</div>
                    @enderror
                </div>
                <div id="adminLoginBtnError" class="error-text mb-2" style="text-align: center; font-weight: 600;"></div>
                <button type="submit" class="btn-submit">ĐĂNG NHẬP ADMIN</button>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-decoration-none small" style="color: #888;">
                <i class="fa-solid fa-arrow-left me-1"></i>Quay về trang chủ
            </a>
        </div>
    </div>

    <script>
        let currentForm = 'login';   // 'login' or 'signin'
        let currentRole = 'user';     // 'user' or 'admin'

        function toggleForm(form) {
            currentForm = form;
            document.getElementById('switchLogin').classList.toggle('active', form === 'login');
            document.getElementById('switchSignin').classList.toggle('active', form === 'signin');
            updateVisibleForms();
            clearErrors();
        }

        function toggleRole(role) {
            currentRole = role;
            document.getElementById('roleUser').classList.toggle('active', role === 'user');
            document.getElementById('roleAdmin').classList.toggle('active', role === 'admin');

            // Admin only has login, so force login form when switching to admin
            if (role === 'admin') {
                toggleForm('login');
                document.getElementById('switchSignin').style.display = 'none';
            } else {
                document.getElementById('switchSignin').style.display = 'block';
            }
            updateVisibleForms();
            clearErrors();
        }

        function updateVisibleForms() {
            // Hide all forms
            document.getElementById('userLoginForm').classList.remove('active');
            document.getElementById('userSigninForm').classList.remove('active');
            document.getElementById('adminLoginForm').classList.remove('active');

            if (currentRole === 'admin') {
                document.getElementById('adminLoginForm').classList.add('active');
            } else {
                if (currentForm === 'login') {
                    document.getElementById('userLoginForm').classList.add('active');
                } else {
                    document.getElementById('userSigninForm').classList.add('active');
                }
            }
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function clearErrors() {
            document.getElementById('loginError').style.display = 'none';
            document.getElementById('userLoginBtnError').textContent = '';
            document.getElementById('adminLoginBtnError').textContent = '';
        }

        // Move server errors to inline positions on page load
        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any())
                @if ($errors->has('Email') || $errors->has('password'))
                    // For user login - show error above button too
                    const userBtnError = document.getElementById('userLoginBtnError');
                    @if ($errors->has('password'))
                        userBtnError.textContent = '⚠️ Mật khẩu không đúng.';
                    @elseif ($errors->has('Email'))
                        userBtnError.textContent = '⚠️ {{ $errors->first('Email') }}';
                    @endif
                @endif
                @if ($errors->has('Ten') || $errors->has('password'))
                    // For admin login - show error above button too
                    const adminBtnError = document.getElementById('adminLoginBtnError');
                    @if ($errors->has('password'))
                        adminBtnError.textContent = '⚠️ Mật khẩu không đúng.';
                    @elseif ($errors->has('Ten'))
                        adminBtnError.textContent = '⚠️ {{ $errors->first('Ten') }}';
                    @endif
                @endif
            @endif
        });
    </script>
</body>
</html>