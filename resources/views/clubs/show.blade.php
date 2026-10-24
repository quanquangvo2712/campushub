@extends('layouts.app')

@section('title', $club->name)
@section('meta_description', $club->short_description ?? 'Thông tin chi tiết câu lạc bộ ' . $club->name . ' tại UIT.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
    <li class="breadcrumb-item"><a href="{{ route('clubs.index') }}">Câu lạc bộ</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $club->name }}</li>
@endsection

@section('content')

{{-- ===== HERO BANNER ===== --}}
<section class="club-hero mb-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-center align-items-md-end gap-4">
            {{-- Logo CLB --}}
            @if($club->logo)
                <img src="{{ asset($club->logo) }}"
                     alt="Logo {{ $club->name }}"
                     class="hero-logo flex-shrink-0">
            @else
                <div class="hero-logo-placeholder flex-shrink-0">
                    <i class="bi bi-people text-white"></i>
                </div>
            @endif

            {{-- Thông tin cơ bản --}}
            <div class="flex-grow-1 text-center text-md-start">
                {{-- Badge thể loại --}}
                <span class="badge bg-white text-primary fw-semibold mb-2">
                    @if($club->category?->icon)
                        <i class="bi {{ $club->category->icon }} me-1"></i>
                    @endif
                    {{ $club->category?->name ?? 'Câu lạc bộ' }}
                </span>

                <h1 class="h2 fw-bold mb-1">{{ $club->name }}</h1>
                <p class="mb-3 opacity-90">{{ $club->short_description }}</p>

                {{-- Các chỉ số nhanh --}}
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start">
                    @if($club->member_count)
                        <span class="d-flex align-items-center gap-1">
                            <i class="bi bi-people-fill"></i>
                            <strong>{{ number_format($club->member_count) }}</strong> thành viên
                        </span>
                    @endif
                    @if($club->founded_year)
                        <span class="d-flex align-items-center gap-1">
                            <i class="bi bi-calendar3"></i>
                            Thành lập <strong>{{ $club->founded_year }}</strong>
                        </span>
                    @endif
                    @if($club->email)
                        <a href="mailto:{{ $club->email }}"
                           class="d-flex align-items-center gap-1 text-white text-decoration-none">
                            <i class="bi bi-envelope-fill"></i>
                            {{ $club->email }}
                        </a>
                    @endif
                    @if($club->facebook_url)
                        <a href="{{ $club->facebook_url }}" target="_blank" rel="noopener noreferrer"
                           class="d-flex align-items-center gap-1 text-white text-decoration-none">
                            <i class="bi bi-facebook"></i>Fanpage
                        </a>
                    @endif
                </div>
            </div>

            {{-- Nút quay lại --}}
            <div class="d-flex gap-2">
    <a href="{{ route('clubs.index') }}"
       class="btn btn-outline-light btn-sm flex-shrink-0 d-none d-md-inline-flex align-items-center">
        <i class="bi bi-arrow-left me-1"></i> Danh sách CLB
    </a>
    <a href="{{ url('manage/clubs/' . $club->id . '/members') }}"
       class="btn btn-warning btn-sm flex-shrink-0 d-inline-flex align-items-center fw-medium">
        <i class="bi bi-people-fill me-1"></i> Quản lý thành viên
    </a>
</div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row g-4">

        {{-- ===== CỘT TRÁI: Giới thiệu CLB ===== --}}
        <div class="col-lg-8">

            {{-- Giới thiệu --}}
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h2 class="section-title mb-3">
                        <i class="bi bi-info-circle text-primary me-1"></i>
                        Giới thiệu
                    </h2>
                    @if($club->description)
                        <div class="lh-lg text-secondary">
                            {!! nl2br(e($club->description)) !!}
                        </div>
                    @else
                        <p class="text-muted fst-italic">Chưa có thông tin giới thiệu.</p>
                    @endif
                </div>
            </div>

            {{-- Ban chủ nhiệm --}}
            @if($club->boardMembers->isNotEmpty())
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">
                        <h2 class="section-title mb-4">
                            <i class="bi bi-person-badge text-primary me-1"></i>
                            Ban chủ nhiệm
                        </h2>
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                            @foreach($club->boardMembers as $member)
                                <div class="col">
                                    <div class="board-card card text-center p-3 h-100">
                                        {{-- Ảnh đại diện --}}
                                        @if($member->avatar)
                                            <img src="{{ asset($member->avatar) }}"
                                                 alt="Ảnh {{ $member->full_name }}"
                                                 class="member-avatar mx-auto mb-3">
                                        @else
                                            <div class="member-avatar-placeholder mx-auto mb-3">
                                                <i class="bi bi-person"></i>
                                            </div>
                                        @endif

                                        {{-- Tên và chức vụ --}}
                                        <p class="fw-semibold mb-0 small lh-sm">
                                            {{ $member->full_name }}
                                        </p>
                                        <span class="badge bg-primary-subtle text-primary mt-1" style="font-size:.7rem">
                                            {{ $member->position }}
                                        </span>

                                        @if($member->email)
                                            <a href="mailto:{{ $member->email }}"
                                               class="d-block small text-muted mt-1 text-truncate"
                                               title="{{ $member->email }}">
                                                <i class="bi bi-envelope me-1"></i>{{ $member->email }}
                                            </a>
                                        @endif

                                        @if($member->academic_year)
                                            <small class="text-muted d-block mt-1">
                                                NK {{ $member->academic_year }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>

        {{-- ===== CỘT PHẢI: Thông tin nhanh ===== --}}
        <div class="col-lg-4">

            {{-- Thông tin liên hệ --}}
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h2 class="section-title mb-3" style="font-size:1.1rem">
                        <i class="bi bi-card-text text-primary me-1"></i>
                        Thông tin CLB
                    </h2>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                        <li class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-tag-fill text-primary flex-shrink-0"></i>
                            <span>
                                <strong>Thể loại:</strong>
                                {{ $club->category?->name ?? '—' }}
                            </span>
                        </li>
                        <li class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-calendar-check text-primary flex-shrink-0"></i>
                            <span>
                                <strong>Năm thành lập:</strong>
                                {{ $club->founded_year ?? '—' }}
                            </span>
                        </li>
                        <li class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-people-fill text-primary flex-shrink-0"></i>
                            <span>
                                <strong>Số thành viên:</strong>
                                {{ number_format($club->member_count) }}
                            </span>
                        </li>
                        @if($club->email)
                            <li class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-envelope-fill text-primary flex-shrink-0"></i>
                                <span>
                                    <strong>Email:</strong>
                                    <a href="mailto:{{ $club->email }}"
                                       class="text-muted text-decoration-none">
                                        {{ $club->email }}
                                    </a>
                                </span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            {{-- Link mạng xã hội --}}
            @if($club->facebook_url)
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                    <div class="card-body p-4">
                        <h2 class="section-title mb-3" style="font-size:1.1rem">
                            <i class="bi bi-share text-primary me-1"></i>
                            Mạng xã hội
                        </h2>
                        <a href="{{ $club->facebook_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center gap-2"
                           id="btn-facebook-{{ $club->id }}">
                            <i class="bi bi-facebook"></i>
                            Trang Fanpage Facebook
                        </a>
                    </div>
                </div>
            @endif

            {{-- Nút quay lại (mobile) --}}
            <a href="{{ route('clubs.index') }}"
               class="btn btn-outline-secondary w-100 d-md-none"
               id="btn-back-to-clubs-mobile">
                <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
            </a>

        </div>
    </div>
</div>

@endsection
