@extends('layout.auth')

@section('title', 'Đăng ký')

@section('content')

<h2 class="auth-title">Đăng ký</h2>

<!-- ERROR ALERT -->
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- REGISTER FORM -->
<form action="{{ route('register') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="fw-bold mb-1">Họ và tên</label>
        <input
            type="text"
            name="name"
            class="form-control"
            placeholder="Nhập họ tên"
            value="{{ old('name') }}"
            required>
    </div>

    <div class="mb-3">
        <label class="fw-bold mb-1">Email</label>
        <input
            type="email"
            name="email"
            class="form-control"
            placeholder="Nhập email"
            value="{{ old('email') }}"
            required>
    </div>

    <div class="mb-3">
        <label class="fw-bold mb-1">Số điện thoại</label>
        <input
            type="tel"
            name="phone"
            class="form-control"
            placeholder="Ví dụ: 0912345678"
            value="{{ old('phone') }}"
            pattern="[0-9]{9,11}"
            required>
    </div>

    <div class="mb-3">
        <label class="fw-bold mb-1">Mật khẩu</label>
        <input
            type="password"
            name="password"
            class="form-control"
            placeholder="Tạo mật khẩu"
            required>
    </div>

    <div class="mb-3">
        <label class="fw-bold mb-1">Xác nhận mật khẩu</label>
        <input
            type="password"
            name="password_confirmation"
            class="form-control"
            placeholder="Xác nhận mật khẩu"
            required>
    </div>

    <button type="submit" class="btn-auth mt-3">
        Đăng ký
    </button>
</form>

<!-- LINK LOGIN -->
<div class="text-center mt-4">
    <small>Đã có tài khoản?</small>
    <a href="{{ route('login') }}" class="ms-1 fw-bold">
        Đăng nhập ngay!
    </a>
</div>

@endsection