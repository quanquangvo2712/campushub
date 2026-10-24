<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'CampusHub – Hệ thống Quản lý CLB & Sự kiện Sinh viên UIT')">
    <title>@yield('title', 'CampusHub') | CampusHub UIT</title>

    {{-- Bootstrap 5.3 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           CampusHub – Design System (Bootstrap overrides & extensions)
           ============================================================ */
        :root {
            --ch-primary:       #1a56db;
            --ch-primary-dark:  #1341a8;
            --ch-accent:        #e74694;
            --ch-bg:            #f0f4ff;
            --ch-sidebar-w:     260px;
            --ch-navbar-h:      62px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--ch-bg);
            min-height: 100vh;
        }

        /* ---- Navbar ---- */
        .navbar-campushub {
            background: linear-gradient(135deg, var(--ch-primary) 0%, #0e3fab 100%);
            height: var(--ch-navbar-h);
            box-shadow: 0 2px 12px rgba(26, 86, 219, .35);
        }

        .navbar-campushub .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: -.3px;
        }

        .navbar-campushub .nav-link {
            color: rgba(255,255,255,.85) !important;
            font-weight: 500;
            transition: color .2s;
        }
        .navbar-campushub .nav-link:hover,
        .navbar-campushub .nav-link.active {
            color: #fff !important;
        }

        /* ---- Breadcrumb ---- */
        .breadcrumb-section {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .6rem 0;
        }

        /* ---- Card CLB ---- */
        .club-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
        }
        .club-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(26, 86, 219, .15);
        }
        .club-card .card-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            border-radius: 50%;
            border: 3px solid #e2e8f0;
            background: #f8faff;
        }
        .club-card .card-logo-placeholder {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--ch-primary), var(--ch-accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.7rem;
            flex-shrink: 0;
        }
        .club-card .badge-category {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .4px;
        }

        /* ---- Chi tiết CLB ---- */
        .club-hero {
            background: linear-gradient(135deg, var(--ch-primary) 0%, #0e3fab 100%);
            color: #fff;
            border-radius: 0 0 24px 24px;
            padding: 2.5rem 0;
        }
        .club-hero .hero-logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border-radius: 50%;
            border: 4px solid rgba(255,255,255,.5);
            background: #fff;
        }
        .club-hero .hero-logo-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            border: 4px solid rgba(255,255,255,.5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        /* ---- Board member card ---- */
        .board-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            transition: transform .2s;
        }
        .board-card:hover { transform: translateY(-3px); }
        .board-card .member-avatar {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e2e8f0;
        }
        .board-card .member-avatar-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.8rem;
        }

        /* ---- Footer ---- */
        footer {
            background: #1e293b;
            color: #94a3b8;
            font-size: .875rem;
        }
        footer a { color: #94a3b8; text-decoration: none; }
        footer a:hover { color: #fff; }

        /* ---- Pagination override ---- */
        .pagination .page-link {
            border-radius: 6px !important;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            color: var(--ch-primary);
        }
        .pagination .page-item.active .page-link {
            background: var(--ch-primary);
            border-color: var(--ch-primary);
        }

        /* ---- Misc ---- */
        .section-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
            border-left: 4px solid var(--ch-primary);
            padding-left: .75rem;
        }
        .empty-state { color: #64748b; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ========== NAVBAR ========== --}}
<nav class="navbar navbar-expand-lg navbar-campushub sticky-top">
    <div class="container">
        <a class="navbar-brand text-white d-flex align-items-center gap-2" href="/">
            <i class="bi bi-mortarboard-fill fs-4"></i>
            CampusHub
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMain"
                aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list text-white fs-3"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link px-3 rounded {{ request()->is('/') ? 'active' : '' }}"
                       href="/">
                        <i class="bi bi-house me-1"></i>Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded {{ request()->is('clubs*') ? 'active' : '' }}"
                       href="{{ route('clubs.index') }}">
                        <i class="bi bi-people me-1"></i>Câu lạc bộ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 rounded" href="#">
                        <i class="bi bi-calendar-event me-1"></i>Sự kiện
                    </a>
                </li>
            </ul>

            {{-- Nút đăng nhập / thông tin tài khoản --}}
            <div class="ms-3">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-1"
                                id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- ========== BREADCRUMB (optional, yield từng trang) ========== --}}
@hasSection('breadcrumb')
<section class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                @yield('breadcrumb')
            </ol>
        </nav>
    </div>
</section>
@endif

{{-- ========== FLASH MESSAGES ========== --}}
@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

{{-- ========== NỘI DUNG CHÍNH ========== --}}
<main class="py-4">
    @yield('content')
</main>

{{-- ========== FOOTER ========== --}}
<footer class="py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1">
            <i class="bi bi-mortarboard-fill me-1 text-primary"></i>
            <strong class="text-white">CampusHub</strong> – Hệ thống Quản lý CLB & Sự kiện Sinh viên
        </p>
        <p class="mb-0 small">
            Môn IS207 – Trường Đại học Công nghệ Thông tin (UIT) &copy; {{ date('Y') }}
        </p>
    </div>
</footer>

{{-- Bootstrap 5.3 JS Bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
