<?php

namespace App\Http\Controllers\Api;

use App\Enums\NguoiDungTrangThai;
use App\Enums\NguoiDungVaiTro;
use App\Http\Controllers\Controller;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Http\Requests\ResendRegistrationOtpRequest;
use App\Http\Requests\VerifyRegistrationOtpRequest;
use App\Http\Resources\NguoiDungResource;
use App\Models\NguoiDung;
use App\Services\AuthService;
use App\Services\RegistrationOtpService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthApiController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    /**
     * Bước 1: Nhận dữ liệu đăng ký, gửi OTP. KHÔNG tạo tài khoản.
     */
    public function register(AuthRegisterRequest $request, RegistrationOtpService $otpService): JsonResponse
    {
        $otpService->sendOtp($request->validated());

        return response()->json([
            'message' => 'Mã xác minh đã được gửi đến email của bạn. Vui lòng kiểm tra hộp thư.',
            'requires_verification' => true,
            'email' => $request->validated('Email'),
        ]);
    }

    /**
     * Bước 2: Xác minh OTP và tạo tài khoản.
     */
    public function verifyRegistration(
        VerifyRegistrationOtpRequest $request,
        RegistrationOtpService $otpService,
    ): JsonResponse {
        $payload = $otpService->verify($request->validated('Email'), $request->validated('otp'));

        if ($payload === null) {
            return response()->json([
                'message' => 'Mã xác minh không đúng hoặc đã hết hạn.',
            ], 422);
        }

        $user = NguoiDung::query()->create([
            'TenTaiKhoan' => $payload['TenTaiKhoan'],
            'MatKhauHash' => $payload['password'],
            'MSSV'        => $payload['MSSV'],
            'HoTen'       => $payload['HoTen'],
            'SDT'         => $payload['SDT'] ?? null,
            'Email'       => $payload['Email'],
            'NgaySinh'    => $payload['NgaySinh'],
            'Khoa'        => $payload['Khoa'] ?? null,
            'Nganh'       => $payload['Nganh'] ?? null,
            'KhoaHoc'     => $payload['KhoaHoc'] ?? null,
            'VaiTro'      => NguoiDungVaiTro::USER,
            'TrangThai'   => NguoiDungTrangThai::HOAT_DONG,
        ]);

        return response()->json([
            'message' => 'Xác minh email thành công. Tài khoản đã được tạo, bạn có thể đăng nhập.',
            'user' => new NguoiDungResource($user),
            'redirect' => route('login'),
        ], 201);
    }

    /**
     * Gửi lại OTP.
     */
    public function resendOtp(ResendRegistrationOtpRequest $request, RegistrationOtpService $otpService): JsonResponse
    {
        $sent = $otpService->resend($request->validated('Email'));

        if (! $sent) {
            return response()->json([
                'message' => 'Phiên đăng ký đã hết hạn. Vui lòng đăng ký lại từ đầu.',
            ], 422);
        }

        return response()->json(['message' => 'Mã xác minh mới đã được gửi.']);
    }

    public function login(AuthLoginRequest $request): JsonResponse
    {
        try {
            $user = $this->authService->login(
                $request->string('identifier')->toString(),
                $request->string('password')->toString(),
                $request->boolean('remember'),
                $request->ip(),
            );
        } catch (AuthenticationException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $request->session()->regenerate();

        return response()->json([
            'message' => 'Đăng nhập thành công.',
            'user' => new NguoiDungResource($user),
            'redirect' => route('home'),
        ]);
    }

    public function me(): JsonResponse
    {
        $user = Auth::guard('web')->user();
        abort_if($user === null, 401, 'Bạn chưa đăng nhập.');

        return response()->json(['user' => new NguoiDungResource($user)]);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Đã đăng xuất.']);
    }
}