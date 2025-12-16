<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Đăng nhập Admin</title>
</head>
<body>
    <h1>Đăng nhập Hệ thống Quản trị</h1>
    
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        
        <br><br>

        <label for="password">Mật khẩu:</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        @error('email')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <button type="submit">Đăng nhập</button>
    </form>
</body>
</html>