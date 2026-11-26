@extends('layouts.main')

@section('title', 'Tự Quét QR Điểm danh | UniClub')

@section('content')
<div class="container py-4" style="max-width: 720px;">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <div class="mb-3">
                <div class="eyebrow">UNICLUB <span>/</span> ĐIỂM DANH SINH VIÊN</div>
                <h1 class="h4 fw-bold mb-1">Tự Quét Mã QR Sự Kiện</h1>
                <p class="text-muted small mb-0">
                    Hướng camera vào mã QR đang trình chiếu tại sự kiện, hoặc dán đường dẫn điểm danh nếu thiết bị không có camera.
                </p>
            </div>

            <div class="bg-light rounded-3 p-3 mb-3 text-center">
                <div id="qr-reader" style="max-width: 420px; margin: 0 auto;"></div>
                <div id="qr-scanner-status" class="small text-muted mt-2">Đang khởi tạo camera...</div>
            </div>

            <hr class="my-3">

            <form id="manual-qr-form" class="row g-2 align-items-end">
                <div class="col-md-9">
                    <label for="manual-qr-url" class="form-label small fw-semibold mb-1">
                        Hoặc dán đường dẫn từ mã QR
                    </label>
                    <input type="url"
                           class="form-control form-control-sm"
                           id="manual-qr-url"
                           placeholder="http://127.0.0.1:8000/diem-danh/qr/1/..."
                           required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Điểm danh ngay</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusEl = document.getElementById('qr-scanner-status');
    const manualForm = document.getElementById('manual-qr-form');
    const manualInput = document.getElementById('manual-qr-url');

    function handleQrTarget(rawText) {
        try {
            const url = new URL(rawText, window.location.origin);
            if (url.origin === window.location.origin && url.pathname.startsWith('/diem-danh/qr/')) {
                window.location.href = url.href;
                return true;
            }
        } catch (e) {
            // URL không hợp lệ
        }
        return false;
    }

    if (manualForm) {
        manualForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!handleQrTarget(manualInput.value.trim())) {
                alert('Đường dẫn QR không thuộc hệ thống điểm danh của UniClub.');
            }
        });
    }

    if (typeof Html5Qrcode !== 'undefined') {
        const html5QrCode = new Html5Qrcode('qr-reader');
        Html5Qrcode.getCameras().then(function (devices) {
            if (!devices || !devices.length) {
                statusEl.textContent = 'Không tìm thấy camera. Bạn có thể dán đường dẫn QR ở ô bên dưới.';
                return;
            }
            html5QrCode.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                function (decodedText) {
                    if (handleQrTarget(decodedText)) {
                        html5QrCode.stop().catch(() => {});
                    }
                }
            ).then(function () {
                statusEl.textContent = 'Camera đã sẵn sàng. Đưa mã QR vào khung hình.';
            }).catch(function () {
                statusEl.textContent = 'Không thể truy cập camera (cần cấp quyền hoặc HTTPS). Bạn có thể dán link QR ở ô bên dưới.';
            });
        }).catch(function () {
            statusEl.textContent = 'Không tìm thấy camera trên thiết bị. Bạn có thể dán link QR ở ô bên dưới.';
        });
    } else {
        statusEl.textContent = 'Không tải được thư viện quét camera. Vui lòng dán đường dẫn QR ở ô bên dưới.';
    }
});
</script>
@endpush
