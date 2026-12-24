<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * User dashboard: profile index.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $posts = Post::where('user_id', $user->id);

        $stats = [
            'total' => (clone $posts)->count(),
            'approved' => (clone $posts)->where('status', Post::STATUS_APPROVED)->count(),
            'pending' => (clone $posts)->where('status', Post::STATUS_NOT_APPROVED)->count(),
            'sold' => (clone $posts)->where('soled', 1)->count(),
        ];

        return view('home.profile.index', [
            'user' => $user,
            'displayName' => $user->profileName(),
            'hasName' => filled($user->first_name) && filled($user->last_name),
            'stats' => $stats,
        ]);
    }

    /**
     * The user's ads list.
     */
    public function cars(Request $request): View
    {
        $type = $request->query('type') === Post::TYPE_MOTORCYCLE
            ? Post::TYPE_MOTORCYCLE
            : Post::TYPE_CAR;

        $counts = [
            Post::TYPE_CAR => $request->user()->posts()->where('vehicle_type', Post::TYPE_CAR)->count(),
            Post::TYPE_MOTORCYCLE => $request->user()->posts()->where('vehicle_type', Post::TYPE_MOTORCYCLE)->count(),
        ];

        $posts = $request->user()
            ->posts()
            ->where('vehicle_type', $type)
            ->withCount('images')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('home.profile.cars', compact('posts', 'type', 'counts'));
    }

    /**
     * The user's support messages page with a tab for each status.
     */
    public function messages(Request $request): View
    {
        $allowed = [
            SupportConversation::STATUS_UNSEEN,
            SupportConversation::STATUS_SEEN,
            SupportConversation::STATUS_ANSWERED,
            SupportConversation::STATUS_FINISHED,
        ];

        $status = (string) $request->query('status', '');

        if (! in_array($status, $allowed, true)) {
            $status = '';
        }

        $base = SupportConversation::query()->where('user_id', $request->user()->id);

        $counts = [
            'all' => (clone $base)->count(),
            'unseen' => (clone $base)->where('status', SupportConversation::STATUS_UNSEEN)->count(),
            'seen' => (clone $base)->where('status', SupportConversation::STATUS_SEEN)->count(),
            'answered' => (clone $base)->where('status', SupportConversation::STATUS_ANSWERED)->count(),
            'finished' => (clone $base)->where('status', SupportConversation::STATUS_FINISHED)->count(),
        ];

        $conversations = $base
            ->with(['messages' => fn ($query) => $query->orderBy('id')->with(['admin.user', 'superAdmin.user'])])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->get();

        return view('home.profile.messages', compact('conversations', 'counts', 'status'));
    }

    /**
     * Delete a conversation before the support team replies to it.
     */
    public function destroyConversation(Request $request, SupportConversation $conversation): RedirectResponse
    {
        abort_unless($conversation->user_id === $request->user()->id, 403);

        $hasAdminReply = $conversation->messages()
            ->where('sender', SupportMessage::SENDER_ADMIN)
            ->exists();

        if ($hasAdminReply || ! in_array($conversation->status, [
            SupportConversation::STATUS_UNSEEN,
            SupportConversation::STATUS_SEEN,
        ], true)) {
            return back()->with('error', 'این گفتگو پاسخ داده شده و قابل حذف نیست.');
        }

        foreach ($conversation->messages as $message) {
            if ($message->image_path) {
                Storage::disk('local')->delete($message->image_path);
            }
        }

        $conversation->messages()->delete();
        $conversation->delete();

        return back()->with('success', 'گفتگو حذف شد.');
    }

    /**
     * The new ad form page.
     */
    public function carCreate(): View
    {
        return view('home.profile.car-create', ['post' => null]);
    }

    /**
     * Store a new ad for the logged in user.
     */
    public function carStore(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $user = $request->user();

        $post = $user->posts()->create([
            'vehicle_type' => $data['vehicle_type'] ?? Post::TYPE_CAR,
            'brand' => $data['brand'],
            'model' => $data['model'],
            'year' => $data['year'],
            'mileage' => $data['mileage'],
            'body' => $data['body'] ?? null,
            'fuel' => $data['fuel'] ?? null,
            'gearbox' => $data['gearbox'] ?? null,
            'color' => $data['color'],
            'price' => $data['price'],
            'city' => $data['city'],
            'district' => $data['district'] ?? null,
            'description' => $data['description'] ?? null,
            'options' => implode('، ', $data['features'] ?? []),
            'phone' => $user->phone,
            'has_painting' => 0,
            'status' => Post::STATUS_NOT_APPROVED,
        ]);

        $this->storeImages($request, $post);

        return redirect()
            ->route('dashboard.cars')
            ->with('success', 'آگهی ثبت شد و در انتظار تایید مدیر است.');
    }

    /**
     * The ad details page.
     */
    public function car(Request $request, Post $post): View
    {
        $this->ensureOwner($request, $post);

        $post->load('images');

        $isFavorite = $request->user()
            ->favorites()
            ->where('posts.id', $post->id)
            ->exists();

        return view('home.profile.car', compact('post', 'isFavorite'));
    }

    /**
     * The ad edit form page.
     */
    public function carEdit(Request $request, Post $post): View
    {
        $this->ensureOwner($request, $post);

        $post->load('images');

        return view('home.profile.car-create', ['post' => $post]);
    }

    /**
     * Update an ad of the logged in user.
     */
    public function carUpdate(Request $request, Post $post): RedirectResponse
    {
        $this->ensureOwner($request, $post);

        $data = $this->validatePost($request);

        $post->update([
            'vehicle_type' => $data['vehicle_type'] ?? Post::TYPE_CAR,
            'brand' => $data['brand'],
            'model' => $data['model'],
            'year' => $data['year'],
            'mileage' => $data['mileage'],
            'body' => $data['body'] ?? null,
            'fuel' => $data['fuel'] ?? null,
            'gearbox' => $data['gearbox'] ?? null,
            'color' => $data['color'],
            'price' => $data['price'],
            'city' => $data['city'],
            'district' => $data['district'] ?? null,
            'description' => $data['description'] ?? null,
            'options' => implode('، ', $data['features'] ?? []),
            'status' => Post::STATUS_NOT_APPROVED,
        ]);

        $deleteIds = $request->input('delete_images', []);

        if (filled($deleteIds)) {
            $images = $post->images()->whereIn('id', $deleteIds)->get();

            foreach ($images as $image) {
                if ($image->address) {
                    Storage::disk('public')->delete($image->address);
                }

                $image->delete();
            }
        }

        $this->storeImages($request, $post);

        return redirect()
            ->route('dashboard.cars')
            ->with('success', 'آگهی ویرایش شد و دوباره در انتظار تایید مدیر است.');
    }

    /**
     * Delete an ad of the logged in user with its images.
     */
    public function carDestroy(Request $request, Post $post): RedirectResponse
    {
        $this->ensureOwner($request, $post);

        $post->load('images');

        foreach ($post->images as $image) {
            if ($image->address) {
                Storage::disk('local')->delete($image->address);
                Storage::disk('public')->delete($image->address);
            }

            $image->delete();
        }

        $post->delete();

        return redirect()
            ->route('dashboard.cars')
            ->with('success', 'آگهی و تصاویر آن حذف شد.');
    }

    /**
     * The user's favorite ads list.
     */
    public function favorites(Request $request): View
    {
        $favorites = $request->user()
            ->favorites()
            ->with('images')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('home.profile.favorites', compact('favorites'));
    }

    /**
     * Add or remove an ad from the user's favorites.
     */
    public function toggleFavorite(Request $request, Post $post): RedirectResponse
    {
        $changes = $request->user()->favorites()->toggle($post->id);

        $message = count($changes['attached']) > 0
            ? 'آگهی به علاقه‌مندی‌ها اضافه شد.'
            : 'آگهی از علاقه‌مندی‌ها حذف شد.';

        return back()->with('success', $message);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'email.email' => 'ایمیل درست نیست.',
            'email.unique' => 'این ایمیل قبلا ثبت شده است.',
            'first_name.max' => 'نام حداکثر ۱۰۰ حرف است.',
            'last_name.max' => 'نام خانوادگی حداکثر ۱۰۰ حرف است.',
        ]);

        $firstName = trim((string) ($data['first_name'] ?? ''));
        $lastName = trim((string) ($data['last_name'] ?? ''));
        $email = filled($data['email'] ?? null) ? $data['email'] : null;

        $user->fill([
            'first_name' => $firstName !== '' ? $firstName : null,
            'last_name' => $lastName !== '' ? $lastName : null,
            'name' => trim($firstName.' '.$lastName) ?: null,
            'email' => $email,
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('dashboard')->with('success', 'اطلاعات حساب ذخیره شد.');
    }

    /**
     * Validate the ad form data.
     *
     * @return array<string, mixed>
     */
    private function validatePost(Request $request): array
    {
        $request->merge([
            'mileage' => $this->normalizeNumber($request->input('mileage')),
            'price' => $this->normalizeNumber($request->input('price')),
        ]);

        return $request->validate([
            'vehicle_type' => ['nullable', 'string', 'in:car,motorcycle'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'string', 'max:20'],
            'mileage' => ['required', 'integer', 'min:0', 'max:9999999'],
            'body' => ['nullable', 'string', 'max:50'],
            'fuel' => ['nullable', 'string', 'max:50'],
            'gearbox' => ['nullable', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:0', 'max:99999999999'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:100'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
        ], [
            'brand.required' => 'برند را انتخاب کن.',
            'model.required' => 'مدل را انتخاب کن.',
            'year.required' => 'سال ساخت را انتخاب کن.',
            'mileage.required' => 'کارکرد را وارد کن.',
            'mileage.integer' => 'کارکرد باید عدد باشد.',
            'price.required' => 'قیمت را وارد کن.',
            'price.integer' => 'قیمت باید عدد باشد.',
            'city.required' => 'شهر را انتخاب کن.',
            'color.required' => 'رنگ بدنه را انتخاب کن.',
            'photos.max' => 'حداکثر ۱۰ عکس می‌توانی انتخاب کنی.',
            'photos.*.image' => 'فایل انتخاب‌شده باید عکس باشد.',
            'photos.*.mimes' => 'فرمت عکس باید JPG یا PNG باشد.',
            'photos.*.max' => 'حجم هر عکس حداکثر ۵ مگابایت است.',
        ]);
    }

    /**
     * Store uploaded photos for a post.
     */
    private function storeImages(Request $request, Post $post): void
    {
        foreach ($request->file('photos', []) as $photo) {
            $path = $photo->store('posts', 'public');

            $post->images()->create(['address' => $path]);
        }
    }

    /**
     * Make sure the post belongs to the logged in user.
     */
    private function ensureOwner(Request $request, Post $post): void
    {
        abort_unless($post->user_id === $request->user()->id, 404);
    }

    /**
     * Convert Persian or Arabic digits to English digits and remove separators.
     */
    private function normalizeNumber(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $value = strtr((string) $value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            ',' => '', '٬' => '', ' ' => '',
        ]);

        return trim($value);
    }
}
