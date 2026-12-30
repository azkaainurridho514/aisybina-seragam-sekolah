@extends('layouts.main')
@section('main')
    <main class="py-5">
        <div class="container">
            <h1 class="mb-4" style="font-size:1.6rem;">Keranjang</h1>

            <div id="cart-list"></div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <h4 class="mb-0">Total: <span id="cart-total">Rp 0</span></h4>

                @if ($master?->whatsapp)
                    <button type="button" class="btn btn-accent" id="btn-checkout">
                        <i class="bi bi-whatsapp me-1"></i> Pesan via WhatsApp
                    </button>
                @endif
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/utils/currency.js') }}"></script>
    <script src="{{ asset('assets/js/checkout.js') }}"></script>
@endpush
