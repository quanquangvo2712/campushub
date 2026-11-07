@extends('layouts.app')

@section('title', 'Quản trị Câu lạc bộ')
@section('meta_description', 'Trang Admin quản trị danh sách câu lạc bộ – duyệt, khoá, mở khoá CLB.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
    <li class="breadcrumb-item active" aria-current="page">Quản trị CLB</li>
@endsection

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="section-title mb-0">
                <i class="bi bi-shield-check text-primary me-1"></i>Quản trị Câu lạc bộ
            </h1>
            <p class="text-muted small mt-1 mb-0">Duyệt, kích hoạt và khoá câu lạc bộ trong hệ thống</p>
        </div>
    </div>

    {{-- Bộ lọc theo trạng thái + tìm kiếm tên --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.clubs.index') }}" id="form-admin-filter">
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label for="input-admin-search" class="form-label small fw-semibold mb-1">
                            <i class="bi bi-search me-1"></i>Tìm theo tên CLB
                        </label>
                        <input type="text"
                               class="form-control"
                               id="input-admin-search"
                               name="search"
                               value="{{ $currentSearch }}"
                               placeholder="Nhập tên câu lạc bộ...">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold mb-1">
                            <i class="bi bi-funnel me-1"></i>Lọc nhanh theo trạng thái
                        </label>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach([
                                'all'      => ['label' => 'Tất cả',    'class' => 'btn-secondary'],
                                'pending'  => ['label' => 'Chờ duyệt', 'class' => 'btn-warning'],
                                'active'   => ['label' => 'Hoạt động', 'class' => 'btn-success'],
                                'inactive' => ['label' => 'Đã khoá',   'class' => 'btn-danger'],
                            ] as $key => $opt)
                                <a href="{{ route('admin.clubs.index', array_merge(request()->only('search'), ['status' => $key])) }}"
                                   class="btn btn-sm {{ $currentStatus === $key ? $opt['class'] : 'btn-outline-secondary' }}"
                                   id="filter-status-{{ $key }}">
                                    {{ $opt['label'] }}
                                    <span class="badge bg-white text-dark ms-1">{{ $statusCounts[$key] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100" id="btn-admin-search">
                            <i class="bi bi-search me-1"></i>Tìm
                        </button>
                        @if($currentSearch)
                            <a href="{{ route('admin.clubs.index', ['status' => $currentStatus]) }}"
                               class="btn btn-outline-secondary btn-sm"
                               title="Xoá tìm kiếm">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Bảng danh sách CLB --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered bg-white shadow-sm mb-0"
                       id="table-admin-clubs">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3" style="width:3rem">#</th>
                            <th style="width:4rem">Logo</th>
                            <th>Tên CLB</th>
                            <th style="width:11rem">Thể loại</th>
                            <th style="width:10rem">Trưởng nhóm</th>
                            <th style="width:7rem">Thành lập</th>
                            <th class="text-center" style="width:8rem">Trạng thái</th>
                            <th style="width:9rem">Ngày duyệt</th>
                            <th class="text-center" style="width:11rem">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clubs as $club)
                            @php
                                $leader = $club->boardMembers->first();
                            @endphp
                            <tr id="row-club-{{ $club->id }}">
                                <td class="ps-3 text-muted small">
                                    {{ ($clubs->currentPage() - 1) * $clubs->perPage() + $loop->iteration }}
                                </td>

                                {{-- Logo --}}
                                <td class="text-center">
                                    @if($club->logo)
                                        <img src="{{ asset($club->logo) }}"
                                             alt="Logo {{ $club->name }}"
                                             class="rounded-circle"
                                             width="38" height="38"
                                             style="object-fit:contain;border:2px solid #e2e8f0">
                                    @else
                                        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
                                             style="width:38px;height:38px;background:linear-gradient(135deg,var(--ch-primary),#6366f1);color:#fff;font-size:.9rem">
                                            <i class="bi bi-people"></i>
                                        </div>
                                    @endif
                                </td>

                                {{-- Tên CLB --}}
                                <td>
                                    <div class="fw-semibold small">{{ $club->name }}</div>
                                    @if($club->email)
                                        <div class="text-muted" style="font-size:.72rem">{{ $club->email }}</div>
                                    @endif
                                </td>

                                {{-- Thể loại --}}
                                <td class="small">
                                    @if($club->category?->icon)
                                        <i class="bi {{ $club->category->icon }} me-1 text-primary"></i>
                                    @endif
                                    {{ $club->category?->name ?? '—' }}
                                </td>

                                {{-- Trưởng nhóm (ban chủ nhiệm đầu tiên) --}}
                                <td class="small">
                                    {{ $leader?->full_name ?? '—' }}
                                </td>

                                {{-- Năm thành lập --}}
                                <td class="small text-muted text-center">
                                    {{ $club->founded_year ?? '—' }}
                                </td>

                                {{-- Badge trạng thái --}}
                                <td class="text-center">
                                    @if($club->status === 'active')
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>Hoạt động
                                        </span>
                                    @elseif($club->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-hourglass-split me-1"></i>Chờ duyệt
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-lock me-1"></i>Đã khoá
                                        </span>
                                    @endif
                                </td>

                                {{-- Ngày duyệt --}}
                                <td class="small text-muted">
                                    {{ $club->approved_at?->format('d/m/Y') ?? '—' }}
                                </td>

                                {{-- Thao tác --}}
                                <td class="text-center">
                                    @if($club->status === 'pending')
                                        {{-- Nút duyệt CLB --}}
                                        <button type="button"
                                                class="btn btn-sm btn-success"
                                                id="btn-approve-{{ $club->id }}"
                                                title="Duyệt CLB"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modal-approve"
                                                data-club-id="{{ $club->id }}"
                                                data-club-name="{{ $club->name }}"
                                                data-action="{{ route('admin.clubs.approve', $club->id) }}">
                                            <i class="bi bi-check-lg me-1"></i>Duyệt
                                        </button>
                                    @else
                                        {{-- Nút khoá / mở khoá --}}
                                        <button type="button"
                                                class="btn btn-sm {{ $club->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                id="btn-toggle-{{ $club->id }}"
                                                title="{{ $club->status === 'active' ? 'Khoá CLB' : 'Mở khoá CLB' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modal-toggle-status"
                                                data-club-id="{{ $club->id }}"
                                                data-club-name="{{ $club->name }}"
                                                data-club-status="{{ $club->status }}"
                                                data-action="{{ route('admin.clubs.toggleStatus', $club->id) }}">
                                            @if($club->status === 'active')
                                                <i class="bi bi-lock me-1"></i>Khoá
                                            @else
                                                <i class="bi bi-unlock me-1"></i>Mở khoá
                                            @endif
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox display-5 d-block mb-2"></i>
                                    Không có câu lạc bộ nào phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($clubs->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $clubs->links() }}
        </div>
    @endif

</div>

{{-- Modal: Duyệt CLB pending --}}
<div class="modal fade" id="modal-approve" tabindex="-1"
     aria-labelledby="modal-approve-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-approve-label">
                    <i class="bi bi-check-circle-fill me-2"></i>Xác nhận duyệt CLB
                </h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-1">Xác nhận duyệt và kích hoạt câu lạc bộ</p>
                <p class="fw-bold fs-5 mb-0" id="modal-approve-name">—</p>
            </div>
            <form id="form-approve" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-success btn-sm" id="btn-confirm-approve">
                        <i class="bi bi-check-lg me-1"></i>Xác nhận duyệt
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Khoá / Mở khoá CLB --}}
<div class="modal fade" id="modal-toggle-status" tabindex="-1"
     aria-labelledby="modal-toggle-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" id="modal-toggle-header">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-toggle-label">—</h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-1" id="modal-toggle-desc">—</p>
                <p class="fw-bold fs-5 mb-0" id="modal-toggle-name">—</p>
                <p class="text-muted small mt-2 mb-0">Bạn có thể thay đổi lại bất kỳ lúc nào.</p>
            </div>
            <form id="form-toggle-status" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-sm" id="btn-confirm-toggle">
                        <i class="bi bi-check-lg me-1"></i>Xác nhận
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Modal duyệt CLB
    const modalApprove = document.getElementById('modal-approve');
    if (modalApprove) {
        modalApprove.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            modalApprove.querySelector('#modal-approve-name').textContent = btn.dataset.clubName;
            modalApprove.querySelector('#form-approve').action           = btn.dataset.action;
        });
    }

    // Modal khoá / mở khoá CLB
    const modalToggle = document.getElementById('modal-toggle-status');
    if (modalToggle) {
        modalToggle.addEventListener('show.bs.modal', function (e) {
            const btn       = e.relatedTarget;
            const isActive  = btn.dataset.clubStatus === 'active';
            const header    = modalToggle.querySelector('#modal-toggle-header');
            const title     = modalToggle.querySelector('#modal-toggle-label');
            const desc      = modalToggle.querySelector('#modal-toggle-desc');
            const btnSubmit = modalToggle.querySelector('#btn-confirm-toggle');

            modalToggle.querySelector('#modal-toggle-name').textContent = btn.dataset.clubName;
            modalToggle.querySelector('#form-toggle-status').action     = btn.dataset.action;

            if (isActive) {
                header.className     = 'modal-header bg-danger text-white';
                title.textContent    = 'Xác nhận khoá CLB';
                desc.textContent     = 'Bạn có chắc muốn khoá câu lạc bộ';
                btnSubmit.className  = 'btn btn-sm btn-danger';
                btnSubmit.innerHTML  = '<i class="bi bi-lock me-1"></i>Khoá CLB';
            } else {
                header.className     = 'modal-header bg-success text-white';
                title.textContent    = 'Xác nhận mở khoá CLB';
                desc.textContent     = 'Bạn có chắc muốn mở khoá câu lạc bộ';
                btnSubmit.className  = 'btn btn-sm btn-success';
                btnSubmit.innerHTML  = '<i class="bi bi-unlock me-1"></i>Mở khoá CLB';
            }
        });
    }

});
</script>
@endpush
