@extends('layouts.app')

@section('title', 'Quản lý Ban – ' . $club->name)
@section('meta_description', 'Trang quản lý các ban trực thuộc câu lạc bộ ' . $club->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
    <li class="breadcrumb-item"><a href="{{ route('clubs.index') }}">Câu lạc bộ</a></li>
    <li class="breadcrumb-item"><a href="{{ route('clubs.show', $club->slug) }}">{{ $club->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Quản lý Ban</li>
@endsection

@section('content')
<div class="container">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="section-title mb-0">
                <i class="bi bi-diagram-3-fill text-primary me-1"></i>
                Quản lý Ban trực thuộc
            </h1>
            <p class="text-muted small mt-1 mb-0">
                <strong>{{ $club->name }}</strong> &mdash;
                {{ $bans->count() }} ban
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modal-add-ban"
                    id="btn-add-ban">
                <i class="bi bi-plus-lg me-1"></i>Thêm ban mới
            </button>
            <a href="{{ route('manage.clubs.members.index', $club->id) }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-people me-1"></i>Danh sách thành viên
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

    {{-- Danh sách ban --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered bg-white mb-0"
                       id="table-bans">
                    <thead class="table-primary">
                        <tr>
                            <th class="ps-3" style="width:3rem">#</th>
                            <th>Tên ban</th>
                            <th>Mô tả</th>
                            <th class="text-center" style="width:10rem">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bans as $ban)
                            <tr id="row-ban-{{ $ban->id }}">
                                <td class="ps-3 text-muted small">{{ $loop->iteration }}</td>

                                <td class="fw-semibold small">
                                    <i class="bi bi-diagram-3 text-primary me-1"></i>
                                    {{ $ban->name }}
                                </td>

                                <td class="small text-muted">
                                    {{ $ban->description ?? '—' }}
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            id="btn-edit-ban-{{ $ban->id }}"
                                            title="Sửa ban"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal-edit-ban"
                                            data-ban-id="{{ $ban->id }}"
                                            data-ban-name="{{ $ban->name }}"
                                            data-ban-description="{{ $ban->description }}"
                                            data-action="{{ route('manage.clubs.bans.update', [$club->id, $ban->id]) }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger ms-1"
                                            id="btn-delete-ban-{{ $ban->id }}"
                                            title="Xoá ban"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal-confirm-delete-ban"
                                            data-ban-name="{{ $ban->name }}"
                                            data-action="{{ route('manage.clubs.bans.destroy', [$club->id, $ban->id]) }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-diagram-3 display-5 d-block mb-2"></i>
                                    Chưa có ban nào. Nhấn <strong>Thêm ban mới</strong> để bắt đầu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Modal: Thêm ban mới --}}
<div class="modal fade" id="modal-add-ban" tabindex="-1"
     aria-labelledby="modal-add-ban-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-add-ban-label">
                    <i class="bi bi-plus-circle me-2"></i>Thêm ban mới
                </h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <form method="POST" action="{{ route('manage.clubs.bans.store', $club->id) }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="input-add-name" class="form-label small fw-semibold">
                            Tên ban <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control"
                               id="input-add-name"
                               name="name"
                               placeholder="VD: Ban Kỹ thuật, Ban Truyền thông..."
                               maxlength="100"
                               required>
                    </div>
                    <div class="mb-1">
                        <label for="input-add-description" class="form-label small fw-semibold">
                            Mô tả
                        </label>
                        <textarea class="form-control"
                                  id="input-add-description"
                                  name="description"
                                  rows="3"
                                  placeholder="Nhiệm vụ và phạm vi hoạt động của ban..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-check-lg me-1"></i>Thêm ban
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Sửa ban --}}
<div class="modal fade" id="modal-edit-ban" tabindex="-1"
     aria-labelledby="modal-edit-ban-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-edit-ban-label">
                    <i class="bi bi-pencil-square me-2"></i>Cập nhật ban
                </h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <form id="form-edit-ban" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="input-edit-name" class="form-label small fw-semibold">
                            Tên ban <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control"
                               id="input-edit-name"
                               name="name"
                               maxlength="100"
                               required>
                    </div>
                    <div class="mb-1">
                        <label for="input-edit-description" class="form-label small fw-semibold">
                            Mô tả
                        </label>
                        <textarea class="form-control"
                                  id="input-edit-description"
                                  name="description"
                                  rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-check-lg me-1"></i>Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Xác nhận xoá ban --}}
<div class="modal fade" id="modal-confirm-delete-ban" tabindex="-1"
     aria-labelledby="modal-confirm-delete-ban-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h2 class="modal-title fs-6 fw-semibold" id="modal-confirm-delete-ban-label">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Xác nhận xoá ban
                </h2>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="mb-1">Bạn có chắc muốn xoá ban</p>
                <p class="fw-bold fs-5 mb-1" id="modal-delete-ban-name">—</p>
                <p class="text-muted small mb-0">Tất cả phân ban liên quan cũng sẽ bị xoá.</p>
            </div>
            <form id="form-delete-ban" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Huỷ
                    </button>
                    <button type="submit" class="btn btn-danger btn-sm" id="btn-confirm-delete-ban">
                        <i class="bi bi-trash3 me-1"></i>Xoá ban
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

    // Modal sửa ban
    const modalEdit = document.getElementById('modal-edit-ban');
    if (modalEdit) {
        modalEdit.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            modalEdit.querySelector('#input-edit-name').value             = btn.dataset.banName;
            modalEdit.querySelector('#input-edit-description').value      = btn.dataset.banDescription ?? '';
            modalEdit.querySelector('#form-edit-ban').action              = btn.dataset.action;
        });
    }

    // Modal xoá ban
    const modalDelete = document.getElementById('modal-confirm-delete-ban');
    if (modalDelete) {
        modalDelete.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            modalDelete.querySelector('#modal-delete-ban-name').textContent = btn.dataset.banName;
            modalDelete.querySelector('#form-delete-ban').action            = btn.dataset.action;
        });
    }

});
</script>
@endpush

