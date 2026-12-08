@php
    $navBase = 'font-label-md text-label-md text-on-surface-variant hover:text-on-surface px-space-sm py-1.5 min-h-11 inline-flex items-center border-b-2 border-transparent transition-colors whitespace-nowrap';
    $navActive = 'font-label-md text-label-md text-on-surface px-space-sm py-1.5 min-h-11 inline-flex items-center border-b-2 border-accent font-bold transition-colors whitespace-nowrap';
    $cartCount = app(\App\Services\CartService::class)->count();
@endphp
<header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest border-b border-outline-variant">
    <div class="h-16 lg:h-18 bg-surface-container-lowest">
        <div class="max-w-[1440px] mx-auto px-margin h-full flex items-center justify-between gap-space-lg">
            <a href="{{ route('home') }}" class="flex items-center gap-space-md shrink-0">
                <img
                    alt=""
                    class="h-8 w-auto object-contain"
                    src="https://lh3.googleusercontent.com/aida/AEtjO1X2A7otznzmXBL119wNv3VjfIfCQQ_HB7p0_SdvKhX7Ow-SkLQ4lbA0QTkYI8i1x-GKkjP0J3_Z0TUjjgkkzo42sDgJwgTJF1_zW0GPw8O1ZqCo6DVQWUdXPgnRkcbMH5jLNgVFmVh8aA49YQ0DAEc4Nfjw56YK05Lt9rk-WMzkb0rAzCmX7xTjKPix7uEadgykOp7r5FRl734uLon9qSVa4PyvZtINUxiMgHPY-oSTvdtjykkbRJLC8G8"
                />
                <div class="flex flex-col">
                    <span class="font-headline-sm text-label-sm sm:text-headline-sm uppercase tracking-tight text-on-surface font-bold">KaryaMaterial</span>
                    <span class="hidden sm:block font-label-sm text-label-sm text-primary tracking-widest uppercase font-bold">Distributor Konstruksi</span>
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
            <div class="flex items-center gap-space-sm sm:gap-space-md shrink-0">
                <a href="{{ url('/keranjang') }}" class="relative flex items-center justify-center w-11 h-11 rounded bg-surface-container-low text-on-surface hover:bg-surface-container cursor-pointer transition-colors">
                    <span class="material-symbols-outlined text-xl">shopping_cart</span>
                    <span data-cart-count="{{ $cartCount }}" class="absolute -top-1 -right-1 bg-primary text-on-primary font-label-sm text-label-sm w-4 h-4 rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                </a>
                <a href="{{ url('/layanan?type=credit_application#form-rfq') }}" aria-label="Ajukan Akun B2B" class="flex items-center gap-space-xs bg-accent hover:bg-accent-hover text-on-accent font-label-md text-label-md px-space-sm sm:px-space-md py-space-sm min-h-11 rounded transition-colors whitespace-nowrap">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">badge</span>
                    <span class="sm:hidden">B2B</span>
                    <span class="hidden sm:inline">Ajukan Akun B2B</span>
                </a>
            </div>
        </div>
    </div>
    <div class="bg-surface-container-low border-t border-outline-variant">
        <div class="max-w-[1440px] mx-auto px-margin flex items-center justify-between h-11 gap-space-md">
            <nav class="flex items-center gap-space-xs overflow-x-auto snap-x snap-mandatory min-w-0 flex-1" data-active-classes="border-accent font-bold text-on-surface">
                <span class="flex items-center gap-1 text-on-surface font-label-sm text-label-sm font-bold whitespace-nowrap lg:hidden snap-start">
                    <span class="material-symbols-outlined text-sm text-accent">call</span>
                    Hotline: {{ \App\Models\Setting::get('hotline', '0812-8899-KARYA') }}
                </span>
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
                    <span class="bg-accent text-on-accent font-label-sm text-label-sm px-1.5 py-0.5 rounded uppercase font-bold tracking-wider whitespace-nowrap">Fitur Unggulan</span>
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
            <div class="hidden lg:flex items-center gap-space-md font-label-sm text-label-sm text-secondary whitespace-nowrap shrink-0">
                <span class="flex items-center gap-1 text-on-surface font-bold">
                    <span class="material-symbols-outlined text-sm text-accent">call</span>
                    Hotline: {{ \App\Models\Setting::get('hotline', '0812-8899-KARYA') }}
                </span>
                <a class="flex items-center gap-1 hover:text-on-surface transition-colors" href="{{ url('/katalog/pricelist') }}">
                    <span class="material-symbols-outlined text-sm">download</span>
                    Daftar Harga PDF
                </a>
                <span class="hidden 2xl:flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm text-tertiary">local_shipping</span>
                    Pengiriman Jabodetabek &amp; Jawa Barat
                </span>
                <span class="hidden 2xl:flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm text-tertiary">verified</span>
                    Jaminan Mutu SNI 100%
                </span>
                <span class="hidden 2xl:flex text-on-surface font-bold">STATUS: GUDANG SIAP KIRIM</span>
            </div>
        </div>
    </div>
</header>
