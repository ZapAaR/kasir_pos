@extends('layouts.app')

@section('app', 'Kasir — POS Pak Mushab')

@section('content')
    @php
        $formatRupiah = static function ($amount) {
            [$whole, $fraction] = array_pad(explode('.', (string) $amount, 2), 2, '00');
            $formatted = 'Rp ' . number_format((int) $whole, 0, ',', '.');

            return trim($fraction, '0') === '' ? $formatted : $formatted . ',' . $fraction;
        };
    @endphp

    <main
        data-pos
        data-user-id="{{ auth()->id() }}"
        data-initial-key="{{ (string) \Illuminate\Support\Str::uuid() }}"
        data-completed-key="{{ $confirmation['idempotency_key'] ?? '' }}"
        class="min-h-screen bg-warm-bg px-4 pb-8 pt-20 md:px-6 lg:ml-64">
        <div class="mx-auto max-w-[1600px]">
            <div class="mb-5">
                <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-terracotta">Point of sale</p>
                <h1 class="text-2xl font-extrabold tracking-tight text-deep-burgundy sm:text-3xl">Katalog produk</h1>
                <p class="mt-1 text-sm text-gray-500">Pilih produk untuk memulai pesanan.</p>
            </div>

            @if ($confirmation)
                <section role="status" class="mb-5 rounded-2xl border border-green-200 bg-green-50 p-4 text-green-900">
                    <h2 class="font-bold">Transaksi berhasil</h2>
                    <p class="mt-1 text-sm">
                        Invoice <strong>{{ $confirmation['invoice_number'] }}</strong> ·
                        Total <strong>{{ $formatRupiah($confirmation['total']) }}</strong> ·
                        Uang diterima {{ $formatRupiah($confirmation['paid_amount']) }} ·
                        Kembalian <strong>{{ $formatRupiah($confirmation['change_amount']) }}</strong>
                    </p>
                </section>
            @endif

            @if (session('error'))
                <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-bold">Transaksi belum dapat diproses:</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p data-pos-client-error role="alert" hidden
                class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"></p>

            <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_360px]">
                <section class="min-w-0">
                    <form method="GET" action="{{ route('pos.index') }}"
                        class="mb-5 flex flex-col gap-3 rounded-2xl border border-[#eee7dc] bg-white p-4 shadow-sm sm:flex-row sm:items-end">
                        <label class="min-w-0 flex-1">
                            <span class="mb-1 block text-sm font-semibold text-gray-700">Cari produk</span>
                            <input type="search" name="search" value="{{ request('search') }}"
                                placeholder="Nama atau deskripsi produk"
                                class="h-12 w-full rounded-xl border border-[#eee7dc] bg-cream/50 px-4 text-sm outline-none transition focus:border-terracotta focus:bg-white focus:ring-4 focus:ring-terracotta/10">
                        </label>
                        <label class="min-w-0 sm:w-56">
                            <span class="mb-1 block text-sm font-semibold text-gray-700">Kategori</span>
                            <select name="category_id"
                                class="h-12 w-full rounded-xl border border-[#eee7dc] bg-white px-3 text-sm outline-none focus:border-terracotta focus:ring-4 focus:ring-terracotta/10">
                                <option value="">Semua kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <button type="submit"
                            class="h-12 rounded-xl bg-terracotta px-5 font-bold text-white transition hover:bg-terracotta-dark">
                            Terapkan
                        </button>
                    </form>

                    @if ($products->isEmpty())
                        <div class="flex min-h-[300px] flex-col items-center justify-center rounded-2xl border border-dashed border-[#dfd4c5] bg-white/70 px-6 py-12 text-center">
                            <span class="mb-3 text-4xl" aria-hidden="true">📦</span>
                            <h2 class="font-bold text-deep-burgundy">Produk tidak ditemukan</h2>
                            <p class="mt-1 text-sm text-gray-500">Coba ubah pencarian atau kategori.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                            @foreach ($products as $product)
                                @php
                                    $priceParts = explode('.', (string) $product->selling_price, 2);
                                    $priceWhole = number_format((int) $priceParts[0], 0, ',', '.');
                                    $priceFraction = $priceParts[1] ?? '00';
                                @endphp
                                <article class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-[#eee7dc] bg-white shadow-sm">
                                    @if ($product->photo)
                                        <img src="{{ asset('storage/' . $product->photo) }}" alt=""
                                            class="h-28 w-full object-cover sm:h-36">
                                    @else
                                        <div class="grid h-28 place-items-center bg-cream text-3xl sm:h-36" aria-hidden="true">🥐</div>
                                    @endif
                                    <div class="flex flex-1 flex-col p-3 sm:p-4">
                                        <p class="truncate text-xs font-semibold text-terracotta">
                                            {{ $product->category?->name ?? 'Tanpa kategori' }}
                                        </p>
                                        <h2 class="mt-1 line-clamp-2 min-h-10 font-bold leading-5 text-deep-burgundy">
                                            {{ $product->name }}
                                        </h2>
                                        <p class="mt-2 text-sm font-extrabold text-charcoal">
                                            Rp {{ $priceWhole }}@if (trim($priceFraction, '0') !== '')<span>,{{ $priceFraction }}</span>@endif
                                        </p>
                                        <p class="mt-1 text-xs {{ $product->stock > 0 ? 'text-gray-500' : 'font-semibold text-red-700' }}">
                                            Stok: {{ $product->stock }} {{ $product->unit }}
                                        </p>
                                        <button type="button"
                                            data-add-to-cart
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}"
                                            data-product-price="{{ $product->selling_price }}"
                                            data-product-stock="{{ $product->stock }}"
                                            data-product-unit="{{ $product->unit }}"
                                            data-product-photo="{{ $product->photo ? asset('storage/' . $product->photo) : '' }}"
                                            @disabled($product->stock < 1)
                                            class="mt-3 min-h-11 w-full rounded-xl bg-terracotta px-3 text-sm font-bold text-white transition hover:bg-terracotta-dark disabled:cursor-not-allowed disabled:bg-gray-300">
                                            {{ $product->stock > 0 ? 'Tambah' : 'Stok habis' }}
                                        </button>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <div class="mt-5">{{ $products->links() }}</div>
                    @endif
                </section>

                <aside id="pos-order" class="flex min-h-[440px] flex-col overflow-hidden rounded-2xl border border-[#eee7dc] bg-white shadow-sm lg:sticky lg:top-20 lg:max-h-[calc(100vh-7rem)]">
                    <div class="flex items-center justify-between border-b border-[#f1ece5] px-5 py-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-deep-burgundy">Pesanan</h2>
                            <p data-cart-count class="mt-0.5 text-xs text-gray-500">0 item</p>
                        </div>
                        <button type="button" data-cart-clear disabled
                            class="text-sm font-bold text-terracotta underline-offset-2 hover:underline disabled:cursor-not-allowed disabled:text-gray-300">
                            Kosongkan
                        </button>
                    </div>

                    <div data-cart-list class="min-h-0 flex-1 space-y-3 overflow-y-auto p-4" aria-live="polite"></div>
                    <div data-cart-empty class="flex flex-1 flex-col items-center justify-center px-6 py-10 text-center">
                        <span class="mb-3 text-4xl" aria-hidden="true">🛍️</span>
                        <p class="font-bold text-gray-700">Pesanan masih kosong</p>
                        <p class="mt-1 max-w-[220px] text-sm leading-5 text-gray-400">Produk yang dipilih akan muncul di sini.</p>
                    </div>

                    <div class="border-t border-[#f1ece5] bg-cream/40 p-5">
                        <div class="mb-4 flex items-center justify-between text-sm">
                            <span class="font-medium text-gray-500">Subtotal</span>
                            <span data-cart-subtotal class="font-semibold text-gray-700">Rp 0</span>
                        </div>
                        <div class="mb-4 flex items-center justify-between border-t border-[#e9e1d5] pt-4">
                            <span class="font-bold text-deep-burgundy">Total</span>
                            <span data-cart-total class="text-xl font-extrabold text-deep-burgundy">Rp 0</span>
                        </div>
                        <button type="button" data-checkout-open disabled
                            class="flex h-12 w-full items-center justify-center rounded-xl bg-terracotta text-sm font-bold text-white transition hover:bg-terracotta-dark disabled:cursor-not-allowed disabled:opacity-45">
                            Lanjutkan pembayaran
                        </button>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <dialog data-checkout-dialog class="fixed left-1/2 top-1/2 m-0 max-h-[90vh] w-[calc(100%_-_2rem)] max-w-[30rem] -translate-x-1/2 -translate-y-1/2 overflow-y-auto rounded-2xl p-0 shadow-2xl backdrop:bg-charcoal/60">
        <form method="POST" action="{{ route('sales.store') }}" data-checkout-form class="p-5 sm:p-6">
            @csrf
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-extrabold text-deep-burgundy">Pembayaran tunai</h2>
                    <p class="mt-1 text-sm text-gray-500">Periksa total sebelum menyelesaikan transaksi.</p>
                </div>
                <button type="button" data-checkout-close aria-label="Tutup"
                    class="grid size-10 shrink-0 place-items-center rounded-lg text-xl text-gray-500 hover:bg-cream">×</button>
            </div>

            <div class="mb-5 rounded-xl bg-cream p-4">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Total belanja</span>
                    <strong data-checkout-total class="text-base text-deep-burgundy">Rp 0</strong>
                </div>
                <div class="mt-3 flex justify-between text-sm text-gray-600">
                    <span>Estimasi kembalian</span>
                    <strong data-checkout-change class="text-base text-deep-burgundy">Rp 0</strong>
                </div>
            </div>

            <label for="paid-amount" class="mb-2 block text-sm font-bold text-gray-700">Uang diterima (Rp)</label>
            <input id="paid-amount" name="paid_amount" type="number" min="0" step="0.01" inputmode="decimal" required
                data-paid-amount
                class="h-12 w-full rounded-xl border border-[#dfd4c5] px-4 text-lg font-bold outline-none focus:border-terracotta focus:ring-4 focus:ring-terracotta/10">
            <p data-payment-error class="mt-2 hidden text-sm font-semibold text-red-700" role="alert"></p>

            <div data-order-items></div>
            <input type="hidden" name="idempotency_key" data-idempotency-key>
            <input type="hidden" name="payment_method" value="cash">

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" data-checkout-close
                    class="min-h-12 rounded-xl border border-[#dfd4c5] px-5 font-bold text-gray-700 hover:bg-cream">
                    Kembali
                </button>
                <button type="submit" data-checkout-submit
                    class="min-h-12 rounded-xl bg-terracotta px-5 font-bold text-white hover:bg-terracotta-dark disabled:cursor-wait disabled:opacity-60">
                    Selesaikan transaksi
                </button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    @vite('resources/js/pos.js')
@endpush
