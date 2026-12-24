<?php

use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function postPayload(array $overrides = []): array
{
    return array_merge([
        'brand' => 'پژو',
        'model' => '۲۰۷',
        'year' => '۱۴۰۲',
        'mileage' => '۱۸۰۰۰',
        'body' => 'سدان',
        'fuel' => 'بنزین',
        'gearbox' => 'اتوماتیک',
        'color' => 'سفید',
        'price' => '۱۱۵۰۰۰۰۰۰۰',
        'city' => 'تهران',
        'district' => 'سعادت‌آباد',
        'description' => 'بدنه سالم',
        'features' => ['سقف پانوراما', 'کروز کنترل'],
    ], $overrides);
}

test('users can create a post with images', function () {
    Storage::fake('public');

    $user = User::factory()->create(['phone' => '09121110001']);

    $this->actingAs($user)
        ->get('/dashboard/cars/create')
        ->assertOk()
        ->assertSee(route('dashboard.car-store'), false);

    $this->actingAs($user)
        ->post('/dashboard/cars', postPayload([
            'photos' => [
                UploadedFile::fake()->create('car1.jpg', 100, 'image/jpeg'),
                UploadedFile::fake()->create('car2.png', 100, 'image/png'),
            ],
        ]))
        ->assertRedirect(route('dashboard.cars'));

    $post = Post::where('user_id', $user->id)->first();
    expect($post)->not->toBeNull();
    expect($post->brand)->toBe('پژو');
    expect($post->model)->toBe('۲۰۷');
    expect($post->mileage)->toBe(18000);
    expect($post->price)->toBe(1150000000);
    expect($post->status)->toBe(Post::STATUS_NOT_APPROVED);
    expect($post->phone)->toBe('09121110001');
    expect($post->options)->toBe('سقف پانوراما، کروز کنترل');
    expect($post->images)->toHaveCount(2);
    Storage::disk('public')->assertExists($post->images->first()->address);
});

test('users can create a motorcycle post and it opens on the motorcycles page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard/cars/create')
        ->assertOk()
        ->assertSee('data-vehicle-form', false)
        ->assertSee('name="vehicle_type"', false)
        ->assertSee('data-text-moto="ثبت آگهی موتورسیکلت"', false)
        ->assertSee('data-vehicle-feature="motorcycle"', false);

    $this->actingAs($user)
        ->post('/dashboard/cars', postPayload([
            'vehicle_type' => 'motorcycle',
            'brand' => 'هوندا',
            'model' => 'CBR',
            'body' => 'اسپرت',
        ]))
        ->assertRedirect(route('dashboard.cars'));

    $post = Post::where('user_id', $user->id)->first();
    expect($post)->not->toBeNull();
    expect($post->vehicle_type)->toBe(Post::TYPE_MOTORCYCLE);
    expect($post->isMotorcycle())->toBeTrue();
    expect($post->vehicleLabel())->toBe('موتورسیکلت');
});

test('post creation validates the required fields', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from('/dashboard/cars/create')
        ->post('/dashboard/cars', [])
        ->assertRedirect('/dashboard/cars/create')
        ->assertSessionHasErrors(['brand', 'model', 'year', 'mileage', 'price', 'city']);
});

test('the dashboard cars page filters posts by vehicle type', function () {
    $user = User::factory()->create();

    $car = Post::create([
        'user_id' => $user->id,
        'vehicle_type' => Post::TYPE_CAR,
        'brand' => 'پژو',
        'model' => '۲۰۶',
        'color' => 'سفید',
        'city' => 'تهران',
        'price' => 500000000,
        'has_painting' => 0,
    ]);

    $motorcycle = Post::create([
        'user_id' => $user->id,
        'vehicle_type' => Post::TYPE_MOTORCYCLE,
        'brand' => 'هوندا',
        'model' => 'CBR',
        'color' => 'قرمز',
        'city' => 'تهران',
        'price' => 300000000,
        'has_painting' => 0,
    ]);

    $this->actingAs($user)
        ->get('/dashboard/cars')
        ->assertOk()
        ->assertSee($car->label())
        ->assertDontSee($motorcycle->label());

    $this->actingAs($user)
        ->get('/dashboard/cars?type=motorcycle')
        ->assertOk()
        ->assertSee($motorcycle->label())
        ->assertDontSee($car->label());
});

test('the dashboard cars page lists only the user posts', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $mine = Post::create([
        'user_id' => $user->id,
        'brand' => 'کیا',
        'model' => 'سراتو',
        'color' => 'مشکی',
        'city' => 'شیراز',
        'price' => 2500000000,
        'has_painting' => 0,
    ]);

    Post::create([
        'user_id' => $other->id,
        'brand' => 'تویوتا',
        'model' => 'کمری',
        'color' => 'سفید',
        'city' => 'تهران',
        'price' => 4000000000,
        'has_painting' => 0,
    ]);

    $this->actingAs($user)
        ->get('/dashboard/cars')
        ->assertOk()
        ->assertSee($mine->label())
        ->assertSee(route('dashboard.car-edit', $mine), false)
        ->assertDontSee('کمری');
});

test('users can update their own post and remove old images', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $post = Post::create([
        'user_id' => $user->id,
        'brand' => 'پژو',
        'model' => '۲۰۶',
        'color' => 'سفید',
        'city' => 'تهران',
        'price' => 500000000,
        'has_painting' => 0,
    ]);

    $oldPath = 'posts/old.jpg';
    Storage::disk('public')->put($oldPath, 'old');
    $image = $post->images()->create(['address' => $oldPath]);

    $this->actingAs($user)
        ->get("/dashboard/cars/{$post->id}/edit")
        ->assertOk()
        ->assertSee(route('dashboard.car-update', $post), false);

    $this->actingAs($user)
        ->patch("/dashboard/cars/{$post->id}", postPayload([
            'brand' => 'پژو',
            'model' => '۲۰۷',
            'price' => '1,200,000,000',
            'delete_images' => [$image->id],
        ]))
        ->assertRedirect(route('dashboard.cars'));

    $post->refresh();
    expect($post->model)->toBe('۲۰۷');
    expect($post->price)->toBe(1200000000);
    expect($post->images()->count())->toBe(0);
    Storage::disk('public')->assertMissing($oldPath);
});

test('users cannot edit update or delete other users posts', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $post = Post::create([
        'user_id' => $owner->id,
        'brand' => 'پژو',
        'model' => '۲۰۶',
        'color' => 'سفید',
        'city' => 'تهران',
        'price' => 500000000,
        'has_painting' => 0,
    ]);

    $this->actingAs($other)->get("/dashboard/cars/{$post->id}")->assertNotFound();
    $this->actingAs($other)->get("/dashboard/cars/{$post->id}/edit")->assertNotFound();
    $this->actingAs($other)->patch("/dashboard/cars/{$post->id}", postPayload())->assertNotFound();
    $this->actingAs($other)->delete("/dashboard/cars/{$post->id}")->assertNotFound();

    expect(Post::find($post->id))->not->toBeNull();
});

test('deleting a post deletes its images and files', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $post = Post::create([
        'user_id' => $user->id,
        'brand' => 'پژو',
        'model' => '۲۰۶',
        'color' => 'سفید',
        'city' => 'تهران',
        'price' => 500000000,
        'has_painting' => 0,
    ]);

    $path = 'posts/delete-me.jpg';
    Storage::disk('public')->put($path, 'image');
    $image = $post->images()->create(['address' => $path]);

    $this->actingAs($user)
        ->delete("/dashboard/cars/{$post->id}")
        ->assertRedirect(route('dashboard.cars'));

    expect(Post::find($post->id))->toBeNull();
    expect(PostImage::find($image->id))->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('users can add and remove favorite posts and see the list', function () {
    $user = User::factory()->create();
    $owner = User::factory()->create();

    $post = Post::create([
        'user_id' => $owner->id,
        'brand' => 'هیوندای',
        'model' => 'توسان',
        'year' => '۲۰۱۸',
        'color' => 'سفید',
        'city' => 'اصفهان',
        'price' => 3850000000,
        'has_painting' => 0,
    ]);

    $this->actingAs($user)->get('/dashboard/favorites')->assertOk();

    $this->actingAs($user)
        ->post("/dashboard/favorites/{$post->id}")
        ->assertRedirect();

    expect($user->favorites()->count())->toBe(1);

    $this->actingAs($user)
        ->get('/dashboard/favorites')
        ->assertOk()
        ->assertSee('هیوندای توسان');

    $this->actingAs($user)->post("/dashboard/favorites/{$post->id}");

    expect($user->favorites()->count())->toBe(0);
});
