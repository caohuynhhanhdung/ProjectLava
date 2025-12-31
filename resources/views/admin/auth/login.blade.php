<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h2>Đăng nhập Admin</h2>

@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

<form action="{{ route('admin.login') }}" method="POST">
    @csrf
    <label>Email:</label><br>
    <input name="email" type="email"><br><br>

    <label>Mật khẩu:</label><br>
    <input name="password" type="password"><br><br>

    <button>Đăng nhập</button>
</form>

</body>
</html>
