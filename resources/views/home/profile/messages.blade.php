@extends('home.master')

@section('title', 'پیام‌های من')
@section('account-href', route('dashboard'))
@section('account-label', 'حساب کاربری')

@section('content')
    <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
        @include('home.profile.partials.sidebar', ['active' => 'profile-messages'])

        <div class="min-w-0 space-y-6">
            <div class="card p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-black">پیام‌های من</h1>
                        <p class="mt-1 text-xs text-muted">گفتگوهای شما با تیم پشتیبانی</p>
                    </div>
                    <a href="{{ route('support.chat') }}" class="btn btn-primary">گفتگوی جدید</a>
                </div>

                @php
                    $tabs = [
                        '' => 'همه',
                        \App\Models\SupportConversation::STATUS_UNSEEN => 'دیده‌نشده',
                        \App\Models\SupportConversation::STATUS_SEEN => 'دیده‌شده',
                        \App\Models\SupportConversation::STATUS_ANSWERED => 'پاسخ‌داده‌شده',
                        \App\Models\SupportConversation::STATUS_FINISHED => 'بسته‌شده',
                    ];
                @endphp
                <div class="mt-4 flex flex-wrap items-center gap-2" role="tablist" aria-label="وضعیت گفتگوها">
                    @foreach ($tabs as $key => $label)
                        <a href="{{ route('dashboard.messages', $key !== '' ? ['status' => $key] : []) }}"
                            role="tab" aria-selected="{{ $status === $key ? 'true' : 'false' }}"
                            class="btn px-3 py-2 text-xs {{ $status === $key ? 'btn-primary' : 'btn-ghost' }}"
                            data-chat-tab="{{ $key === '' ? 'all' : $key }}">
                            {{ $label }}
                            <span class="ms-1 opacity-80">({{ number_format($counts[$key === '' ? 'all' : $key]) }})</span>
                        </a>
                    @endforeach
                </div>
            </div>

            @if (session('success'))
                <div class="card border-mint-400/40 p-4 text-sm font-bold text-mint-600 dark:text-mint-400">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="card border-rose-500/40 p-4 text-sm font-bold text-rose-500">
                    {{ session('error') }}
                </div>
            @endif

            @if ($conversations->isEmpty())
                <div class="card p-8 text-center">
                    <p class="text-lg font-bold">
                        {{ $status === '' ? 'هنوز گفتگویی ندارید' : 'در این وضعیت گفتگویی وجود ندارد' }}
                    </p>
                    <p class="mt-2 text-sm text-muted">از صفحه پشتیبانی سوال خود را بپرسید.</p>
                    <a href="{{ route('support.chat') }}" class="btn btn-primary mt-4">رفتن به پشتیبانی</a>
                </div>
            @else
                <section class="card overflow-hidden">
                    <ul class="divide-y divide-line">
                        @foreach ($conversations as $conversation)
                            @php
                                $hasAdminReply = $conversation->messages->contains(
                                    fn ($message) => $message->sender === \App\Models\SupportMessage::SENDER_ADMIN,
                                );
                                $canDelete = ! $hasAdminReply
                                    && in_array($conversation->status, [
                                        \App\Models\SupportConversation::STATUS_UNSEEN,
                                        \App\Models\SupportConversation::STATUS_SEEN,
                                    ], true);
                            @endphp
                            <li class="flex flex-wrap items-center justify-between gap-3 p-4" data-chat-row>
                                <button type="button" class="support-history-title" data-chat-open
                                    data-chat-target="chat-modal-{{ $conversation->id }}">
                                    <span class="support-history-title__date">
                                        {{ $conversation->created_at?->format('Y/m/d H:i') }}
                                    </span>
                                    <span class="text-xs text-muted">گفتگو #{{ $conversation->id }} —
                                        {{ number_format($conversation->messages->count()) }} پیام</span>
                                </button>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="{{ $conversation->statusBadgeClass() }}" data-chat-status>
                                        {{ $conversation->statusLabel() }}
                                    </span>
                                    @if ($canDelete)
                                        <form method="POST"
                                            action="{{ route('dashboard.messages.destroy', $conversation) }}"
                                            onsubmit="return confirm('آیا از حذف این گفتگو مطمئن هستید؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-ghost px-3 py-1.5 text-xs text-rose-500">حذف گفتگو</button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                @foreach ($conversations as $conversation)
                    @php
                        $hasAdminReply = $conversation->messages->contains(
                            fn ($message) => $message->sender === \App\Models\SupportMessage::SENDER_ADMIN,
                        );
                        $canDelete = ! $hasAdminReply
                            && in_array($conversation->status, [
                                \App\Models\SupportConversation::STATUS_UNSEEN,
                                \App\Models\SupportConversation::STATUS_SEEN,
                            ], true);
                    @endphp
                    <div class="support-confirm support-modal" id="chat-modal-{{ $conversation->id }}" hidden>
                        <div class="support-confirm__backdrop" data-chat-close></div>
                        <div class="support-confirm__panel support-modal__panel" role="dialog" aria-modal="true"
                            aria-labelledby="chat-modal-title-{{ $conversation->id }}">
                            <header class="support-modal__head">
                                <div>
                                    <h2 id="chat-modal-title-{{ $conversation->id }}">
                                        گفتگوی {{ $conversation->created_at?->format('Y/m/d H:i') }}
                                    </h2>
                                    <span class="{{ $conversation->statusBadgeClass() }} mt-2 inline-block">
                                        {{ $conversation->statusLabel() }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if ($canDelete)
                                        <form method="POST"
                                            action="{{ route('dashboard.messages.destroy', $conversation) }}"
                                            onsubmit="return confirm('آیا از حذف این گفتگو مطمئن هستید؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-ghost px-3 py-1.5 text-xs text-rose-500">حذف گفتگو</button>
                                        </form>
                                    @endif
                                    <button type="button" class="btn btn-ghost support-modal__close" data-chat-close
                                        aria-label="بستن">بستن</button>
                                </div>
                            </header>

                            <div class="support-thread mt-4">
                                @forelse ($conversation->messages as $message)
                                    <div class="support-bubble support-bubble--{{ $message->sender }}">
                                        <span class="support-bubble__meta">{{ $message->senderLabel() }}</span>
                                        @if (filled($message->body))
                                            <p>{{ $message->body }}</p>
                                        @endif
                                        @if ($message->image_path)
                                            <a href="{{ route('support.attachment', $message) }}" target="_blank"
                                                rel="noopener" class="support-bubble__image">
                                                <img src="{{ route('support.attachment', $message) }}"
                                                    alt="تصویر پیام">
                                            </a>
                                        @endif
                                        <time>{{ $message->created_at?->format('Y/m/d H:i') }}</time>
                                    </div>
                                @empty
                                    <p class="text-sm text-muted">پیامی وجود ندارد.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
