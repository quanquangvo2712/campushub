@extends('layouts.main')

@section('title', 'Thành viên CLB | UniClub')

@section('content')
    <div class="sync-status"><span></span> HỆ THỐNG VẬN HÀNH CLB SINH VIÊN</div>

    @php
        $activeManagementTab = 'members';
    @endphp
    @include('caulacbo.management-tabs')

    <div class="club-members-breadcrumb">
        <a href="{{ route('caulacbo.index') }}">UNICLUB</a>
        <span>/</span>
        <a href="{{ route('caulacbo.index') }}">QUẢN LÝ CÂU LẠC BỘ</a>
        <span>/</span>
        <strong>THÀNH VIÊN CLB</strong>
    </div>

    <section class="page-intro club-members-intro">
        <div>
            <h1>Thành viên &amp; Điểm danh CLB</h1>
            <p>Danh sách thành viên thuộc {{ $club->TenCLB }}. Quản lý danh sách và theo dõi trạng thái thành viên.</p>
        </div>
    </section>

    <section class="management-layout club-members-layout">
        <aside class="event-overview">
            <div class="overview-heading">
                <h2>Ban chuyên môn</h2>
                <span>{{ $totalMembers }}</span>
            </div>
            <nav class="overview-nav" aria-label="Lọc thành viên theo chức vụ">
                <a class="overview-link {{ $roleFilter === '' && $statusFilter === '' ? 'is-active' : '' }}"
                   href="{{ route('caulacbo.members', $club->MaCLB) }}">
                    <span>▤</span><strong>Tất cả</strong><b>{{ $totalMembers }}</b>
                </a>
                @foreach ($roles as $role => $count)
                    <a class="overview-link {{ $roleFilter === $role ? 'is-active' : '' }}"
                       href="{{ route('caulacbo.members', ['caulacbo' => $club->MaCLB, 'role' => $role]) }}">
                        <span>♣</span><strong>{{ $role }}</strong><b>{{ $count }}</b>
                    </a>
                @endforeach
                <a class="overview-link {{ $statusFilter === \App\Enums\ThanhVienTrangThai::CHO_PHE_DUYET->value ? 'is-active' : '' }}"
                   href="{{ route('caulacbo.members', ['caulacbo' => $club->MaCLB, 'status' => \App\Enums\ThanhVienTrangThai::CHO_PHE_DUYET->value]) }}">
                    <span>◷</span><strong>Chờ phê duyệt</strong><b>{{ $pendingMembers }}</b>
                </a>
            </nav>
        </aside>

        <section class="events-panel club-members-panel">
            <div class="overview-banner">
                <div class="overview-banner-top">
                    <div>
                        <strong>{{ $totalMembers }} <span>thành viên đang quản lý</span></strong>
                        <small>{{ $club->TenCLB }} · {{ $pendingMembers }} thành viên chờ phê duyệt</small>
                    </div>
                    <div class="overview-legend">
                        <span><i class="legend-internal"></i> Đang hoạt động: {{ $activeMembers }}</span>
                        <span><i class="legend-public"></i> Tạm nghỉ: {{ $pausedMembers }}</span>
                    </div>
                </div>
                <div class="overview-progress"><span style="width: {{ $totalMembers > 0 ? round($activeMembers / $totalMembers * 100) : 0 }}%"></span></div>
            </div>

            <div class="list-panel-header">
                <div class="list-title">
                    <h2>Danh sách thành viên</h2>
                    <span>{{ $members->total() }}</span>
                </div>
                <form class="search-form" method="GET" action="{{ route('caulacbo.members', $club->MaCLB) }}">
                    @if ($roleFilter !== '')
                        <input type="hidden" name="role" value="{{ $roleFilter }}">
                    @endif
                    @if ($statusFilter !== '')
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                    @endif
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 4 4"></path></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Tìm tên thành viên, MSSV, email...">
                    <button type="submit" aria-label="Tìm kiếm">⌕</button>
                </form>
            </div>

            <div class="club-member-table">
                <div class="club-member-heading">
                    <span>Thành viên / MSSV</span>
                    <span>Ban chuyên môn / Vai trò</span>
                    <span>Điểm rèn luyện</span>
                    <span>Trạng thái</span>
                </div>
                @forelse ($members as $membership)
                    @php
                        $member = $membership->nguoiDung;
                        $memberStatus = $membership->TrangThai?->value ?? 'CHUA_CAP_NHAT';
                    @endphp
                    <article class="club-member-row">
                        <div class="club-member-identity">
                            @if ($member->URLAnhDaiDien)
                                <img src="{{ $member->URLAnhDaiDien }}" alt="" loading="lazy">
                            @else
                                <span>{{ mb_strtoupper(mb_substr($member->HoTen, 0, 1)) }}</span>
                            @endif
                            <div>
                                <strong>{{ $member->HoTen }}</strong>
                                <small>{{ $member->Email }} · {{ $member->MSSV }}</small>
                            </div>
                        </div>
                        <div class="club-member-role">
                            <span class="meta-badge">CLB #{{ $club->MaCLB }}</span>
                            <strong>{{ $membership->ChucVu }}</strong>
                            <small>{{ $membership->NgayThamGia?->format('d/m/Y') ?? 'Chưa cập nhật ngày tham gia' }}</small>
                        </div>
                        <div class="club-member-points">
                            <strong>—</strong>
                            <small>Chưa có dữ liệu</small>
                        </div>
                        <span class="checkin-badge {{ $memberStatus === \App\Enums\ThanhVienTrangThai::DANG_HOAT_DONG->value ? 'checkin-open' : '' }}">
                            <i></i>{{ str_replace('_', ' ', $memberStatus) }}
                        </span>
                    </article>
                @empty
                    <div class="empty-state">
                        <strong>{{ $search || $roleFilter || $statusFilter ? 'Không tìm thấy thành viên phù hợp' : 'Chưa có thành viên nào' }}</strong>
                        <span>{{ $search || $roleFilter || $statusFilter ? 'Hãy thử thay đổi nội dung tìm kiếm hoặc bộ lọc.' : 'Thành viên của câu lạc bộ sẽ hiển thị tại đây.' }}</span>
                    </div>
                @endforelse
            </div>
            <div class="panel-bottom club-members-pagination">
                <span>Hiển thị {{ $members->firstItem() ?? 0 }}–{{ $members->lastItem() ?? 0 }} trong {{ $totalMembers }} thành viên</span>
                {{ $members->links() }}
            </div>
        </section>
    </section>
@endsection
