<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Đăng nhập')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --green-bg: #f0fffd;
            --green-primary: #18bfb0;
            --green-primary-light: #5ee8da;
            --green-primary-dark: #0b6f66;
            --green-text: #033f39;
            --green-border: #aee8df;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--green-bg);
            display: flex;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: var(--green-text);
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(145deg,
                    var(--green-primary-light),
                    var(--green-primary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .auth-left h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .auth-right {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
        }

        .auth-box {
            width: 100%;
            max-width: 380px;
        }

        .auth-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            color: var(--green-primary-dark);
        }

        .form-control {
            border: 1px solid var(--green-border);
            padding: 10px 14px;
            border-radius: 8px;
        }

        .btn-auth {
            background-color: var(--green-primary);
            color: white;
            padding: 10px 14px;
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.2s;
        }

        .btn-auth:hover {
            background-color: var(--green-primary-dark);
        }

        a {
            color: var(--green-primary-dark);
        }

        a:hover {
            color: var(--green-primary);
        }

        @media (max-width: 768px) {
            .auth-left {
                display: none;
            }

            .auth-right {
                flex: 1;
            }
        }
    </style>
</head>

<body>

    <!-- CỘT BÊN TRÁI -->
    <div class="auth-left">
        <h1>{{ $global_system_name }}</h1>
    </div>

    <!-- CỘT BÊN PHẢI (form login/register) -->
    <div class="auth-right">
        <div class="auth-box">
            @yield('content')
        </div>
    </div>

</body>

</html>