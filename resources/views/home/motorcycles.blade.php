@extends('home.master')

@section('title', 'خرید موتورسیکلت')

@push('scripts')
    <script src="{{ asset('js/toggle.js') }}" defer></script>
@endpush

@section('content')
    @include('home.partials.vehicle-listing', [
        'vehicle' => 'motorcycle',
        'title' => 'خرید موتورسیکلت',
        'route' => route('home.motorcycles'),
    ])
@endsection
