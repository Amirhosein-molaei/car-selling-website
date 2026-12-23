<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPostController extends Controller
{
    /**
     * Public list of approved posts.
     */
    public function index(Request $request): View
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
        $brands = ['پژو', 'سمند', 'تویوتا', 'هیوندای', 'کیا', 'رنو', 'چری', 'جک', 'سایپا', 'ام‌وی‌ام'];
        $models = ['۲۰۶', '۲۰۷', 'پارس', '۴۰۵', 'سمند', 'دنا', 'رانا', 'تیبا', 'ساینا', 'شاهین', 'سراتو', 'توسان', 'تیگو ۸ پرو', 'کمری', 'ساندرو'];
        $bodies = ['سدان', 'شاسی‌بلند', 'هاچ‌بک', 'کوپه', 'وانت'];

        return view('home.cars', compact('posts', 'filters', 'brands', 'models', 'bodies', 'favoriteIds'));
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
            ->whereKeyNot($post->id)
            ->with(['images', 'car', 'company'])
            ->latest()
            ->take(4)
            ->get();

        return view('home.car', compact('post', 'related', 'favoriteIds'));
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
