<?php

namespace App\Http\Controllers;

use App\Models\SupportConversation;
use App\Models\SupportMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportController extends Controller
{
    /**
     * The support chat page. Closed chats are not shown here.
     */
    public function chat(Request $request): View
    {
        $conversation = $this->findOpenConversation($request);
        $messages = $conversation
            ? $conversation->messages()->with(['admin.user', 'superAdmin.user'])->orderBy('id')->get()
            : collect();

        return view('home.support.chat', compact('conversation', 'messages'));
    }

    /**
     * JSON messages of the current open conversation (used by polling).
     */
    public function messages(Request $request): JsonResponse
    {
        $conversation = $this->findOpenConversation($request);

        return response()->json([
            'status' => $conversation?->status ?? SupportConversation::STATUS_UNSEEN,
            'messages' => $this->serializeMessages($conversation),
        ]);
    }

    /**
     * Store a user message with an optional image for the support team.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['nullable', 'string', 'max:2000', 'required_without:image'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
        ], $this->imageMessages());

        $conversation = $this->findOpenConversation($request) ?? SupportConversation::create([
            'user_id' => $request->user()->id,
            'session_id' => $request->session()->getId(),
            'status' => SupportConversation::STATUS_UNSEEN,
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('support', 'local')
            : null;

        $conversation->messages()->create([
            'sender' => SupportMessage::SENDER_USER,
            'body' => trim((string) ($data['message'] ?? '')),
            'image_path' => $imagePath,
        ]);

        $conversation->forceFill([
            'status' => SupportConversation::STATUS_UNSEEN,
            'last_message_at' => now(),
        ])->save();

        return response()->json([
            'status' => $conversation->status,
            'messages' => $this->serializeMessages($conversation->fresh()),
        ]);
    }

    /**
     * Serve a message image to its owner or to an admin. Files are stored privately.
     */
    public function attachment(Request $request, SupportMessage $message): StreamedResponse
    {
        $user = $request->user();
        $conversation = $message->conversation;

        $isOwner = $conversation && $conversation->user_id === $user->id;
        abort_unless($isOwner || $user->isAdmin(), 403);
        abort_unless($message->image_path && Storage::disk('local')->exists($message->image_path), 404);

        return Storage::disk('local')->response($message->image_path);
    }

    private function findOpenConversation(Request $request): ?SupportConversation
    {
        return SupportConversation::where('user_id', $request->user()->id)
            ->open()
            ->latest('id')
            ->first();
    }

    /**
     * @return array<string, string>
     */
    private function imageMessages(): array
    {
        return [
            'message.required_without' => 'متن پیام یا تصویر را وارد کنید.',
            'message.max' => 'متن پیام حداکثر ۲۰۰۰ حرف است.',
            'image.uploaded' => 'حجم تصویر حداکثر ۲ مگابایت است.',
            'image.image' => 'فقط فایل تصویر مجاز است.',
            'image.mimes' => 'فرمت تصویر باید JPG، PNG، WebP یا GIF باشد.',
            'image.max' => 'حجم تصویر حداکثر ۲ مگابایت است.',
        ];
    }

    private function serializeMessages(?SupportConversation $conversation): array
    {
        if (! $conversation) {
            return [];
        }

        return $conversation->messages()
            ->with(['admin.user', 'superAdmin.user'])
            ->orderBy('id')
            ->get()
            ->map(fn (SupportMessage $message) => [
                'id' => $message->id,
                'sender' => $message->sender,
                'sender_label' => $message->senderLabel(),
                'body' => $message->body,
                'time' => $message->created_at?->format('H:i'),
                'image_url' => $message->image_path ? route('support.attachment', $message) : null,
            ])
            ->all();
    }
}
