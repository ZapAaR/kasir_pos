@extends('layouts.app')

@section('app', 'Produk — POS Pak Mushab')

@section('content')
    <main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64" data-product-page data-form-context="{{ old('_form', '') }}"
        data-product-id="{{ old('product_id', '') }}">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Produk</h1>
                    <p class="mt-1 text-sm text-gray-600">Kelola produk, harga, dan status stok toko.</p>
                </div>
                <button type="button" data-modal-open="product-create-modal"
                    class="btn-press inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-terracotta to-terracotta-dark px-5 py-2.5 font-semibold text-white shadow-lg shadow-terracotta/30 transition hover:from-terracotta-dark hover:to-terracotta">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Produk
                </button>
            </div>

            @if (session('success'))
                <div role="status"
                    class="mb-4 rounded-xl border-l-4 border-green-500 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert"
                    class="mb-4 rounded-xl border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Periksa kembali data produk.</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('product.index') }}" class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-3 md:flex-row">
                    <label class="relative flex-1">
                        <span class="sr-only">Cari produk</span>
                        <svg class="absolute left-3 top-1/2 size-5 -translate-y-1/2 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z" />
                        </svg>
                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau deskripsi produk..."
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 py-2.5 pl-10 pr-4 text-sm transition focus:border-terracotta focus:bg-white focus:outline-none">
                    </label>
                    <label>
                        <span class="sr-only">Filter kategori</span>
                        <select name="category_id"
                            class="w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm font-medium text-gray-700 focus:border-terracotta focus:outline-none md:w-52">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                    {{ $category->name }}{{ $category->is_active ? '' : ' (Nonaktif)' }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="sr-only">Filter status</span>
                        <select name="is_active"
                            class="w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm font-medium text-gray-700 focus:border-terracotta focus:outline-none md:w-40">
                            <option value="">Semua Status</option>
                            <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                            <option value="0" @selected(request('is_active') === '0')>Nonaktif</option>
                        </select>
                    </label>
                    <label>
                        <span class="sr-only">Filter stok</span>
                        <select name="stock_status"
                            class="w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm font-medium text-gray-700 focus:border-terracotta focus:outline-none md:w-44">
                            <option value="">Semua Stok</option>
                            <option value="low_stock" @selected(request('stock_status') === 'low_stock')>Stok Menipis</option>
                            <option value="out_of_stock" @selected(request('stock_status') === 'out_of_stock')>Stok Habis</option>
                        </select>
                    </label>
                    <button type="submit"
                        class="rounded-xl bg-deep-burgundy px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-burgundy">
                        Terapkan
                    </button>
                    <a href="{{ route('product.index') }}"
                        class="rounded-xl bg-gray-100 px-4 py-2.5 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-200">
                        Reset
                    </a>
                </div>
            </form>

            <section aria-label="Ringkasan produk" class="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Total Produk</p>
                    <p class="mt-1 text-2xl font-bold text-deep-burgundy">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Aktif</p>
                    <p class="mt-1 text-2xl font-bold text-green-600">{{ $stats['active'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Stok Menipis</p>
                    <p class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['low_stock'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Total Stok</p>
                    <p class="mt-1 text-2xl font-bold text-terracotta">
                        {{ number_format($stats['total_stock'], 0, ',', '.') }}</p>
                </div>
            </section>

            <section class="hidden overflow-hidden rounded-2xl bg-white shadow-sm md:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-cream/60 text-xs uppercase tracking-wider text-gray-600">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">No</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Produk</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Kategori</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Harga Jual</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Stok</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($products as $index => $product)
                                <tr class="transition hover:bg-cream/30">
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                        {{ $products->firstItem() + $index }}</td>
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
                                                <p class="truncate font-semibold text-gray-900">{{ $product->name }}</p>
                                                <p class="truncate text-xs text-gray-500">{{ $product->unit }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-gray-700">{{ $product->category?->name ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-terracotta">
                                        Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span
                                            class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->stock === 0 ? 'bg-red-100 text-red-700' : ($product->stock <= $product->minimum_stock ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-700') }}">
                                            {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}
                                            @if ($product->stock === 0)
                                                · Habis
                                            @elseif ($product->stock <= $product->minimum_stock)
                                                · Menipis
                                            @endif
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <form method="POST" action="{{ route('product.status', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active"
                                                value="{{ $product->is_active ? 0 : 1 }}">
                                            <button type="submit" aria-label="Ubah status {{ $product->name }}"
                                                class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $product->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex justify-end gap-1">
                                            <button type="button" data-product-show
                                                data-product-name="{{ $product->name }}"
                                                data-product-description="{{ $product->description }}"
                                                data-product-category="{{ $product->category?->name }}"
                                                data-product-price="{{ number_format((float) $product->selling_price, 0, ',', '.') }}"
                                                data-product-stock="{{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}"
                                                data-product-minimum-stock="{{ number_format($product->minimum_stock, 0, ',', '.') }} {{ $product->unit }}"
                                                data-product-stock-status="{{ $product->stock === 0 ? 'Habis' : ($product->stock <= $product->minimum_stock ? 'Menipis' : 'Aman') }}"
                                                data-product-status="{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}"
                                                data-product-created="{{ $product->created_at?->format('d/m/Y') }}"
                                                data-product-photo="{{ $product->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->photo) : '' }}"
                                                aria-label="Detail {{ $product->name }}"
                                                class="rounded-lg p-2 text-blue-600 transition hover:bg-blue-50">
                                                <svg class="size-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                                </svg>
                                            </button>
                                            <button type="button" data-product-edit
                                                data-product-id="{{ $product->id }}"
                                                data-product-url="{{ route('product.update', $product) }}"
                                                data-product-category-id="{{ $product->category_id }}"
                                                data-product-name="{{ $product->name }}"
                                                data-product-description="{{ $product->description }}"
                                                data-product-cost="{{ $product->cost_price }}"
                                                data-product-price="{{ $product->selling_price }}"
                                                data-product-stock="{{ $product->stock }}"
                                                data-product-minimum-stock="{{ $product->minimum_stock }}"
                                                data-product-unit="{{ $product->unit }}"
                                                data-product-active="{{ $product->is_active ? '1' : '0' }}"
                                                aria-label="Edit {{ $product->name }}"
                                                class="rounded-lg p-2 text-amber-600 transition hover:bg-amber-50">
                                                <svg class="size-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="m16.862 4.487 2.651 2.651M4 20l4.5-1 11-11a1.875 1.875 0 0 0-2.652-2.652l-11 11L4 20Z" />
                                                </svg>
                                            </button>
                                            <button type="button" data-product-delete
                                                data-product-url="{{ route('product.destroy', $product) }}"
                                                data-product-name="{{ $product->name }}"
                                                aria-label="Hapus {{ $product->name }}"
                                                class="rounded-lg p-2 text-red-600 transition hover:bg-red-50">
                                                <svg class="size-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7 18 19H6L5 7m4 4v5m6-5v5M4 7h16M9 7V4h6v3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-14 text-center">
                                        <p class="text-4xl" aria-hidden="true">📦</p>
                                        <p class="mt-3 font-semibold text-gray-700">Belum ada produk</p>
                                        <p class="mt-1 text-sm text-gray-500">Tambahkan produk atau ubah filter pencarian.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="space-y-3 md:hidden" aria-label="Daftar produk">
                @forelse ($products as $product)
                    <article class="rounded-2xl bg-white p-4 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div
                                class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-cream">
                                @if ($product->photo)
                                    <img src="{{ Storage::disk('public')->url($product->photo) }}"
                                        alt="{{ $product->name }}" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <svg class="size-7 text-terracotta" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                            d="m4 7 8-4 8 4v10l-8 4-8-4V7Zm0 0 8 4 8-4m-8 4v10" />
                                    </svg>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h2 class="truncate font-semibold text-gray-900">{{ $product->name }}</h2>
                                        <p class="mt-0.5 truncate text-xs text-gray-500">
                                            {{ $product->category?->name ?? '—' }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('product.status', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_active"
                                            value="{{ $product->is_active ? 0 : 1 }}">
                                        <button type="submit" aria-label="Ubah status {{ $product->name }}"
                                            class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </div>
                                <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-bold text-terracotta">Rp
                                        {{ number_format((float) $product->selling_price, 0, ',', '.') }}</p>
                                    <span
                                        class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $product->stock === 0 ? 'bg-red-100 text-red-700' : ($product->stock <= $product->minimum_stock ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-700') }}">
                                        Stok {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}
                                        @if ($product->stock === 0)
                                            · Habis
                                        @elseif ($product->stock <= $product->minimum_stock)
                                            · Menipis
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 flex justify-end gap-1 border-t border-gray-100 pt-3">
                            <button type="button" data-product-show data-product-name="{{ $product->name }}"
                                data-product-description="{{ $product->description }}"
                                data-product-category="{{ $product->category?->name }}"
                                data-product-price="{{ number_format((float) $product->selling_price, 0, ',', '.') }}"
                                data-product-stock="{{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}"
                                data-product-minimum-stock="{{ number_format($product->minimum_stock, 0, ',', '.') }} {{ $product->unit }}"
                                data-product-stock-status="{{ $product->stock === 0 ? 'Habis' : ($product->stock <= $product->minimum_stock ? 'Menipis' : 'Aman') }}"
                                data-product-status="{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}"
                                data-product-created="{{ $product->created_at?->format('d/m/Y') }}"
                                data-product-photo="{{ $product->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->photo) : '' }}"
                                class="rounded-lg px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50">Detail</button>
                            <button type="button" data-product-edit data-product-id="{{ $product->id }}"
                                data-product-url="{{ route('product.update', $product) }}"
                                data-product-category-id="{{ $product->category_id }}"
                                data-product-name="{{ $product->name }}"
                                data-product-description="{{ $product->description }}"
                                data-product-cost="{{ $product->cost_price }}"
                                data-product-price="{{ $product->selling_price }}"
                                data-product-stock="{{ $product->stock }}"
                                data-product-minimum-stock="{{ $product->minimum_stock }}"
                                data-product-unit="{{ $product->unit }}"
                                data-product-active="{{ $product->is_active ? '1' : '0' }}"
                                class="rounded-lg px-3 py-1.5 text-xs font-medium text-amber-600 hover:bg-amber-50">Edit</button>
                            <button type="button" data-product-delete
                                data-product-url="{{ route('product.destroy', $product) }}"
                                data-product-name="{{ $product->name }}"
                                class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">Hapus</button>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl bg-white px-4 py-14 text-center shadow-sm">
                        <p class="text-4xl" aria-hidden="true">📦</p>
                        <p class="mt-3 font-semibold text-gray-700">Belum ada produk</p>
                        <p class="mt-1 text-sm text-gray-500">Tambahkan produk atau ubah filter pencarian.</p>
                    </div>
                @endforelse
            </section>

            <x-pagination :paginator="$products" />
            
        </div>

        <dialog id="product-create-modal" data-ui-modal aria-labelledby="product-create-title"
            class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-2xl overflow-y-auto rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-6 py-4">
                <h2 id="product-create-title" class="text-lg font-bold text-deep-burgundy">Tambah Produk</h2>
                <button type="button" data-modal-close aria-label="Tutup dialog"
                    class="rounded-lg p-2 text-gray-500 hover:bg-gray-100">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data"
                class="space-y-4 p-6">
                @csrf
                <input type="hidden" name="_form" value="create">
                <div>
                    <label for="create-name" class="mb-1.5 block text-sm font-semibold text-gray-700">Nama Produk</label>
                    <input id="create-name" name="name" value="{{ old('_form') === 'create' ? old('name') : '' }}"
                        required maxlength="255"
                        class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                    @error('name')
                        @if (old('_form') === 'create')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="create-category"
                            class="mb-1.5 block text-sm font-semibold text-gray-700">Kategori</label>
                        <select id="create-category" name="category_id" required
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('_form') === 'create' && (string) old('category_id') === (string) $category->id)>
                                    {{ $category->name }}{{ $category->is_active ? '' : ' (Nonaktif)' }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            @if (old('_form') === 'create')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                    <div>
                        <label for="create-unit" class="mb-1.5 block text-sm font-semibold text-gray-700">Satuan</label>
                        <input id="create-unit" name="unit"
                            value="{{ old('_form') === 'create' ? old('unit', 'pcs') : 'pcs' }}" required maxlength="30"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                        @error('unit')
                            @if (old('_form') === 'create')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="create-cost" class="mb-1.5 block text-sm font-semibold text-gray-700">Harga Modal
                            (Rp)</label>
                        <input id="create-cost" type="number" name="cost_price"
                            value="{{ old('_form') === 'create' ? old('cost_price') : '' }}" min="0"
                            step="0.01"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                        @error('cost_price')
                            @if (old('_form') === 'create')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                    <div>
                        <label for="create-selling" class="mb-1.5 block text-sm font-semibold text-gray-700">Harga Jual
                            (Rp)</label>
                        <input id="create-selling" type="number" name="selling_price"
                            value="{{ old('_form') === 'create' ? old('selling_price') : '' }}" required min="0"
                            step="0.01"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                        @error('selling_price')
                            @if (old('_form') === 'create')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    {{-- Stok Awal --}}
                    <div>
                        <label for="create-stock" class="mb-1.5 block text-sm font-semibold text-gray-700">
                            Stok Awal
                        </label>

                        <input id="create-stock" type="number" name="stock"
                            value="{{ old('_form') === 'create' ? old('stock', 0) : 0 }}" required min="0"
                            step="1"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">

                        @error('stock')
                            @if (old('_form') === 'create')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>

                    {{-- Stok Minimum --}}
                    <div>
                        <label for="create-minimum-stock" class="mb-1.5 block text-sm font-semibold text-gray-700">
                            Batas Stok Minimum
                        </label>

                        <input id="create-minimum-stock" type="number" name="minimum_stock"
                            value="{{ old('_form') === 'create' ? old('minimum_stock', 0) : 0 }}" required
                            min="0"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">

                        @error('minimum_stock')
                            @if (old('_form') === 'create')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                </div>

                {{-- Status --}}
                <div>
                    <label for="create-status" class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Status
                    </label>

                    <select id="create-status" name="is_active" required
                        class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                        <option value="1" @selected(old('_form') === 'create' ? old('is_active', '1') === '1' : true)>
                            Aktif
                        </option>
                        <option value="0" @selected(old('_form') === 'create' && old('is_active') === '0')>
                            Nonaktif
                        </option>
                    </select>

                    @error('is_active')
                        @if (old('_form') === 'create')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div>
                    <label for="create-photo" class="mb-1.5 block text-sm font-semibold text-gray-700">Foto Produk</label>
                    <input id="create-photo" type="file" name="photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="block w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-terracotta/10 file:px-3 file:py-1 file:font-semibold file:text-terracotta">
                    <p class="mt-1 text-xs text-gray-500">JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                    @error('photo')
                        @if (old('_form') === 'create')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>
                <div>
                    <label for="create-description"
                        class="mb-1.5 block text-sm font-semibold text-gray-700">Deskripsi</label>
                    <textarea id="create-description" name="description" rows="3"
                        class="w-full resize-y rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">{{ old('_form') === 'create' ? old('description') : '' }}</textarea>
                    @error('description')
                        @if (old('_form') === 'create')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>
                <div class="flex gap-2 border-t border-gray-100 pt-4">
                    <button type="button" data-modal-close
                        class="flex-1 rounded-xl bg-gray-100 px-4 py-2.5 font-semibold text-gray-700 hover:bg-gray-200">Batal</button>
                    <button type="submit"
                        class="flex-1 rounded-xl bg-terracotta px-4 py-2.5 font-semibold text-white transition hover:bg-terracotta-dark">Tambah
                        Produk</button>
                </div>
            </form>
        </dialog>

        <dialog id="product-edit-modal" data-ui-modal aria-labelledby="product-edit-title"
            class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-2xl overflow-y-auto rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-6 py-4">
                <h2 id="product-edit-title" class="text-lg font-bold text-deep-burgundy">Edit Produk</h2>
                <button type="button" data-modal-close aria-label="Tutup dialog"
                    class="rounded-lg p-2 text-gray-500 hover:bg-gray-100">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
            <form method="POST" data-product-edit-form enctype="multipart/form-data" class="space-y-4 p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form" value="edit">
                <input type="hidden" name="product_id" value="{{ old('product_id') }}">
                <div>
                    <label for="edit-name" class="mb-1.5 block text-sm font-semibold text-gray-700">Nama Produk</label>
                    <input id="edit-name" name="name" value="{{ old('_form') === 'edit' ? old('name') : '' }}"
                        required maxlength="255"
                        class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                    @error('name')
                        @if (old('_form') === 'edit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="edit-category"
                            class="mb-1.5 block text-sm font-semibold text-gray-700">Kategori</label>
                        <select id="edit-category" name="category_id" required
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('_form') === 'edit' && (string) old('category_id') === (string) $category->id)>
                                    {{ $category->name }}{{ $category->is_active ? '' : ' (Nonaktif)' }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            @if (old('_form') === 'edit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                    <div>
                        <label for="edit-unit" class="mb-1.5 block text-sm font-semibold text-gray-700">Satuan</label>
                        <input id="edit-unit" name="unit" value="{{ old('_form') === 'edit' ? old('unit') : '' }}"
                            required maxlength="30"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                        @error('unit')
                            @if (old('_form') === 'edit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="edit-cost" class="mb-1.5 block text-sm font-semibold text-gray-700">Harga Modal
                            (Rp)</label>
                        <input id="edit-cost" type="number" name="cost_price"
                            value="{{ old('_form') === 'edit' ? old('cost_price') : '' }}" min="0"
                            step="0.01"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                        @error('cost_price')
                            @if (old('_form') === 'edit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                    <div>
                        <label for="edit-selling" class="mb-1.5 block text-sm font-semibold text-gray-700">Harga Jual
                            (Rp)</label>
                        <input id="edit-selling" type="number" name="selling_price"
                            value="{{ old('_form') === 'edit' ? old('selling_price') : '' }}" required min="0"
                            step="0.01"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                        @error('selling_price')
                            @if (old('_form') === 'edit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="edit-stock" class="mb-1.5 block text-sm font-semibold text-gray-700">
                            Stok Saat Ini
                        </label>

                        <input id="edit-stock" type="number" name="stock"
                            value="{{ old('_form') === 'edit' ? old('stock') : '' }}" required min="0"
                            step="1"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">

                        @error('stock')
                            @if (old('_form') === 'edit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>

                    <div>
                        <label for="edit-minimum-stock" class="mb-1.5 block text-sm font-semibold text-gray-700">
                            Batas Stok Minimum
                        </label>

                        <input id="edit-minimum-stock" type="number" name="minimum_stock"
                            value="{{ old('_form') === 'edit' ? old('minimum_stock') : '' }}" required min="0"
                            class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">

                        @error('minimum_stock')
                            @if (old('_form') === 'edit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endif
                        @enderror
                    </div>
                </div>
                <div>
                    <label for="edit-status" class="mb-1.5 block text-sm font-semibold text-gray-700">
                        Status
                    </label>
                    <select id="edit-status" name="is_active" required
                        class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                        <option value="1" @selected(old('_form') === 'edit' ? old('is_active', '1') === '1' : true)>
                            Aktif
                        </option>
                        <option value="0" @selected(old('_form') === 'edit' && old('is_active') === '0')>
                            Nonaktif
                        </option>
                    </select>
                    @error('is_active')
                        @if (old('_form') === 'edit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>
                <div>
                    <label for="edit-photo" class="mb-1.5 block text-sm font-semibold text-gray-700">Ganti Foto
                        Produk</label>
                    <input id="edit-photo" type="file" name="photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="block w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-terracotta/10 file:px-3 file:py-1 file:font-semibold file:text-terracotta">
                    <p class="mt-1 text-xs text-gray-500">Biarkan kosong untuk mempertahankan foto saat ini. Maksimal 2 MB.
                    </p>
                    @error('photo')
                        @if (old('_form') === 'edit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>
                <div>
                    <label for="edit-description"
                        class="mb-1.5 block text-sm font-semibold text-gray-700">Deskripsi</label>
                    <textarea id="edit-description" name="description" rows="3"
                        class="w-full resize-y rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">{{ old('_form') === 'edit' ? old('description') : '' }}</textarea>
                    @error('description')
                        @if (old('_form') === 'edit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>
                <div class="flex gap-2 border-t border-gray-100 pt-4">
                    <button type="button" data-modal-close
                        class="flex-1 rounded-xl bg-gray-100 px-4 py-2.5 font-semibold text-gray-700 hover:bg-gray-200">Batal</button>
                    <button type="submit"
                        class="flex-1 rounded-xl bg-terracotta px-4 py-2.5 font-semibold text-white transition hover:bg-terracotta-dark">Simpan
                        Perubahan</button>
                </div>
            </form>
        </dialog>

        <dialog id="product-detail-modal" data-ui-modal aria-labelledby="product-detail-title"
            class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
            <div
                class="relative flex h-48 items-center justify-center overflow-hidden bg-gradient-to-br from-terracotta to-terracotta-dark">
                <img data-product-detail-photo alt="{{ $product->name }}" class="hidden h-full w-full object-cover">
                <svg data-product-detail-placeholder class="size-16 text-white/80" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="m4 7 8-4 8 4v10l-8 4-8-4V7Zm0 0 8 4 8-4m-8 4v10" />
                </svg>
                <button type="button" data-modal-close aria-label="Tutup dialog"
                    class="absolute right-3 top-3 rounded-lg bg-black/20 p-2 text-white hover:bg-black/40">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
            <div class="space-y-4 p-6">
                <div>
                    <p data-product-detail-category class="text-xs font-semibold uppercase tracking-wider text-terracotta">
                    </p>
                    <h2 id="product-detail-title" data-product-detail-name
                        class="mt-1 text-xl font-bold text-deep-burgundy"></h2>
                </div>
                <div class="grid grid-cols-2 gap-4 rounded-xl bg-cream/50 p-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Harga Jual
                        </p>
                        <p data-product-detail-price class="mt-1 text-lg font-bold text-terracotta"></p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Stok Saat Ini
                        </p>
                        <p data-product-detail-stock class="mt-1 text-lg font-bold text-deep-burgundy"></p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Stok Minimum
                        </p>
                        <p data-product-detail-minimum-stock class="mt-1 font-semibold text-gray-800"></p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Kondisi Stok
                        </p>
                        <p data-product-detail-stock-status class="mt-1 font-semibold"></p>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Status</p>
                    <p data-product-detail-status class="mt-1 font-semibold text-gray-800"></p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Deskripsi</p>
                    <p data-product-detail-description class="mt-1 break-words text-sm text-gray-700"></p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Dibuat</p>
                    <p data-product-detail-created class="mt-1 text-sm text-gray-700"></p>
                </div>
            </div>
        </dialog>

        <dialog id="product-delete-modal" data-ui-modal aria-labelledby="product-delete-title"
            class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
            <div class="p-6 text-center">
                <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="size-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3m0 4h.01M5.2 19h13.6c1.5 0 2.4-1.6 1.7-2.9L13.7 4.2a2 2 0 0 0-3.4 0L3.5 16.1c-.7 1.3.2 2.9 1.7 2.9Z" />
                    </svg>
                </div>
                <h2 id="product-delete-title" class="text-lg font-bold text-gray-900">Hapus produk?</h2>
                <p class="mt-2 text-sm text-gray-600">Produk <strong data-product-delete-name></strong> akan dihapus
                    permanen.</p>
            </div>
            <form method="POST" data-product-delete-form class="flex gap-2 bg-gray-50 px-6 py-4">
                @csrf
                @method('DELETE')
                <button type="button" data-modal-close
                    class="flex-1 rounded-xl bg-white px-4 py-2.5 font-semibold text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">Batal</button>
                <button type="submit"
                    class="flex-1 rounded-xl bg-red-600 px-4 py-2.5 font-semibold text-white transition hover:bg-red-700">Ya,
                    Hapus</button>
            </form>
        </dialog>
    </main>
@endsection
