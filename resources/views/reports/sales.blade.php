@extends('layouts.app')

@section('app', 'Laporan Penjualan — POS Pak Mushab')

@section('content')
@php
    $formatRupiah = static fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
    $paymentLabels = ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];
@endphp
<main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64">
    <div class="mx-auto max-w-7xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Laporan Penjualan</h1>
            <p class="mt-1 text-sm text-gray-600">Omzet dihitung dari transaksi berstatus Selesai dalam rentang tanggal.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-xl border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-800">
                Periksa kembali rentang tanggal laporan.
            </div>
        @endif

        <form method="GET" action="{{ route('reports.sales') }}" class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-[1fr_1fr_auto_auto] md:items-end">
                <label>
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Dari Tanggal</span>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
                        class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                </label>
                <label>
                    <span class="mb-1 block text-xs font-semibold text-gray-600">Sampai Tanggal</span>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
                        class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-3 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                </label>
                <button type="submit" class="min-h-11 rounded-xl bg-deep-burgundy px-5 py-2.5 text-sm font-semibold text-white">Terapkan</button>
                <a href="{{ route('reports.sales') }}" class="min-h-11 rounded-xl bg-gray-100 px-5 py-2.5 text-center text-sm font-medium text-gray-700">Reset</a>
            </div>
        </form>

        <section class="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Omzet</p>
                <p class="mt-1 text-xl font-bold text-deep-burgundy">{{ $formatRupiah($revenue) }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Transaksi Selesai</p>
                <p class="mt-1 text-2xl font-bold text-green-600">{{ number_format($completedCount) }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Produk Terjual</p>
                <p class="mt-1 text-2xl font-bold text-terracotta">{{ number_format($soldQuantity) }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wider text-gray-500">Estimasi Laba Kotor</p>
                <p class="mt-1 text-xl font-bold text-deep-burgundy">
                    {{ $grossProfit === null ? 'Belum tersedia' : $formatRupiah($grossProfit) }}
                </p>
            </div>
        </section>

        <div class="mb-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <section class="rounded-2xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-deep-burgundy">Metode Pembayaran</h2>
                <div class="space-y-3">
                    @forelse ($paymentSummary as $method => $summary)
                        <div class="flex items-center justify-between rounded-xl bg-cream/40 px-4 py-3">
                            <div>
                                <p class="font-semibold text-gray-700">{{ $paymentLabels[$method] ?? ucfirst($method) }}</p>
                                <p class="text-xs text-gray-500">{{ number_format($summary->transactions) }} transaksi</p>
                            </div>
                            <p class="font-bold text-deep-burgundy">{{ $formatRupiah($summary->total) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Tidak ada pembayaran pada periode ini.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-bold text-deep-burgundy">10 Produk Terlaris</h2>
                <div class="space-y-2">
                    @forelse ($bestSellers as $item)
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2 last:border-0">
                            <div>
                                <p class="font-semibold text-gray-700">{{ $item->product_name }}</p>
                                <p class="text-xs text-gray-500">{{ number_format($item->quantity) }} {{ $item->product_unit }}</p>
                            </div>
                            <p class="text-sm font-bold text-terracotta">{{ $formatRupiah($item->sales_total) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada produk terjual pada periode ini.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="font-bold text-deep-burgundy">Daftar Penjualan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-cream/60 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Pembayaran</th>
                            <th class="px-5 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($sales as $sale)
                            <tr>
                                <td class="px-5 py-4 font-mono font-semibold text-deep-burgundy">{{ $sale->invoice_number }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $sale->sold_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-4">{{ $paymentLabels[$sale->payment?->method] ?? ucfirst($sale->payment?->method ?? '-') }}</td>
                                <td class="px-5 py-4 text-right font-bold text-deep-burgundy">{{ $formatRupiah($sale->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-gray-500">Tidak ada penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($sales->hasPages())
                <div class="p-4">{{ $sales->links('components.pagination') }}</div>
            @endif
        </section>
    </div>
</main>
@endsection
