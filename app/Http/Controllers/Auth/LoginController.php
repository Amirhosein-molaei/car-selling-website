<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(private OtpService $otp) {}

    /**
     * First step: ask for the phone number.
     */
    public function showPhone(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'home');
        }

        return view('home.login');
    }

    /**
     * Phone step. Normal users get an OTP code. Admins get a password prompt,
     * or an OTP code when they still have to complete their admin profile.
     */
    public function submitPhone(Request $request): RedirectResponse
    {
        $phone = OtpService::normalizePhone($request->input('phone'));

        if (! OtpService::isValidPhone($phone)) {
            return back()->withInput()->withErrors(['phone' => 'شماره موبایل معتبر نیست. نمونه: 09123456789']);
        }

        $user = User::where('phone', $phone)->first();

        if ($user && $user->isAdmin() && $user->hasAdminProfile()) {
            $request->session()->put('login_phone', $phone);
            $request->session()->forget(['login_intent', 'login_otp_id']);

            return redirect()->route('login.password');
        }

        $intent = $user && $user->isAdmin() ? 'admin-setup' : 'user';

        $otp = $this->otp->send($phone, $intent);

        $request->session()->put([
            'login_phone' => $phone,
            'login_intent' => $intent,
            'login_otp_id' => $otp->id,
        ]);

        return redirect()->route('login.verify');
    }

    /**
     * Password form for admins and super admins.
     */
    public function showPassword(Request $request): View|RedirectResponse
    {
        $phone = (string) $request->session()->get('login_phone', '');

        if ($phone === '') {
            return redirect()->route('login');
        }

        return view('home.login-password', compact('phone'));
    }

    /**
     * Password login for admins and super admins.
     */
    public function storePassword(Request $request): RedirectResponse
    {
        $phone = (string) $request->session()->get('login_phone', '');

        if ($phone === '') {
            return redirect()->route('login');
        }

        $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'رمز عبور را وارد کن.',
        ]);

        $user = User::where('phone', $phone)->first();

        if (! $user || ! $user->isAdmin() || ! $user->hasAdminProfile() || ! Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['password' => 'رمز عبور اشتباه است.'])->onlyInput();
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('login_phone');

        return redirect()->intended(route('admin.dashboard'));
    }
}
