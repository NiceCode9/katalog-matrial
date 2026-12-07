@php
    $navBase = 'font-label-md text-label-md text-on-surface-variant hover:text-on-surface px-space-md py-1.5 min-h-11 inline-flex items-center rounded transition-colors whitespace-nowrap';
    $navActive = 'font-label-md text-label-md px-space-md py-1.5 min-h-11 inline-flex items-center rounded transition-colors whitespace-nowrap bg-primary-container text-on-primary-container font-bold';
    $cartCount = app(\App\Services\CartService::class)->count();
@endphp
<header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest shadow-[0_1px_8px_rgba(11,28,48,0.06)]">
    <div class="bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm">
        <div class="max-w-[1440px] mx-auto px-margin flex items-center justify-between h-9">
            <div class="flex items-center gap-space-lg">
                <span class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-sm text-tertiary-fixed">call</span>
                    <span>Hotline Proyek: {{ \App\Models\Setting::get('hotline', '0812-8899-KARYA') }}</span>
                </span>
                <span class="hidden lg:flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-sm text-tertiary-fixed">local_shipping</span>
                    <span>Pengiriman Armada Jabodetabek &amp; Jawa Barat</span>
                </span>
                <span class="hidden xl:flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-sm text-tertiary-fixed">verified</span>
                    <span>Jaminan Mutu SNI 100%</span>
                </span>
            </div>
            <div class="flex items-center gap-space-md">
                <a class="flex items-center gap-space-xs text-inverse-on-surface hover:text-tertiary-fixed transition-colors" href="{{ url('/katalog/pricelist') }}">
                    <span class="material-symbols-outlined text-sm">download</span>
                    <span>Daftar Harga Terbaru PDF</span>
                </a>
                <span class="text-outline">|</span>
                <span class="text-tertiary-fixed font-bold tracking-wider">STATUS: GUDANG SIAP KIRIM</span>
            </div>
        </div>
    </div>
    <div class="h-20 bg-surface-container-lowest">
        <div class="max-w-[1440px] mx-auto px-margin h-full flex items-center justify-between gap-space-lg">
            <a href="{{ route('home') }}" class="flex items-center gap-space-md shrink-0">
                <img
                    alt="KaryaMaterial Brand Logo"
                    class="h-8 w-auto object-contain"
                    src="https://lh3.googleusercontent.com/aida/AEtjO1X2A7otznzmXBL119wNv3VjfIfCQQ_HB7p0_SdvKhX7Ow-SkLQ4lbA0QTkYI8i1x-GKkjP0J3_Z0TUjjgkkzo42sDgJwgTJF1_zW0GPw8O1ZqCo6DVQWUdXPgnRkcbMH5jLNgVFmVh8aA49YQ0DAEc4Nfjw56YK05Lt9rk-WMzkb0rAzCmX7xTjKPix7uEadgykOp7r5FRl734uLon9qSVa4PyvZtINUxiMgHPY-oSTvdtjykkbRJLC8G8"
                />
                <div class="flex flex-col">
                    <span class="font-headline-sm text-headline-sm uppercase tracking-tight text-on-surface font-bold">KaryaMaterial</span>
                    <span class="font-label-sm text-label-sm text-primary tracking-widest uppercase font-bold">Distributor Konstruksi</span>
                </div>
            </a>
            <form action="{{ route('catalog.index') }}" method="GET" class="flex-1 max-w-2xl hidden md:flex items-center bg-surface-container-low rounded-lg p-space-xs">
                <div class="flex items-center px-space-sm text-on-surface font-label-md text-label-md">
                    <span class="whitespace-nowrap">Semua Kategori</span>
                    <span class="material-symbols-outlined text-base text-secondary ml-space-xs">expand_more</span>
                </div>
                <div class="w-px h-6 bg-outline-variant mx-space-xs"></div>
                <div class="flex-1 flex items-center px-space-xs">
                    <span class="material-symbols-outlined text-secondary mr-space-xs text-lg">search</span>
                    <input
                        name="q"
                        value="{{ request('q') }}"
                        class="w-full bg-transparent border-none text-on-surface placeholder:text-secondary focus:outline-none font-body-sm text-body-sm"
                        placeholder="Cari semen gresik, pasir cor, besi ulir 10mm, cat exterior..."
                        type="text"
                    />
                </div>
                <button type="submit" class="bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md px-space-md py-space-sm min-h-11 rounded transition-colors whitespace-nowrap">
                    Cari Material
                </button>
            </form>
            <div class="flex items-center gap-space-md shrink-0">
                <button class="hidden sm:flex items-center gap-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md px-space-md py-space-sm min-h-11 rounded transition-colors">
                    <span class="material-symbols-outlined text-primary text-base">support_agent</span>
                    <span>Konsultasi Teknis</span>
                </button>
                <a href="{{ url('/keranjang') }}" class="relative flex items-center justify-center w-11 h-11 rounded bg-surface-container-low text-on-surface hover:bg-surface-container cursor-pointer transition-colors">
                    <span class="material-symbols-outlined text-xl">shopping_cart</span>
                    <span data-cart-count="{{ $cartCount }}" class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-4 h-4 rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                </a>
                <a href="{{ url('/layanan?type=credit_application#form-rfq') }}" class="flex items-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md px-space-md py-space-sm min-h-11 rounded transition-colors whitespace-nowrap">
                    <span class="material-symbols-outlined text-base">badge</span>
                    <span>Ajukan Akun B2B</span>
                </a>
            </div>
        </div>
    </div>
    <div class="bg-surface-container-low">
        <div class="max-w-[1440px] mx-auto px-margin flex items-center justify-between h-11">
            <nav class="flex items-center gap-space-sm overflow-x-auto" data-active-classes="bg-primary-container text-on-primary-container font-bold">
                <a
                    @if (request()->routeIs('home')) aria-current="page" @endif
                    class="{{ request()->routeIs('home') ? $navActive : $navBase }}"
                    href="{{ route('home') }}"
                >Beranda</a>
                <div class="flex items-center gap-space-xs">
                    <a
                        @if (request()->routeIs('calculator.index')) aria-current="page" @endif
                        class="{{ request()->routeIs('calculator.index') ? $navActive : $navBase }}"
                        href="{{ route('calculator.index') }}"
                    >Kalkulator Simulasi</a>
                    <span class="bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm px-1.5 py-0.5 rounded uppercase font-bold tracking-wider">Fitur Unggulan</span>
                </div>
                <a
                    @if (request()->routeIs('catalog.index')) aria-current="page" @endif
                    class="{{ request()->routeIs('catalog.index') ? $navActive : $navBase }}"
                    href="{{ route('catalog.index') }}"
                >Belanja Material</a>
                <a
                    @if (request()->routeIs('services')) aria-current="page" @endif
                    class="{{ request()->routeIs('services') ? $navActive : $navBase }}"
                    href="{{ route('services') }}"
                >Layanan Kontraktor &amp; B2B</a>
                <a
                    class="{{ $navBase }}"
                    href="{{ route('services') }}#tentang-kami"
                >Tentang Kami &amp; Sertifikasi SNI</a>
            </nav>
            <div class="hidden md:flex items-center gap-space-xs font-label-sm text-label-sm text-secondary">
                <span class="material-symbols-outlined text-sm text-tertiary">shield</span>
                <span>Transaksi Resmi PPN 11% Faktur Pajak</span>
            </div>
        </div>
    </div>
</header>
