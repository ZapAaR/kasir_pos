@extends('layouts.app')

@section('app', 'Pengeluaran — POS Pak Mushab')

@section('content')
@php
    $formatRupiah = static fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
@endphp
<main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64">
    <div class="mx-auto max-w-7xl">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Pengeluaran</h1>
                <p class="mt-1 text-sm text-gray-600">Catat pengeluaran operasional secara terpisah dari penjualan.</p>
            </div>
            <button type="button" onclick="document.getElementById('expense-create').showModal()"
                class="rounded-xl bg-gradient-to-r from-terracotta to-terracotta-dark px-5 py-2.5 font-semibold text-white">Tambah Pengeluaran</button>
        </div>

        @if (session('success'))
            <div role="status" class="mb-4 rounded-xl border-l-4 border-green-500 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-xl border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-800">
                Periksa kembali data pengeluaran.
            </div>
        @endif

        <form method="GET" action="{{ route('expense.index') }}" class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
                <label>
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Dari Tanggal</span>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3">
                </label>
                <label>
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Sampai Tanggal</span>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3">
                </label>
                <label>
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Kategori</span>
                    <select name="category_id" class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="flex items-end gap-2">
                    <button type="submit" class="min-h-11 flex-1 rounded-xl bg-deep-burgundy px-4 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('expense.index') }}" class="min-h-11 flex-1 rounded-xl bg-gray-100 px-4 py-3 text-center text-sm">Reset</a>
                </div>
            </div>
        </form>

        <div class="mb-4 rounded-xl bg-white p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-gray-500">Total Pengeluaran</p>
            <p class="mt-1 text-2xl font-bold text-red-700">{{ $formatRupiah($total) }}</p>
        </div>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-cream/60 text-xs uppercase tracking-wider text-gray-600">
                        <tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Deskripsi</th><th class="px-5 py-3 text-right">Nominal</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($expenses as $expense)
                            <tr>
                                <td class="px-5 py-4">{{ $expense->expense_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-4">{{ $expense->category->name }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $expense->description ?? '-' }}</td>
                                <td class="px-5 py-4 text-right font-bold text-red-700">{{ $formatRupiah($expense->amount) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('expense.destroy', $expense) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-500">Belum ada pengeluaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($expenses->hasPages())
                <div class="p-4">{{ $expenses->links('components.pagination') }}</div>
            @endif
        </section>
    </div>

    <dialog id="expense-create" class="fixed left-1/2 top-1/2 m-0 w-[calc(100%-2rem)] max-w-lg -translate-x-1/2 -translate-y-1/2 rounded-2xl p-0 shadow-xl">
        <form method="POST" action="{{ route('expense.store') }}" class="p-5">
            @csrf
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-deep-burgundy">Tambah Pengeluaran</h2>
                <button type="button" onclick="this.closest('dialog').close()" class="text-xl">&times;</button>
            </div>
            <div class="space-y-3">
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Kategori</span>
                    <select name="expense_category_id" required class="min-h-11 w-full rounded-xl border-2 border-cream px-3">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Nominal</span>
                    <input type="number" name="amount" min="0.01" step="0.01" required class="min-h-11 w-full rounded-xl border-2 border-cream px-3">
                </label>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Tanggal</span>
                    <input type="date" name="expense_date" value="{{ now()->format('Y-m-d') }}" required class="min-h-11 w-full rounded-xl border-2 border-cream px-3">
                </label>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Deskripsi</span>
                    <textarea name="description" rows="3" class="w-full rounded-xl border-2 border-cream px-3 py-2"></textarea>
                </label>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" onclick="this.closest('dialog').close()" class="rounded-xl bg-gray-100 px-4 py-2.5">Batal</button>
                <button type="submit" class="rounded-xl bg-deep-burgundy px-4 py-2.5 font-semibold text-white">Simpan</button>
            </div>
        </form>
    </dialog>
</main>
@endsection
