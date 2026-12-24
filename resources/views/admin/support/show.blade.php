@extends('admin.master')

@section('title', 'گفتگوی پشتیبانی')
@section('heading', 'گفتگوی پشتیبانی')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('admin.support.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست</a>
        <div class="flex flex-wrap items-center gap-2">
            <span class="{{ $conversation->statusBadgeClass() }}">{{ $conversation->statusLabel() }}</span>
        </div>
    </div>

    <section data-reveal class="card reveal overflow-hidden">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5">
            <div>
                <h2 class="text-lg font-black">
                    {{ $conversation->user?->profileName() ?? 'کاربر مهمان' }}
                    <span class="text-xs font-normal text-muted">#{{ $conversation->id }}</span>
                </h2>
                <p class="mt-1 text-xs text-muted">
                    @if ($conversation->user?->phone)
                        <span dir="ltr">{{ $conversation->user->phone }}</span> —
                    @endif
                    تاریخ گفتگو:
                    {{ $conversation->created_at?->format('Y/m/d H:i') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (! $conversation->isClosed())
                    <form method="POST" action="{{ route('admin.support.finish', $conversation) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger py-2.5">بستن گفتگو</button>
                    </form>
                @endif
            </div>
        </header>

        <div class="support-thread p-5">
            @forelse ($messages as $message)
                <div class="support-bubble support-bubble--{{ $message->sender }}">
                    <span class="support-bubble__meta">
                        @if ($message->isFromUser())
                            {{ $conversation->user?->profileName() ?? 'کاربر' }}
                        @else
                            {{ $message->senderLabel() }}
                        @endif
                    </span>
                    @if (filled($message->body))
                        <p>{{ $message->body }}</p>
                    @endif
                    @if ($message->image_path)
                        <a href="{{ route('support.attachment', $message) }}" target="_blank" rel="noopener"
                            class="support-bubble__image">
                            <img src="{{ route('support.attachment', $message) }}" alt="تصویر پیام">
                        </a>
                    @endif
                    <time>{{ $message->created_at?->format('Y/m/d H:i') }}</time>
                </div>
            @empty
                <p class="text-sm text-muted">پیامی ثبت نشده است.</p>
            @endforelse
        </div>

        @if ($conversation->isClosed())
            <div class="border-t border-line p-5">
                <p class="text-sm font-bold text-muted">این گفتگو بسته شده است. امکان ارسال پیام در این گفتگو وجود ندارد.</p>
            </div>
        @else
        <form method="POST" action="{{ route('admin.support.reply', $conversation) }}" enctype="multipart/form-data"
            class="border-t border-line p-5">
            @csrf
            <label for="support-reply" class="mb-2 block text-sm font-bold">پاسخ شما</label>
            <textarea id="support-reply" name="body" rows="4" class="field w-full" placeholder="پاسخ خود را بنویسید…">{{ old('body') }}</textarea>
            @error('body')
                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
            @enderror
            <div class="mt-3">
                <label for="support-reply-image" class="mb-2 block text-sm font-bold">تصویر (اختیاری)</label>
                <input id="support-reply-image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"
                    class="field w-full">
                <p class="mt-1 text-xs text-muted">فقط تصویر JPG، PNG، WebP یا GIF تا ۲ مگابایت.</p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>
            <div class="mt-3 flex justify-end">
                <button type="submit" class="btn btn-primary">ارسال پاسخ</button>
            </div>
        </form>
        @endif
    </section>
@endsection
