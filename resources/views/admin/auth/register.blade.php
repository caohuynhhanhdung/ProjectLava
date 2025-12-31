<!DOCTYPE html>
<html>
<head>
    <title>Register Admin</title>
</head>
<body>

<h2>Tạo tài khoản Admin</h2>

<form action="{{ route('admin.register') }}" method="POST">
    @csrf

    <label>Tên:</label><br>
    <input name="name"><br><br>

    <label>Email:</label><br>
    <input name="email" type="email"><br><br>

    <label>Số điện thoại:</label><br>
    <input name="phone"><br><br>

    <label>Mật khẩu:</label><br>
    <input name="password" type="password"><br><br>

    <button>Đăng ký</button>
</form>

</body>
</html>
