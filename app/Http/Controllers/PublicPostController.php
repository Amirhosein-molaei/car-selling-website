<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPostController extends Controller
{
    /**
     * Public list of approved car posts.
     */
    public function index(Request $request): View
    {
        return $this->listing($request, Post::TYPE_CAR);
    }

    /**
     * Public list of approved motorcycle posts.
     */
    public function motorcycles(Request $request): View
    {
        return $this->listing($request, Post::TYPE_MOTORCYCLE);
    }

    /**
     * Public details page of one post.
     */
    public function show(Request $request, Post $post): View
    {
        $isOwner = $request->user() && $request->user()->id === $post->user_id;

        abort_unless($post->isApproved() || $isOwner, 404);

        $post->load(['images', 'user', 'car', 'company']);

        $favoriteIds = $this->favoriteIds($request);

        $related = Post::query()
            ->where('status', Post::STATUS_APPROVED)
            ->where('vehicle_type', $post->vehicle_type ?? Post::TYPE_CAR)
            ->whereKeyNot($post->id)
            ->with(['images', 'car', 'company'])
            ->latest()
            ->take(4)
            ->get();

        return view('home.car', compact('post', 'related', 'favoriteIds'));
    }

    /**
     * Shared listing page for one vehicle type.
     */
    private function listing(Request $request, string $vehicleType): View
    {
        $filters = [
            'brand' => trim((string) $request->query('brand', '')),
            'model' => trim((string) $request->query('model', '')),
            'body' => trim((string) $request->query('body', '')),
            'max_price' => trim((string) $request->query('max_price', '')),
            'sort' => (string) $request->query('sort', 'newest'),
        ];

        $posts = Post::query()
            ->where('status', Post::STATUS_APPROVED)
            ->where('vehicle_type', $vehicleType)
            ->with(['images', 'car', 'company'])
            ->when($filters['brand'] !== '', fn ($query) => $query->where(function ($query) use ($filters) {
                $query->where('brand', $filters['brand'])
                    ->orWhereHas('company', fn ($query) => $query->where('persian_name', $filters['brand']));
            }))
            ->when($filters['model'] !== '', fn ($query) => $query->where(function ($query) use ($filters) {
                $query->where('model', $filters['model'])
                    ->orWhereHas('car', fn ($query) => $query->where('name', $filters['model']));
            }))
            ->when($filters['body'] !== '', fn ($query) => $query->where('body', $filters['body']))
            ->when(is_numeric($filters['max_price']), fn ($query) => $query->where('price', '<=', (int) $filters['max_price']));

        match ($filters['sort']) {
            'cheapest' => $posts->orderBy('price'),
            'expensive' => $posts->orderByDesc('price'),
            'lowest_mileage' => $posts->orderBy('mileage'),
            default => $posts->latest(),
        };

        $posts = $posts->paginate(9)->withQueryString();

        $favoriteIds = $this->favoriteIds($request);

        if ($vehicleType === Post::TYPE_MOTORCYCLE) {
            $brands = ['هوندا', 'یاماها', 'سوزوکی', 'کاوازاکی', 'BMW', 'KTM', 'دوکاتی', 'بنلی', 'پالس', 'آپاچی', 'ام‌وی‌ام', 'هارلی دیویدسون'];
            $models = ['CBR', 'R1', 'GSX', 'نینجا', 'پالس ۲۰۰', 'آپاچی ۲۰۰', 'بنلی ۲۵۰', 'KTM 390', 'اسکوتر', 'ولار'];
            $bodies = ['اسپرت', 'استریت', 'آفرود', 'کروزر', 'اسکوتر'];

            return view('home.motorcycles', compact('posts', 'filters', 'brands', 'models', 'bodies', 'favoriteIds'));
        }

        $brands = ['پژو', 'سمند', 'تویوتا', 'هیوندای', 'کیا', 'رنو', 'چری', 'جک', 'سایپا', 'ام‌وی‌ام'];
        $models = ['۲۰۶', '۲۰۷', 'پارس', '۴۰۵', 'سمند', 'دنا', 'رانا', 'تیبا', 'ساینا', 'شاهین', 'سراتو', 'توسان', 'تیگو ۸ پرو', 'کمری', 'ساندرو'];
        $bodies = ['سدان', 'شاسی‌بلند', 'هاچ‌بک', 'کوپه', 'وانت'];

        return view('home.cars', compact('posts', 'filters', 'brands', 'models', 'bodies', 'favoriteIds'));
    }

    /**
     * Ids of the posts the logged in user has favorited.
     *
     * @return array<int, string>
     */
    private function favoriteIds(Request $request): array
    {
        if (! $request->user()) {
            return [];
        }

        return $request->user()->favorites()->pluck('posts.id')->all();
    }
}
