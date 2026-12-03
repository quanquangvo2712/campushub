@extends('layouts.main')

@section('title', 'Điểm danh & QR | ' . $suKien->TenSuKien)

@section('content')
    <section class="attendance-page">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-2" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-2" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        <div class="attendance-heading">
            <div>
                <div class="eyebrow">UNICLUB <span>/</span> QUẢN LÝ SỰ KIỆN <span>/</span> ĐIỂM DANH</div>
                <h1>Điểm danh &amp; Trình chiếu QR</h1>
                <p>Bảng điều khiển điểm danh cho sự kiện. Người tham gia quét mã QR sẽ tự động đối chiếu với danh sách đăng ký.</p>
            </div>
            <div class="attendance-heading-actions">
                <span class="attendance-status {{ $suKien->TrangThaiCheckIn ? 'is-open' : 'is-closed' }}" id="attendance-session-badge">
                    <i></i><span id="attendance-session-label">{{ $suKien->TrangThaiCheckIn ? 'Đang mở điểm danh' : 'Đang đóng điểm danh' }}</span>
                </span>
                <form method="POST" action="{{ route('sukien.attendance.toggle', $suKien->MaSuKien) }}" class="d-inline">
                    @csrf
                    <button class="secondary-button" type="submit" id="attendance-toggle-button">
                        {{ $suKien->TrangThaiCheckIn ? 'Đóng điểm danh' : 'Mở điểm danh' }}
                    </button>
                </form>
                <button class="secondary-button" type="button" data-fullscreen-toggle>⛶ Trình chiếu toàn màn hình</button>
                <a class="secondary-button" href="{{ route('sukien.show', $suKien->MaSuKien) }}">Chi tiết sự kiện</a>
            </div>
        </div>

        <article class="attendance-event-banner">
            <span class="attendance-event-icon" aria-hidden="true">⌁</span>
            <div class="attendance-event-copy">
                <span>{{ $suKien->DiaDiem ?: 'Chưa cập nhật địa điểm' }}</span>
                <h2>{{ $suKien->TenSuKien }}</h2>
            </div>
            <div class="attendance-event-state">
                <strong>{{ str_replace('_', ' ', $suKien->TrangThai->value) }}</strong>
                <span>Sức chứa tối đa: {{ number_format($suKien->SoLuongToiDa) }}</span>
            </div>
        </article>

        <section class="attendance-main-grid" aria-label="Mã QR điểm danh">
            <div class="attendance-qr-card">
                <div class="attendance-qr-placeholder p-2 bg-white" style="justify-items: center;">
                    <div id="event-qr-code" aria-label="Mã QR điểm danh sự kiện"></div>
                    <span class="attendance-qr-corner attendance-qr-corner-top-left"></span>
                    <span class="attendance-qr-corner attendance-qr-corner-top-right"></span>
                    <span class="attendance-qr-corner attendance-qr-corner-bottom-left"></span>
                </div>
                <div>
                    <span class="attendance-section-kicker">ĐIỂM DANH SỰ KIỆN</span>
                    <h2 id="attendance-qr-title">{{ $suKien->TrangThaiCheckIn ? 'Mã QR đang hoạt động' : 'Mã QR đã tạo (Chưa mở phiên)' }}</h2>
                    <p id="attendance-qr-description">
                        @if ($suKien->TrangThaiCheckIn)
                            Sinh viên quét mã QR này để tự động điểm danh. Hệ thống chỉ ghi nhận những tài khoản có trong danh sách đăng ký sự kiện.
                        @else
                            Mã QR đã sẵn sàng. Nhấn <strong>Mở điểm danh</strong> để bắt đầu tiếp nhận lượt quét QR từ người tham gia.
                        @endif
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="secondary-button" type="button" id="btn-copy-qr-url" data-url="{{ $qrUrl }}">
                            Sao chép link QR
                        </button>
                        <form method="POST" action="{{ route('sukien.attendance.regenerate', $suKien->MaSuKien) }}" class="d-inline"
                              onsubmit="return confirm('Tạo lại mã QR mới sẽ làm mã QR cũ hết hiệu lực. Bạn chắc chắn chứ?');">
                            @csrf
                            <button class="secondary-button" type="submit">Tạo lại mã QR</button>
                        </form>
                    </div>
                </div>
            </div>
            <aside class="attendance-session-card">
                <span class="attendance-section-kicker">THÔNG TIN SỰ KIỆN</span>
                <h2>{{ $suKien->TenSuKien }}</h2>
                <dl>
                    <div><dt>Thời gian bắt đầu</dt><dd>{{ $suKien->ThoiGianBatDau?->format('d/m/Y H:i') ?: 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Thời gian kết thúc</dt><dd>{{ $suKien->ThoiGianKetThuc?->format('d/m/Y H:i') ?: 'Chưa cập nhật' }}</dd></div>
                    <div><dt>Đã đăng ký</dt><dd id="session-total-registered">{{ number_format($stats['totalRegistered']) }} người</dd></div>
                    <div><dt>Trạng thái phiên QR</dt><dd id="session-state-label">{{ $suKien->TrangThaiCheckIn ? 'ĐANG MỞ' : 'ĐANG ĐÓNG' }}</dd></div>
                </dl>
            </aside>
        </section>

        <section class="attendance-stats" aria-label="Tổng quan lượt điểm danh">
            <article class="attendance-stat-card">
                <span>ĐÃ CHECK-IN</span>
                <strong id="stat-checked-in">{{ $stats['checkedIn'] }}</strong>
                <small>Tổng số người đã điểm danh</small>
            </article>
            <article class="attendance-stat-card">
                <span>TỰ QUÉT QR</span>
                <strong id="stat-qr-self">{{ $stats['qrSelf'] }}</strong>
                <small>Điểm danh qua mã QR</small>
            </article>
            <article class="attendance-stat-card">
                <span>ĐIỂM DANH THỦ CÔNG</span>
                <strong id="stat-manual">{{ $stats['manual'] }}</strong>
                <small>Ban tổ chức xác nhận tay</small>
            </article>
            <article class="attendance-stat-card">
                <span>SỨC CHỨA</span>
                <strong>{{ number_format($suKien->SoLuongToiDa) }}</strong>
                <small>Đã đăng ký: <span id="stat-registered">{{ $stats['totalRegistered'] }}</span></small>
            </article>
        </section>

        <section class="attendance-roster">
            <div class="attendance-roster-heading">
                <div>
                    <h2>Danh sách đã điểm danh</h2>
                    <p>Danh sách tự động đồng bộ mỗi 4 giây khi người tham gia quét mã QR thành công.</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="secondary-button" type="button" id="btn-refresh-roster">Làm mới</button>
                    <a class="secondary-button" href="{{ route('sukien.show', $suKien->MaSuKien) }}">← Quay lại chi tiết</a>
                </div>
            </div>

            <div id="checked-in-empty" class="attendance-empty" @if ($checkedInList->isNotEmpty()) hidden @endif>
                <span class="attendance-empty-icon" aria-hidden="true">✓</span>
                <strong>Chưa có lượt điểm danh</strong>
                <span>Hiện chưa có dữ liệu check-in được lưu cho sự kiện này.</span>
            </div>

            <div id="checked-in-table-wrap" class="table-responsive px-3 pb-3" @if ($checkedInList->isEmpty()) hidden @endif>
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Họ và tên</th>
                            <th>MSSV</th>
                            <th>Email</th>
                            <th>Phương thức</th>
                            <th>Thời gian check-in</th>
                        </tr>
                    </thead>
                    <tbody id="checked-in-tbody">
                        @foreach ($checkedInList as $index => $dk)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $dk->nguoiDung?->HoTen ?? 'Không rõ' }}</td>
                                <td>{{ $dk->nguoiDung?->MSSV ?? '—' }}</td>
                                <td class="text-muted">{{ $dk->nguoiDung?->Email ?? '—' }}</td>
                                <td>
                                    @if ($dk->PhuongThucCheckIn === 'MANUAL')
                                        <span class="badge bg-secondary">Thủ công</span>
                                    @else
                                        <span class="badge bg-success">Tự quét QR</span>
                                    @endif
                                </td>
                                <td>{{ $dk->ThoiGianCheckIn?->format('H:i:s d/m/Y') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="attendance-roster" id="pending-roster">
            <div class="attendance-roster-heading">
                <div>
                    <h2>Danh sách đã đăng ký (Chưa điểm danh)</h2>
                    <p>Dùng nút "Xác nhận có mặt" để điểm danh thủ công dự phòng nếu sinh viên gặp sự cố thiết bị.</p>
                </div>
            </div>

            <div id="pending-empty" class="attendance-empty" @if ($pendingList->isNotEmpty()) hidden @endif>
                <span class="attendance-empty-icon" aria-hidden="true">✓</span>
                <strong>Không còn người chờ điểm danh</strong>
                <span>Tất cả người đã đăng ký hiện đã được ghi nhận điểm danh.</span>
            </div>

            <div id="pending-table-wrap" class="table-responsive px-3 pb-3" @if ($pendingList->isEmpty()) hidden @endif>
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Họ và tên</th>
                            <th>MSSV</th>
                            <th>Email</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="pending-tbody">
                        @foreach ($pendingList as $index => $dk)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $dk->nguoiDung?->HoTen ?? 'Không rõ' }}</td>
                                <td>{{ $dk->nguoiDung?->MSSV ?? '—' }}</td>
                                <td class="text-muted">{{ $dk->nguoiDung?->Email ?? '—' }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('sukien.attendance.manual', [$suKien->MaSuKien, $dk->MaDangKy]) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">Xác nhận có mặt</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrContainer = document.getElementById('event-qr-code');
    const qrUrl = @json($qrUrl);
    const dataUrl = @json(route('sukien.attendance.data', $suKien->MaSuKien));
    const csrfToken = @json(csrf_token());
    let isOpen = @json((bool) $suKien->TrangThaiCheckIn);
    let isRefreshing = false;

    // Tạo mã QR từ URL do Backend cung cấp.
    if (qrContainer && typeof QRCode !== 'undefined') {
        new QRCode(qrContainer, {
            text: qrUrl,
            width: 156,
            height: 156,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    } else if (qrContainer) {
        qrContainer.textContent = 'Không tải được thư viện tạo mã QR.';
    }

    // Sao chép liên kết QR; dùng prompt làm phương án dự phòng khi Clipboard API không khả dụng.
    const copyBtn = document.getElementById('btn-copy-qr-url');
    if (copyBtn) {
        copyBtn.addEventListener('click', async function () {
            const urlToCopy = copyBtn.dataset.url;
            try {
                if (!navigator.clipboard || !window.isSecureContext) {
                    throw new Error('Clipboard API không khả dụng');
                }
                await navigator.clipboard.writeText(urlToCopy);
                const original = copyBtn.textContent.trim();
                copyBtn.textContent = 'Đã sao chép!';
                copyBtn.disabled = true;
                setTimeout(function () {
                    copyBtn.textContent = original;
                    copyBtn.disabled = false;
                }, 1800);
            } catch (error) {
                window.prompt('Sao chép đường dẫn điểm danh:', urlToCopy);
            }
        });
    }

    // Nút trình chiếu toàn màn hình.
    const fullscreenBtn = document.querySelector('[data-fullscreen-toggle]');
    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', async function () {
            try {
                if (document.fullscreenElement) {
                    await document.exitFullscreen();
                } else if (document.documentElement.requestFullscreen) {
                    await document.documentElement.requestFullscreen();
                } else {
                    throw new Error('Trình duyệt không hỗ trợ toàn màn hình');
                }
            } catch (error) {
                alert('Không thể bật chế độ toàn màn hình trên trình duyệt này.');
            }
        });
    }

    function setSessionState(open) {
        isOpen = Boolean(open);

        const badge = document.getElementById('attendance-session-badge');
        const badgeLabel = document.getElementById('attendance-session-label');
        const qrTitle = document.getElementById('attendance-qr-title');
        const qrDescription = document.getElementById('attendance-qr-description');
        const sessionLabel = document.getElementById('session-state-label');
        const toggleButton = document.getElementById('attendance-toggle-button');

        if (badge) {
            badge.classList.toggle('is-open', isOpen);
            badge.classList.toggle('is-closed', !isOpen);
        }
        if (badgeLabel) {
            badgeLabel.textContent = isOpen ? 'Đang mở điểm danh' : 'Đang đóng điểm danh';
        }
        if (qrTitle) {
            qrTitle.textContent = isOpen ? 'Mã QR đang hoạt động' : 'Mã QR đã tạo (Chưa mở phiên)';
        }
        if (qrDescription) {
            qrDescription.textContent = isOpen
                ? 'Sinh viên quét mã QR này để tự động điểm danh. Hệ thống chỉ ghi nhận những tài khoản có trong danh sách đăng ký sự kiện.'
                : 'Mã QR đã sẵn sàng. Nhấn Mở điểm danh để bắt đầu tiếp nhận lượt quét QR từ người tham gia.';
        }
        if (sessionLabel) {
            sessionLabel.textContent = isOpen ? 'ĐANG MỞ' : 'ĐANG ĐÓNG';
        }
        if (toggleButton) {
            toggleButton.textContent = isOpen ? 'Đóng điểm danh' : 'Mở điểm danh';
        }
    }

    function renderCheckedInRows(list) {
        const emptyBox = document.getElementById('checked-in-empty');
        const tableWrap = document.getElementById('checked-in-table-wrap');
        const tbody = document.getElementById('checked-in-tbody');
        if (!tbody || !emptyBox || !tableWrap) return;

        if (!list.length) {
            emptyBox.hidden = false;
            tableWrap.hidden = true;
            tbody.replaceChildren();
            return;
        }

        emptyBox.hidden = true;
        tableWrap.hidden = false;

        const rows = list.map(function (item, idx) {
            const tr = document.createElement('tr');

            const tdIdx = document.createElement('td');
            tdIdx.textContent = String(idx + 1);

            const tdName = document.createElement('td');
            tdName.className = 'fw-semibold';
            tdName.textContent = item.name || 'Không rõ';

            const tdMssv = document.createElement('td');
            tdMssv.textContent = item.mssv || '—';

            const tdEmail = document.createElement('td');
            tdEmail.className = 'text-muted';
            tdEmail.textContent = item.email || '—';

            const tdMethod = document.createElement('td');
            const badge = document.createElement('span');
            badge.className = item.methodCode === 'MANUAL' ? 'badge bg-secondary' : 'badge bg-success';
            badge.textContent = item.method || (item.methodCode === 'MANUAL' ? 'Thủ công' : 'Tự quét QR');
            tdMethod.appendChild(badge);

            const tdTime = document.createElement('td');
            tdTime.textContent = item.checkedInAt || '—';

            tr.append(tdIdx, tdName, tdMssv, tdEmail, tdMethod, tdTime);
            return tr;
        });

        tbody.replaceChildren(...rows);
    }

    function renderPendingRows(list) {
        const emptyBox = document.getElementById('pending-empty');
        const tableWrap = document.getElementById('pending-table-wrap');
        const tbody = document.getElementById('pending-tbody');
        if (!tbody || !emptyBox || !tableWrap) return;

        if (!list.length) {
            emptyBox.hidden = false;
            tableWrap.hidden = true;
            tbody.replaceChildren();
            return;
        }

        emptyBox.hidden = true;
        tableWrap.hidden = false;

        const rows = list.map(function (item, idx) {
            const tr = document.createElement('tr');

            const tdIdx = document.createElement('td');
            tdIdx.textContent = String(idx + 1);

            const tdName = document.createElement('td');
            tdName.className = 'fw-semibold';
            tdName.textContent = item.name || 'Không rõ';

            const tdMssv = document.createElement('td');
            tdMssv.textContent = item.mssv || '—';

            const tdEmail = document.createElement('td');
            tdEmail.className = 'text-muted';
            tdEmail.textContent = item.email || '—';

            const tdAction = document.createElement('td');
            tdAction.className = 'text-end';

            if (item.manualUrl) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = item.manualUrl;
                form.className = 'd-inline';

                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = csrfToken;

                const btn = document.createElement('button');
                btn.type = 'submit';
                btn.className = 'btn btn-sm btn-outline-success';
                btn.textContent = 'Xác nhận có mặt';

                form.append(tokenInput, btn);
                tdAction.appendChild(form);
            } else {
                tdAction.textContent = 'Không có thao tác';
            }

            tr.append(tdIdx, tdName, tdMssv, tdEmail, tdAction);
            return tr;
        });

        tbody.replaceChildren(...rows);
    }

    async function refreshAttendance() {
        if (isRefreshing) return;
        isRefreshing = true;

        try {
            const response = await fetch(dataUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('Không thể tải dữ liệu điểm danh (HTTP ' + response.status + ')');
            }

            const payload = await response.json();
            if (!payload.stats || !Array.isArray(payload.checkedInList) || !Array.isArray(payload.pendingList)) {
                throw new Error('Dữ liệu điểm danh trả về không đúng định dạng');
            }

            setSessionState(payload.isOpen);
            document.getElementById('stat-checked-in').textContent = payload.stats.checkedIn ?? 0;
            document.getElementById('stat-qr-self').textContent = payload.stats.qrSelf ?? 0;
            document.getElementById('stat-manual').textContent = payload.stats.manual ?? 0;
            document.getElementById('stat-registered').textContent = payload.stats.totalRegistered ?? 0;
            document.getElementById('session-total-registered').textContent =
                (payload.stats.totalRegistered ?? 0) + ' người';

            renderCheckedInRows(payload.checkedInList);
            renderPendingRows(payload.pendingList);
        } catch (error) {
            console.error('Lỗi tải dữ liệu điểm danh:', error);
        } finally {
            isRefreshing = false;
        }
    }

    const refreshBtn = document.getElementById('btn-refresh-roster');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', refreshAttendance);
    }

    // Đồng bộ cả trạng thái phiên và hai danh sách, kể cả khi phiên đang đóng.
    refreshAttendance();
    window.setInterval(refreshAttendance, 4000);
});</script>
@endpush
