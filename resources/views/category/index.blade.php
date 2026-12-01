@extends('layouts.app')

@section('app', 'Kategori — POS Pak Mushab')

@section('content')
<main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64"
      data-category-page
      data-form-context="{{ old('_form', '') }}"
      data-category-id="{{ old('category_id', '') }}">
    <div class="mx-auto max-w-7xl">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Kategori</h1>
                <p class="mt-1 text-sm text-gray-600">Kelola kategori produk.</p>
            </div>
            <button type="button" data-modal-open="category-create-modal"
                    class="btn-press inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-terracotta to-terracotta-dark px-5 py-2.5 font-semibold text-white shadow-lg shadow-terracotta/30 transition hover:from-terracotta-dark hover:to-terracotta">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kategori
            </button>
        </div>

        @if (session('success'))
            <div role="status" class="mb-4 rounded-xl border-l-4 border-green-500 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-xl border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">Periksa kembali data kategori.</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('category.index') }}" class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row">
                <label class="relative flex-1">
                    <span class="sr-only">Cari kategori</span>
                    <svg class="absolute left-3 top-1/2 size-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/>
                    </svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori..."
                           class="w-full rounded-xl border-2 border-cream bg-cream/50 py-2.5 pl-10 pr-4 text-sm transition focus:border-terracotta focus:bg-white focus:outline-none">
                </label>
                <label>
                    <span class="sr-only">Filter status</span>
                    <select name="is_active" class="w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm font-medium text-gray-700 focus:border-terracotta focus:outline-none md:w-44">
                        <option value="">Semua Status</option>
                        <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                        <option value="0" @selected(request('is_active') === '0')>Nonaktif</option>
                    </select>
                </label>
                <button type="submit" class="rounded-xl bg-deep-burgundy px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-burgundy">
                    Terapkan
                </button>
                <a href="{{ route('category.index') }}" class="rounded-xl bg-gray-100 px-4 py-2.5 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-200">
                    Reset
                </a>
            </div>
        </form>

        <section aria-label="Ringkasan kategori" class="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Total</p>
                <p class="mt-1 text-2xl font-bold text-deep-burgundy">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Aktif</p>
                <p class="mt-1 text-2xl font-bold text-green-600">{{ $stats['active'] }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Nonaktif</p>
                <p class="mt-1 text-2xl font-bold text-red-500">{{ $stats['inactive'] }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Ditampilkan</p>
                <p class="mt-1 text-2xl font-bold text-terracotta">{{ $categories->count() }}</p>
            </div>
        </section>

        <section class="hidden overflow-hidden rounded-2xl bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-cream/60 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">No</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Nama Kategori</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Dibuat</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($categories as $index => $category)
                            <tr class="transition hover:bg-cream/30">
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $categories->firstItem() + $index }}</td>
                                <td class="px-5 py-4 font-semibold text-gray-900">{{ $category->name }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <form method="POST" action="{{ route('category.update', $category) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $category->name }}">
                                        <input type="hidden" name="description" value="{{ $category->description }}">
                                        <input type="hidden" name="is_active" value="{{ $category->is_active ? 0 : 1 }}">
                                        <button type="submit" aria-label="Ubah status {{ $category->name }}"
                                                class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $category->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                            {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $category->created_at?->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex justify-end gap-1">
                                        <button type="button" data-category-show
                                                data-category-name="{{ $category->name }}"
                                                data-category-description="{{ $category->description }}"
                                                data-category-status="{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}"
                                                data-category-created="{{ $category->created_at?->format('d/m/Y') }}"
                                                aria-label="Detail {{ $category->name }}"
                                                class="rounded-lg p-2 text-blue-600 transition hover:bg-blue-50">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                                            </svg>
                                        </button>
                                        <button type="button" data-category-edit
                                                data-category-id="{{ $category->id }}"
                                                data-category-url="{{ route('category.update', $category) }}"
                                                data-category-name="{{ $category->name }}"
                                                data-category-description="{{ $category->description }}"
                                                data-category-active="{{ $category->is_active ? '1' : '0' }}"
                                                aria-label="Edit {{ $category->name }}"
                                                class="rounded-lg p-2 text-amber-600 transition hover:bg-amber-50">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.862 4.487 2.651 2.651M4 20l4.5-1 11-11a1.875 1.875 0 0 0-2.652-2.652l-11 11L4 20Z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center">
                                    <p class="text-4xl" aria-hidden="true">🍢</p>
                                    <p class="mt-3 font-semibold text-gray-700">Belum ada kategori</p>
                                    <p class="mt-1 text-sm text-gray-500">Tambahkan kategori atau ubah filter pencarian.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="space-y-3 md:hidden" aria-label="Daftar kategori">
            @forelse ($categories as $category)
                <article class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="truncate font-semibold text-gray-900">{{ $category->name }}</h2>
                        </div>
                        <form method="POST" action="{{ route('category.update', $category) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="name" value="{{ $category->name }}">
                            <input type="hidden" name="description" value="{{ $category->description }}">
                            <input type="hidden" name="is_active" value="{{ $category->is_active ? 0 : 1 }}">
                            <button type="submit" aria-label="Ubah status {{ $category->name }}"
                                    class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-xs text-gray-500">Dibuat {{ $category->created_at?->format('d/m/Y') }}</span>
                        <div class="flex gap-1">
                            <button type="button" data-category-show
                                    data-category-name="{{ $category->name }}"
                                    data-category-description="{{ $category->description }}"
                                    data-category-status="{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}"
                                    data-category-created="{{ $category->created_at?->format('d/m/Y') }}"
                                    aria-label="Detail {{ $category->name }}"
                                    class="rounded-lg p-2 text-blue-600 hover:bg-blue-50">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                                </svg>
                            </button>
                            <button type="button" data-category-edit
                                    data-category-id="{{ $category->id }}"
                                    data-category-url="{{ route('category.update', $category) }}"
                                    data-category-name="{{ $category->name }}"
                                    data-category-description="{{ $category->description }}"
                                    data-category-active="{{ $category->is_active ? '1' : '0' }}"
                                    aria-label="Edit {{ $category->name }}"
                                    class="rounded-lg p-2 text-amber-600 hover:bg-amber-50">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.862 4.487 2.651 2.651M4 20l4.5-1 11-11a1.875 1.875 0 0 0-2.652-2.652l-11 11L4 20Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl bg-white px-4 py-14 text-center shadow-sm">
                    <p class="text-4xl" aria-hidden="true">🍢</p>
                    <p class="mt-3 font-semibold text-gray-700">Belum ada kategori</p>
                    <p class="mt-1 text-sm text-gray-500">Tambahkan kategori atau ubah filter pencarian.</p>
                </div>
            @endforelse
        </section>

        @if ($categories->hasPages())
            <div class="mt-4 rounded-2xl bg-white p-4 shadow-sm">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <dialog id="category-create-modal" data-ui-modal aria-labelledby="category-create-title"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <h2 id="category-create-title" class="text-lg font-bold text-deep-burgundy">Tambah Kategori</h2>
            <button type="button" data-modal-close aria-label="Tutup dialog" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
        <form method="POST" action="{{ route('category.store') }}" class="space-y-4 p-6">
            @csrf
            <input type="hidden" name="_form" value="create">
            <div>
                <label for="create-name" class="mb-1.5 block text-sm font-semibold text-gray-700">Nama Kategori</label>
                <input id="create-name" name="name" value="{{ old('_form') === 'create' ? old('name') : '' }}" required maxlength="255"
                       class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                @error('name')
                    @if (old('_form') === 'create')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @endif
                @enderror
            </div>
            <div>
                <label for="create-description" class="mb-1.5 block text-sm font-semibold text-gray-700">Deskripsi</label>
                <textarea id="create-description" name="description" rows="3"
                          class="w-full resize-y rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">{{ old('_form') === 'create' ? old('description') : '' }}</textarea>
                @error('description')
                    @if (old('_form') === 'create')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @endif
                @enderror
            </div>
            <div>
                <label for="create-status" class="mb-1.5 block text-sm font-semibold text-gray-700">Status</label>
                <select id="create-status" name="is_active" required class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                    <option value="1" @selected(old('_form') === 'create' ? old('is_active', '1') === '1' : true)>Aktif</option>
                    <option value="0" @selected(old('_form') === 'create' && old('is_active') === '0')>Nonaktif</option>
                </select>
                @error('is_active')
                    @if (old('_form') === 'create')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @endif
                @enderror
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" data-modal-close class="flex-1 rounded-xl bg-gray-100 px-4 py-2.5 font-semibold text-gray-700 hover:bg-gray-200">Batal</button>
                <button type="submit" class="flex-1 rounded-xl bg-terracotta px-4 py-2.5 font-semibold text-white transition hover:bg-terracotta-dark">Tambah Kategori</button>
            </div>
        </form>
    </dialog>

    <dialog id="category-edit-modal" data-ui-modal aria-labelledby="category-edit-title"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <h2 id="category-edit-title" class="text-lg font-bold text-deep-burgundy">Edit Kategori</h2>
            <button type="button" data-modal-close aria-label="Tutup dialog" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
        <form method="POST" data-category-edit-form class="space-y-4 p-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="category_id" value="{{ old('category_id') }}">
            <div>
                <label for="edit-name" class="mb-1.5 block text-sm font-semibold text-gray-700">Nama Kategori</label>
                <input id="edit-name" name="name" value="{{ old('_form') === 'edit' ? old('name') : '' }}" required maxlength="255"
                       class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                @error('name')
                    @if (old('_form') === 'edit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @endif
                @enderror
            </div>
            <div>
                <label for="edit-description" class="mb-1.5 block text-sm font-semibold text-gray-700">Deskripsi</label>
                <textarea id="edit-description" name="description" rows="3"
                          class="w-full resize-y rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">{{ old('_form') === 'edit' ? old('description') : '' }}</textarea>
                @error('description')
                    @if (old('_form') === 'edit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @endif
                @enderror
            </div>
            <div>
                <label for="edit-status" class="mb-1.5 block text-sm font-semibold text-gray-700">Status</label>
                <select id="edit-status" name="is_active" required class="w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                    <option value="1" @selected(old('_form') === 'edit' && old('is_active') === '1')>Aktif</option>
                    <option value="0" @selected(old('_form') === 'edit' && old('is_active') === '0')>Nonaktif</option>
                </select>
                @error('is_active')
                    @if (old('_form') === 'edit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @endif
                @enderror
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" data-modal-close class="flex-1 rounded-xl bg-gray-100 px-4 py-2.5 font-semibold text-gray-700 hover:bg-gray-200">Batal</button>
                <button type="submit" class="flex-1 rounded-xl bg-terracotta px-4 py-2.5 font-semibold text-white transition hover:bg-terracotta-dark">Simpan Perubahan</button>
            </div>
        </form>
    </dialog>

    <dialog id="category-detail-modal" data-ui-modal aria-labelledby="category-detail-title"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
        <div class="rounded-t-2xl bg-gradient-to-br from-terracotta to-terracotta-dark p-6 text-white">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-wider text-white/80">Detail kategori</p>
                    <h2 id="category-detail-title" data-category-detail-name class="mt-1 text-xl font-bold"></h2>
                </div>
                <button type="button" data-modal-close aria-label="Tutup dialog" class="rounded-lg bg-white/20 p-2 hover:bg-white/30">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>
        </div>
        <dl class="space-y-4 p-6">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Deskripsi</dt>
                <dd data-category-detail-description class="mt-1 break-words text-gray-700"></dd>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Status</dt>
                    <dd data-category-detail-status class="mt-1 font-semibold text-gray-800"></dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Dibuat</dt>
                    <dd data-category-detail-created class="mt-1 text-gray-700"></dd>
                </div>
            </div>
        </dl>
    </dialog>

</main>
@endsection
