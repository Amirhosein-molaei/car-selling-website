<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostImageController extends Controller
{
    /**
     * Display the images of the specified post.
     */
    public function index(Request $request, Post $post)
    {
        $postImages = PostImage::where('post_id', $post->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.post-image.index', compact('post', 'postImages'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PostImage $postImage)
    {
        $postId = $postImage->post_id;

        if ($postImage->address) {
            Storage::disk('public')->delete($postImage->address);
        }

        $postImage->delete();

        return redirect()
            ->route('admin.post.images', $postId)
            ->with('success', 'تصویر آگهی حذف شد.');
    }
}
