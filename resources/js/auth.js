// resources/js/auth.js

const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function showMessage(el, message) {
    if (!el) return;
    el.textContent = message;
    el.hidden = false;
}

function clearMessage(el) {
    if (!el) return;
    el.hidden = true;
    el.textContent = '';
}

function pickErrorMessage(data) {
    if (data?.message) return data.message;
    if (data?.errors) {
        const first = Object.values(data.errors)[0];
        if (Array.isArray(first) && first.length) return first[0];
    }
    return 'Đã có lỗi xảy ra. Vui lòng thử lại.';
}

async function postFormData(url, formData) {
    const res = await fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: formData,
    });
    let data = {};
    try { data = await res.json(); } catch { /* ignore */ }
    return { ok: res.ok, status: res.status, data };
}

async function postJson(url, body) {
    const res = await fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify(body),
    });
    let data = {};
    try { data = await res.json(); } catch { /* ignore */ }
    return { ok: res.ok, status: res.status, data };
}

// Toggle hiện/ẩn mật khẩu (dùng cho mọi trang)
document.addEventListener('click', (e) => {
    const btn = e.target.closest('.auth-password-toggle');
    if (!btn) return;
    const input = btn.parentElement?.querySelector('input');
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
});

// Form đăng nhập / đăng ký
document.querySelectorAll('[data-auth-form]').forEach((form) => {
    const endpoint = form.dataset.endpoint;
    const formType = form.dataset.formType;
    const messageEl = document.querySelector('[data-auth-message]');
    const submitLabel = form.querySelector('[data-submit-label]');
    const submitBtn = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearMessage(messageEl);

        if (!form.reportValidity()) return;

        const originalLabel = submitLabel?.textContent ?? '';
        if (submitLabel) submitLabel.textContent = 'Đang xử lý...';
        if (submitBtn) submitBtn.disabled = true;

        try {
            const { ok, data } = await postFormData(endpoint, new FormData(form));

            if (!ok) {
                showMessage(messageEl, pickErrorMessage(data));
                return;
            }

            // Đăng ký → chuyển sang trang nhập OTP
            if (formType === 'register' && data.requires_verification && data.email) {
                window.location.href =
                    `/xac-minh-email?email=${encodeURIComponent(data.email)}`;
                return;
            }

            // Đăng nhập → chuyển theo server trả về
            if (formType === 'login' && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            if (data.redirect) {
                window.location.href = data.redirect;
            }
        } catch {
            showMessage(messageEl, 'Không thể kết nối máy chủ. Vui lòng thử lại.');
        } finally {
            if (submitLabel) submitLabel.textContent = originalLabel;
            if (submitBtn) submitBtn.disabled = false;
        }
    });
});

// Form nhập OTP
document.querySelectorAll('[data-otp-form]').forEach((form) => {
    const verifyEndpoint = form.dataset.verifyEndpoint;
    const resendEndpoint = form.dataset.resendEndpoint;
    const messageEl = document.querySelector('[data-auth-message]');
    const submitLabel = form.querySelector('[data-submit-label]');
    const submitBtn = form.querySelector('button[type="submit"]');
    const resendBtn = document.querySelector('[data-resend-otp]');
    const resendStatus = document.querySelector('[data-resend-status]');
    const emailInput = form.querySelector('input[name="Email"]');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearMessage(messageEl);
        if (!form.reportValidity()) return;

        const originalLabel = submitLabel?.textContent ?? '';
        if (submitLabel) submitLabel.textContent = 'Đang xác minh...';
        if (submitBtn) submitBtn.disabled = true;

        try {
            const { ok, data } = await postFormData(verifyEndpoint, new FormData(form));

            if (!ok) {
                showMessage(messageEl, pickErrorMessage(data));
                return;
            }

            // Thành công → về trang đăng nhập kèm cờ ?registered=1
            const redirect = data.redirect
                ? data.redirect + (data.redirect.includes('?') ? '&' : '?') + 'registered=1'
                : '/dang-nhap?registered=1';
            window.location.href = redirect;
        } catch {
            showMessage(messageEl, 'Không thể kết nối máy chủ. Vui lòng thử lại.');
        } finally {
            if (submitLabel) submitLabel.textContent = originalLabel;
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    if (resendBtn && resendEndpoint && emailInput) {
        resendBtn.addEventListener('click', async () => {
            if (resendBtn.disabled) return;
            resendBtn.disabled = true;
            if (resendStatus) resendStatus.textContent = '';

            const cooldown = parseInt(resendBtn.dataset.cooldown ?? '60', 10);
            let remaining = cooldown;
            const originalText = resendBtn.textContent;
            resendBtn.textContent = `Gửi lại (${remaining}s)`;

            const timer = setInterval(() => {
                remaining--;
                if (remaining <= 0) {
                    clearInterval(timer);
                    resendBtn.disabled = false;
                    resendBtn.textContent = originalText;
                } else {
                    resendBtn.textContent = `Gửi lại (${remaining}s)`;
                }
            }, 1000);

            try {
                const { ok, data } = await postJson(resendEndpoint, {
                    Email: emailInput.value,
                });
                if (resendStatus) {
                    resendStatus.textContent = ok
                        ? (data.message ?? 'Đã gửi lại mã.')
                        : pickErrorMessage(data);
                }
            } catch {
                if (resendStatus) {
                    resendStatus.textContent =
                        'Không thể gửi lại. Vui lòng thử lại.';
                }
            }
        });
    }
});