@extends('home.master')

@section('title', 'خرید خودرو')

@push('scripts')
    <script src="{{ asset('js/toggle.js') }}" defer></script>
@endpush

@section('content')
    @include('home.partials.vehicle-listing', [
        'vehicle' => 'car',
        'title' => 'خرید خودرو',
        'route' => route('home.cars'),
    ])
@endsection
