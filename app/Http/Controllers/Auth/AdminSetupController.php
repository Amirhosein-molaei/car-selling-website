<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminSetupController extends Controller
{
    /**
     * First login of an admin: complete name, national code and password.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $userId = $request->session()->get('admin_setup_user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (! $user || ! $user->isAdmin()) {
            $request->session()->forget('admin_setup_user_id');

            return redirect()->route('login');
        }

        if ($user->hasAdminProfile()) {
            return redirect()->route('login.password');
        }

        return view('home.admin-setup', ['user' => $user]);
    }

    /**
     * Save the admin profile and log the admin in.
     */
    public function store(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('admin_setup_user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (! $user || ! $user->isAdmin()) {
            $request->session()->forget('admin_setup_user_id');

            return redirect()->route('login');
        }

        $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'national_code' => ['required', 'digits:10', Rule::unique('users', 'national_code')->ignore($user->id)],
            'password' => ['required', 'confirmed', Password::min(10)->mixedCase()->numbers()->symbols()],
        ], [
            'first_name.required' => 'نام را وارد کن.',
            'last_name.required' => 'نام خانوادگی را وارد کن.',
            'national_code.required' => 'کد ملی را وارد کن.',
            'national_code.digits' => 'کد ملی باید ۱۰ رقم باشد.',
            'national_code.unique' => 'این کد ملی قبلاً ثبت شده است.',
            'password.required' => 'رمز عبور را وارد کن.',
            'password.confirmed' => 'تکرار رمز عبور برابر نیست.',
            'password.min' => 'رمز عبور باید حداقل ۱۰ کاراکتر باشد.',
            'password.mixed' => 'رمز عبور باید حروف بزرگ و کوچک داشته باشد.',
            'password.numbers' => 'رمز عبور باید حداقل یک عدد داشته باشد.',
            'password.symbols' => 'رمز عبور باید حداقل یک علامت مثل ! یا @ داشته باشد.',
        ]);

        $user->update([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'national_code' => $request->input('national_code'),
            'password' => $request->input('password'),
            'name' => trim($request->input('first_name').' '.$request->input('last_name')),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('admin_setup_user_id');

        return redirect()->route('admin.dashboard');
    }
}
