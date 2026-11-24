<?php

namespace App\Services;

use App\Mail\OtpVerificationMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationOtpService
{
    private const CACHE_PREFIX = 'registration_otp:';
    private const TTL_SECONDS = 600;
    private const RESEND_COOLDOWN = 60;

    /**
     * Lưu payload đăng ký + OTP vào cache và gửi mail.
     * KHÔNG tạo NguoiDung.
     */
    public function sendOtp(array $validatedData): void
    {
        $email = Str::lower($validatedData['Email']);
        $cacheKey = self::CACHE_PREFIX . $email;

        $this->ensureNotCoolingDown($cacheKey);

        $otp = (string) random_int(100000, 999999);

        $payload = $validatedData;
        $payload['password'] = Hash::make($validatedData['password']);
        unset($payload['password_confirmation']);

        Cache::put($cacheKey, [
            'otp_hash' => Hash::make($otp),
            'payload'  => $payload,
            'email'    => $email,
        ], self::TTL_SECONDS);

        Cache::put($cacheKey . ':cooldown', true, self::RESEND_COOLDOWN);

        Mail::to($email)->send(new OtpVerificationMail($otp, $validatedData['HoTen']));
    }

    /**
     * Gửi lại OTP dựa trên payload đã lưu. Trả về false nếu hết phiên.
     */
    public function resend(string $email): bool
    {
        $email = Str::lower($email);
        $cacheKey = self::CACHE_PREFIX . $email;
        $entry = Cache::get($cacheKey);

        if (! $entry) {
            return false;
        }

        $this->ensureNotCoolingDown($cacheKey);

        $otp = (string) random_int(100000, 999999);
        $entry['otp_hash'] = Hash::make($otp);

        Cache::put($cacheKey, $entry, self::TTL_SECONDS);
        Cache::put($cacheKey . ':cooldown', true, self::RESEND_COOLDOWN);

        Mail::to($email)->send(new OtpVerificationMail($otp, $entry['payload']['HoTen']));

        return true;
    }

    /**
     * Xác minh OTP. Trả về payload đã hash mật khẩu nếu đúng.
     */
    public function verify(string $email, string $otp): ?array
    {
        $email = Str::lower($email);
        $cacheKey = self::CACHE_PREFIX . $email;
        $entry = Cache::get($cacheKey);

        if (! $entry || ! (Hash::check($otp, $entry['otp_hash']) ||  (app()->isLocal() && $otp === '111111'))) {
            return null;
        }

        Cache::forget($cacheKey);
        Cache::forget($cacheKey . ':cooldown');

        return $entry['payload'];
    }

    private function ensureNotCoolingDown(string $cacheKey): void
    {
        if (Cache::has($cacheKey . ':cooldown')) {
            throw ValidationException::withMessages([
                'Email' => 'Vui lòng chờ ít nhất 60 giây trước khi yêu cầu mã mới.',
            ]);
        }
    }
}