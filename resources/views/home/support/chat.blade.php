@extends('home.master')

@section('title', 'پشتیبانی')

@section('content')
    <div class="support-page">
        <div class="container-site">
            <div class="support-chat-card" data-support-chat
                data-messages-url="{{ route('support.messages') }}"
                data-store-url="{{ route('support.messages.store') }}"
                data-auth="{{ auth()->check() ? '1' : '0' }}">
                <header class="support-chat-head">
                    <span class="support-chat-avatar" aria-hidden="true">
                        <svg viewBox="0 0 48 48" width="30" height="30">
                            <rect x="10" y="12" width="28" height="24" rx="8" fill="#a7f3d0" />
                            <rect x="15" y="19" width="18" height="11" rx="5" fill="#1f1b5e" />
                            <circle cx="20.5" cy="24.5" r="2" fill="#a7f3d0" />
                            <circle cx="27.5" cy="24.5" r="2" fill="#a7f3d0" />
                            <line x1="24" y1="12" x2="24" y2="7" stroke="#a7f3d0" stroke-width="2.5"
                                stroke-linecap="round" />
                            <circle cx="24" cy="6" r="2.5" fill="#a7f3d0" />
                        </svg>
                    </span>
                    <div>
                        <h1>پشتیبانی ماشین‌بان</h1>
                        <p>پیام خود را برای تیم پشتیبانی بنویسید.</p>
                    </div>
                </header>

                <div class="support-chat-messages" data-support-messages aria-live="polite">
                    @forelse ($messages as $message)
                        <div class="support-bubble support-bubble--{{ $message->sender }}">
                            <span class="support-bubble__meta">{{ $message->senderLabel() }}</span>
                            @if (filled($message->body))
                                <p>{{ $message->body }}</p>
                            @endif
                            @if ($message->image_path)
                                <a href="{{ route('support.attachment', $message) }}" target="_blank" rel="noopener"
                                    class="support-bubble__image">
                                    <img src="{{ route('support.attachment', $message) }}" alt="تصویر پیام">
                                </a>
                            @endif
                            <time
                                datetime="{{ $message->created_at?->toIso8601String() }}">{{ $message->created_at?->format('H:i') }}</time>
                        </div>
                    @empty
                        <div class="support-chat-empty" data-support-empty>
                            <p>سلام! 👋 چطور می‌توانیم کمکتان کنیم؟</p>
                            <p>پیام خود را بنویسید تا تیم پشتیبانی پاسخ دهد.</p>
                        </div>
                    @endforelse
                </div>

                <div class="support-chat-notice" data-support-notice hidden></div>

                <form class="support-chat-form" data-support-form enctype="multipart/form-data">
                    <label class="support-upload" title="ارسال تصویر (حداکثر ۲ مگابایت)">
                        <input type="file" name="image" data-support-image hidden
                            accept="image/jpeg,image/png,image/webp,image/gif">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <circle cx="9" cy="9" r="2" />
                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                        </svg>
                        <span class="sr-only">انتخاب تصویر</span>
                    </label>
                    <textarea data-support-input name="message" rows="1" maxlength="2000"
                        placeholder="پیام خود را بنویسید…" aria-label="متن پیام"></textarea>
                    <button type="submit" class="btn btn-primary support-send-btn" data-support-send>ارسال</button>
                </form>
            </div>

            <p class="support-chat-hint">
                پیام‌های شما برای تیم پشتیبانی ارسال می‌شود. ارسال تصویر فقط با فرمت JPG، PNG، WebP یا GIF و حداکثر ۲ مگابایت مجاز است.
                <a href="{{ route('dashboard.messages') }}">مشاهده پیام‌های من</a>
            </p>
        </div>
    </div>

    <div class="support-confirm" data-support-confirm hidden>
        <div class="support-confirm__backdrop" data-support-confirm-cancel></div>
        <div class="support-confirm__panel" role="dialog" aria-modal="true" aria-labelledby="support-confirm-title">
            <h2 id="support-confirm-title">ارسال پیام به تیم پشتیبانی</h2>
            <p>آیا مطمئن هستید که می‌خواهید این پیام را برای تیم پشتیبانی ارسال کنید؟</p>
            <div class="support-confirm__actions">
                <button type="button" class="btn btn-ghost" data-support-confirm-cancel>انصراف</button>
                <button type="button" class="btn btn-primary" data-support-confirm-ok>بله، ارسال شود</button>
            </div>
        </div>
    </div>
@endsection
