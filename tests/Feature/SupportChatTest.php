<?php

use App\Models\Admin;
use App\Models\SuperAdmin;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function makeSupportAdmin(array $userAttributes = []): User
{
    $user = User::factory()->create(array_merge([
        'phone' => '09120000000',
        'first_name' => 'علی',
        'last_name' => 'رضایی',
    ], $userAttributes));
    Admin::create(['user_id' => $user->id]);

    return $user;
}

function createConversation(User $user, array $attributes = []): SupportConversation
{
    return SupportConversation::create(array_merge([
        'user_id' => $user->id,
        'session_id' => 'test-session',
        'status' => SupportConversation::STATUS_UNSEEN,
        'last_message_at' => now(),
    ], $attributes));
}

test('guests see the support robot widget and the login pop-up markup', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('support-robot', false)
        ->assertSee('پشتیبانی')
        ->assertSee(route('support.chat'), false)
        ->assertSee('data-support-login-modal', false)
        ->assertSee('برای استفاده از پشتیبانی، ابتدا باید وارد حساب کاربری خود شوید.');
});

test('logged in users see the support robot without the login pop-up', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/')
        ->assertOk()
        ->assertSee('support-robot', false)
        ->assertDontSee('data-support-login-modal', false);
});

test('the support chat page opens with the message form, image input and confirmation dialog', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/support')
        ->assertOk()
        ->assertSee('data-support-chat', false)
        ->assertSee('data-support-form', false)
        ->assertSee('data-support-image', false)
        ->assertSee('data-support-confirm', false)
        ->assertSee('آیا مطمئن هستید که می‌خواهید این پیام را برای تیم پشتیبانی ارسال کنید؟')
        ->assertSee('data-support-confirm-ok', false)
        ->assertDontSee('data-support-closed', false);
});

test('guests cannot use the support features', function () {
    $user = User::factory()->create();
    $conversation = createConversation($user);
    $message = $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_USER,
        'body' => 'سلام',
        'image_path' => 'support/test.jpg',
    ]);

    $this->get('/support')->assertRedirect(route('login'));
    $this->getJson('/support/messages')->assertUnauthorized();
    $this->postJson('/support/messages', ['message' => 'سلام'])->assertUnauthorized();
    $this->get(route('support.attachment', $message))->assertRedirect(route('login'));
});

test('a user message is stored as unseen and waits for an admin reply', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->postJson('/support/messages', ['message' => 'سلام، کمک نیاز دارم'])
        ->assertOk()
        ->assertJsonPath('status', SupportConversation::STATUS_UNSEEN)
        ->assertJsonCount(1, 'messages');

    $conversation = SupportConversation::where('user_id', $user->id)->first();
    expect($conversation)->not->toBeNull();
    expect($conversation->status)->toBe(SupportConversation::STATUS_UNSEEN);
    expect(SupportMessage::count())->toBe(1);
    expect(SupportMessage::first()->sender)->toBe(SupportMessage::SENDER_USER);
    expect(SupportMessage::first()->body)->toBe('سلام، کمک نیاز دارم');
});

test('message validation rejects an empty message and non-image files', function () {
    Storage::fake('local');
    $user = User::factory()->create();

    $this->actingAs($user)->postJson('/support/messages', ['message' => ''])
        ->assertStatus(422)
        ->assertJsonValidationErrors('message');

    $textFile = UploadedFile::fake()->create('notes.txt', 10, 'text/plain');

    $this->actingAs($user)->post('/support/messages', ['image' => $textFile], [
        'Accept' => 'application/json',
    ])->assertStatus(422)->assertJsonValidationErrors('image');

    $bigImage = UploadedFile::fake()->create('big.jpg', 3000, 'image/jpeg');

    $this->actingAs($user)->post('/support/messages', ['image' => $bigImage], [
        'Accept' => 'application/json',
    ])->assertStatus(422)->assertJsonValidationErrors('image');

    expect(SupportMessage::count())->toBe(0);
});

test('a user can send a private image with the message', function () {
    Storage::fake('local');
    Storage::fake('public');
    $user = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($user)->post('/support/messages', [
        'message' => 'تصویر خودرو',
        'image' => UploadedFile::fake()->create('car.jpg', 100, 'image/jpeg'),
    ], ['Accept' => 'application/json'])
        ->assertOk()
        ->assertJsonCount(1, 'messages');

    $message = SupportMessage::first();
    expect($message->image_path)->not->toBeNull();
    expect($message->body)->toBe('تصویر خودرو');
    Storage::disk('local')->assertExists($message->image_path);
    Storage::disk('public')->assertMissing($message->image_path);

    $this->actingAs($user)->get(route('support.attachment', $message))->assertOk();
    $this->actingAs($other)->get(route('support.attachment', $message))->assertForbidden();
});

test('opening a conversation in the profile keeps the status; admin viewing marks it seen', function () {
    $user = User::factory()->create();
    $admin = makeSupportAdmin();
    $conversation = createConversation($user);
    $conversation->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'سلام']);

    $this->actingAs($user)->get('/dashboard/messages')
        ->assertOk()
        ->assertSee($conversation->created_at->format('Y/m/d H:i'))
        ->assertSee('data-chat-open', false)
        ->assertDontSee('data-seen-url', false);

    expect($conversation->fresh()->status)->toBe(SupportConversation::STATUS_UNSEEN);

    $this->actingAs($admin)->get("/admin/support/{$conversation->id}")
        ->assertOk()
        ->assertSee('سلام');

    expect($conversation->fresh()->status)->toBe(SupportConversation::STATUS_SEEN);
    expect($conversation->fresh()->statusLabel())->toBe('دیده‌شده');
});

test('admin viewing marks seen, reply sets answered and finish sets closed', function () {
    $user = User::factory()->create(['phone' => '09121112233']);
    $admin = makeSupportAdmin();

    $conversation = createConversation($user);
    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_USER,
        'body' => 'سلام، کمک نیاز دارم',
    ]);

    $this->actingAs($admin)->get('/admin/support')
        ->assertOk()
        ->assertSee('سلام، کمک نیاز دارم');

    $this->actingAs($admin)->get("/admin/support/{$conversation->id}")
        ->assertOk()
        ->assertSee('سلام، کمک نیاز دارم');
    expect($conversation->fresh()->status)->toBe(SupportConversation::STATUS_SEEN);

    $this->actingAs($admin)->post("/admin/support/{$conversation->id}/reply", ['body' => 'سلام، در خدمتم'])
        ->assertRedirect();

    $conversation->refresh();
    expect($conversation->status)->toBe(SupportConversation::STATUS_ANSWERED);
    $reply = $conversation->messages()->where('sender', SupportMessage::SENDER_ADMIN)->first();
    expect($reply->body)->toBe('سلام، در خدمتم');
    expect($reply->senderLabel())->toBe('تیم پشتیبانی — علی رضایی');

    $this->actingAs($admin)->get("/admin/support/{$conversation->id}")
        ->assertOk()
        ->assertSee('تیم پشتیبانی — علی رضایی');

    $this->actingAs($admin)->post("/admin/support/{$conversation->id}/finish")->assertRedirect();
    expect($conversation->fresh()->status)->toBe(SupportConversation::STATUS_FINISHED);
    expect($conversation->fresh()->statusLabel())->toBe('بسته‌شده');

    $this->actingAs($user)->get('/dashboard/messages')
        ->assertOk()
        ->assertSee('بسته‌شده');
});

test('closed chats are hidden on the support page and shown in the profile', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $conversation = createConversation($user, ['status' => SupportConversation::STATUS_FINISHED]);
    $conversation->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'پیام گفتگوی بسته']);

    $this->actingAs($user)->get('/support')
        ->assertOk()
        ->assertDontSee('پیام گفتگوی بسته')
        ->assertDontSee('data-support-closed', false);

    $this->actingAs($user)->getJson('/support/messages')
        ->assertOk()
        ->assertJsonCount(0, 'messages');

    $this->actingAs($user)->postJson('/support/messages', ['message' => 'پیام جدید'])
        ->assertOk()
        ->assertJsonPath('status', SupportConversation::STATUS_UNSEEN)
        ->assertJsonCount(1, 'messages');

    $new = SupportConversation::where('user_id', $user->id)->latest('id')->first();
    expect($new->id)->not->toBe($conversation->id);
    expect($conversation->fresh()->status)->toBe(SupportConversation::STATUS_FINISHED);
    expect($conversation->messages()->count())->toBe(1);
    expect($new->messages()->first()->body)->toBe('پیام جدید');

    $this->actingAs($user)->get('/dashboard/messages')
        ->assertOk()
        ->assertSee('پیام گفتگوی بسته');
});

test('the profile messages page shows chat titles and a pop-up with the messages', function () {
    $user = User::factory()->create();
    $conversation = createConversation($user, ['status' => SupportConversation::STATUS_ANSWERED]);
    $conversation->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'پیام من به پشتیبانی']);
    $conversation->messages()->create(['sender' => SupportMessage::SENDER_ADMIN, 'body' => 'پاسخ تیم پشتیبانی']);

    $this->actingAs($user)->get('/dashboard/messages')
        ->assertOk()
        ->assertSee('پیام‌های من')
        ->assertSee($conversation->created_at->format('Y/m/d H:i'))
        ->assertSee('id="chat-modal-'.$conversation->id.'"', false)
        ->assertSee('پیام من به پشتیبانی')
        ->assertSee('پاسخ تیم پشتیبانی')
        ->assertSee('پاسخ‌داده‌شده');
});

test('an admin can reply with a private image', function () {
    Storage::fake('local');
    Storage::fake('public');
    $user = User::factory()->create();
    $admin = makeSupportAdmin();
    $conversation = createConversation($user);

    $this->actingAs($admin)->post(route('admin.support.reply', $conversation), [
        'body' => 'پاسخ با تصویر',
        'image' => UploadedFile::fake()->create('reply.png', 100, 'image/png'),
    ])->assertRedirect();

    $reply = $conversation->messages()->where('sender', SupportMessage::SENDER_ADMIN)->first();
    expect($reply->image_path)->not->toBeNull();
    expect($reply->admin_id)->toBe(Admin::where('user_id', $admin->id)->first()->id);
    Storage::disk('local')->assertExists($reply->image_path);
    Storage::disk('public')->assertMissing($reply->image_path);

    $this->actingAs($admin)->get(route('support.attachment', $reply))->assertOk();
    $this->actingAs($user)->get(route('support.attachment', $reply))->assertOk();
});

test('a user can delete an unreplied conversation with its messages and images from the profile', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $conversation = createConversation($user);
    $message = $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_USER,
        'body' => 'پیام بدون پاسخ',
        'image_path' => 'support/test.jpg',
    ]);
    Storage::disk('local')->put('support/test.jpg', 'image-data');

    $this->actingAs($user)->get('/dashboard/messages')
        ->assertOk()
        ->assertSee(route('dashboard.messages.destroy', $conversation), false)
        ->assertSee('حذف گفتگو');

    $this->actingAs($user)
        ->delete(route('dashboard.messages.destroy', $conversation))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(SupportMessage::find($message->id))->toBeNull();
    expect(SupportConversation::find($conversation->id))->toBeNull();
    Storage::disk('local')->assertMissing('support/test.jpg');
});

test('a user can still delete a conversation that is unseen or seen', function () {
    foreach ([SupportConversation::STATUS_UNSEEN, SupportConversation::STATUS_SEEN] as $status) {
        $user = User::factory()->create();
        $conversation = createConversation($user, ['status' => $status]);
        $conversation->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'پیام']);

        $this->actingAs($user)->get('/dashboard/messages')
            ->assertOk()
            ->assertSee(route('dashboard.messages.destroy', $conversation), false);

        $this->actingAs($user)
            ->delete(route('dashboard.messages.destroy', $conversation))
            ->assertRedirect()
            ->assertSessionHas('success');

        expect(SupportConversation::find($conversation->id))->toBeNull();
    }
});

test('a user cannot delete a conversation after an admin replies', function () {
    $user = User::factory()->create();
    $conversation = createConversation($user, ['status' => SupportConversation::STATUS_ANSWERED]);
    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_USER,
        'body' => 'پیام پاسخ داده‌شده',
    ]);
    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_ADMIN,
        'body' => 'پاسخ ادمین',
    ]);

    $this->actingAs($user)->get('/dashboard/messages')
        ->assertOk()
        ->assertDontSee('action="'.route('dashboard.messages.destroy', $conversation).'"', false);

    $this->actingAs($user)
        ->delete(route('dashboard.messages.destroy', $conversation))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(SupportConversation::find($conversation->id))->not->toBeNull();
    expect(SupportMessage::count())->toBe(2);
});

test('a user cannot delete another user conversation or a conversation with an admin reply', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $conversation = createConversation($owner);
    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_USER,
        'body' => 'پیام کاربر',
    ]);

    $this->actingAs($other)
        ->delete(route('dashboard.messages.destroy', $conversation))
        ->assertForbidden();

    $replied = createConversation($owner, ['status' => SupportConversation::STATUS_UNSEEN]);
    $replied->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'پیام اول']);
    $replied->messages()->create(['sender' => SupportMessage::SENDER_ADMIN, 'body' => 'پاسخ ادمین']);
    $replied->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'پیام دوم']);

    $this->actingAs($owner)->get('/dashboard/messages')
        ->assertOk()
        ->assertDontSee('action="'.route('dashboard.messages.destroy', $replied).'"', false);

    $this->actingAs($owner)
        ->delete(route('dashboard.messages.destroy', $replied))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(SupportConversation::find($conversation->id))->not->toBeNull();
    expect(SupportConversation::find($replied->id))->not->toBeNull();
});

test('the profile messages page shows tabs per status and filters the conversations', function () {
    $user = User::factory()->create();
    $unseen = createConversation($user, ['status' => SupportConversation::STATUS_UNSEEN]);
    $unseen->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'متن دیده‌نشده']);
    $answered = createConversation($user, ['status' => SupportConversation::STATUS_ANSWERED]);
    $answered->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'متن پاسخ‌داده‌شده']);
    $answered->messages()->create(['sender' => SupportMessage::SENDER_ADMIN, 'body' => 'پاسخ ادمین']);
    $finished = createConversation($user, ['status' => SupportConversation::STATUS_FINISHED]);
    $finished->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'متن بسته‌شده']);

    $this->actingAs($user)->get('/dashboard/messages')
        ->assertOk()
        ->assertSee('data-chat-tab="all"', false)
        ->assertSee('data-chat-tab="unseen"', false)
        ->assertSee('data-chat-tab="seen"', false)
        ->assertSee('data-chat-tab="answered"', false)
        ->assertSee('data-chat-tab="finished"', false)
        ->assertSee('متن دیده‌نشده')
        ->assertSee('متن پاسخ‌داده‌شده')
        ->assertSee('متن بسته‌شده');

    $this->actingAs($user)->get('/dashboard/messages?status=answered')
        ->assertOk()
        ->assertSee('متن پاسخ‌داده‌شده')
        ->assertDontSee('متن دیده‌نشده')
        ->assertDontSee('متن بسته‌شده');

    $this->actingAs($user)->get('/dashboard/messages?status=unseen')
        ->assertOk()
        ->assertSee('متن دیده‌نشده')
        ->assertDontSee('متن پاسخ‌داده‌شده');

    $this->actingAs($user)->get('/dashboard/messages?status=finished')
        ->assertOk()
        ->assertSee('متن بسته‌شده')
        ->assertDontSee('متن دیده‌نشده');
});

test('an admin cannot reply to a closed conversation and there is no reopen route', function () {
    $user = User::factory()->create();
    $admin = makeSupportAdmin();
    $conversation = createConversation($user, ['status' => SupportConversation::STATUS_FINISHED]);
    $conversation->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'پیام قدیمی']);

    $this->actingAs($admin)->get("/admin/support/{$conversation->id}")
        ->assertOk()
        ->assertSee('این گفتگو بسته شده است')
        ->assertDontSee(route('admin.support.reply', $conversation), false);

    $this->actingAs($admin)->post("/admin/support/{$conversation->id}/reply", ['body' => 'پاسخ جدید'])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($conversation->messages()->where('sender', SupportMessage::SENDER_ADMIN)->count())->toBe(0);
    expect($conversation->fresh()->status)->toBe(SupportConversation::STATUS_FINISHED);
});

test('a super admin reply is saved with the super admin owner and shown by name', function () {
    $superAdmin = User::factory()->create([
        'phone' => '09120000009',
        'first_name' => 'مریم',
        'last_name' => 'احمدی',
    ]);
    $superAdminRow = SuperAdmin::create(['user_id' => $superAdmin->id]);
    $user = User::factory()->create();
    $conversation = createConversation($user);
    $conversation->messages()->create(['sender' => SupportMessage::SENDER_USER, 'body' => 'سلام']);

    $this->actingAs($superAdmin)->post(route('admin.support.reply', $conversation), ['body' => 'پاسخ مدیر ارشد'])
        ->assertRedirect();

    $reply = $conversation->messages()->where('sender', SupportMessage::SENDER_ADMIN)->first();
    expect($reply->admin_id)->toBeNull();
    expect($reply->super_admin_id)->toBe($superAdminRow->id);
    expect($reply->senderLabel())->toBe('تیم پشتیبانی — مریم احمدی');

    $this->actingAs($superAdmin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('مریم احمدی')
        ->assertDontSee('نامشخص');
});

test('super admins see the admin reply chart on the dashboard', function () {
    $superAdmin = User::factory()->create();
    SuperAdmin::create(['user_id' => $superAdmin->id]);

    $adminOne = makeSupportAdmin(['phone' => '09120000001', 'first_name' => 'علی', 'last_name' => 'رضایی']);
    $adminTwo = makeSupportAdmin(['phone' => '09120000002', 'first_name' => 'سارا', 'last_name' => 'کریمی']);

    $user = User::factory()->create();
    $conversation = createConversation($user);

    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_ADMIN,
        'admin_id' => $adminOne->admin->id,
        'body' => 'پاسخ ۱',
    ]);
    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_ADMIN,
        'admin_id' => $adminOne->admin->id,
        'body' => 'پاسخ ۲',
    ]);
    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_ADMIN,
        'admin_id' => $adminTwo->admin->id,
        'body' => 'پاسخ ۳',
    ]);

    $this->actingAs($superAdmin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('data-admin-reply-chart', false)
        ->assertSee('پاسخ‌های مدیران')
        ->assertSee('علی رضایی')
        ->assertSee('سارا کریمی');
});

test('regular admins do not see the admin reply chart on the dashboard', function () {
    $admin = makeSupportAdmin();
    $user = User::factory()->create();
    $conversation = createConversation($user);
    $conversation->messages()->create([
        'sender' => SupportMessage::SENDER_ADMIN,
        'admin_id' => $admin->admin->id,
        'body' => 'پاسخ مدیر',
    ]);

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertDontSee('data-admin-reply-chart', false)
        ->assertDontSee('پاسخ‌های مدیران');
});
