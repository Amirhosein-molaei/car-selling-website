<?php

use App\Models\Admin;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin setup page needs the OTP step first', function () {
    $this->get('/admin/setup')->assertRedirect(route('login'));
});

test('admin setup rejects a weak password', function () {
    $admin = User::factory()->create(['phone' => '09120000003', 'name' => null]);
    Admin::create(['user_id' => $admin->id]);

    $this->post('/login', ['phone' => '09120000003']);
    $otp = OtpCode::where('phone', '09120000003')->latest('id')->first();
    $this->post('/login/verify', ['code' => $otp->code]);

    $this->from('/admin/setup')
        ->post('/admin/setup', [
            'first_name' => 'Sara',
            'last_name' => 'Ahmadi',
            'national_code' => '1234567892',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ])
        ->assertRedirect('/admin/setup')
        ->assertSessionHasErrors('password');

    $this->assertGuest();
    expect($admin->fresh()->hasAdminProfile())->toBeFalse();
});

test('admin setup saves the profile and logs the admin in', function () {
    $admin = User::factory()->create(['phone' => '09120000004', 'name' => null]);
    Admin::create(['user_id' => $admin->id]);

    $this->post('/login', ['phone' => '09120000004']);
    $otp = OtpCode::where('phone', '09120000004')->latest('id')->first();
    $this->post('/login/verify', ['code' => $otp->code]);

    $this->post('/admin/setup', [
        'first_name' => 'Sara',
        'last_name' => 'Ahmadi',
        'national_code' => '1234567893',
        'password' => 'Strong#Pass1',
        'password_confirmation' => 'Strong#Pass1',
    ])->assertRedirect(route('admin.dashboard'));

    $admin->refresh();

    $this->assertAuthenticatedAs($admin);
    expect($admin->first_name)->toBe('Sara');
    expect($admin->last_name)->toBe('Ahmadi');
    expect($admin->national_code)->toBe('1234567893');
    expect($admin->hasAdminProfile())->toBeTrue();
    expect(Hash::check('Strong#Pass1', $admin->password))->toBeTrue();
});
