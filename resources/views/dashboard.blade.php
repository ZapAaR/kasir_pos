@extends('layouts.app')

@section('content')
<main class="min-h-screen px-4 pb-8 pt-20 md:px-6 lg:ml-64">
  <div class="mb-6">
    <h1 class="text-2xl font-bold text-deep-burgundy md:text-3xl">Dashboard</h1>
    <p class="mt-1 text-sm text-charcoal/70">Selamat datang kembali. Berikut ringkasan toko Anda hari ini.</p>
  </div>

  <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="stat-card rounded-lg border-l-4 border-burgundy bg-white p-5 shadow-sm">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-xs uppercase tracking-wider text-charcoal/60">Pendapatan Hari Ini</div>
          <div class="mt-1 text-2xl font-bold text-deep-burgundy">Rp 4.230.000</div>
          <div class="mt-2 flex items-center gap-1 text-xs text-terracotta">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
            +12.5% dari kemarin
          </div>
        </div>
        <div class="flex h-10 w-10 items-center justify-center rounded bg-burgundy/10">
          <svg class="h-5 w-5 text-burgundy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
      </div>
    </div>

    <div class="stat-card rounded-lg border-l-4 border-terracotta bg-white p-5 shadow-sm">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-xs uppercase tracking-wider text-charcoal/60">Transaksi</div>
          <div class="mt-1 text-2xl font-bold text-deep-burgundy">145</div>
          <div class="mt-2 flex items-center gap-1 text-xs text-terracotta">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
            +28% performa
          </div>
        </div>
        <div class="flex h-10 w-10 items-center justify-center rounded bg-terracotta/10">
          <svg class="h-5 w-5 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
      </div>
    </div>

    <div class="stat-card rounded-lg border-l-4 border-mustard bg-white p-5 shadow-sm">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-xs uppercase tracking-wider text-charcoal/60">Produk Terjual</div>
          <div class="mt-1 text-2xl font-bold text-deep-burgundy">321</div>
          <div class="mt-2 flex items-center gap-1 text-xs text-mustard">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            290+ item aktif
          </div>
        </div>
        <div class="flex h-10 w-10 items-center justify-center rounded bg-mustard/10">
          <svg class="h-5 w-5 text-mustard" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
      </div>
    </div>

    <div class="stat-card rounded-lg border-l-4 border-deep-burgundy bg-white p-5 shadow-sm">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-xs uppercase tracking-wider text-charcoal/60">Pelanggan</div>
          <div class="mt-1 text-2xl font-bold text-deep-burgundy">500</div>
          <div class="mt-2 flex items-center gap-1 text-xs text-terracotta">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
            1k pelanggan baru
          </div>
        </div>
        <div class="flex h-10 w-10 items-center justify-center rounded bg-deep-burgundy/10">
          <svg class="h-5 w-5 text-deep-burgundy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
      </div>
    </div>
  </div>

  <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
    <section class="rounded-lg bg-white p-5 shadow-sm">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="font-bold text-deep-burgundy">Penjualan Per Hari</h2>
        <span class="rounded bg-burgundy/10 px-2 py-1 text-xs font-semibold text-burgundy">+3%</span>
      </div>
      <div class="relative h-40">
        <svg viewBox="0 0 300 140" class="h-full w-full" aria-label="Grafik penjualan per hari" role="img">
          <defs><linearGradient id="salesGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#722F3E" stop-opacity="0.4"/><stop offset="100%" stop-color="#722F3E" stop-opacity="0"/></linearGradient></defs>
          <path d="M 0 100 Q 40 60, 80 80 T 160 50 T 240 70 T 300 30 L 300 140 L 0 140 Z" fill="url(#salesGrad)"/>
          <path d="M 0 100 Q 40 60, 80 80 T 160 50 T 240 70 T 300 30" fill="none" stroke="#722F3E" stroke-width="2.5"/>
          <circle cx="300" cy="30" r="4" fill="#722F3E"/>
        </svg>
      </div>
      <div class="mt-3 grid grid-cols-2 gap-3 border-t border-burgundy/10 pt-3">
        <div><div class="text-xs text-charcoal/60">Total Revenue</div><div class="text-lg font-bold text-deep-burgundy">Rp 4.230.000</div></div>
        <div><div class="text-xs text-charcoal/60">Penjualan Hari Ini</div><div class="text-lg font-bold text-deep-burgundy">321</div></div>
      </div>
    </section>

    <section class="rounded-lg bg-white p-5 shadow-sm">
      <h2 class="mb-4 font-bold text-deep-burgundy">Total Revenue</h2>
      <div class="flex items-center justify-center">
        <svg viewBox="0 0 120 120" class="h-40 w-40" aria-label="Ringkasan pendapatan bulan ini" role="img">
          <circle cx="60" cy="60" r="45" fill="none" stroke="#F5F0E6" stroke-width="18"/>
          <circle cx="60" cy="60" r="45" fill="none" stroke="#722F3E" stroke-width="18" stroke-dasharray="170 283" transform="rotate(-90 60 60)"/>
          <circle cx="60" cy="60" r="45" fill="none" stroke="#C66A4A" stroke-width="18" stroke-dasharray="113 283" stroke-dashoffset="-170" transform="rotate(-90 60 60)"/>
          <circle cx="60" cy="60" r="45" fill="none" stroke="#D8A83E" stroke-width="18" stroke-dasharray="71 283" stroke-dashoffset="-283" transform="rotate(-90 60 60)"/>
          <circle cx="60" cy="60" r="30" fill="white"/>
          <text x="60" y="58" text-anchor="middle" class="text-sm font-bold" fill="#461C2A">Rp 12.5jt</text>
          <text x="60" y="72" text-anchor="middle" class="text-[9px]" fill="#292524">Bulan ini</text>
        </svg>
      </div>
      <div class="mt-3 flex items-center justify-center gap-4 text-xs">
        <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-burgundy"></span>Youtube</div>
        <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-terracotta"></span>Facebook</div>
        <div class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-mustard"></span>Twitter</div>
      </div>
      <div class="mt-4 grid grid-cols-3 gap-2 border-t border-burgundy/10 pt-3 text-center">
        <div><div class="text-xs text-charcoal/60">Youtube</div><div class="text-sm font-bold text-burgundy">+16.85%</div></div>
        <div><div class="text-xs text-charcoal/60">Facebook</div><div class="text-sm font-bold text-terracotta">+45.36%</div></div>
        <div><div class="text-xs text-charcoal/60">Twitter</div><div class="text-sm font-bold text-mustard">-50.69%</div></div>
      </div>
    </section>

    <section class="rounded-lg bg-white p-5 shadow-sm">
      <h2 class="mb-4 font-bold text-deep-burgundy">Sumber Trafik</h2>
      <div class="space-y-3">
        <div><div class="mb-1 flex justify-between text-sm"><span>Direct</span><span class="font-semibold">80%</span></div><div class="h-1.5 overflow-hidden rounded-full bg-ivory"><div class="h-full w-4/5 rounded-full bg-burgundy"></div></div></div>
        <div><div class="mb-1 flex justify-between text-sm"><span>Social</span><span class="font-semibold">50%</span></div><div class="h-1.5 overflow-hidden rounded-full bg-ivory"><div class="h-full w-1/2 rounded-full bg-terracotta"></div></div></div>
        <div><div class="mb-1 flex justify-between text-sm"><span>Referral</span><span class="font-semibold">20%</span></div><div class="h-1.5 overflow-hidden rounded-full bg-ivory"><div class="h-full w-1/5 rounded-full bg-mustard"></div></div></div>
        <div><div class="mb-1 flex justify-between text-sm"><span>Bounce</span><span class="font-semibold">60%</span></div><div class="h-1.5 overflow-hidden rounded-full bg-ivory"><div class="h-full w-3/5 rounded-full bg-charcoal"></div></div></div>
        <div><div class="mb-1 flex justify-between text-sm"><span>Internet</span><span class="font-semibold">40%</span></div><div class="h-1.5 overflow-hidden rounded-full bg-ivory"><div class="h-full w-2/5 rounded-full bg-deep-burgundy"></div></div></div>
      </div>
    </section>
  </div>

  <section class="rounded-lg bg-white p-5 shadow-sm">
    <div class="mb-4 flex items-center justify-between">
      <h2 class="font-bold text-deep-burgundy">Transaksi Terbaru</h2>
      <a href="#riwayat" class="text-xs font-semibold text-burgundy hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="border-b border-burgundy/10 text-left text-xs uppercase tracking-wider text-charcoal/60">
          <th class="pb-2 font-semibold">ID</th><th class="pb-2 font-semibold">Pelanggan</th><th class="pb-2 font-semibold">Produk</th><th class="pb-2 font-semibold">Total</th><th class="pb-2 font-semibold">Status</th><th class="pb-2 font-semibold">Waktu</th>
        </tr></thead>
        <tbody class="divide-y divide-burgundy/5">
          <tr class="hover:bg-ivory/50"><td class="py-3 font-mono text-xs">#TRX-001</td><td class="py-3">Budi Santoso</td><td class="py-3">3 item</td><td class="py-3 font-semibold">Rp 245.000</td><td class="py-3"><span class="rounded bg-green-100 px-2 py-0.5 text-xs text-green-700">Selesai</span></td><td class="py-3 text-charcoal/60">10:24</td></tr>
          <tr class="hover:bg-ivory/50"><td class="py-3 font-mono text-xs">#TRX-002</td><td class="py-3">Siti Aminah</td><td class="py-3">1 item</td><td class="py-3 font-semibold">Rp 89.000</td><td class="py-3"><span class="rounded bg-green-100 px-2 py-0.5 text-xs text-green-700">Selesai</span></td><td class="py-3 text-charcoal/60">10:18</td></tr>
          <tr class="hover:bg-ivory/50"><td class="py-3 font-mono text-xs">#TRX-003</td><td class="py-3">Andi Wijaya</td><td class="py-3">5 item</td><td class="py-3 font-semibold">Rp 512.000</td><td class="py-3"><span class="rounded bg-mustard/20 px-2 py-0.5 text-xs text-mustard">Pending</span></td><td class="py-3 text-charcoal/60">10:05</td></tr>
          <tr class="hover:bg-ivory/50"><td class="py-3 font-mono text-xs">#TRX-004</td><td class="py-3">Dewi Lestari</td><td class="py-3">2 item</td><td class="py-3 font-semibold">Rp 178.000</td><td class="py-3"><span class="rounded bg-burgundy/10 px-2 py-0.5 text-xs text-burgundy">Dibatalkan</span></td><td class="py-3 text-charcoal/60">09:52</td></tr>
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection
