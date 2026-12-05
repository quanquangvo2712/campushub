@extends('layouts.main')

@section('title', 'Cổng Đăng ký Hoạt động & Sự kiện | UniClub')

@push('styles')
    <link href="{{ asset('css/portal.css') }}?v={{ filemtime(public_path('css/portal.css')) }}" rel="stylesheet">
@endpush

@section('content')
    <div class="bg-light portal-page">
        <div class="portal-wrapper">
            {{-- Breadcrumb & Tiêu đề trang --}}
            <div class="mb-4">
                <div class="portal-breadcrumb mb-1">
                    UNICLUB <i class="bi bi-chevron-right mx-1"></i> CỔNG ĐĂNG KÝ SỰ KIỆN &amp; CLB
                </div>
                <h1 class="h2 fw-bold mb-2">Cổng Đăng ký Hoạt động &amp; Sự kiện</h1>
                <p class="text-secondary mb-0">
                    Khám phá các sự kiện, hội thảo chuyên môn và đợt tuyển thành viên CLB đang mở đơn. Đăng ký tham gia nhanh chóng và đồng bộ điểm danh QR.
                </p>
            </div>

            {{-- Thông báo thành công / lỗi nghiệp vụ --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                </div>
            @endif

            @if ($errors->has('portal_error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ $errors->first('portal_error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                </div>
            @endif

            {{-- Banner thống kê nền tối theo thiết kế Figma --}}
            <section class="portal-hero-banner shadow-sm mb-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <div class="d-flex flex-wrap align-items-baseline gap-2 mb-2">
                            <span class="portal-hero-metric">{{ $stats['open_events'] }}</span>
                            <span class="fs-5 fw-semibold me-2">sự kiện mở đăng ký</span>
                            <span class="text-secondary d-none d-sm-inline">&bull;</span>
                            <span class="portal-hero-metric portal-hero-metric-accent ms-sm-2">{{ $stats['open_recruitments'] }}</span>
                            <span class="fs-5 fw-semibold">CLB tuyển quân</span>
                        </div>
                        <div class="portal-hero-sub">
                            CÔNG KHAI: {{ $stats['public_events'] }}
                            <span class="mx-2">&bull;</span>
                            NỘI BỘ CLB: {{ $stats['internal_events'] }}
                            <span class="mx-2">&bull;</span>
                            ĐỢT TUYỂN ĐANG MỞ: <span class="text-info">{{ $stats['open_recruitments'] }} CLB</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <span class="portal-status-pill d-inline-flex align-items-center gap-2">
                            <i class="bi bi-circle-fill text-success" style="font-size: 0.55rem;"></i>
                            Đang mở nhận đơn: <strong>{{ $stats['total_open'] }}</strong>
                        </span>
                        <span class="portal-status-pill d-inline-flex align-items-center gap-2">
                            <i class="bi bi-circle-fill text-warning" style="font-size: 0.55rem;"></i>
                            Sắp đóng đơn: <strong>{{ $stats['closing_soon'] }}</strong>
                        </span>
                    </div>
                </div>
            </section>

            {{-- PHẦN 1: DANH SÁCH SỰ KIỆN MỞ ĐĂNG KÝ --}}
            <section class="portal-section-card shadow-sm p-3 p-md-4 mb-5" id="su-kien-mo-dang-ky">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <h2 class="h5 fw-bold mb-0">
                            <i class="bi bi-calendar2-check text-primary me-1"></i>
                            Danh sách sự kiện mở đăng ký
                        </h2>
                        <span class="badge rounded-pill text-bg-light border text-secondary">{{ $eventCounts['all'] }}</span>
                    </div>

                    <form method="GET" action="{{ route('portal.index') }}" class="d-flex gap-2 w-100 w-md-auto" style="max-width: 380px;">
                        <input type="hidden" name="event_filter" value="{{ $filters['event_filter'] }}">
                        <input type="hidden" name="club_filter" value="{{ $filters['club_filter'] }}">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-secondary">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="search"
                                name="q"
                                class="form-control border-start-0"
                                placeholder="Tìm tên sự kiện, câu lạc bộ, địa điểm..."
                                value="{{ $filters['search'] }}"
                                aria-label="Tìm kiếm sự kiện"
                            >
                            @if ($filters['search'] !== '')
                                <a href="{{ route('portal.index', ['event_filter' => $filters['event_filter'], 'club_filter' => $filters['club_filter']]) }}"
                                   class="btn btn-outline-secondary"
                                   title="Xóa từ khóa">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif
                            <button type="submit" class="btn btn-primary">Tìm</button>
                        </div>
                    </form>
                </div>

                {{-- Thanh lọc sự kiện dạng pill --}}
                @php
                    $eventFilterTabs = [
                        'all' => ['label' => 'Tất cả', 'count' => $eventCounts['all']],
                        'public' => ['label' => 'Công khai', 'count' => $eventCounts['public']],
                        'internal' => ['label' => 'Nội bộ CLB', 'count' => $eventCounts['internal']],
                        'almost_full' => ['label' => 'Sắp hết chỗ', 'count' => $eventCounts['almost_full']],
                    ];
                    if (auth()->check()) {
                        $eventFilterTabs['registered'] = ['label' => 'Đã đăng ký', 'count' => $eventCounts['registered']];
                    }
                @endphp
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($eventFilterTabs as $key => $tab)
                        <a
                            href="{{ route('portal.index', array_filter([
                                'q' => $filters['search'] ?: null,
                                'event_filter' => $key === 'all' ? null : $key,
                                'club_filter' => $filters['club_filter'] === 'all' ? null : $filters['club_filter'],
                            ])) }}"
                            class="portal-filter-btn {{ $filters['event_filter'] === $key ? 'is-active' : '' }}"
                        >
                            {{ $tab['label'] }} ({{ $tab['count'] }})
                        </a>
                    @endforeach
                </div>

                {{-- Bảng sự kiện chuẩn Bootstrap 5.3 --}}
                @if ($events->isEmpty())
                    <div class="text-center py-5 border rounded-3 bg-light">
                        <i class="bi bi-calendar-x display-6 text-secondary d-block mb-2"></i>
                        <p class="fw-semibold mb-1">Hiện chưa có sự kiện nào phù hợp với bộ lọc.</p>
                        <p class="text-secondary small mb-0">Thử xóa từ khóa tìm kiếm hoặc quay lại sau khi CLB mở sự kiện mới.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-bordered bg-white shadow-sm portal-table mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Sự kiện &middot; Đơn vị tổ chức</th>
                                    <th scope="col">Thời gian &amp; Địa điểm</th>
                                    <th scope="col" style="min-width: 170px;">Quy mô &amp; Chỗ trống</th>
                                    <th scope="col">Phân loại &amp; Hạn ĐK</th>
                                    <th scope="col" class="text-center">Trạng thái</th>
                                    <th scope="col" class="text-center" style="min-width: 180px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($events as $event)
                                    @php
                                        $eventCode = 'SK-' . str_pad((string) $event->MaSuKien, 4, '0', STR_PAD_LEFT);
                                        $clubCode = $event->MaCLB ? 'CLB-' . str_pad((string) $event->MaCLB, 4, '0', STR_PAD_LEFT) : null;
                                        $clubName = $event->cauLacBo?->TenCLB ?? 'UniClub';
                                        $timeDisplay = ($event->ThoiGianBatDau?->format('H:i') ?? '--:--')
                                            . ' - '
                                            . ($event->ThoiGianKetThuc?->format('H:i') ?? '--:--')
                                            . ' · '
                                            . ($event->ThoiGianBatDau?->format('d/m/Y') ?? 'Chưa cập nhật');
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-start gap-3">
                                                @if ($event->URLAnhNen)
                                                    <img
                                                        src="{{ $event->URLAnhNen }}"
                                                        alt="Ảnh sự kiện {{ $event->TenSuKien }}"
                                                        class="portal-event-thumb"
                                                        onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('d-none');"
                                                    >
                                                    <span class="portal-event-icon d-none" aria-hidden="true">
                                                        <i class="bi bi-calendar-event"></i>
                                                    </span>
                                                @else
                                                    <span class="portal-event-icon" aria-hidden="true">
                                                        <i class="bi bi-calendar-event"></i>
                                                    </span>
                                                @endif
                                                <div>
                                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                        <span class="fw-bold">{{ $event->TenSuKien }}</span>
                                                        <span class="badge text-bg-primary bg-opacity-10 text-primary border border-primary-subtle">
                                                            {{ $eventCode }}
                                                        </span>
                                                    </div>
                                                    <div class="small text-secondary d-flex flex-wrap align-items-center gap-1">
                                                        <span>{{ $clubName }}</span>
                                                        @if ($clubCode)
                                                            <span class="badge text-bg-light border text-secondary">{{ $clubCode }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="fw-semibold small mb-1">
                                                <i class="bi bi-clock text-primary me-1"></i>
                                                {{ $event->ThoiGianBatDau?->format('H:i') }} – {{ $event->ThoiGianKetThuc?->format('H:i · d/m/Y') }}
                                            </div>
                                            <div class="small text-secondary">
                                                <i class="bi bi-geo-alt me-1"></i>
                                                {{ $event->DiaDiem ?: 'Chưa cập nhật địa điểm' }}
                                            </div>
                                        </td>

                                        <td>
                                            @if ($event->SoLuongToiDa > 0)
                                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                                    <span>Đã đăng ký <strong>{{ $event->registered_count }}/{{ $event->SoLuongToiDa }}</strong></span>
                                                    @if ($event->is_full)
                                                        <span class="text-danger fw-semibold">Hết chỗ</span>
                                                    @elseif ($event->is_almost_full)
                                                        <span class="text-warning fw-semibold">Còn {{ $event->remaining_slots }} chỗ</span>
                                                    @else
                                                        <span class="text-success fw-semibold">Còn {{ $event->remaining_slots }}</span>
                                                    @endif
                                                </div>
                                                <div class="progress portal-progress" role="progressbar" aria-valuenow="{{ $event->fill_percent }}" aria-valuemin="0" aria-valuemax="100">
                                                    <div
                                                        class="progress-bar {{ $event->is_full ? 'bg-danger' : ($event->is_almost_full ? 'bg-warning' : 'bg-success') }}"
                                                        style="width: {{ $event->fill_percent }}%;"
                                                    ></div>
                                                </div>
                                            @else
                                                <div class="small fw-semibold text-success">
                                                    <i class="bi bi-people me-1"></i>
                                                    Đã đăng ký: {{ $event->registered_count }} (Không giới hạn)
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="mb-1">
                                                @if ($event->LoaiSuKien?->value === 'NOI_BO')
                                                    <span class="badge text-bg-warning bg-opacity-25 text-dark border border-warning-subtle">
                                                        <i class="bi bi-shield-lock me-1"></i>{{ $event->PhanLoaiNoiBo?->label() ?? 'Nội bộ CLB' }}
                                                    </span>
                                                @else
                                                    <span class="badge text-bg-success bg-opacity-10 text-success border border-success-subtle">
                                                        <i class="bi bi-globe2 me-1"></i>Công khai
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="small text-secondary">
                                                Hạn ĐK: {{ $event->ThoiGianDongDangKy?->format('d/m/Y H:i') }}
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            @if ($event->is_registered)
                                                <span class="badge rounded-pill text-bg-primary px-3 py-2">
                                                    <i class="bi bi-check2-circle me-1"></i>ĐÃ ĐĂNG KÝ
                                                </span>
                                            @elseif ($event->is_full)
                                                <span class="badge rounded-pill text-bg-danger px-3 py-2">
                                                    <i class="bi bi-x-circle me-1"></i>HẾT CHỖ
                                                </span>
                                            @elseif ($event->is_almost_full)
                                                <span class="badge rounded-pill text-bg-warning text-dark px-3 py-2">
                                                    <i class="bi bi-exclamation-circle me-1"></i>SẮP HẾT CHỖ
                                                </span>
                                            @else
                                                <span class="badge rounded-pill text-bg-success px-3 py-2">
                                                    <i class="bi bi-door-open me-1"></i>ĐANG MỞ ĐƠN
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="d-inline-flex flex-wrap justify-content-center align-items-center gap-2">
                                                @auth
                                                    <a href="{{ route('sukien.show', $event->MaSuKien) }}" class="btn btn-sm btn-outline-secondary">
                                                        Chi tiết
                                                    </a>
                                                @endauth

                                                @if ($event->is_registered)
                                                    @if ($event->user_registration?->TrangThai?->value !== 'DA_CHECK_IN')
                                                        <form method="POST" action="{{ route('portal.events.cancel', $event->MaSuKien) }}" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn hủy đăng ký sự kiện này?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                <i class="bi bi-x-circle me-1"></i>Hủy ĐK
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="small text-success fw-semibold">
                                                            <i class="bi bi-qr-code-scan me-1"></i>Đã check-in
                                                        </span>
                                                    @endif
                                                @elseif ($event->is_full)
                                                    <button type="button" class="btn btn-sm btn-secondary" disabled>
                                                        Đã đủ chỗ
                                                    </button>
                                                @elseif (auth()->check())
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-primary fw-semibold js-open-event-register"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#eventRegisterModal"
                                                        data-event-id="{{ $event->MaSuKien }}"
                                                        data-event-name="{{ $event->TenSuKien }}"
                                                        data-event-club="{{ $clubName }}"
                                                        data-event-time="{{ $timeDisplay }}"
                                                        data-event-location="{{ $event->DiaDiem ?: 'Chưa cập nhật địa điểm' }}"
                                                        data-event-slots="{{ $event->SoLuongToiDa > 0 ? 'Còn ' . $event->remaining_slots . '/' . $event->SoLuongToiDa . ' chỗ' : 'Không giới hạn số lượng' }}"
                                                        data-action-url="{{ route('portal.events.register', $event->MaSuKien) }}"
                                                    >
                                                        Đăng ký ngay
                                                    </button>
                                                @else
                                                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary fw-semibold">
                                                        Đăng ký ngay
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Chân bảng & Phân trang --}}
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3">
                        <div class="small text-secondary">
                            Hiển thị {{ $events->firstItem() }}–{{ $events->lastItem() }} trong {{ $events->total() }} sự kiện
                        </div>
                        <div>
                            {{ $events->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </section>

            {{-- PHẦN 2: CLB ĐANG MỞ ĐƠN ĐĂNG KÝ (GIỐNG TRANG HOME + KHỚP FIGMA) --}}
            <section class="mb-5" id="clb-dang-mo-don">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end gap-2 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1">
                            <i class="bi bi-people-fill text-primary me-1"></i>
                            CLB đang mở đơn đăng ký
                        </h2>
                        <p class="text-secondary mb-0">
                            Các câu lạc bộ, đội nhóm đang tuyển thành viên &amp; cộng tác viên cho nhiệm kỳ mới.
                        </p>
                    </div>
                    <a href="{{ route('caulacbo.index') }}" class="text-primary fw-semibold text-decoration-none">
                        Xem tất cả CLB <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                {{-- Thanh lọc đợt tuyển CLB --}}
                @php
                    $clubFilterTabs = [
                        'all' => ['label' => 'Tất cả', 'count' => $clubCounts['all'], 'icon' => 'bi-grid'],
                        'closing_soon' => ['label' => 'Sắp đóng đơn (≤ 3 ngày)', 'count' => $clubCounts['closing_soon'], 'icon' => 'bi-hourglass-split'],
                    ];
                    if (auth()->check()) {
                        $clubFilterTabs['applied'] = ['label' => 'Đã nộp đơn', 'count' => $clubCounts['applied'], 'icon' => 'bi-check2-square'];
                    }
                @endphp
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach ($clubFilterTabs as $key => $tab)
                        <a
                            href="{{ route('portal.index', array_filter([
                                'q' => $filters['search'] ?: null,
                                'event_filter' => $filters['event_filter'] === 'all' ? null : $filters['event_filter'],
                                'club_filter' => $key === 'all' ? null : $key,
                            ])) }}#clb-dang-mo-don"
                            class="portal-filter-btn {{ $filters['club_filter'] === $key ? 'is-active' : '' }}"
                        >
                            <i class="bi {{ $tab['icon'] }} me-1"></i>{{ $tab['label'] }} ({{ $tab['count'] }})
                        </a>
                    @endforeach
                </div>

                @if ($recruitments->isEmpty())
                    <div class="portal-section-card p-5 text-center shadow-sm">
                        <i class="bi bi-person-plus display-6 text-secondary d-block mb-2"></i>
                        <p class="fw-semibold mb-1">Hiện chưa có câu lạc bộ nào mở đợt tuyển phù hợp.</p>
                        <p class="text-secondary small mb-0">Các đợt tuyển thành viên mới sẽ tự động hiển thị tại đây khi mở đơn.</p>
                    </div>
                @else
                    <div class="row g-4">
                        @foreach ($recruitments as $recruitment)
                            @php
                                $positionsPayload = $recruitment->viTriTuyens->map(function ($position) use ($recruitment): array {
                                    return [
                                        'id' => $position->MaViTri,
                                        'name' => $position->TenViTri,
                                        'department' => $position->ban?->TenBan ?: $recruitment->cauLacBo->TenCLB,
                                        'quota' => (int) $position->SoLuong,
                                        'applied' => in_array($position->MaViTri, $recruitment->applied_position_ids, true),
                                    ];
                                })->values();
                                $allApplied = $recruitment->viTriTuyens->isNotEmpty()
                                    && count($recruitment->applied_position_ids) >= $recruitment->viTriTuyens->count();
                            @endphp
                            <div class="col-12 col-md-6 col-lg-4">
                                <article class="card h-100 portal-club-card shadow-sm">
                                    <div class="portal-club-cover">
                                        @if ($recruitment->URLPoster)
                                            <img
                                                src="{{ asset($recruitment->URLPoster) }}"
                                                alt="Poster {{ $recruitment->TenDotTuyen }}"
                                                class="portal-club-poster"
                                                onerror="this.onerror=null;this.src='{{ asset('image/img.png') }}';"
                                            >
                                        @elseif ($recruitment->cauLacBo->URLAnhNen)
                                            <img
                                                src="{{ $recruitment->cauLacBo->URLAnhNen }}"
                                                alt="Ảnh bìa {{ $recruitment->cauLacBo->TenCLB }}"
                                                class="portal-club-poster"
                                                onerror="this.onerror=null;this.src='{{ asset('image/img.png') }}';"
                                            >
                                        @elseif ($recruitment->cauLacBo->URLLogo)
                                            <img
                                                src="{{ $recruitment->cauLacBo->URLLogo }}"
                                                alt="Logo {{ $recruitment->cauLacBo->TenCLB }}"
                                                class="rounded-4 shadow-sm"
                                                style="width: 76px; height: 76px; object-fit: cover;"
                                                onerror="this.style.display='none';"
                                            >
                                        @else
                                            <span class="portal-club-logo-box" aria-hidden="true">
                                                <i class="bi bi-people-fill"></i>
                                            </span>
                                        @endif

                                        <span class="badge rounded-pill text-bg-light text-success shadow-sm position-absolute top-0 start-0 m-3 px-3 py-2">
                                            <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i>Đang mở đơn
                                        </span>
                                        <span class="badge rounded-pill text-bg-warning text-dark shadow-sm position-absolute top-0 end-0 m-3 px-3 py-2">
                                            <i class="bi bi-clock me-1"></i>Còn {{ $recruitment->days_remaining }} ngày
                                        </span>
                                    </div>

                                    <div class="card-body d-flex flex-column p-4">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <span class="badge text-bg-primary bg-opacity-10 text-primary">ĐỢT TUYỂN</span>
                                            <small class="text-secondary">Hạn chót: {{ $recruitment->NgayKetThuc->format('d/m/Y') }}</small>
                                        </div>

                                        <h3 class="h5 fw-bold mb-2">{{ $recruitment->cauLacBo->TenCLB }}</h3>
                                        <p class="small text-secondary mb-3 flex-grow-1">
                                            {{ \Illuminate\Support\Str::limit($recruitment->MoTa ?: ($recruitment->cauLacBo->MoTa ?: $recruitment->TenDotTuyen), 120) }}
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center border-top border-bottom py-2 mb-3 small">
                                            <div>
                                                <div class="text-uppercase text-secondary" style="font-size: 0.7rem; font-weight: 700;">Đã nộp &middot; Chỉ tiêu</div>
                                                <div class="fw-bold">{{ $recruitment->application_count }} / {{ $recruitment->target_count }} hồ sơ</div>
                                            </div>
                                            <div class="text-end">
                                                <div class="text-uppercase text-secondary" style="font-size: 0.7rem; font-weight: 700;">Vị trí tuyển</div>
                                                <div class="fw-bold text-success">{{ $recruitment->viTriTuyens->count() }} vị trí</div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <a href="{{ route('dot-tuyen.show', $recruitment->MaDotTuyen) }}" class="small text-secondary text-decoration-none fw-semibold">
                                                <i class="bi bi-info-circle me-1"></i>Chi tiết đợt tuyển
                                            </a>

                                            @if ($allApplied)
                                                <span class="badge rounded-pill text-bg-primary px-3 py-2">
                                                    <i class="bi bi-check-lg me-1"></i>Đã ứng tuyển
                                                </span>
                                            @elseif ($recruitment->viTriTuyens->isEmpty())
                                                <a href="{{ route('dot-tuyen.show', $recruitment->MaDotTuyen) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    Xem thông tin
                                                </a>
                                            @elseif (auth()->check())
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-success rounded-pill px-3 fw-semibold js-open-club-apply"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#clubApplyModal"
                                                    data-campaign-id="{{ $recruitment->MaDotTuyen }}"
                                                    data-campaign-name="{{ $recruitment->TenDotTuyen }}"
                                                    data-club-name="{{ $recruitment->cauLacBo->TenCLB }}"
                                                    data-deadline="{{ $recruitment->NgayKetThuc->format('d/m/Y H:i') }}"
                                                    data-action-url="{{ route('dot-tuyen.apply', $recruitment->MaDotTuyen) }}"
                                                    data-positions='@json($positionsPayload)'
                                                >
                                                    Đăng ký tham gia <i class="bi bi-arrow-right ms-1"></i>
                                                </button>
                                            @else
                                                <a href="{{ route('login') }}" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
                                                    Đăng ký tham gia <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Banner CTA cuối trang theo thiết kế Figma --}}
            <section class="portal-cta-banner shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <div class="small fw-semibold text-info mb-1">
                        <i class="bi bi-stars me-1"></i>NỀN TẢNG SỐ HÓA HOẠT ĐỘNG CLB
                    </div>
                    <h2 class="h4 fw-bold mb-1">Cùng UniClub tạo nên những sự kiện đáng nhớ</h2>
                    <p class="small text-secondary mb-0">Quản lý câu lạc bộ, tổ chức hoạt động và kết nối thành viên dễ dàng hơn.</p>
                </div>
                <a href="{{ route('caulacbo.index') }}" class="btn btn-primary fw-semibold px-4 py-2">
                    <i class="bi bi-building-gear me-1"></i>Quản lý câu lạc bộ
                </a>
            </section>
        </div>
    </div>

    {{-- Modal form đăng ký sự kiện & ứng tuyển CLB (chỉ render khi đã đăng nhập) --}}
    @auth
        @include('portal._event_register_modal')
        @include('portal._club_apply_modal')
    @endauth
@endsection

@push('scripts')
    <script>
        (function () {
            // 1. Nạp dữ liệu sự kiện vào Modal Đăng ký sự kiện khi bấm "Đăng ký ngay"
            var eventModalEl = document.getElementById('eventRegisterModal');
            var eventForm = document.getElementById('eventRegisterForm');
            if (eventModalEl && eventForm) {
                document.querySelectorAll('.js-open-event-register').forEach(function (button) {
                    button.addEventListener('click', function () {
                        eventForm.action = button.dataset.actionUrl || '';
                        document.getElementById('modalEventId').value = button.dataset.eventId || '';
                        document.getElementById('modalEventName').textContent = button.dataset.eventName || '';
                        document.getElementById('modalEventClub').textContent = button.dataset.eventClub || '';
                        document.getElementById('modalEventTime').textContent = button.dataset.eventTime || '';
                        document.getElementById('modalEventLocation').textContent = button.dataset.eventLocation || '';
                        document.getElementById('modalEventSlots').textContent = button.dataset.eventSlots || '';
                    });
                });

                // Tự động mở lại Modal nếu submit form đăng ký sự kiện gặp lỗi validation
                if (eventModalEl.dataset.reopen === 'true' && typeof bootstrap !== 'undefined') {
                    var previousEventId = eventModalEl.dataset.oldEventId;
                    if (previousEventId) {
                        var triggerBtn = document.querySelector('.js-open-event-register[data-event-id="' + previousEventId + '"]');
                        if (triggerBtn) {
                            triggerBtn.click();
                        } else {
                            new bootstrap.Modal(eventModalEl).show();
                        }
                    } else {
                        new bootstrap.Modal(eventModalEl).show();
                    }
                }
            }

            // 2. Nạp danh sách vị trí tuyển vào Modal Ứng tuyển CLB khi bấm "Đăng ký tham gia"
            var clubModalEl = document.getElementById('clubApplyModal');
            var clubForm = document.getElementById('clubApplyForm');
            var positionSelect = document.getElementById('clubApplyPosition');
            if (clubModalEl && clubForm && positionSelect) {
                var populateClubModal = function (button) {
                    clubForm.action = button.dataset.actionUrl || '';
                    document.getElementById('modalCampaignId').value = button.dataset.campaignId || '';
                    document.getElementById('modalClubName').textContent = button.dataset.clubName || '';
                    document.getElementById('modalCampaignName').textContent = button.dataset.campaignName || '';
                    document.getElementById('modalCampaignDeadline').textContent = button.dataset.deadline || '';

                    positionSelect.innerHTML = '<option value="">-- Chọn vị trí muốn ứng tuyển --</option>';
                    var oldPositionId = clubModalEl.dataset.oldPositionId || '';
                    try {
                        var positions = JSON.parse(button.dataset.positions || '[]');
                        positions.forEach(function (pos) {
                            var opt = document.createElement('option');
                            opt.value = String(pos.id);
                            opt.textContent = pos.name + ' (' + pos.department + ' · ' + pos.quota + ' chỉ tiêu)' + (pos.applied ? ' — Đã nộp' : '');
                            if (pos.applied) {
                                opt.disabled = true;
                            }
                            if (oldPositionId && String(pos.id) === oldPositionId) {
                                opt.selected = true;
                            }
                            positionSelect.appendChild(opt);
                        });
                    } catch (e) {
                        // Giữ option mặc định nếu dữ liệu JSON không hợp lệ
                    }
                };

                document.querySelectorAll('.js-open-club-apply').forEach(function (button) {
                    button.addEventListener('click', function () {
                        populateClubModal(button);
                    });
                });

                // Tự động mở lại Modal nếu submit form ứng tuyển CLB gặp lỗi validation
                if (clubModalEl.dataset.reopen === 'true' && typeof bootstrap !== 'undefined') {
                    var previousCampaignId = clubModalEl.dataset.oldCampaignId;
                    if (previousCampaignId) {
                        var clubBtn = document.querySelector('.js-open-club-apply[data-campaign-id="' + previousCampaignId + '"]');
                        if (clubBtn) {
                            populateClubModal(clubBtn);
                        }
                    }
                    new bootstrap.Modal(clubModalEl).show();
                }
            }
        })();
    </script>
@endpush
