@extends('layouts.app')

@section('app', 'Manajemen Stok — POS Pak Mushab')

@section('content')
    <main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64" data-stock-page
        data-error-modal="{{ $errors->any() ? old('_modal', '') : '' }}">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Manajemen Stok</h1>
                    <p class="mt-1 text-sm text-gray-600">Pantau stok produk dan catat setiap pergerakan inventaris.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" data-modal-open="stock-in-modal"
                        class="btn-press inline-flex min-h-11 items-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700">
                        <span aria-hidden="true">＋</span> Stok Masuk
                    </button>
                    <button type="button" data-modal-open="stock-out-modal"
                        class="btn-press inline-flex min-h-11 items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700">
                        <span aria-hidden="true">－</span> Stok Keluar
                    </button>
                    <button type="button" data-modal-open="stock-adjust-modal"
                        class="btn-press inline-flex min-h-11 items-center gap-2 rounded-xl bg-mustard px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-mustard/20 transition hover:bg-amber-600">
                        <span aria-hidden="true">↔</span> Penyesuaian
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div role="status"
                    class="mb-4 flex items-start justify-between gap-3 rounded-xl border-l-4 border-green-500 bg-green-50 px-4 py-3 text-sm text-green-800">
                    <span>{{ session('success') }}</span>
                    <button type="button" data-dismiss-alert aria-label="Tutup notifikasi"
                        class="font-bold text-green-800">×</button>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert"
                    class="mb-4 rounded-xl border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Periksa kembali data stok.</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section aria-label="Ringkasan stok" class="mb-5 grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Total Produk</p>
                    <p class="mt-1 text-2xl font-bold text-deep-burgundy">{{ number_format($stats['total_items']) }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Total Stok</p>
                    <p class="mt-1 text-2xl font-bold text-terracotta">{{ number_format($stats['total_stock']) }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Stok Menipis</p>
                    <p class="mt-1 text-2xl font-bold text-amber-600">{{ number_format($stats['low_stock']) }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Stok Habis</p>
                    <p class="mt-1 text-2xl font-bold text-red-600">{{ number_format($stats['empty_stock']) }}</p>
                </div>
            </section>

            <nav aria-label="Bagian manajemen stok" class="mb-4 flex flex-wrap gap-2">
                <a href="{{ route('stock.index', ['tab' => 'stock']) }}" @class([
                    'btn-press inline-flex min-h-11 items-center rounded-xl px-4 py-2.5 text-sm font-semibold transition',
                    'bg-gradient-to-r from-terracotta to-terracotta-dark text-white shadow-md' =>
                        $activeTab === 'stock',
                    'bg-white text-deep-burgundy hover:bg-cream' => $activeTab !== 'stock',
                ])>
                    Daftar Stok
                </a>
                <a href="{{ route('stock.index', ['tab' => 'history']) }}" @class([
                    'btn-press inline-flex min-h-11 items-center rounded-xl px-4 py-2.5 text-sm font-semibold transition',
                    'bg-gradient-to-r from-terracotta to-terracotta-dark text-white shadow-md' =>
                        $activeTab === 'history',
                    'bg-white text-deep-burgundy hover:bg-cream' => $activeTab !== 'history',
                ])>
                    Riwayat Pergerakan
                </a>
            </nav>

            @if ($activeTab === 'stock')
                <form method="GET" action="{{ route('stock.index') }}" class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
                    <input type="hidden" name="tab" value="stock">
                    <div class="flex flex-col gap-3 md:flex-row">
                        <label class="flex-1">
                            <span class="sr-only">Cari nama produk atau kategori</span>
                            <input type="search" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama produk atau kategori..."
                                class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm transition focus:border-terracotta focus:bg-white focus:outline-none">
                        </label>
                        <label>
                            <span class="sr-only">Filter produk</span>
                            <select name="product_id"
                                class="min-h-11 w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm font-medium text-gray-700 focus:border-terracotta focus:outline-none md:w-56">
                                <option value="">Semua Produk</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected((string) request('product_id') === (string) $product->id)>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="sr-only">Filter kondisi stok</span>
                            <select name="stock_status"
                                class="min-h-11 w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm font-medium text-gray-700 focus:border-terracotta focus:outline-none md:w-48">
                                <option value="">Semua Kondisi</option>
                                <option value="available" @selected(request('stock_status') === 'available')>Tersedia</option>
                                <option value="low" @selected(request('stock_status') === 'low')>Menipis</option>
                                <option value="empty" @selected(request('stock_status') === 'empty')>Habis</option>
                            </select>
                        </label>
                        <button type="submit"
                            class="min-h-11 rounded-xl bg-deep-burgundy px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-burgundy">
                            Terapkan
                        </button>
                        <a href="{{ route('stock.index', ['tab' => 'stock']) }}"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-200">
                            Reset
                        </a>
                    </div>
                </form>

                <section class="hidden overflow-hidden rounded-2xl bg-white shadow-sm md:block">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-cream/60 text-xs uppercase tracking-wider text-gray-600">
                                <tr>
                                    <th scope="col" class="px-5 py-3 font-semibold">No</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Produk</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Kategori</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Stok</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Min. Stok</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Terakhir Update</th>
                                    <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($stocks as $index => $product)
                                    <tr class="transition hover:bg-cream/30">
                                        <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                            {{ $stocks->firstItem() + $index }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-cream">
                                                    @if ($product->photo)
                                                        <img src="{{ Storage::disk('public')->url($product->photo) }}"
                                                            alt="{{ $product->name }}" class="h-full w-full object-cover"
                                                            loading="lazy">
                                                    @else
                                                        <svg class="size-6 text-terracotta" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.7"
                                                                d="m4 7 8-4 8 4v10l-8 4-8-4V7Zm0 0 8 4 8-4m-8 4v10" />
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-gray-900">{{ $product->name }}
                                                    </p>
                                                    <p class="truncate text-xs text-gray-500">{{ $product->unit }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-gray-700">{{ $product->category?->name ?? '—' }}</td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span @class([
                                                'rounded-full px-2.5 py-1 text-xs font-semibold',
                                                'bg-red-100 text-red-700' => $product->stock === 0,
                                                'bg-amber-100 text-amber-800' =>
                                                    $product->stock > 0 && $product->stock <= $product->minimum_stock,
                                                'bg-green-100 text-green-700' => $product->stock > $product->minimum_stock,
                                            ])>
                                                {{ number_format($product->stock) }} {{ $product->unit }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                            {{ number_format($product->minimum_stock) }} {{ $product->unit }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-xs text-gray-500">
                                            {{ $product->updated_at?->format('d/m/Y H:i') ?? '—' }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div class="flex justify-end gap-1">
                                                {{-- Stok Masuk --}}
                                                <button type="button" data-modal-open="stock-in-modal"
                                                    data-stock-product="{{ $product->id }}"
                                                    aria-label="Stok masuk {{ $product->name }}" title="Stok Masuk"
                                                    class="rounded-lg p-2 text-green-700 transition hover:bg-green-50">
                                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <path d="M12 8v8M8 12h8" />
                                                    </svg>
                                                </button>

                                                {{-- Stok Keluar --}}
                                                <button type="button" data-modal-open="stock-out-modal"
                                                    data-stock-product="{{ $product->id }}"
                                                    aria-label="Stok keluar {{ $product->name }}" title="Stok Keluar"
                                                    class="rounded-lg p-2 text-red-700 transition hover:bg-red-50">
                                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <path d="M8 12h8" />
                                                    </svg>
                                                </button>

                                                {{-- Penyesuaian Stok --}}
                                                <button type="button" data-modal-open="stock-adjust-modal"
                                                    data-stock-product="{{ $product->id }}"
                                                    aria-label="Sesuaikan stok {{ $product->name }}"
                                                    title="Penyesuaian Stok"
                                                    class="rounded-lg p-2 text-amber-700 transition hover:bg-amber-50">
                                                    <svg class="size-5" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path d="M4 21v-7m0-4V3m8 18v-9m0-4V3m8 18v-5m0-4V3" />
                                                        <path d="M2 14h4m4-6h4m4 8h4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-500">
                                            Tidak ada produk yang cocok dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="space-y-3 md:hidden">
                    @forelse ($stocks as $product)
                        <article class="rounded-2xl bg-white p-4 shadow-sm">
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-cream">
                                    @if ($product->photo)
                                        <img src="{{ Storage::disk('public')->url($product->photo) }}"
                                            alt="{{ $product->name }}" class="h-full w-full object-cover"
                                            loading="lazy">
                                    @else
                                        <svg class="size-7 text-terracotta" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                d="m4 7 8-4 8 4v10l-8 4-8-4V7Zm0 0 8 4 8-4m-8 4v10" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-gray-900">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->category?->name ?? 'Tanpa kategori' }}
                                    </p>
                                    <p class="mt-2 text-sm font-bold text-deep-burgundy">
                                        {{ number_format($product->stock) }} {{ $product->unit }}
                                        <span class="text-xs font-normal text-gray-500">
                                            (min. {{ number_format($product->minimum_stock) }})
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3 flex justify-end gap-2 border-t border-gray-100 pt-3">
                                <button type="button" data-modal-open="stock-in-modal"
                                    data-stock-product="{{ $product->id }}"
                                    class="rounded-lg px-3 py-2 text-sm font-medium text-green-700 hover:bg-green-50">
                                    Stok Masuk
                                </button>
                                <button type="button" data-modal-open="stock-adjust-modal"
                                    data-stock-product="{{ $product->id }}"
                                    class="rounded-lg px-3 py-2 text-sm font-medium text-amber-700 hover:bg-amber-50">
                                    Sesuaikan
                                </button>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl bg-white px-4 py-12 text-center text-sm text-gray-500 shadow-sm">
                            Tidak ada produk yang cocok dengan filter.
                        </div>
                    @endforelse
                </section>

                <div class="mt-4">{{ $stocks->links() }}</div>
            @else
                <form method="GET" action="{{ route('stock.index') }}"
                    class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
                    <input type="hidden" name="tab" value="history">
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-5">
                        <label>
                            <span class="mb-1 block text-xs font-semibold text-gray-600">Dari Tanggal</span>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2 text-sm focus:border-terracotta focus:outline-none">
                        </label>
                        <label>
                            <span class="mb-1 block text-xs font-semibold text-gray-600">Sampai Tanggal</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2 text-sm focus:border-terracotta focus:outline-none">
                        </label>
                        <label>
                            <span class="mb-1 block text-xs font-semibold text-gray-600">Produk</span>
                            <select name="product_id"
                                class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2 text-sm focus:border-terracotta focus:outline-none">
                                <option value="">Semua Produk</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected((string) request('product_id') === (string) $product->id)>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="mb-1 block text-xs font-semibold text-gray-600">Tipe</span>
                            <select name="movement_type"
                                class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2 text-sm focus:border-terracotta focus:outline-none">
                                <option value="">Semua Tipe</option>
                                <option value="in" @selected(request('movement_type') === 'in')>Stok Masuk</option>
                                <option value="out" @selected(request('movement_type') === 'out')>Stok Keluar</option>
                                <option value="adjustment" @selected(request('movement_type') === 'adjustment')>Penyesuaian</option>
                            </select>
                        </label>
                        <div class="flex items-end gap-2">
                            <button type="submit"
                                class="min-h-11 flex-1 rounded-xl bg-deep-burgundy px-4 py-2 text-sm font-semibold text-white transition hover:bg-burgundy">
                                Terapkan
                            </button>
                            <a href="{{ route('stock.index', ['tab' => 'history']) }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-xl bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-cream/60 text-xs uppercase tracking-wider text-gray-600">
                                <tr>
                                    <th scope="col" class="px-5 py-3 font-semibold">Tanggal</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Produk</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Tipe</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Perubahan</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Stok Sebelum</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Stok Sesudah</th>
                                    <th scope="col" class="px-5 py-3 font-semibold">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($movements as $movement)
                                    @php($difference = $movement->stock_after - $movement->stock_before)
                                    <tr class="transition hover:bg-cream/30">
                                        <td class="whitespace-nowrap px-5 py-4 text-xs text-gray-600">
                                            {{ $movement->created_at?->format('d/m/Y H:i') ?? '—' }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-gray-900">
                                                {{ $movement->product?->name ?? 'Produk dihapus' }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ $movement->product?->category?->name ?? '—' }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span @class([
                                                'rounded-full px-2.5 py-1 text-xs font-semibold',
                                                'bg-green-100 text-green-700' => $movement->type === 'in',
                                                'bg-red-100 text-red-700' => $movement->type === 'out',
                                                'bg-amber-100 text-amber-700' => $movement->type === 'adjustment',
                                            ])>
                                                {{ match ($movement->type) {
                                                    'in' => 'Stok Masuk',
                                                    'out' => 'Stok Keluar',
                                                    'adjustment' => 'Penyesuaian',
                                                    default => ucfirst($movement->type),
                                                } }}
                                            </span>
                                        </td>
                                        <td @class([
                                            'whitespace-nowrap px-5 py-4 font-bold',
                                            'text-green-600' => $difference > 0,
                                            'text-red-600' => $difference < 0,
                                            'text-gray-600' => $difference === 0,
                                        ])>
                                            {{ $difference > 0 ? '+' : '' }}{{ number_format($difference) }}
                                        </td>
                                        <td class="px-5 py-4 text-gray-600">{{ number_format($movement->stock_before) }}
                                        </td>
                                        <td class="px-5 py-4 font-semibold text-deep-burgundy">
                                            {{ number_format($movement->stock_after) }}
                                        </td>
                                        <td class="max-w-xs px-5 py-4 text-xs text-gray-600">
                                            {{ $movement->description ?: '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-500">
                                            Belum ada riwayat pergerakan stok yang cocok dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
                <div class="mt-4">{{ $movements->links() }}</div>
            @endif
        </div>
    </main>

    @foreach ([
            'stock-in-modal' => ['title' => 'Stok Masuk', 'route' => 'stock.stockIn', 'button' => 'Proses Masuk', 'quantity' => 'Jumlah Masuk'],
            'stock-out-modal' => ['title' => 'Stok Keluar', 'route' => 'stock.stockOut', 'button' => 'Proses Keluar', 'quantity' => 'Jumlah Keluar'],
            'stock-adjust-modal' => ['title' => 'Penyesuaian Stok', 'route' => 'stock.adjustStock', 'button' => 'Simpan Penyesuaian', 'quantity' => 'Stok Fisik'],
        ] as $modalId => $modal)
        <dialog id="{{ $modalId }}" data-ui-modal data-stock-modal="{{ $modalId }}"
            class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-bold text-deep-burgundy">{{ $modal['title'] }}</h2>
                <button type="button" data-modal-close aria-label="Tutup"
                    class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100">×</button>
            </div>
            <form method="POST" action="{{ route($modal['route'], ['product' => '__PRODUCT__']) }}"
                data-stock-action-form data-action-template="{{ route($modal['route'], ['product' => '__PRODUCT__']) }}"
                data-stock-action="{{ $modal['route'] }}" class="space-y-4 p-6">
                @csrf
                <input type="hidden" name="_modal" value="{{ $modalId }}">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-semibold text-gray-700">Produk <span
                            class="text-red-500">*</span></span>
                    <select name="product_id" required data-stock-product-select
                        class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                        <option value="">Pilih produk...</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected((string) old('product_id') === (string) $product->id)>
                                {{ $product->name }} (Stok: {{ number_format($product->stock) }} {{ $product->unit }})
                            </option>
                        @endforeach
                    </select>
                </label>

                @if ($modal['route'] === 'stock.adjustStock')
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-gray-700">{{ $modal['quantity'] }} <span
                                class="text-red-500">*</span></span>
                        <input type="number" name="stock" required min="0" value="{{ old('stock') }}"
                            class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                    </label>
                @else
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-gray-700">{{ $modal['quantity'] }} <span
                                class="text-red-500">*</span></span>
                        <input type="number" name="quantity" required min="1" value="{{ old('quantity', 1) }}"
                            class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                    </label>
                @endif

                <label class="block">
                    <span class="mb-1.5 block text-sm font-semibold text-gray-700">
                        {{ $modal['route'] === 'stock.adjustStock' ? 'Alasan Penyesuaian' : 'Keterangan' }}
                    </span>
                    <textarea name="description" rows="2" maxlength="255"
                        placeholder="{{ $modal['route'] === 'stock.adjustStock' ? 'Contoh: hasil stock opname' : 'Catatan tambahan...' }}"
                        class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">{{ old('description') }}</textarea>
                </label>

                <div class="flex gap-2 pt-2">
                    <button type="button" data-modal-close
                        class="min-h-11 flex-1 rounded-xl bg-gray-100 px-4 py-2.5 font-semibold text-gray-700 transition hover:bg-gray-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="min-h-11 flex-1 rounded-xl bg-deep-burgundy px-4 py-2.5 font-semibold text-white transition hover:bg-burgundy">
                        {{ $modal['button'] }}
                    </button>
                </div>
            </form>
        </dialog>
    @endforeach
@endsection
