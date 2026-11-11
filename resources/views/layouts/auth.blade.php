<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | UniClub</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/auth.js') }}" defer></script>
</head>
<body class="auth-body">
    <header class="auth-topbar">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M3 9.5 12 4l9 5.5-9 5.5-9-5.5Z"></path><path d="M6.5 12v4.5c3.3 2.7 7.7 2.7 11 0V12M21 10v6"></path></svg>
            </span>
            <span class="brand-copy"><strong>UniClub</strong><small>TỔ CHỨC &amp; QUẢN LÝ SỰ KIỆN CLB</small></span>
        </a>
        <nav aria-label="Điều hướng xác thực">
            <a class="{{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}">Đăng nhập</a>
            <a class="{{ request()->routeIs('register') ? 'is-active' : '' }}" href="{{ route('register') }}">Đăng ký</a>
            <a href="{{ route('home') }}">Trang chủ</a>
        </nav>
    </header>

    <main class="auth-shell">
        <div class="auth-breadcrumb"><span></span> UNICLUB <i>/</i> XÁC THỰC TÀI KHOẢN <i>/</i> @yield('auth-label')</div>
        <section class="auth-card @yield('auth-card-class')">
            <aside class="auth-promo">
                <span class="auth-promo-tag"><i></i> NỀN TẢNG SỐ HÓA HOẠT ĐỘNG CLB</span>
                <h1>Học tập &amp; Hoạt động cùng UniClub, bứt phá chặng đường.</h1>
                <p>Nền tảng vận hành tập trung: quản lý sự kiện khoa học, điểm danh thông minh qua QR, tích lũy và ghi nhận Điểm Rèn Luyện (ĐRL) tự động.</p>
                <div class="auth-feature">
                    <span class="auth-feature-icon" aria-hidden="true">⌗</span>
                    <div><small><i></i> ĐANG MỞ ĐIỂM DANH HÔM NAY</small><strong>Workshop: AI &amp; Khởi nghiệp 2025</strong><span>Hội trường E12, Trường Đại học Công nghệ thông tin</span></div>
                    <b>+5 ĐRL<small>Cộng trực tiếp</small></b>
                </div>
                <div class="auth-stats">
                    <div><strong>12+</strong><span>Sự kiện nhiệm kỳ</span></div>
                    <div><strong>450+</strong><span>Thành viên năng động</span></div>
                    <div><strong>98%</strong><span>QR Check-in chuẩn</span></div>
                </div>
                <div class="auth-trust"><span>♧ Tin cậy bởi 40+ CLB &amp; Liên chi Đoàn</span><span>▣ SSL 256-BIT ENCRYPTION</span></div>
            </aside>
            <section class="auth-form-panel">
                @yield('auth-content')
                <p class="auth-security"><span>▣</span> Hệ thống bảo vệ dữ liệu &amp; xác thực định danh sinh viên</p>
            </section>
        </section>
        <div class="auth-support"><span>Cần hỗ trợ kỹ thuật? <a href="mailto:support@uniclub.edu.vn">Hotline hỗ trợ sinh viên</a></span><span>Phiên bản v2.4.2-stable <i>•</i> Server: VNU Data Center HCM</span></div>
    </main>

    <footer class="auth-footer">
        <div><strong>♧ UniClub Platform</strong><span>© 2025 UniClub. Cộng đồng và đăng ký sự kiện phong trào Sinh viên </span></div>
        <nav><a href="{{ route('home') }}">Trung tâm trợ giúp</a><a href="{{ route('home') }}">Quy chế sinh viên</a><a href="{{ route('home') }}">Chính sách bảo mật</a><a href="mailto:support@uniclub.edu.vn">Liên hệ Ban Quản lý</a></nav>
    </footer>
</body>
</html>
