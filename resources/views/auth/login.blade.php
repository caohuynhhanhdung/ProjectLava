@extends('layout.auth')

@section('title', 'Đăng nhập')

@section('content')

<h2 class="auth-title">Đăng nhập</h2>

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

<!-- LOGIN FORM -->
<form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="fw-bold mb-1">Email</label>
        <input
            type="email"
            name="email"
            class="form-control"
            value="{{ old('email') }}"
            placeholder="Nhập email của bạn"
            required>
    </div>

    <div class="mb-3">
        <label class="fw-bold mb-1">Mật khẩu</label>
        <input
            type="password"
            name="password"
            class="form-control"
            placeholder="Nhập mật khẩu"
            required>
    </div>

    <button type="submit" class="btn-auth mt-3">
        Đăng nhập
    </button>
</form>

<!-- LINK REGISTER -->
<div class="text-center mt-4">
    <small>Chưa có tài khoản?</small>
    <a href="{{ route('register') }}" class="ms-1 fw-bold">
        Đăng ký ngay!
    </a>
</div>

@endsection