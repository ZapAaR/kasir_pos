@extends('layouts.app')

@section('app', 'Laporan Keuangan — POS Pak Mushab')

@section('content')
@php
    $formatRupiah = static fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
@endphp
<main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64">
    <div class="mx-auto max-w-7xl">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Laporan Keuangan</h1>
                <p class="mt-1 text-sm text-gray-600">Omzet dan pengeluaran ditampilkan secara terpisah.</p>
            </div>
            <a href="{{ route('expense.index') }}" class="rounded-xl bg-deep-burgundy px-4 py-2.5 text-sm font-semibold text-white">Kelola Pengeluaran</a>
        </div>

        <form method="GET" action="{{ route('reports.finance') }}" class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-[1fr_1fr_auto_auto] md:items-end">
                <label>
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Dari Tanggal</span>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2.5 text-sm">
                </label>
                <label>
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Sampai Tanggal</span>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2.5 text-sm">
                </label>
                <button type="submit" class="min-h-11 rounded-xl bg-deep-burgundy px-5 py-2.5 text-sm font-semibold text-white">Terapkan</button>
                <a href="{{ route('reports.finance') }}" class="min-h-11 rounded-xl bg-gray-100 px-5 py-2.5 text-center text-sm font-medium text-gray-700">Reset</a>
            </div>
        </form>

        <section class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-3">
            <div class="rounded-xl border-l-4 border-green-500 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Omzet / Penjualan Selesai</p>
                <p class="mt-2 text-2xl font-bold text-green-700">{{ $formatRupiah($revenue) }}</p>
            </div>
            <div class="rounded-xl border-l-4 border-red-500 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Total Pengeluaran</p>
                <p class="mt-2 text-2xl font-bold text-red-700">{{ $formatRupiah($totalExpenses) }}</p>
            </div>
            <div class="rounded-xl border-l-4 border-mustard bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Estimasi Laba Kotor</p>
                <p class="mt-2 text-2xl font-bold text-deep-burgundy">{{ $grossProfit === null ? 'Belum tersedia' : $formatRupiah($grossProfit) }}</p>
                @if ($grossProfit !== null)
                    <p class="mt-1 text-xs text-gray-500">Belum dikurangi pengeluaran operasional.</p>
                @else
                    <p class="mt-1 text-xs text-gray-500">Harga modal belum tersedia untuk produk terjual.</p>
                @endif
            </div>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold text-deep-burgundy">Pengeluaran per Kategori</h2>
            <div class="space-y-3">
                @forelse ($expenseCategories as $category)
                    <div class="flex items-center justify-between rounded-xl bg-cream/40 px-4 py-3">
                        <p class="font-semibold text-gray-700">{{ $category->name }}</p>
                        <p class="font-bold text-red-700">{{ $formatRupiah($category->total) }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada pengeluaran pada periode ini.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection
