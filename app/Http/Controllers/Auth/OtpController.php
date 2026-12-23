<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OtpController extends Controller
{
    public function __construct(private OtpService $otp) {}

    /**
     * OTP code form.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $phone = (string) $request->session()->get('login_phone', '');
        $intent = (string) $request->session()->get('login_intent', '');
        $otpId = $request->session()->get('login_otp_id');

        if ($phone === '' || $intent === '') {
            return redirect()->route('login');
        }

        $devCode = null;
        if (config('services.sms.driver', 'log') === 'log' && $otpId) {
            $devCode = OtpCode::find($otpId)?->code;
        }

        return view('home.verify-otp', [
            'phone' => $phone,
            'intent' => $intent,
            'devCode' => $devCode,
            'isAdminSetup' => $intent === 'admin-setup',
        ]);
    }

    /**
     * Verify the code and create the session.
     */
    public function verify(Request $request): RedirectResponse
    {
        $phone = (string) $request->session()->get('login_phone', '');
        $intent = (string) $request->session()->get('login_intent', '');

        if ($phone === '' || $intent === '') {
            return redirect()->route('login');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'کد تایید را وارد کن.',
            'code.digits' => 'کد تایید باید ۶ رقم باشد.',
        ]);

        $code = OtpService::normalizePhone($request->input('code'));

        if (! $this->otp->verify($phone, $intent, $code)) {
            return back()->withErrors(['code' => 'کد تایید درست نیست یا منقضی شده است.']);
        }

        if ($intent === 'admin-setup') {
            $user = User::where('phone', $phone)->first();

            if (! $user || ! $user->isAdmin()) {
                return redirect()->route('login')->withErrors(['phone' => 'دسترسی مدیریت برای این شماره وجود ندارد.']);
            }

            $request->session()->forget(['login_phone', 'login_intent', 'login_otp_id']);
            $request->session()->put('admin_setup_user_id', $user->id);

            return redirect()->route('admin.setup');
        }

        $user = User::firstOrCreate(['phone' => $phone]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget(['login_phone', 'login_intent', 'login_otp_id', 'admin_setup_user_id']);

        return redirect()->route('home');
    }

    /**
     * Send a new code.
     */
    public function resend(Request $request): RedirectResponse
    {
        $phone = (string) $request->session()->get('login_phone', '');
        $intent = (string) $request->session()->get('login_intent', '');

        if ($phone === '' || $intent === '') {
            return redirect()->route('login');
        }

        if (! $this->otp->canResend($phone, $intent)) {
            return back()->withErrors(['code' => 'کمی صبر کن و بعد دوباره درخواست کد بده.']);
        }

        $otp = $this->otp->send($phone, $intent);
        $request->session()->put('login_otp_id', $otp->id);

        return back()->with('success', 'کد تایید دوباره ارسال شد.');
    }

    /**
     * Go back to the phone step.
     */
    public function changePhone(Request $request): RedirectResponse
    {
        $request->session()->forget(['login_phone', 'login_intent', 'login_otp_id']);

        return redirect()->route('login');
    }
}
