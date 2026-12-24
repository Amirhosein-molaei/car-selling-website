<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    /**
     * List all support conversations with statuses.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $allowed = [
            SupportConversation::STATUS_UNSEEN,
            SupportConversation::STATUS_SEEN,
            SupportConversation::STATUS_ANSWERED,
            SupportConversation::STATUS_FINISHED,
        ];

        if (! in_array($status, $allowed, true)) {
            $status = '';
        }

        $conversations = SupportConversation::with(['user', 'latestMessage'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('user', function ($user) use ($search) {
                        $user->where('phone', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    })->orWhereHas('messages', function ($message) use ($search) {
                        $message->where('body', 'like', "%{$search}%");
                    });
                });
            })
            ->latest('last_message_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all' => SupportConversation::count(),
            'unseen' => SupportConversation::where('status', SupportConversation::STATUS_UNSEEN)->count(),
            'seen' => SupportConversation::where('status', SupportConversation::STATUS_SEEN)->count(),
            'answered' => SupportConversation::where('status', SupportConversation::STATUS_ANSWERED)->count(),
            'finished' => SupportConversation::where('status', SupportConversation::STATUS_FINISHED)->count(),
        ];

        return view('admin.support.index', compact('conversations', 'search', 'status', 'counts'));
    }

    /**
     * Show one conversation with its messages. An unseen conversation becomes seen.
     */
    public function show(SupportConversation $conversation): View
    {
        if ($conversation->status === SupportConversation::STATUS_UNSEEN) {
            $conversation->update(['status' => SupportConversation::STATUS_SEEN]);
        }

        $conversation->load('user');
        $messages = $conversation->messages()
            ->with(['admin.user', 'superAdmin.user'])
            ->orderBy('id')
            ->get();

        return view('admin.support.show', compact('conversation', 'messages'));
    }

    /**
     * Save an admin reply with an optional image and mark the conversation as answered.
     */
    public function reply(Request $request, SupportConversation $conversation): RedirectResponse
    {
        if ($conversation->isClosed()) {
            return back()->with('error', 'این گفتگو بسته شده است و امکان پاسخ ندارد.');
        }

        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:3000', 'required_without:image'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
        ], [
            'body.required_without' => 'متن پاسخ یا تصویر را وارد کنید.',
            'image.uploaded' => 'حجم تصویر حداکثر ۲ مگابایت است.',
            'image.image' => 'فقط فایل تصویر مجاز است.',
            'image.mimes' => 'فرمت تصویر باید JPG، PNG، WebP یا GIF باشد.',
            'image.max' => 'حجم تصویر حداکثر ۲ مگابایت است.',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('support', 'local')
            : null;

        $conversation->messages()->create([
            'sender' => SupportMessage::SENDER_ADMIN,
            'admin_id' => $request->user()->admin?->id,
            'super_admin_id' => $request->user()->superAdmin?->id,
            'body' => trim((string) ($data['body'] ?? '')),
            'image_path' => $imagePath,
        ]);

        $conversation->update([
            'status' => SupportConversation::STATUS_ANSWERED,
            'last_message_at' => now(),
        ]);

        return back()->with('success', 'پاسخ شما ثبت شد.');
    }

    /**
     * Close the conversation. A closed conversation cannot get new messages.
     */
    public function finish(SupportConversation $conversation): RedirectResponse
    {
        $conversation->update(['status' => SupportConversation::STATUS_FINISHED]);

        return back()->with('success', 'گفتگو بسته شد.');
    }
}
