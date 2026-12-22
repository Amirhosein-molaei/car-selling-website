<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $status = in_array($status, ['0', '1'], true) ? $status : '';

        $posts = Post::with(['car', 'company', 'user'])
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', (int) $status);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('city', 'like', "%{$search}%")
                        ->orWhere('color', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('car', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('company', function ($query) use ($search) {
                            $query->where('persian_name', 'like', "%{$search}%")
                                ->orWhere('english_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.post.index', compact('posts', 'search', 'status'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load(['car', 'company', 'user', 'images']);

        return view('admin.post.show', compact('post'));
    }

    /**
     * Approve the specified post.
     */
    public function approve(Post $post)
    {
        $post->update(['status' => Post::STATUS_APPROVED]);

        return back()->with('success', 'آگهی تایید شد.');
    }

    /**
     * Disapprove the specified post.
     */
    public function disapprove(Post $post)
    {
        $post->update(['status' => Post::STATUS_NOT_APPROVED]);

        return back()->with('success', 'تایید آگهی لغو شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->load('images');

        foreach ($post->images as $image) {
            if ($image->address) {
                Storage::disk('public')->delete($image->address);
            }
            $image->delete();
        }

        $post->delete();

        return redirect()
            ->route('admin.post.index')
            ->with('success', 'آگهی و تصاویر آن حذف شد.');
    }
}
