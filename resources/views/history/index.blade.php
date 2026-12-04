@extends('layouts.app')

@section('app', 'Riwayat Penjualan — POS Pak Mushab')

@section('content')
    @php
        $formatRupiah = static fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
        $paymentLabels = ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];
    @endphp

    <main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64" data-history-page>
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Riwayat Penjualan</h1>
                    <p class="mt-1 text-sm text-gray-600">Pantau transaksi penjualan yang tersimpan.</p>
                </div>
                <a href="{{ route('history.export', request()->query()) }}"
                    class="btn-press inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-deep-burgundy shadow-sm transition hover:bg-gray-50">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>
            </div>

            @if (session('success'))
                <div role="status" class="mb-4 rounded-xl border-l-4 border-green-500 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="mb-4 rounded-xl border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-4 rounded-xl border-l-4 border-red-500 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Filter riwayat tidak valid.</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section aria-label="Ringkasan transaksi" class="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Total Transaksi</p>
                    <p class="mt-1 text-2xl font-bold text-deep-burgundy">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Selesai</p>
                    <p class="mt-1 text-2xl font-bold text-green-600">{{ number_format($stats['completed']) }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Dibatalkan</p>
                    <p class="mt-1 text-2xl font-bold text-red-600">{{ number_format($stats['cancelled']) }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-gray-500">Pendapatan Selesai</p>
                    <p class="mt-1 truncate text-lg font-bold text-terracotta">{{ $formatRupiah($stats['revenue']) }}</p>
                </div>
            </section>

            <form method="GET" action="{{ route('history.index') }}" class="mb-4 rounded-2xl bg-white p-4 shadow-sm">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-5">
                    <label class="lg:col-span-2">
                        <span class="mb-1 block text-xs font-semibold text-gray-600">Cari transaksi</span>
                        <input type="search" name="search" value="{{ $filters['search'] }}"
                            placeholder="Nomor invoice, kasir, atau catatan..."
                            class="min-h-11 w-full rounded-xl border-2 border-cream bg-cream/50 px-4 py-2.5 text-sm focus:border-terracotta focus:bg-white focus:outline-none">
                    </label>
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
                    <label>
                        <span class="mb-1 block text-xs font-semibold text-gray-600">Metode Pembayaran</span>
                        <select name="payment"
                            class="min-h-11 w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-3 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                            <option value="">Semua Metode</option>
                            @foreach ($paymentLabels as $value => $label)
                                <option value="{{ $value }}" @selected($filters['payment'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="mb-1 block text-xs font-semibold text-gray-600">Status</span>
                        <select name="status"
                            class="min-h-11 w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-3 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="completed" @selected($filters['status'] === 'completed')>Selesai</option>
                            <option value="cancelled" @selected($filters['status'] === 'cancelled')>Dibatalkan</option>
                        </select>
                    </label>
                    <label>
                        <span class="mb-1 block text-xs font-semibold text-gray-600">Urutkan</span>
                        <select name="sort"
                            class="min-h-11 w-full cursor-pointer rounded-xl border-2 border-cream bg-cream/50 px-3 py-2.5 text-sm focus:border-terracotta focus:outline-none">
                            <option value="newest" @selected($filters['sort'] === 'newest')>Terbaru</option>
                            <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                            <option value="highest" @selected($filters['sort'] === 'highest')>Total tertinggi</option>
                            <option value="lowest" @selected($filters['sort'] === 'lowest')>Total terendah</option>
                        </select>
                    </label>
                    <div class="flex items-end gap-2 lg:col-span-2">
                        <button type="submit"
                            class="min-h-11 flex-1 rounded-xl bg-deep-burgundy px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-burgundy">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('history.index') }}"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-200">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <section class="hidden overflow-hidden rounded-2xl bg-white shadow-sm md:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-cream/60 text-xs uppercase tracking-wider text-gray-600">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">No. Transaksi</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Tanggal</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Kasir</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Item</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Total</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Pembayaran</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($sales as $sale)
                                <tr class="transition hover:bg-cream/30">
                                    <td class="whitespace-nowrap px-5 py-4 font-mono font-semibold text-deep-burgundy">
                                        {{ $sale->invoice_number }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-gray-600">
                                        {{ $sale->sold_at?->format('d/m/Y H:i') ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4 text-gray-700">{{ $sale->user?->name ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-700">
                                        {{ number_format($sale->details->sum('quantity')) }} item
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-bold text-deep-burgundy">
                                        {{ $formatRupiah($sale->total) }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-700">
                                        {{ $paymentLabels[$sale->payment?->method] ?? ucfirst($sale->payment?->method ?? '—') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span @class([
                                            'rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-green-100 text-green-700' => $sale->status === 'completed',
                                            'bg-red-100 text-red-700' => $sale->status === 'cancelled',
                                            'bg-gray-100 text-gray-700' => ! in_array($sale->status, ['completed', 'cancelled'], true),
                                        ])>
                                            {{ $sale->status === 'completed' ? 'Selesai' : ($sale->status === 'cancelled' ? 'Dibatalkan' : ucfirst($sale->status)) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <button type="button" data-modal-open="sale-detail-{{ $sale->id }}"
                                            class="rounded-lg px-3 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center text-sm text-gray-500">
                                        Tidak ada transaksi yang cocok dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="space-y-3 md:hidden">
                @forelse ($sales as $sale)
                    <article class="rounded-2xl bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate font-mono text-sm font-semibold text-deep-burgundy">{{ $sale->invoice_number }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $sale->sold_at?->format('d/m/Y H:i') ?? '—' }}</p>
                            </div>
                            <span @class([
                                'shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold',
                                'bg-green-100 text-green-700' => $sale->status === 'completed',
                                'bg-red-100 text-red-700' => $sale->status === 'cancelled',
                                'bg-gray-100 text-gray-700' => ! in_array($sale->status, ['completed', 'cancelled'], true),
                            ])>
                                {{ $sale->status === 'completed' ? 'Selesai' : ($sale->status === 'cancelled' ? 'Dibatalkan' : ucfirst($sale->status)) }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-end justify-between gap-3">
                            <div class="text-sm text-gray-700">
                                <p>{{ $sale->user?->name ?? '—' }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ number_format($sale->details->sum('quantity')) }} item ·
                                    {{ $paymentLabels[$sale->payment?->method] ?? ucfirst($sale->payment?->method ?? '—') }}
                                </p>
                            </div>
                            <p class="font-bold text-deep-burgundy">{{ $formatRupiah($sale->total) }}</p>
                        </div>
                        <div class="mt-3 border-t border-gray-100 pt-3 text-right">
                            <button type="button" data-modal-open="sale-detail-{{ $sale->id }}"
                                class="rounded-lg px-3 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                                Lihat Detail
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl bg-white px-4 py-12 text-center text-sm text-gray-500 shadow-sm">
                        Tidak ada transaksi yang cocok dengan filter.
                    </div>
                @endforelse
            </section>

            <div class="mt-4">{{ $sales->links() }}</div>
        </div>
    </main>

    @foreach ($sales as $sale)
        <dialog id="sale-detail-{{ $sale->id }}" data-ui-modal
            class="fixed left-1/2 top-1/2 m-0 w-[calc(100%-2rem)] max-w-2xl -translate-x-1/2 -translate-y-1/2 rounded-2xl p-0 shadow-2xl backdrop:bg-deep-burgundy/60">
            <div class="flex items-start justify-between gap-3 rounded-t-2xl bg-gradient-to-r from-terracotta to-terracotta-dark p-5 text-white">
                <div class="min-w-0">
                    <p class="text-xs opacity-80">Detail transaksi</p>
                    <h2 class="break-all font-mono text-lg font-bold">{{ $sale->invoice_number }}</h2>
                    <p class="mt-1 text-sm">{{ $sale->sold_at?->format('d/m/Y H:i') ?? '—' }}</p>
                </div>
                <button type="button" data-modal-close aria-label="Tutup"
                    class="rounded-lg p-2 text-white transition hover:bg-white/20">×</button>
            </div>
            <div class="max-h-[70vh] space-y-4 overflow-y-auto p-5">
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl bg-cream/40 p-3">
                        <p class="text-xs uppercase text-gray-500">Kasir</p>
                        <p class="mt-1 font-semibold text-deep-burgundy">{{ $sale->user?->name ?? '—' }}</p>
                    </div>
                    <div class="rounded-xl bg-cream/40 p-3">
                        <p class="text-xs uppercase text-gray-500">Status</p>
                        <p class="mt-1 font-semibold text-deep-burgundy">{{ ucfirst($sale->status) }}</p>
                    </div>
                    <div class="rounded-xl bg-cream/40 p-3">
                        <p class="text-xs uppercase text-gray-500">Pembayaran</p>
                        <p class="mt-1 font-semibold text-deep-burgundy">
                            {{ $paymentLabels[$sale->payment?->method] ?? ucfirst($sale->payment?->method ?? '—') }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-cream/40 p-3">
                        <p class="text-xs uppercase text-gray-500">Status Pembayaran</p>
                        <p class="mt-1 font-semibold text-deep-burgundy">{{ ucfirst($sale->payment?->status ?? '—') }}</p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-sm">
                        <thead class="bg-cream/60 text-left text-xs uppercase text-gray-600">
                            <tr>
                                <th class="px-3 py-2 font-semibold">Produk</th>
                                <th class="px-3 py-2 text-center font-semibold">Qty</th>
                                <th class="px-3 py-2 text-right font-semibold">Harga</th>
                                <th class="px-3 py-2 text-right font-semibold">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($sale->details as $detail)
                                <tr>
                                    <td class="px-3 py-3 font-medium text-gray-900">{{ $detail->product_name }}</td>
                                    <td class="px-3 py-3 text-center">{{ number_format($detail->quantity) }} {{ $detail->product_unit }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-right">{{ $formatRupiah($detail->selling_price) }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-right font-semibold">
                                        {{ $formatRupiah($detail->subtotal) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="space-y-2 rounded-xl bg-cream/40 p-4 text-sm">
                    <div class="flex justify-between"><span class="text-gray-600">Subtotal</span><span>{{ $formatRupiah($sale->subtotal) }}</span></div>
                    <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-bold text-deep-burgundy">
                        <span>Total</span><span>{{ $formatRupiah($sale->total) }}</span>
                    </div>
                    @if ($sale->payment?->method === 'cash')
                        <div class="flex justify-between"><span class="text-gray-600">Uang diterima</span><span>{{ $formatRupiah($sale->payment->cash_received) }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-600">Kembalian</span><span>{{ $formatRupiah($sale->payment->change_amount) }}</span></div>
                    @endif
                </div>

                @if ($sale->notes)
                    <div class="rounded-xl border border-gray-100 p-4">
                        <p class="text-xs font-semibold uppercase text-gray-500">Catatan</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-gray-700">{{ $sale->notes }}</p>
                    </div>
                @endif

                @if ($sale->status === 'cancelled')
                    <section class="rounded-xl border border-red-100 bg-red-50 p-4 text-sm">
                        <h3 class="font-semibold text-red-800">Informasi pembatalan</h3>
                        <p class="mt-1 text-red-700">
                            {{ $sale->cancelled_at?->format('d/m/Y H:i') ?? 'Waktu tidak tersedia' }}
                            · {{ $sale->canceller?->name ?? 'Pengguna tidak tersedia' }}
                        </p>
                        <p class="mt-2 whitespace-pre-line text-red-700">{{ $sale->cancellation_reason }}</p>
                    </section>
                @endif

                <section class="receipt-print rounded-xl border border-dashed border-gray-300 p-5 font-mono text-sm">
                    <div class="mb-4 border-b border-dashed border-gray-400 pb-3 text-center">
                        <p class="text-base font-bold">POS Pak Mushab</p>
                        <p class="text-xs">Bukti transaksi penjualan</p>
                    </div>
                    <div class="mb-3 space-y-1 text-xs">
                        <p>No: {{ $sale->invoice_number }}</p>
                        <p>Tanggal: {{ $sale->sold_at?->format('d/m/Y H:i') ?? '—' }}</p>
                        <p>Kasir: {{ $sale->user?->name ?? '—' }}</p>
                    </div>
                    <div class="space-y-2 border-y border-dashed border-gray-400 py-3 text-xs">
                        @foreach ($sale->details as $detail)
                            <div>
                                <p class="font-bold">{{ $detail->product_name }}</p>
                                <div class="flex justify-between gap-2">
                                    <span>{{ $detail->quantity }} {{ $detail->product_unit }} × {{ $formatRupiah($detail->selling_price) }}</span>
                                    <span>{{ $formatRupiah($detail->subtotal) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3 space-y-1 text-xs">
                        <div class="flex justify-between"><span>Subtotal</span><span>{{ $formatRupiah($sale->subtotal) }}</span></div>
                        <div class="flex justify-between text-sm font-bold"><span>TOTAL</span><span>{{ $formatRupiah($sale->total) }}</span></div>
                        <div class="flex justify-between"><span>Metode</span><span>{{ $paymentLabels[$sale->payment?->method] ?? ucfirst($sale->payment?->method ?? '—') }}</span></div>
                    </div>
                    <p class="mt-4 text-center text-xs">Terima kasih atas kunjungan Anda.</p>
                </section>
            </div>
            @if (auth()->user()->role === 'admin' && $sale->status === 'completed')
                <form method="POST" action="{{ route('history.cancel', $sale) }}"
                    class="space-y-3 rounded-xl border border-red-100 bg-red-50 p-4">
                    @csrf
                    @method('PATCH')
                    <label class="block text-sm font-semibold text-red-900">
                        Alasan pembatalan
                        <textarea name="reason" required maxlength="1000" rows="3"
                            class="mt-1 w-full rounded-lg border border-red-200 bg-white p-3 text-sm text-gray-900"
                            placeholder="Jelaskan alasan transaksi dibatalkan"></textarea>
                    </label>
                    <button type="submit"
                        class="min-h-11 w-full rounded-xl bg-red-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-800"
                        onclick="return confirm('Batalkan transaksi ini dan kembalikan stok?')">
                        Batalkan transaksi
                    </button>
                </form>
            @endif
            <div class="flex gap-2 rounded-b-2xl border-t border-gray-100 bg-gray-50 p-4">
                <button type="button" data-modal-close
                    class="min-h-11 flex-1 rounded-xl border border-gray-200 bg-white px-4 py-2.5 font-semibold text-gray-700 transition hover:bg-gray-100">
                    Tutup
                </button>
                <button type="button" data-print-receipt
                    class="min-h-11 flex-1 rounded-xl bg-terracotta px-4 py-2.5 font-semibold text-white transition hover:bg-terracotta-dark">
                    Cetak Struk
                </button>
            </div>
        </dialog>
    @endforeach
@endsection
