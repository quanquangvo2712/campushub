<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub - Hệ Thống Quản Lý Câu Lạc Bộ Sinh Viên</title>

    <!-- Nạp Bootstrap CSS & JS thông qua Vite -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <!-- Thanh điều hướng (Navbar) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🎓 CampusHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Sự kiện</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('clubs.index') }}">Câu lạc bộ</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Khung nội dung chính (Hero Section) -->
    <div class="container my-5">
        <div class="p-5 text-center bg-white rounded-3 shadow-sm border">
            <h1 class="text-body-emphasis fw-bold mb-3">Chào mừng đến với CampusHub!</h1>
            <p class="col-lg-8 mx-auto fs-5 text-muted">
                Hệ thống Quản lý Hoạt động & Điểm danh Sự kiện Câu lạc bộ Sinh viên.
            </p>
            <div class="d-inline-flex gap-2 mb-4">
                <button class="btn btn-primary btn-lg px-4 rounded-pill" type="button">
                    Khám phá sự kiện
                </button>
                <button class="btn btn-outline-secondary btn-lg px-4 rounded-pill" type="button">
                    Đăng nhập Manager
                </button>
            </div>
        </div>

        <!-- Khối kiểm tra các component của Bootstrap -->
        <div class="row mt-4 g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-primary fw-bold">🎯 Môi trường chuẩn</h5>
                        <p class="card-text text-secondary">Laravel + Bootstrap 5 + MariaDB đã tích hợp và biên dịch thành công qua Vite.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-success fw-bold">📱 Sẵn sàng Self-Checkin</h5>
                        <p class="card-text text-secondary">Hỗ trợ luồng quét mã QR sự kiện và danh sách điểm danh tay dự phòng.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-info fw-bold">👥 Phối hợp nhóm</h5>
                        <p class="card-text text-secondary">Cấu trúc bộ khung đồng bộ cho cả 8 thành viên trên Windows và Linux.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chân trang (Footer) -->
    <footer class="text-center text-muted py-4 mt-auto border-top bg-white">
        <small>© 2026 CampusHub - IS207.R11 UIT. All rights reserved.</small>
    </footer>

</body>
</html>