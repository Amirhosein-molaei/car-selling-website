@extends('admin.master')

@section('title', 'تصاویر آگهی')
@section('heading', 'تصاویر آگهی')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">تصاویر آگهی {{ $post->label() }}</h2>
                <p class="mt-1 text-xs text-muted">مدیریت تصاویر آگهی — {{ number_format($postImages->total()) }} تصویر</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.post.show', $post) }}" class="btn btn-ghost py-2.5">مشاهده آگهی</a>
                <a href="{{ route('admin.post.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست آگهی‌ها</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">تصویر</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($postImages as $postImage)
                        <tr class="transition-colors hover:bg-bg/70">
                            <td class="td">
                                <img src="{{ Storage::disk('public')->url($postImage->address) }}" alt="تصویر آگهی"
                                    class="h-14 w-20 rounded-lg border border-line object-cover">
                            </td>
                            <td class="td"><span class="text-muted">{{ $postImage->created_at->format('Y/m/d') }}</span></td>
                            <td class="td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"
                                        data-image-preview
                                        data-image-src="{{ Storage::disk('public')->url($postImage->address) }}"
                                        data-image-alt="تصویر آگهی {{ $post->label() }}"><svg class="h-4 w-4"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></button>
                                    @if (auth()->user()->isSuperAdmin())
<form method="POST" action="{{ route('admin.post-image.destroy', $postImage) }}" class="inline"
                                        data-confirm-delete data-confirm-title="حذف تصویر آگهی"
                                        data-confirm-message="این تصویر از آگهی «{{ $post->label() }}» حذف شود؟ این عملیات قابل بازگشت نیست.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="حذف" aria-label="حذف"
                                            class="action-btn action-delete"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg></button>
                                    </form>
@endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="td py-10 text-center text-muted">
                                برای این آگهی تصویری ثبت نشده است.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">
                @if ($postImages->total() > 0)
                    نمایش {{ $postImages->firstItem() }} تا {{ $postImages->lastItem() }} از {{ $postImages->total() }} تصویر
                @else
                    نمایش ۰ تصویر
                @endif
            </p>
            @if ($postImages->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($postImages->getUrlRange(1, $postImages->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $postImages->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>

    <!-- Image preview pop-up. Opened by [data-image-preview] buttons. -->
    <div id="image-preview-modal" class="modal" data-image-modal hidden>
        <div class="modal-backdrop" data-image-dismiss></div>
        <div class="image-lightbox" role="dialog" aria-modal="true" aria-label="مشاهده تصویر" tabindex="-1">
            <img src="" alt="" data-image-modal-img>
            <button type="button" class="image-lightbox-close" data-image-dismiss aria-label="بستن تصویر">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>
@endsection
