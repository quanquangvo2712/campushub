@extends('layouts.main')

@section('title', 'Tự Quét QR Điểm danh | UniClub')

@section('content')
<div class="container py-4 qr-scanner-page" style="max-width: 720px;">
    <div class="card border-0 shadow-sm rounded-3 qr-scanner-page">
        <div class="card-body p-4">
            <div class="mb-3">
                <div class="eyebrow">UNICLUB <span>/</span> ĐIỂM DANH SINH VIÊN</div>
                <h1 class="h4 fw-bold mb-1">Tự Quét Mã QR Sự Kiện</h1>
                <p class="text-muted small mb-0">
                    Hướng camera vào mã QR đang trình chiếu tại sự kiện, hoặc dán đường dẫn điểm danh nếu thiết bị không có camera.
                </p>
            </div>

            <div class="bg-light rounded-3 p-3 mb-3 text-center qr-scanner-camera">
                <div id="qr-reader" style="max-width: 420px; margin: 0 auto;"></div>
                <div id="qr-scanner-status" class="small text-muted mt-2" role="status" aria-live="polite">
                    Đang khởi tạo camera...
                </div>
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
                           placeholder="Dán đường dẫn QR của sự kiện"
                           autocomplete="url"
                           required>
                    <div class="form-text">Chỉ chấp nhận đường dẫn điểm danh thuộc chính website UniClub đang mở.</div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm w-100" id="manual-qr-submit">
                        Điểm danh ngay
                    </button>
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
    const submitBtn = document.getElementById('manual-qr-submit');
    let hasNavigated = false;
    let scanner = null;

    function setStatus(message) {
        if (statusEl) statusEl.textContent = message;
    }

    function getValidQrUrl(rawText) {
        try {
            const value = String(rawText || '').trim();
            if (!value) return null;

            const url = new URL(value, window.location.origin);

            // Không cho phép QR chuyển người dùng sang website bên ngoài.
            if (url.origin !== window.location.origin || url.username || url.password) {
                return null;
            }

            // Hỗ trợ Laravel chạy ở domain gốc hoặc trong thư mục con (ví dụ /campushub/public).
            const isCheckInPath = /(?:^|\/)diem-danh\/qr\/[^/]+\/[^/]+\/?$/.test(url.pathname);
            if (!isCheckInPath) return null;

            return url;
        } catch (error) {
            return null;
        }
    }

    async function handleQrTarget(rawText) {
        if (hasNavigated) return false;

        const targetUrl = getValidQrUrl(rawText);
        if (!targetUrl) return false;

        hasNavigated = true;
        setStatus('Đã nhận diện mã QR. Đang chuyển đến trang điểm danh...');

        if (scanner) {
            try {
                await scanner.stop();
            } catch (error) {
                // Có thể scanner chưa chạy hoặc đã tự dừng; vẫn tiếp tục điều hướng.
            }
        }

        window.location.assign(targetUrl.href);
        return true;
    }

    if (manualForm) {
        manualForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            const targetUrl = getValidQrUrl(manualInput.value);
            if (!targetUrl) {
                setStatus('Đường dẫn không hợp lệ. Vui lòng dùng đúng link QR của sự kiện trên UniClub.');
                manualInput.focus();
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Đang chuyển...';
            }
            await handleQrTarget(targetUrl.href);
        });
    }

    if (typeof Html5Qrcode === 'undefined') {
        setStatus('Không tải được thư viện quét camera. Bạn có thể dán đường dẫn QR ở bên dưới.');
        return;
    }

    scanner = new Html5Qrcode('qr-reader');

    Html5Qrcode.getCameras().then(function (devices) {
        if (!devices || devices.length === 0) {
            setStatus('Không tìm thấy camera. Bạn có thể dán đường dẫn QR ở bên dưới.');
            return;
        }

        return scanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 240, height: 240 } },
            function (decodedText) {
                handleQrTarget(decodedText);
            },
            function () {
                // Bỏ qua lỗi đọc từng khung hình; thư viện sẽ tiếp tục quét.
            }
        ).then(function () {
            setStatus('Camera đã sẵn sàng. Đưa mã QR vào khung hình.');
        });
    }).catch(function (error) {
        console.warn('Không thể khởi động camera QR:', error);
        setStatus('Không thể truy cập camera (hãy cấp quyền camera hoặc dùng HTTPS). Bạn có thể dán link QR bên dưới.');
    });
});
</script>
@endpush
