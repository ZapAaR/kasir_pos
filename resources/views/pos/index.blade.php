@extends('layouts.app')

@section('app', 'Kasir — POS Pak Mushab')

@section('content')
    <main class="min-h-screen bg-warm-bg px-4 pb-8 pt-20 md:px-6 lg:ml-64">
        <div class="mx-auto max-w-[1600px]">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-terracotta">Point of sale</p>
                    <h1 class="text-2xl font-extrabold tracking-tight text-deep-burgundy sm:text-3xl">Katalog produk</h1>
                    <p class="mt-1 text-sm text-gray-500">Pilih produk untuk memulai pesanan.</p>
                </div>
                <span class="rounded-full border border-cream bg-white px-3 py-1.5 text-xs font-semibold text-gray-500">Kasir · Shift aktif</span>
            </div>

            <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_360px]">
                <section class="min-w-0">
                    <div class="rounded-2xl border border-[#eee7dc] bg-white p-4 shadow-sm sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <label class="relative block min-w-0 flex-1">
                                <span class="sr-only">Cari produk</span>
                                <svg class="absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" stroke-width="1.8"></circle>
                                    <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4"></path>
                                </svg>
                                <input type="search" placeholder="Cari nama produk..." class="h-12 w-full rounded-xl border border-[#eee7dc] bg-cream/50 pl-11 pr-4 text-sm outline-none transition placeholder:text-gray-400 focus:border-terracotta focus:bg-white focus:ring-4 focus:ring-terracotta/10">
                            </label>
                            <button type="button" class="inline-flex h-12 items-center justify-center gap-2 rounded-xl border border-[#eee7dc] px-4 text-sm font-semibold text-gray-600 transition hover:border-terracotta/40 hover:bg-cream/50">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M7 12h10m-7 6h4"></path>
                                </svg>
                                Filter
                            </button>
                        </div>

                        <div class="mt-4 flex gap-2 overflow-x-auto overscroll-x-contain pb-2" aria-label="Kategori produk">
                            <button type="button" data-pos-category aria-pressed="true" class="shrink-0 rounded-full border px-4 py-2.5 text-sm font-bold transition">Semua</button>
                            <button type="button" data-pos-category aria-pressed="false" class="shrink-0 rounded-full border px-4 py-2.5 text-sm font-semibold transition">Gorengan</button>
                            <button type="button" data-pos-category aria-pressed="false" class="shrink-0 rounded-full border px-4 py-2.5 text-sm font-semibold transition">Kue basah</button>
                            <button type="button" data-pos-category aria-pressed="false" class="shrink-0 rounded-full border px-4 py-2.5 text-sm font-semibold transition">Roti &amp; pastri</button>
                            <button type="button" data-pos-category aria-pressed="false" class="shrink-0 rounded-full border px-4 py-2.5 text-sm font-semibold transition">Minuman</button>
                            <button type="button" data-pos-category aria-pressed="false" class="shrink-0 rounded-full border px-4 py-2.5 text-sm font-semibold transition">Lainnya</button>
                        </div>
                    </div>

                    <div class="mt-5 flex min-h-[360px] flex-col items-center justify-center rounded-2xl border border-dashed border-[#dfd4c5] bg-white/70 px-6 py-12 text-center">
                        <span class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-cream text-terracotta">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="m3.5 7.7 8.5 4.4 8.5-4.4M12 12.2V21"></path>
                            </svg>
                        </span>
                        <h2 class="text-base font-bold text-deep-burgundy">Katalog produk</h2>
                        <p class="mt-1 max-w-sm text-sm leading-6 text-gray-500">Belum ada produk untuk ditampilkan.</p>
                    </div>
                </section>

                <aside id="pos-order" class="flex min-h-[520px] flex-col overflow-hidden rounded-2xl border border-[#eee7dc] bg-white shadow-sm lg:sticky lg:top-20 lg:h-[calc(100vh-7rem)]">
                    <div class="flex items-center justify-between border-b border-[#f1ece5] px-5 py-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-deep-burgundy">Pesanan</h2>
                            <p class="mt-0.5 text-xs text-gray-500">0 item dipilih</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream text-terracotta">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l2.2 11.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 7H6"></path>
                                <circle cx="10" cy="20" r="1.3"></circle>
                                <circle cx="18" cy="20" r="1.3"></circle>
                            </svg>
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col items-center justify-center px-6 py-10 text-center">
                        <span class="mb-3 text-4xl" aria-hidden="true">🛍️</span>
                        <p class="font-bold text-gray-700">Pesanan masih kosong</p>
                        <p class="mt-1 max-w-[220px] text-sm leading-5 text-gray-400">Produk yang dipilih akan muncul di sini.</p>
                    </div>

                    <div class="border-t border-[#f1ece5] bg-cream/40 p-5">
                        <div class="mb-4 flex items-center justify-between text-sm">
                            <span class="font-medium text-gray-500">Subtotal</span>
                            <span class="font-semibold text-gray-700">Rp 0</span>
                        </div>
                        <div class="mb-4 flex items-center justify-between border-t border-[#e9e1d5] pt-4">
                            <span class="font-bold text-deep-burgundy">Total</span>
                            <span class="text-xl font-extrabold text-deep-burgundy">Rp 0</span>
                        </div>
                        <button type="button" disabled class="flex h-12 w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-terracotta text-sm font-bold text-white opacity-45">
                            Lanjutkan pembayaran
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"></path>
                            </svg>
                        </button>
                        <p class="mt-3 text-center text-[11px] text-gray-400">Pilih produk untuk mengisi pesanan</p>
                    </div>
                </aside>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    @vite('resources/js/pos.js')
@endpush
