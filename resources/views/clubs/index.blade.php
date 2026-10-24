@extends('layouts.app')

@section('title', 'Danh sách Câu lạc bộ')
@section('meta_description', 'Khám phá các câu lạc bộ sinh viên tại UIT – tìm kiếm và lọc theo thể loại phù hợp với bạn.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
    <li class="breadcrumb-item active" aria-current="page">Câu lạc bộ</li>
@endsection

@section('content')
<div class="container">

    {{-- ===== TIÊU ĐỀ & BỘ LỌC ===== --}}
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h1 class="section-title mb-0">
                <i class="bi bi-people-fill text-primary me-1"></i>
                Câu lạc bộ Sinh viên
            </h1>
            <p class="text-muted small mt-1 mb-0">
                Khám phá {{ $clubs->total() }} câu lạc bộ tại UIT
            </p>
        </div>
    </div>

    {{-- ===== FORM TÌM KIẾM & LỌC ===== --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('clubs.index') }}" id="form-search-clubs">
                <div class="row g-2 align-items-end">
                    {{-- Ô tìm kiếm --}}
                    <div class="col-md-6">
                        <label for="input-search" class="form-label small fw-semibold mb-1">
                            <i class="bi bi-search me-1"></i>Tìm kiếm
                        </label>
                        <input type="text"
                               class="form-control @error('search') is-invalid @enderror"
                               id="input-search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Nhập tên hoặc mô tả câu lạc bộ...">
                        @error('search')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Lọc thể loại --}}
                    <div class="col-md-4">
                        <label for="select-category" class="form-label small fw-semibold mb-1">
                            <i class="bi bi-tag me-1"></i>Thể loại
                        </label>
                        <select class="form-select @error('category_id') is-invalid @enderror"
                                id="select-category"
                                name="category_id">
                            <option value="">-- Tất cả thể loại --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nút tìm / reset --}}
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" id="btn-search" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>Tìm
                        </button>
                        @if($search || $categoryId)
                            <a href="{{ route('clubs.index') }}"
                               class="btn btn-outline-secondary"
                               id="btn-reset-search"
                               title="Xoá bộ lọc">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== BADGES THỂ LOẠI NHANH ===== --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('clubs.index', array_filter(['search' => $search])) }}"
           class="btn btn-sm {{ !$categoryId ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">
            <i class="bi bi-grid me-1"></i>Tất cả
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('clubs.index', array_filter(['search' => $search, 'category_id' => $cat->id])) }}"
               class="btn btn-sm {{ $categoryId == $cat->id ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">
                @if($cat->icon)
                    <i class="bi {{ $cat->icon }} me-1"></i>
                @endif
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    {{-- ===== DANH SÁCH CLB ===== --}}
    @if($clubs->isEmpty())
        {{-- Trạng thái rỗng --}}
        <div class="text-center py-5 empty-state">
            <i class="bi bi-search display-3 d-block mb-3 text-muted"></i>
            <h4 class="fw-semibold">Không tìm thấy câu lạc bộ</h4>
            <p class="text-muted">Thử thay đổi từ khoá hoặc chọn thể loại khác.</p>
            <a href="{{ route('clubs.index') }}" class="btn btn-outline-primary mt-2">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Xem tất cả CLB
            </a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
            @foreach($clubs as $club)
                <div class="col">
                    <div class="card club-card h-100">
                        <div class="card-body d-flex flex-column gap-3 p-3">
                            {{-- Header card: Logo + Badge thể loại --}}
                            <div class="d-flex align-items-center gap-3">
                                @if($club->logo)
                                    <img src="{{ asset($club->logo) }}"
                                         alt="Logo {{ $club->name }}"
                                         class="card-logo flex-shrink-0">
                                @else
                                    <div class="card-logo-placeholder flex-shrink-0">
                                        <i class="bi bi-people"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="badge bg-primary-subtle text-primary badge-category">
                                        @if($club->category?->icon)
                                            <i class="bi {{ $club->category->icon }} me-1"></i>
                                        @endif
                                        {{ $club->category?->name ?? 'Khác' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Tên CLB --}}
                            <div class="flex-grow-1">
                                <h2 class="h6 fw-bold mb-1 lh-sm">{{ $club->name }}</h2>
                                <p class="small text-muted mb-0 lh-sm">
                                    {{ Str::limit($club->short_description, 90) }}
                                </p>
                            </div>

                            {{-- Footer card: số thành viên + nút xem --}}
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="small text-muted">
                                    <i class="bi bi-person-check me-1"></i>
                                    {{ number_format($club->member_count) }} thành viên
                                </span>
                                <a href="{{ route('clubs.show', $club->slug) }}"
                                   class="btn btn-sm btn-primary stretched-link"
                                   id="btn-view-club-{{ $club->id }}">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ===== PHÂN TRANG ===== --}}
        @if($clubs->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $clubs->links() }}
            </div>
        @endif
    @endif

</div>
@endsection
