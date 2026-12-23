<?php

use App\Models\User;

test('guests get a 404 on dashboard pages', function () {
    foreach (['/dashboard', '/dashboard/cars', '/dashboard/favorites', '/dashboard/cars/create'] as $url) {
        $this->get($url)->assertNotFound();
    }
});

test('the dashboard shows the phone number when the user has no name', function () {
    $user = User::factory()->create([
        'phone' => '09121112233',
        'first_name' => null,
        'last_name' => null,
    ]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('09121112233');
});

test('the dashboard shows the full name when it is set', function () {
    $user = User::factory()->create([
        'phone' => '09121112234',
        'first_name' => 'Nima',
        'last_name' => 'Karimi',
    ]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Nima Karimi');
});

test('profile information can be updated', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $response = $this->actingAs($user)->patch('/dashboard/profile', [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $user->refresh();

    expect($user->first_name)->toBe('Test');
    expect($user->last_name)->toBe('User');
    expect($user->name)->toBe('Test User');
    expect($user->email)->toBe('test@example.com');
    expect($user->email_verified_at)->toBeNull();
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->patch('/dashboard/profile', [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => $user->email,
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard'));

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('profile update validates the email address', function () {
    $user = User::factory()->create();

    $this->from('/dashboard')
        ->actingAs($user)
        ->patch('/dashboard/profile', ['email' => 'not-an-email'])
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors('email');
});

test('the profile pages are shown to logged in users', function () {
    $user = User::factory()->create();

    foreach (['/dashboard/cars', '/dashboard/favorites', '/dashboard/cars/create'] as $url) {
        $this->actingAs($user)->get($url)->assertOk();
    }
});
