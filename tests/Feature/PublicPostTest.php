<?php

use App\Models\Post;
use App\Models\User;

function makePublicPost(User $owner, array $overrides = []): Post
{
    return Post::create(array_merge([
        'user_id' => $owner->id,
        'brand' => 'پژو',
        'model' => '۲۰۷',
        'year' => '۱۴۰۲',
        'mileage' => 18000,
        'color' => 'سفید',
        'city' => 'تهران',
        'price' => 1150000000,
        'has_painting' => 0,
        'status' => Post::STATUS_APPROVED,
    ], $overrides));
}

test('public pages show approved posts and hide unapproved posts', function () {
    $owner = User::factory()->create();

    $approved = makePublicPost($owner, ['model' => '۲۰۷']);
    makePublicPost($owner, ['model' => 'کمری', 'status' => Post::STATUS_NOT_APPROVED]);

    $this->get('/')->assertOk()->assertSee('پژو ۲۰۷')->assertDontSee('پژو کمری');
    $this->get('/cars')->assertOk()->assertSee('پژو ۲۰۷')->assertDontSee('پژو کمری');
    $this->get("/cars/{$approved->id}")->assertOk()->assertSee('پژو ۲۰۷');
});

test('the public details page of an unapproved post is not found for guests', function () {
    $owner = User::factory()->create();
    $post = makePublicPost($owner, ['status' => Post::STATUS_NOT_APPROVED]);

    $this->get("/cars/{$post->id}")->assertNotFound();

    $this->actingAs($owner)->get("/cars/{$post->id}")->assertOk();
});

test('public post cards have a favorite form linked to the toggle route', function () {
    $owner = User::factory()->create();
    $post = makePublicPost($owner);

    $this->get('/cars')
        ->assertOk()
        ->assertSee(route('favorites.toggle', $post), false);

    $this->get("/cars/{$post->id}")
        ->assertOk()
        ->assertSee(route('favorites.toggle', $post), false);
});

test('guests clicking the heart button are sent to login', function () {
    $owner = User::factory()->create();
    $post = makePublicPost($owner);

    $this->post(route('favorites.toggle', $post))->assertRedirect(route('login'));

    expect($post->favoritedBy()->count())->toBe(0);
});

test('logged in users can favorite other users posts from the public card', function () {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $post = makePublicPost($owner);

    $this->actingAs($viewer)
        ->from('/cars')
        ->post(route('favorites.toggle', $post))
        ->assertRedirect('/cars');

    expect($viewer->favorites()->count())->toBe(1);
    expect($viewer->favorites()->first()->id)->toBe($post->id);

    $this->actingAs($viewer)
        ->get('/cars')
        ->assertOk()
        ->assertSee('aria-pressed="true"', false);

    $this->actingAs($viewer)
        ->get('/dashboard/favorites')
        ->assertOk()
        ->assertSee('پژو ۲۰۷');

    $this->actingAs($viewer)->post(route('favorites.toggle', $post));

    expect($viewer->favorites()->count())->toBe(0);
});

test('motorcycle posts are listed on the motorcycles page and not on the cars page', function () {
    $owner = User::factory()->create();

    makePublicPost($owner, ['brand' => 'پژو', 'model' => '۲۰۷', 'vehicle_type' => Post::TYPE_CAR]);
    $moto = makePublicPost($owner, [
        'brand' => 'هوندا',
        'model' => 'CBR',
        'vehicle_type' => Post::TYPE_MOTORCYCLE,
        'body' => 'اسپرت',
        'price' => 400000000,
    ]);

    $this->get('/motorcycles')
        ->assertOk()
        ->assertSee('هوندا CBR')
        ->assertSee('موتورسیکلت')
        ->assertDontSee('پژو ۲۰۷');

    $this->get('/cars')
        ->assertOk()
        ->assertSee('پژو ۲۰۷')
        ->assertDontSee('هوندا CBR');

    $this->get("/motorcycles/{$moto->id}")
        ->assertOk()
        ->assertSee('هوندا CBR')
        ->assertSee('آگهی موتورسیکلت');
});

test('public car list filters by brand and max price', function () {
    $owner = User::factory()->create();

    makePublicPost($owner, ['brand' => 'پژو', 'model' => '۲۰۷', 'price' => 800000000]);
    makePublicPost($owner, ['brand' => 'کیا', 'model' => 'سراتو', 'price' => 3000000000]);

    $this->get('/cars?brand=کیا')
        ->assertOk()
        ->assertSee('پژو')
        ->assertDontSee('کیا ۲۰۷', false)
        ->assertDontSee('پژو ۲۰۷');

    $this->get('/cars?max_price=1000000000')
        ->assertOk()
        ->assertSee('پژو ۲۰۷')
        ->assertDontSee('کیا سراتو');
});
