@php
    $isFavorite = in_array($post->id, $favoriteIds ?? [], true);
    $label = $isFavorite ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها';
@endphp

@if (($variant ?? 'card') === 'card')
    <form method="POST" action="{{ route('favorites.toggle', $post) }}"
        class="absolute left-3 top-3 z-10" style="inset-inline-start: auto; inset-inline-end: 0.75rem;">
        @csrf
        <button type="submit" aria-label="{{ $label }}" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
            class="grid h-9 w-9 place-items-center rounded-full border border-white/20 bg-black/35 text-white shadow backdrop-blur transition hover:scale-110 hover:bg-white hover:text-rose-500 {{ $isFavorite ? '!bg-white !text-rose-500' : '' }}">
            <svg class="h-4 w-4 {{ $isFavorite ? 'fill-current' : '' }}" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path
                    d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
            </svg>
        </button>
    </form>
@else
    <form method="POST" action="{{ route('favorites.toggle', $post) }}">
        @csrf
        <button type="submit" aria-label="{{ $label }}" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
            class="favorite-detail-btn {{ $isFavorite ? 'is-favorite' : '' }}">
            <svg class="h-5 w-5 {{ $isFavorite ? 'fill-current' : '' }}" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path
                    d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
            </svg>
        </button>
    </form>
@endif
