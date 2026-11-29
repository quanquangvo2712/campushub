document.querySelectorAll('[data-auth-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const message = document.querySelector('[data-auth-message]');
        const submitButton = form.querySelector('[type="submit"]');
        const submitLabel = form.querySelector('[data-submit-label]');
        const originalLabel = submitLabel.textContent;
        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());
        payload.remember = formData.has('remember');
        delete payload.terms;

        message.hidden = true;
        message.textContent = '';
        submitButton.disabled = true;
        submitLabel.textContent = 'Đang xử lý...';

        try {
            const response = await fetch(form.dataset.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json();

            if (!response.ok) {
                const firstError = Object.values(result.errors ?? {})[0]?.[0];
                throw new Error(firstError ?? result.message ?? 'Không thể xử lý yêu cầu. Vui lòng thử lại.');
            }

            // Đăng ký thường: chuyển sang trang nhập OTP
            if (form.dataset.formType === 'register' && result.requires_verification) {
                const verifyUrl = new URL('/xac-minh-email', window.location.origin);
                verifyUrl.searchParams.set('email', result.email);
                window.location.assign(verifyUrl);
                return;
            }

            if (form.dataset.formType === 'register') {
                const loginUrl = new URL(result.redirect, window.location.origin);
                loginUrl.searchParams.set('registered', '1');
                loginUrl.searchParams.set('identifier', payload.TenTaiKhoan);
                window.location.assign(loginUrl);
                return;
            }

            if (form.dataset.formType === 'forgot-password') {
                const resetUrl = new URL('/dat-lai-mat-khau', window.location.origin);
                resetUrl.searchParams.set('email', payload.Email);
                window.location.assign(resetUrl);
                return;
            }

            window.location.assign(result.redirect);
        } catch (error) {
            message.textContent = error.message;
            message.hidden = false;
        } finally {
            submitButton.disabled = false;
            submitLabel.textContent = originalLabel;
        }
    });
});

// OTP form
document.querySelectorAll('[data-otp-form]').forEach((form) => {
    const message = document.querySelector('[data-auth-message]');
    const submitButton = form.querySelector('[type="submit"]');
    const submitLabel = form.querySelector('[data-submit-label]');
    const resendButton = document.querySelector('[data-resend-otp]');
    const resendStatus = document.querySelector('[data-resend-status]');
    const emailInput = form.querySelector('input[name="Email"]');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const originalLabel = submitLabel.textContent;
        const payload = Object.fromEntries(new FormData(form).entries());

        message.hidden = true;
        message.textContent = '';
        submitButton.disabled = true;
        submitLabel.textContent = 'Đang xác minh...';

        try {
            const response = await fetch(form.dataset.verifyEndpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json();

            if (!response.ok) {
                const firstError = Object.values(result.errors ?? {})[0]?.[0];
                throw new Error(firstError ?? result.message ?? 'Xác minh thất bại. Vui lòng thử lại.');
            }

            window.location.assign(result.redirect ?? '/dang-nhap?registered=1');
        } catch (error) {
            message.textContent = error.message;
            message.hidden = false;
            submitButton.disabled = false;
            submitLabel.textContent = originalLabel;
        }
    });

    if (resendButton) {
        let cooldownTimer = null;

        resendButton.addEventListener('click', async () => {
            if (resendButton.disabled) return;

            message.hidden = true;
            message.textContent = '';
            resendStatus.textContent = '';

            const totalSeconds = parseInt(resendButton.dataset.cooldown ?? '60', 10);
            let remaining = totalSeconds;

            resendButton.disabled = true;
            resendButton.textContent = `Gửi lại (${remaining}s)`;

            cooldownTimer = setInterval(() => {
                remaining -= 1;
                if (remaining <= 0) {
                    clearInterval(cooldownTimer);
                    cooldownTimer = null;
                    resendButton.disabled = false;
                    resendButton.textContent = 'Gửi lại';
                } else {
                    resendButton.textContent = `Gửi lại (${remaining}s)`;
                }
            }, 1000);

            try {
                const response = await fetch(form.dataset.resendEndpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ Email: emailInput.value }),
                });
                const result = await response.json();

                if (!response.ok) {
                    const firstError = Object.values(result.errors ?? {})[0]?.[0];
                    throw new Error(firstError ?? result.message ?? 'Không thể gửi lại mã.');
                }

                resendStatus.textContent = result.message ?? 'Đã gửi lại mã xác minh.';
            } catch (error) {
                if (cooldownTimer) {
                    clearInterval(cooldownTimer);
                    cooldownTimer = null;
                }

                // KIỂM TRA NẾU PHIÊN HẾT HẠN -> XÓA DÒNG CHỮ CŨ, HIỆN LỖI MỚI
                if (error.message.includes('hết hạn') || error.message.includes('đăng ký lại')) {
                    const parent = resendButton.closest('.auth-switch');
                    if (parent) {
                        parent.innerHTML = `<span style="color: #ef4444; font-weight: 500;">${error.message}</span> <a href="/dang-ky" style="color: #2563eb; text-decoration: underline; white-space: nowrap;">Đăng ký lại</a>`;
                    }
                } else {
                    // Lỗi thông thường (ví dụ chưa hết cooldown 60s)
                    resendStatus.textContent = error.message;
                    resendButton.disabled = false;
                    resendButton.textContent = 'Gửi lại';
                }
            }
        });
    }
});

// ===== Reset password flow (2 bước) =====

// Bước 1: xác minh OTP
document.querySelectorAll('[data-verify-reset-otp-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const message = document.querySelector('[data-auth-message]');
        const submitButton = form.querySelector('[type="submit"]');
        const submitLabel = form.querySelector('[data-submit-label]');
        const originalLabel = submitLabel.textContent;
        const payload = Object.fromEntries(new FormData(form).entries());

        message.hidden = true;
        message.textContent = '';
        submitButton.disabled = true;
        submitLabel.textContent = 'Đang xác minh...';

        try {
            const response = await fetch(form.dataset.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json();

            if (!response.ok) {
                const firstError = Object.values(result.errors ?? {})[0]?.[0];
                throw new Error(firstError ?? result.message ?? 'Xác minh thất bại.');
            }

            // Chuyển sang bước 2
            const verifyStep = document.querySelector('[data-reset-step="verify"]');
            const passwordStep = document.querySelector('[data-reset-step="password"]');
            if (verifyStep) verifyStep.hidden = true;
            if (passwordStep) {
                passwordStep.hidden = false;
                passwordStep.querySelector('input[name="password"]')?.focus();
            }
        } catch (error) {
            message.textContent = error.message;
            message.hidden = false;
        } finally {
            submitButton.disabled = false;
            submitLabel.textContent = originalLabel;
        }
    });
});

// Bước 2: đổi mật khẩu
document.querySelectorAll('[data-reset-password-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const message = document.querySelector('[data-auth-message]');
        const submitButton = form.querySelector('[type="submit"]');
        const submitLabel = form.querySelector('[data-submit-label]');
        const originalLabel = submitLabel.textContent;
        const payload = Object.fromEntries(new FormData(form).entries());

        message.hidden = true;
        message.textContent = '';
        submitButton.disabled = true;
        submitLabel.textContent = 'Đang xử lý...';

        try {
            const response = await fetch(form.dataset.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json();

            if (!response.ok) {
                const firstError = Object.values(result.errors ?? {})[0]?.[0];
                throw new Error(firstError ?? result.message ?? 'Đặt lại mật khẩu thất bại.');
            }

            window.location.assign(result.redirect ?? '/dang-nhap?reset=1');
        } catch (error) {
            message.textContent = error.message;
            message.hidden = false;
            submitButton.disabled = false;
            submitLabel.textContent = originalLabel;
        }
    });
});

// Nút "Gửi lại" OTP trong flow đặt lại mật khẩu
// Nút "Gửi lại" OTP trong flow đặt lại mật khẩu
document.querySelectorAll('[data-resend-reset-otp]').forEach((button) => {
    let cooldownTimer = null;
    const statusEl = button.parentElement.querySelector('[data-resend-status]');

    // Hàm xử lý đếm ngược
    const startCooldown = (seconds) => {
        let remaining = seconds;
        button.disabled = true;
        button.textContent = `Gửi lại (${remaining}s)`;

        if (cooldownTimer) clearInterval(cooldownTimer);

        cooldownTimer = setInterval(() => {
            remaining -= 1;
            if (remaining <= 0) {
                clearInterval(cooldownTimer);
                cooldownTimer = null;
                button.disabled = false;
                button.textContent = 'Gửi lại';
            } else {
                button.textContent = `Gửi lại (${remaining}s)`;
            }
        }, 1000);
    };

    button.addEventListener('click', async () => {
        if (button.disabled) return;

        // Trạng thái chờ khi đang gọi API (chưa đếm ngược)
        button.disabled = true;
        button.textContent = 'Đang gửi...';
        if (statusEl) {
            statusEl.textContent = '';
            statusEl.style.color = 'inherit';
        }

        try {
            const response = await fetch(button.dataset.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ Email: button.dataset.email }),
            });
            const result = await response.json();

            if (!response.ok) {
                const firstError = Object.values(result.errors ?? {})[0]?.[0];
                throw new Error(firstError ?? result.message ?? 'Không thể gửi lại mã.');
            }

            // ✅ API THÀNH CÔNG -> Bắt đầu đếm ngược
            if (statusEl) {
                statusEl.textContent = result.message ?? 'Đã gửi lại mã xác minh.';
                statusEl.style.color = '#10b981'; // Màu xanh lá
            }
            startCooldown(parseInt(button.dataset.cooldown ?? '60', 10));

        } catch (error) {
            // ❌ API LỖI
            if (error.message.includes('chờ ít nhất') || error.message.includes('Vui lòng chờ')) {
                // Nếu lỗi do chưa hết thời gian chờ (Cooldown từ lần gửi trước), 
                // ta vẫn bắt đầu đếm ngược 60s để người dùng biết phải chờ
                startCooldown(60);
            } else {
                // Các lỗi khác thì trả lại nút bấm bình thường
                button.disabled = false;
                button.textContent = 'Gửi lại';
            }

            if (error.message.includes('hết hạn') || error.message.includes('bắt đầu lại')) {
                const parent = button.closest('.auth-switch');
                if (parent) {
                    parent.innerHTML = `<span style="color:#ef4444;font-weight:500;">${error.message}</span> <a href="/quen-mat-khau" style="color:#2563eb;text-decoration:underline;white-space:nowrap;">Bắt đầu lại</a>`;
                }
            } else if (statusEl) {
                // Hiển thị lỗi đỏ ngay cạnh nút
                statusEl.textContent = error.message;
                statusEl.style.color = '#ef4444';
            }
        }
    });
});

document.querySelectorAll('.auth-password-toggle').forEach((button) => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('input');
        const showingPassword = input.type === 'password';
        input.type = showingPassword ? 'text' : 'password';
        button.setAttribute('aria-label', showingPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
    });
});