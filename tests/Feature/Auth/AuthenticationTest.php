<?php

use App\Models\Admin;
use App\Models\OtpCode;
use App\Models\User;

test('login screen can be rendered', function () {
    $this->get('/login')->assertOk();
});

test('login rejects an invalid phone number', function () {
    $this->from('/login')
        ->post('/login', ['phone' => '12345'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('phone');

    $this->assertGuest();
});

test('normal users log in with an OTP code', function () {
    $this->post('/login', ['phone' => '09121234567'])
        ->assertRedirect(route('login.verify'));

    $otp = OtpCode::where('phone', '09121234567')->latest('id')->first();
    expect($otp)->not->toBeNull();

    $this->post('/login/verify', ['code' => $otp->code])
        ->assertRedirect(route('home'));

    $user = User::where('phone', '09121234567')->first();
    expect($user)->not->toBeNull();
    $this->assertAuthenticatedAs($user);
});

test('a wrong OTP code does not log the user in', function () {
    $this->post('/login', ['phone' => '09121234567']);

    $this->from('/login/verify')
        ->post('/login/verify', ['code' => '000000'])
        ->assertRedirect('/login/verify')
        ->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('admins with a profile log in with a password', function () {
    $admin = User::factory()->create([
        'phone' => '09120000000',
        'first_name' => 'Ali',
        'last_name' => 'Rezaei',
        'national_code' => '1234567890',
        'password' => 'Admin#Pass1',
    ]);
    Admin::create(['user_id' => $admin->id]);

    $this->post('/login', ['phone' => '09120000000'])
        ->assertRedirect(route('login.password'));

    $this->post('/login/password', ['password' => 'Admin#Pass1'])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

test('admins cannot log in with a wrong password', function () {
    $admin = User::factory()->create([
        'phone' => '09120000001',
        'first_name' => 'Ali',
        'last_name' => 'Rezaei',
        'national_code' => '1234567891',
        'password' => 'Admin#Pass1',
    ]);
    Admin::create(['user_id' => $admin->id]);

    $this->post('/login', ['phone' => '09120000001']);

    $this->from('/login/password')
        ->post('/login/password', ['password' => 'Wrong#Pass1'])
        ->assertRedirect('/login/password')
        ->assertSessionHasErrors('password');

    $this->assertGuest();
});

test('admins without a profile go to the setup page after the OTP code', function () {
    $admin = User::factory()->create(['phone' => '09120000002', 'name' => null]);
    Admin::create(['user_id' => $admin->id]);

    $this->post('/login', ['phone' => '09120000002'])
        ->assertRedirect(route('login.verify'));

    $otp = OtpCode::where('phone', '09120000002')->latest('id')->first();

    $this->post('/login/verify', ['code' => $otp->code])
        ->assertRedirect(route('admin.setup'));

    $this->assertGuest();
    $this->get('/admin/setup')->assertOk();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
