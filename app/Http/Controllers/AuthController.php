<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user()->load('role');

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan.'])->onlyInput('email');
            }

            if ($user->role && !$user->role->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Role ' . $user->role->name . ' sedang dinonaktifkan oleh Superadmin.'])->onlyInput('email');
            }

            $remember = $request->boolean('remember');
            Auth::logout();

            session([
                '2fa_user_id' => $user->id,
                '2fa_remember' => $remember,
            ]);

            return redirect()->route('login.2fa');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function show2fa()
    {
        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        $existingSecret = TotpService::getUserSecret($user->id);
        $isSetup = false;
        $secret = $existingSecret;
        $qrUrl = null;

        if (!$existingSecret) {
            $isSetup = true;
            $secret = session('2fa_pending_secret') ?: TotpService::generateSecret();
            session(['2fa_pending_secret' => $secret]);
            $otpAuthUrl = TotpService::getOtpAuthUrl($user->email, $secret);
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($otpAuthUrl);
        }

        return view('auth.2fa', [
            'email' => $user->email,
            'isSetup' => $isSetup,
            'secret' => $secret,
            'qrUrl' => $qrUrl,
        ]);
    }

    public function verify2fa(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi 2FA telah berakhir. Silakan login kembali.']);
        }

        $existingSecret = TotpService::getUserSecret((int) $userId);
        $secret = $existingSecret ?: session('2fa_pending_secret');

        if (!$secret) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi 2FA tidak valid. Silakan login kembali.']);
        }

        if (!TotpService::verifyCode($secret, $request->otp)) {
            return back()->withErrors(['otp' => 'Kode Google Authenticator tidak sesuai atau sudah kedaluwarsa.']);
        }

        if (!$existingSecret) {
            TotpService::saveUserSecret((int) $userId, $secret);
        }

        $remember = (bool) session('2fa_remember', false);
        session()->forget(['2fa_user_id', '2fa_remember', '2fa_pending_secret']);

        Auth::loginUsingId($userId, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
