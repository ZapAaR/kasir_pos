{{-- HEADER: logo SELALU tampil. Hamburger hanya mengatur sidebar. --}}
<header
    class="on-dark fixed inset-x-0 top-0 z-40 flex h-(--header-h) items-center gap-3 border-b-4 border-burgundy-deep bg-burgundy pl-4 pr-3 text-ivory sm:pr-6 lg:pl-6">
    <a href="{{ url('/dashboard') }}" class="flex min-w-0 items-center gap-3" aria-label="POS Pak Mushab, ke dasbor">
        {{-- Logo geometris: lingkaran, persegi, segitiga --}}
        <svg class="size-9 shrink-0" viewBox="0 0 32 32" aria-hidden="true">
            <circle cx="9" cy="9" r="7" fill="#D8A83E" />
            <rect x="18" y="2" width="12" height="12" fill="#F5F0E6" />
            <path d="M2 30 16 17l14 13z" fill="#C66A4A" />
        </svg>
        <span class="truncate text-lg font-extrabold leading-none sm:text-xl">POS Pak Mushab</span>
    </a>

    <button type="button" data-nav-toggle aria-controls="sidebar" aria-expanded="false"
        aria-label="Buka atau tutup menu"
        class="inline-flex size-12 shrink-0 items-center justify-center transition-colors hover:bg-burgundy-deep">
        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="square" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <div class="ml-auto flex items-center">
        <a href="{{ url('/kasir') }}" class="btn btn-accent">
            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="square" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            <span>Kasir</span>
        </a>
    </div>
</header>

{{-- Backdrop drawer (hanya layar < lg) --}}
<button type="button" data-nav-backdrop aria-label="Tutup menu"
    class="pointer-events-none fixed inset-x-0 bottom-0 top-(--header-h) z-20 bg-charcoal/60 opacity-0 transition-opacity group-data-[nav=open]/shell:pointer-events-auto group-data-[nav=open]/shell:opacity-100 lg:hidden"></button>

{{-- SIDEBAR. Ubah URL sesuai route aplikasi. Halaman aktif ditandai lewat request()->is(). --}}
<aside id="sidebar" aria-label="Menu utama"
    class="on-dark fixed bottom-0 left-0 top-(--header-h) z-30 flex w-(--sidebar-w) max-w-[85vw] -translate-x-full flex-col bg-burgundy-deep text-ivory transition-transform duration-200 group-data-[nav=open]/shell:translate-x-0 lg:translate-x-0">

    <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-4" aria-label="Navigasi">
        <a href="{{ url('/dashboard') }}" class="nav-link" {{ request()->is('dashboard') ? 'aria-current=page' : '' }}>
            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="square" aria-hidden="true">
                <path d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z" />
            </svg>
            <span>Dasbor</span>
        </a>

        {{-- Transaksi --}}
        <div class="mt-3">
            <button type="button" class="nav-group-btn" data-group-toggle="transaksi" aria-expanded="true"
                aria-controls="grup-transaksi">
                <span>Transaksi</span>
                <svg class="nav-chevron size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="square" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" />
                </svg>
            </button>
            <ul id="grup-transaksi" class="mt-1 space-y-0.5">
                <li>
                    <a href="{{ url('/kasir') }}" class="nav-link"
                        {{ request()->is('kasir*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M3 4h2l2.4 10.2a1 1 0 0 0 1 .8h8.7a1 1 0 0 0 1-.8L20 8H6M9 20h.01M17 20h.01" />
                        </svg>
                        <span>Kasir</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/transaksi') }}" class="nav-link"
                        {{ request()->is('transaksi') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6" />
                        </svg>
                        <span>Riwayat transaksi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/transaksi/detail') }}" class="nav-link"
                        {{ request()->is('transaksi/detail*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h3" />
                        </svg>
                        <span>Detail Transaksi</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Inventaris --}}
        <div class="mt-3">
            <button type="button" class="nav-group-btn" data-group-toggle="inventaris" aria-expanded="true"
                aria-controls="grup-inventaris">
                <span>Inventaris</span>
                <svg class="nav-chevron size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="square" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" />
                </svg>
            </button>
            <ul id="grup-inventaris" class="mt-1 space-y-0.5">
                <li>
                    <a href="{{ route('product.index') }}" class="nav-link"
                        {{ request()->is('product*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9" />
                        </svg>
                        <span>Produk</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('category.index') }}" class="nav-link"
                        {{ request()->is('category*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M3 12V4h8l10 10-8 8zM7.5 8.5h.01" />
                        </svg>
                        <span>Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/stok') }}" class="nav-link"
                        {{ request()->is('stok') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5" />
                        </svg>
                        <span>Stok</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/stok/riwayat') }}" class="nav-link"
                        {{ request()->is('stok/riwayat*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8M3 3v5h5M12 7v5l3 2" />
                        </svg>
                        <span>Riwayat Pergerakan Stok</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Laporan --}}
        <div class="mt-3">
            <button type="button" class="nav-group-btn" data-group-toggle="laporan" aria-expanded="true"
                aria-controls="grup-laporan">
                <span>Laporan</span>
                <svg class="nav-chevron size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="square" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" />
                </svg>
            </button>
            <ul id="grup-laporan" class="mt-1 space-y-0.5">
                <li>
                    <a href="{{ url('/laporan/penjualan') }}" class="nav-link"
                        {{ request()->is('laporan/penjualan*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path d="M4 20V10M10 20V4M16 20v-7M22 20H2" />
                        </svg>
                        <span>Penjualan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/laporan/keuangan') }}" class="nav-link"
                        {{ request()->is('laporan/keuangan*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path
                                d="M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM3 7V6a2 2 0 0 1 2-2h12M16 13.5h.01" />
                        </svg>
                        <span>Keuangan</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Pengaturan --}}
        <div class="mt-3">
            <button type="button" class="nav-group-btn" data-group-toggle="pengaturan" aria-expanded="true"
                aria-controls="grup-pengaturan">
                <span>Pengaturan</span>
                <svg class="nav-chevron size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="square" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" />
                </svg>
            </button>
            <ul id="grup-pengaturan" class="mt-1 space-y-0.5">
                <li>
                    <a href="{{ url('/toko') }}" class="nav-link"
                        {{ request()->is('toko*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg>
                        <span>Profil Pengguna</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/pengguna') }}" class="nav-link"
                        {{ request()->is('pengguna*') ? 'aria-current=page' : '' }}>
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="square" aria-hidden="true">
                            <path
                                d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM2 21v-1a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v1M17 3.5a4 4 0 0 1 0 7.5M22 21v-1a6 6 0 0 0-4-5.6" />
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Profil & logout di bagian bawah sidebar --}}
    <div class="border-t-2 border-white/15 p-3">
        <div class="flex items-center gap-3 px-1 pb-3">
            <span
                class="grid size-11 shrink-0 place-items-center rounded-full bg-mustard text-lg font-extrabold text-charcoal"
                aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'Pak Mushab', 0, 1)) }}</span>
            <div class="min-w-0">
                <p class="truncate font-bold leading-tight">{{ auth()->user()->name ?? 'Pak Mushab' }}</p>
                <p class="truncate text-sm text-ivory/70">{{ auth()->user()->role ?? 'Pemilik toko' }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" data-submit-lock 
            onsubmit="this.querySelector('button').disabled = true">
            @csrf
            <button type="submit" data-loading-text="Keluar…"
                class="flex min-h-12 w-full items-center gap-3 border-2 border-ivory/40 px-3 font-bold transition-colors hover:bg-ivory hover:text-burgundy-deep disabled:opacity-60">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="square" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                </svg>
                <span data-label>Keluar</span>
            </button>
        </form>
    </div>
</aside>
