<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\NguoiDung;
use App\Services\AuthService;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthPageController extends Controller
{
    public function login(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function register(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function settings(): View|RedirectResponse
    {
        if (! Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        return view('auth.settings', ['user' => Auth::guard('web')->user()]);
    }

    public function updateSettings(ProfileUpdateRequest $request, ProfileService $profileService): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof NguoiDung, 403);

        $profileService->update($user, $request->validated());

        return redirect()->route('settings')->with('status', 'Thông tin cá nhân đã được cập nhật.');
    }

    public function logout(Request $request, AuthService $authService): RedirectResponse
    {
        $authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Bạn đã đăng xuất.');
    }
}
