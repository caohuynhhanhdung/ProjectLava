<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>About {{ $global_system_name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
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
        }

        /* LOGO */
        .logo-wrapper {
            position: relative;
            display: inline-block;
            margin: 0 auto 12px;
        }

        .logo-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--green-primary);
            color: white;
            font-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .logo-shadow {
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 6px;
            background: rgba(0, 0, 0, 0.54);
            border-radius: 50%;
            filter: blur(2px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .logo-wrapper:hover .logo-circle {
            animation: bounce-up 1.5s ease-in-out infinite;
        }

        .logo-wrapper:hover .logo-shadow {
            opacity: 1;
            animation: shadow-pulse 1.5s ease-in-out infinite;
        }

        .logo-wrapper:hover .logo-circle i {
            animation: spin-icon 1.5s ease-in-out infinite;
        }

        @keyframes bounce-up {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes shadow-pulse {

            0%,
            100% {
                transform: translateX(-50%) scale(1);
                opacity: 0.4;
            }

            50% {
                transform: translateX(-50%) scale(0.6);
                opacity: 0.1;
            }
        }

        @keyframes spin-icon {
            0% {
                transform: translateY(0px) rotate(10deg);
            }

            50% {
                transform: translateY(-2px) rotate(40deg);
            }

            70% {
                transform: translateY(-4px) rotate(350deg);
            }

            100% {
                transform: translateY(0px) rotate(370deg);
            }
        }

        /* WEB NAME */
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            color: var(--green-text);
        }

        .hero-desc {
            font-size: 1.1rem;
            color: var(--green-primary-dark);
        }

        /* BUTTONS */
        .btn-main {
            padding: 12px 28px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-main.btn-primary {
            background-color: var(--green-primary);
            border-color: var(--green-primary);
            color: white;
        }

        .btn-main.btn-primary:hover {
            background-color: var(--green-primary-dark);
            border-color: var(--green-primary-dark);
        }

        .btn-main.btn-outline-primary {
            color: var(--green-primary-dark);
            border-color: var(--green-primary-dark);
        }

        .btn-main.btn-outline-primary:hover {
            background-color: #d5faf5ff;
            color: var(--green-primary-dark);
        }

        /* FEATURES */
        .feature-card {
            border-radius: 16px;
            border: 1px solid var(--green-border);
            transition: all .3s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .icon-box {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            transition: all .3s ease;
        }

        /* Icon background variants */
        .icon-box.bg-warning-subtle {
            background-color: var(--green-primary-light);
            color: var(--green-primary-dark);
        }

        .icon-box.bg-info-subtle {
            background-color: var(--green-primary-light);
            color: var(--green-primary-dark);
        }

        .feature-card:hover .icon-box {
            transform: scale(1.15) rotate(5deg);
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

    <!-- HERO -->
    <section class="py-5 text-center">
        <div class="container">

            <!-- LOGO -->
            <div class="logo-wrapper">
                <div class="logo-circle">
                    <i class="bi bi-kanban"></i>
                </div>
                <div class="logo-shadow"></div>
            </div>

            <h1 class="hero-title mb-3">{{ $global_system_name }}</h1>

            <p class="hero-desc mb-4 mx-auto" style="max-width: 720px">
                {{ $global_system_desc }}
            </p>

            <!-- BUTTONS -->
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('login') }}" class="btn btn-primary btn-main">
                    Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-main">
                    Đăng ký ngay
                </a>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="pb-5">
        <div class="container">
            <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card feature-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="icon-box mb-3"
                                style="background-color: #ff9fc5; color: #3a1f2b;">
                                <i class="bi bi-folder2-open"></i>
                            </div>
                            <h5 class="fw-bold">Quản lý dự án</h5>
                            <p class="text-muted mb-0">
                                Tổ chức và theo dõi các dự án cá nhân một cách rõ ràng và hiệu quả.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card feature-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="icon-box mb-3"
                                style="background-color: #6aa6ff; color: #142a4d;">
                                <i class="bi bi-check2-square"></i>
                            </div>
                            <h5 class="fw-bold">Quản lý công việc</h5>
                            <p class="text-muted mb-0">
                                Chia nhỏ công việc, đặt ưu tiên và kiểm soát tiến độ trong từng dự án.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card feature-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="icon-box mb-3"
                                style="background-color: #ffd166; color: #3d3314;">

                                <i class="bi bi-lightbulb"></i>
                            </div>
                            <h5 class="fw-bold">Nhật ký ý tưởng</h5>
                            <p class="text-muted mb-0">
                                Ghi lại ý tưởng sáng tạo và dễ dàng chuyển hóa thành hành động cụ thể.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card feature-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="icon-box mb-3"
                                style="background-color: #a997ff; color: #241f3f;">
                                <i class="bi bi-calendar3"></i>
                            </div>
                            <h5 class="fw-bold">To-do & Kế hoạch cá nhân</h5>
                            <p class="text-muted mb-0">
                                Quản lý việc cần làm hằng ngày và sắp xếp lịch trình một cách linh hoạt.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card feature-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="icon-box mb-3"
                                style="background-color: #ff9b7a; color: #3d1f1a;">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h5 class="fw-bold">Thống kê tiến độ</h5>
                            <p class="text-muted mb-0">
                                Đánh giá hiệu suất làm việc thông qua các báo cáo và thống kê trực quan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card feature-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="icon-box mb-3"
                                style="background-color: #8fb2bd; color: #1a2a2f;">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h5 class="fw-bold">Bảo mật cao</h5>
                            <p class="text-muted mb-0">
                                Toàn bộ dữ liệu được mã hóa và bảo vệ cẩn thận.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer>
        © {{ date('Y') }} – {{ $global_system_name }}. Dự án đồ sộ - Quản lý dễ dàng!
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>