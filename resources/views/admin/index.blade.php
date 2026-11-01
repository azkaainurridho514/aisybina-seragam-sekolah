@extends('layouts.admin.main')
@section('title', 'Dashboard')
@section('page', 'Dashboard')
@section('description', '')
@section('main')

    @include('layouts.admin.welcome-banner')

    {{-- Stat cards --}}
    @include('layouts.admin.stat-card', ['stats' => $stats])

    {{-- Produk terbaru & kategori --}}
    <section class="row g-4 mb-5">
        <div class="col-12 col-xl-8">
            @include('layouts.admin.latest-products', ['latestProducts' => $latestProducts])
        </div>
        <div class="col-12 col-xl-4">
            @include('layouts.admin.category-summary', [
                'categories' => $categories,
                'total' => $stats['total'],
            ])
        </div>
    </section>

@endsection
