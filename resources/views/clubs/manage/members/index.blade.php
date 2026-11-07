@extends('layouts.app')

@section('title', 'Quản lý thành viên – ' . $club->name)
@section('meta_description', 'Trang quản lý thành viên nội bộ câu lạc bộ ' . $club->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
    <li class="breadcrumb-item"><a href="{{ route('clubs.index') }}">Câu lạc bộ</a></li>
    <li class="breadcrumb-item"><a href="{{ route('clubs.show', $club->slug) }}">{{ $club->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Quản lý thành viên</li>
@endsection

@section('content')
<div class="container">

    {{-- ===== HEADER TRANG ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="section-title mb-0">
                <i class="bi bi-people-fill text-primary me-1"></i>
                Quản lý thành viên
            </h1>
            <p class="text-muted small mt-1 mb-0">
                <strong>{{ $club->name }}</strong> &mdash;
                {{ $members->total() }} thành viên
            </p>
        </div>
        <div class="d-flex gap-2">
            {{-- Nút tiếp nhận thành viên mới (UC7) --}}
            <button type="button"
                    class="btn btn-success btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modal-onboard-member"
                    id="btn-onboard-member">
                <i class="bi bi-person-plus-fill me-1"></i>Tiếp nhận thành viên
            </button>
            {{-- Nút quản lý ban --}}
            <a href="{{ route('manage.clubs.bans.index', $club->id) }}"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-diagram-3 me-1"></i>Quản lý Ban
            </a>
            <a href="{{ route('clubs.show', $club->slug) }}"
               class="btn btn-outline-secondary btn-sm"
               id="btn-back-to-club">
                <i class="bi bi-arrow-left me-1"></i>Trang CLB
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    {{-- ===== BẢNG DANH SÁCH THÀNH VIÊN ===== --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered bg-white shadow-sm mb-0"
                       id="table-members">
                    <thead class="table-primary">
                        <tr>
                            <th class="ps-3" style="width:3rem">#</th>
                            <th>Thành viên</th>
                            <th>Email</th>
                            <th style="width:11rem">Chức vụ</th>
                            <th class="text-center" style="width:8rem">Ban chủ nhiệm</th>
                            <th style="width:9rem">Trạng thái</th>
                            <th style="width:9rem">Năm học NK</th>
                            <th class="text-center" style="width:10rem">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr id="row-member-{{ $member->id }}">
                                {{-- STT phân trang --}}
                                <td class="ps-3 text-muted small">
                                    {{ ($members->currentPage() - 1) * $members->perPage() + $loop->iteration }}
                                </td>

                                {{-- Họ tên + avatar --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($member->avatar)
                                            <img src="{{ asset($member->avatar) }}"
                                                 alt="Avatar {{ $member->full_name }}"
                                                 class="rounded-circle flex-shrink-0"
                                                 width="36" height="36"
                                                 style="object-fit:cover;border:2px solid #e2e8f0">
                                        @else
                                            <div class="rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center"
                                                 style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#a855f7);color:#fff;font-size:.85rem;font-weight:600">
                                                {{ mb_substr($member->full_name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold small lh-sm">{{ $member->full_name }}</div>
                                            @if($member->user)
                                                <div class="text-muted" style="font-size:.72rem">
                                                    <i class="bi bi-link-45deg"></i> Tài khoản liên kết
                                                </div>
                                            @endif
                                            @if($member->bans->isNotEmpty())
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    @foreach($member->bans as $ban)
                                                        <span class="badge bg-info-subtle text-info" style="font-size:.65rem">
                                                            <i class="bi bi-diagram-3 me-1"></i>{{ $ban->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Email --}}
                                <td class="small text-muted">
                                    @if($member->email)
                                        <a href="mailto:{{ $member->email }}"
                                           class="text-muted text-decoration-none">
                                            {{ $member->email }}
                                        </a>
                                    @else
                                        <span class="text-muted fst-italic">—</span>
                                    @endif
                                </td>

                                {{-- Chức vụ --}}
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary fw-normal">
                                        {{ $member->position }}
                                    </span>
                                </td>

                                {{-- Vai trò ban chủ nhiệm --}}
                                <td class="text-center">
                                    @if($member->is_board)
                                        <span class="badge bg-warning-subtle text-warning">
                                            <i class="bi bi-star-fill me-1"></i>BCN
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">
                                            Thành viên
                                        </span>
                                    @endif
                                </td>

                                {{-- Trạng thái membership --}}
                                <td class="text-center">
                                    @if($member->status === 'active')
                                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                    @elseif($member->status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning">Chờ duyệt</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Không hoạt động</span>
                                    @endif
                                </td>

                                {{-- Năm học --}}
                                <td class="small text-muted">
                                    {{ $member->academic_year ?? '—' }}
                                </td>

                                {{-- Thao tác --}}
                                <td class="text-center">
                                    {{-- Nút sửa vai trò → mở Modal --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            id="btn-edit-member-{{ $member->id }}"
                                            title="Cập nhật vai trò"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal-edit-role"
                                            data-member-id="{{ $member->id }}"
                                            data-member-name="{{ $member->full_name }}"
                                            data-position="{{ $member->position }}"
                                            data-is-board="{{ $member->is_board ? '1' : '0' }}"
                                            data-sort-order="{{ $member->sort_order }}"
                                            data-academic-year="{{ $member->academic_year }}"
                                            data-action="{{ route('manage.clubs.members.updateRole', [$club->id, $member->id]) }}"
                                            data-ban-ids="{{ $member->bans->pluck('id')->join(',') }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    {{-- Nút xoá → mở Modal xác nhận --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger ms-1"
                                            id="btn-delete-member-{{ $member->id }}"
                                            title="Xoá thành viên"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal-confirm-delete"
                                            data-member-id="{{ $member->id }}"
                                            data-member-name="{{ $member->full_name }}"
                                            data-action="{{ route('manage.clubs.members.destroy', [$club->id, $member->id]) }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-people display-5 d-block mb-2"></i>
                                    Chưa có thành viên nào trong câu lạc bộ này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== PHÂN TRANG ===== --}}
    @if($members->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $members->links() }}
        </div>
    @endif

</div>

{{-- =================================================================
     MODAL 1: CẬP NHẬT CHỨC VỤ & VAI TRÒ THÀNH VIÊN
     ================================================================= --}}
<div class="modal fade" id="modal-edit-role" tabindex="-1"
     aria-labelledby="modal-edit-role-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-primary text-white">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-edit-role-label">
                    <i class="bi bi-pencil-square me-2"></i>Cập nhật vai trò thành viên
                </h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            {{-- Form PUT → ClubMemberController@updateRole --}}
            <form id="form-edit-role" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="modal-body p-4">
                    {{-- Tên thành viên (readonly, chỉ hiển thị) --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Thành viên</label>
                        <p class="fw-bold mb-0" id="modal-member-name">—</p>
                    </div>

                    <hr class="my-3">

                    {{-- Chức vụ --}}
                    <div class="mb-3">
                        <label for="input-position" class="form-label small fw-semibold">
                            Chức vụ <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('position') is-invalid @enderror"
                               id="input-position"
                               name="position"
                               placeholder="VD: Chủ nhiệm CLB, Phó chủ nhiệm..."
                               maxlength="100"
                               required>
                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Vai trò ban chủ nhiệm --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">
                            Vai trò <span class="text-danger">*</span>
                        </label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                   name="is_board" id="radio-board-yes" value="1">
                            <label class="form-check-label small" for="radio-board-yes">
                                <i class="bi bi-star-fill text-warning me-1"></i>Ban chủ nhiệm (BCN)
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                   name="is_board" id="radio-board-no" value="0">
                            <label class="form-check-label small" for="radio-board-no">
                                Thành viên thường
                            </label>
                        </div>
                        @error('is_board')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Thứ tự sắp xếp --}}
                    <div class="mb-3">
                        <label for="input-sort-order" class="form-label small fw-semibold">
                            Thứ tự hiển thị
                            <span class="text-muted fw-normal">(số nhỏ hơn → lên trước)</span>
                        </label>
                        <input type="number"
                               class="form-control @error('sort_order') is-invalid @enderror"
                               id="input-sort-order"
                               name="sort_order"
                               min="0" max="99">
                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Năm học đảm nhận --}}
                    <div class="mb-1">
                        <label for="input-academic-year" class="form-label small fw-semibold">
                            Năm học đảm nhận
                        </label>
                        <input type="text"
                               class="form-control @error('academic_year') is-invalid @enderror"
                               id="input-academic-year"
                               name="academic_year"
                               placeholder="VD: 2024-2025"
                               maxlength="20">
                        @error('academic_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($bans->isNotEmpty())
                        <hr class="my-3">

                        {{-- Phân ban trực thuộc --}}
                        <div class="mb-1">
                            <label class="form-label small fw-semibold d-block">
                                <i class="bi bi-diagram-3 me-1"></i>Ban trực thuộc
                                <span class="text-muted fw-normal">(có thể chọn nhiều)</span>
                            </label>
                            <div class="row g-2" id="ban-checkboxes">
                                @foreach($bans as $ban)
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input ban-checkbox"
                                                   type="checkbox"
                                                   name="ban_ids[]"
                                                   id="ban-{{ $ban->id }}"
                                                   value="{{ $ban->id }}">
                                            <label class="form-check-label small" for="ban-{{ $ban->id }}">
                                                {{ $ban->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('ban_ids')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm"
                            id="btn-submit-edit-role">
                        <i class="bi bi-check-lg me-1"></i>Lưu thay đổi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- =================================================================
     MODAL 2: XÁC NHẬN XOÁ THÀNH VIÊN
     ================================================================= --}}
<div class="modal fade" id="modal-confirm-delete" tabindex="-1"
     aria-labelledby="modal-confirm-delete-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-danger text-white">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-confirm-delete-label">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Xác nhận xoá thành viên
                </h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            <div class="modal-body p-4 text-center">
                <p class="mb-1">Bạn có chắc muốn xoá</p>
                <p class="fw-bold fs-5 mb-1" id="modal-delete-member-name">—</p>
                <p class="text-muted small mb-0">khỏi câu lạc bộ? Hành động này không thể hoàn tác.</p>
            </div>

            {{-- Form DELETE --}}
            <form id="form-delete-member" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-danger btn-sm"
                            id="btn-confirm-delete">
                        <i class="bi bi-trash3 me-1"></i>Xoá thành viên
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- =================================================================
     MODAL 3: TIẾP NHẬN THÀNH VIÊN MỚI (UC7)
     ================================================================= --}}
<div class="modal fade" id="modal-onboard-member" tabindex="-1"
     aria-labelledby="modal-onboard-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-onboard-label">
                    <i class="bi bi-person-plus-fill me-2"></i>Tiếp nhận thành viên mới vào CLB
                </h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <form method="POST" action="{{ route('manage.clubs.members.onboard', $club->id) }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="onboard-fullname" class="form-label small fw-semibold">
                                Họ và tên <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="onboard-fullname"
                                   name="full_name"
                                   placeholder="Nguyễn Văn A"
                                   maxlength="150"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label for="onboard-email" class="form-label small fw-semibold">Email</label>
                            <input type="email"
                                   class="form-control"
                                   id="onboard-email"
                                   name="email"
                                   placeholder="example@uit.edu.vn">
                        </div>
                        <div class="col-md-6">
                            <label for="onboard-position" class="form-label small fw-semibold">
                                Chức vụ
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="onboard-position"
                                   name="position"
                                   value="Thành viên"
                                   maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label for="onboard-joined-at" class="form-label small fw-semibold">
                                Ngày tham gia
                            </label>
                            <input type="date"
                                   class="form-control"
                                   id="onboard-joined-at"
                                   name="joined_at"
                                   value="{{ now()->toDateString() }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold d-block">Trạng thái</label>
                            <select class="form-select" name="status">
                                <option value="active">Hoạt động</option>
                                <option value="pending">Chờ duyệt</option>
                                <option value="inactive">Không hoạt động</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold d-block">Vai trò BCN</label>
                            <div class="form-check form-check-inline mt-1">
                                <input class="form-check-input" type="radio"
                                       name="is_board" id="onboard-board-no" value="0" checked>
                                <label class="form-check-label small" for="onboard-board-no">Thành viên</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio"
                                       name="is_board" id="onboard-board-yes" value="1">
                                <label class="form-check-label small" for="onboard-board-yes">
                                    <i class="bi bi-star-fill text-warning me-1"></i>BCN
                                </label>
                            </div>
                        </div>

                        @if($bans->isNotEmpty())
                            <div class="col-12">
                                <hr class="my-2">
                                <label class="form-label small fw-semibold d-block">
                                    <i class="bi bi-diagram-3 me-1"></i>Phân ban trực thuộc
                                    <span class="text-muted fw-normal">(có thể chọn nhiều ban)</span>
                                </label>
                                <div class="row g-2">
                                    @foreach($bans as $ban)
                                        <div class="col-md-4 col-6">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="ban_ids[]"
                                                       id="onboard-ban-{{ $ban->id }}"
                                                       value="{{ $ban->id }}">
                                                <label class="form-check-label small" for="onboard-ban-{{ $ban->id }}">
                                                    {{ $ban->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('ban_ids')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-check-lg me-1"></i>Xác nhận thêm thành viên
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
/**
 * Xử lý Modal Cập nhật vai trò:
 * Khi click nút sửa, lấy data-* từ button và điền vào form trong modal.
 */
document.addEventListener('DOMContentLoaded', function () {

    // ── Modal 1: Cập nhật vai trò ──────────────────────────────
    const modalEditRole = document.getElementById('modal-edit-role');

    if (modalEditRole) {
        modalEditRole.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget; // Nút đã kích hoạt modal

            const memberName   = btn.dataset.memberName;
            const position     = btn.dataset.position;
            const isBoard      = btn.dataset.isBoard;
            const sortOrder    = btn.dataset.sortOrder;
            const academicYear = btn.dataset.academicYear;
            const action       = btn.dataset.action;
            const banIds       = btn.dataset.banIds
                                   ? btn.dataset.banIds.split(',').map(Number).filter(Boolean)
                                   : [];

            modalEditRole.querySelector('#modal-member-name').textContent   = memberName;
            modalEditRole.querySelector('#input-position').value             = position;
            modalEditRole.querySelector('#input-sort-order').value           = sortOrder;
            modalEditRole.querySelector('#input-academic-year').value        = academicYear !== 'null' ? academicYear : '';
            modalEditRole.querySelector('#form-edit-role').action            = action;

            if (isBoard === '1') {
                modalEditRole.querySelector('#radio-board-yes').checked = true;
            } else {
                modalEditRole.querySelector('#radio-board-no').checked = true;
            }

            /** Đồng bộ trạng thái checkbox Ban trực thuộc */
            modalEditRole.querySelectorAll('.ban-checkbox').forEach(function (cb) {
                cb.checked = banIds.includes(parseInt(cb.value, 10));
            });
        });
    }

    // ── Modal 2: Xác nhận xoá thành viên ──────────────────────
    const modalDelete = document.getElementById('modal-confirm-delete');

    if (modalDelete) {
        modalDelete.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            modalDelete.querySelector('#modal-delete-member-name').textContent = btn.dataset.memberName;
            modalDelete.querySelector('#form-delete-member').action             = btn.dataset.action;
        });
    }

});
</script>
@endpush
