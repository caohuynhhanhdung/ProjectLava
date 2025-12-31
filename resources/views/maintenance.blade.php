<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Đang bảo trì</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
            background: var(--green-bg);
            color: var(--green-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .logo-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: var(--green-primary);
            color: white;
            font-size: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .logo-circle:hover {
            animation: gear-spin 2s linear infinite;
        }

        @keyframes gear-spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--green-text);
        }

        .maintenance-card {
            background: white;
            border-radius: 20px;
            border: 1.5px dashed var(--green-primary-dark);
            padding: 20px;
            margin-bottom: 20px;
            margin-top: 20px;
            box-shadow: 0 10px 25px rgba(24, 191, 176, 0.1);
        }

        .btn-main {
            padding: 8px 12px;
            font-weight: 600;
            border-radius: 12px;
            transition: 0.3s ease;
            color: var(--green-text);
            border: 1px solid transparent;
        }

        .btn-main:hover {
            background-color: var(--green-primary-light);
            color: var(--green-text);
            border: 1px solid transparent;
            transform: translateX(-5px);
        }

        footer {
            text-align: center;
            padding: 15px;
            background-color: var(--green-primary);
            color: white;
            margin-top: auto;
        }
    </style>
</head>

<body>

    <section class="text-center my-auto">
        <div class="container">
            <div class="logo-circle shadow-sm">
                <i class="bi bi-tools"></i>
            </div>

            <h1 class="hero-title mb-3">{{ $global_system_name }} thông báo</h1>

            <div class="maintenance-card mx-auto" style="max-width: 600px">
                <p class="fs-5 mb-4 fw-bold">
                    {{ $message ?? 'Hệ thống đang được nâng cấp để mang lại trải nghiệm tốt hơn.' }}
                </p>
            </div>

            <div class="d-flex justify-content-center">
                <a href="{{ url('/') }}" class="btn btn-main">
                    <i class="bi bi-arrow-left me-2"></i> Quay lại
                </a>
            </div>

        </div>
    </section>

    <footer>
        © {{ date('Y') }} – {{ $global_system_name }}. Tụi mình sẽ trở lại sớm nhất có thể!
    </footer>

</body>

</html>