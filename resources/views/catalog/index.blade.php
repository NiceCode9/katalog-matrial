@extends('layouts.app')

@section('title', "Katalog Material — KaryaMaterial")

@section('content')
<main class="w-full pt-[164px] bg-background min-h-[calc(100vh-164px)]"><div class="flex flex-col w-full">
<!-- Top Command & Breadcrumb Banner -->
<section class="w-full bg-surface-container-low py-space-md">
<div class="max-w-[1440px] mx-auto px-margin flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div class="flex flex-col gap-1">
<nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-secondary">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-sm">home</span>Beranda
          </a>
<span class="text-outline">/</span>
<a class="hover:text-primary transition-colors" href="#">Katalog Material</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-bold">Besi &amp; Baja Beton SNI</span>
</nav>
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Katalog Material Konstruksi &amp; Besi Baja</h1>
<span class="bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">{{ $productCount }} SKU Terverifikasi</span>
</div>
</div>
<!-- Quick Operational Logistics Notice -->
<div class="flex items-center gap-space-md bg-surface-container-lowest px-space-md py-space-xs rounded-xl shadow-sm">
<div class="flex items-center gap-2">
<span class="relative flex h-2.5 w-2.5">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tertiary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-tertiary"></span>
</span>
<span class="font-label-sm text-label-sm font-bold text-on-surface uppercase tracking-wider">Armada Ready:</span>
</div>
<div class="flex items-center gap-3 text-secondary font-label-sm text-label-sm">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-tertiary">local_shipping</span> 24 Colt Diesel</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">fire_truck</span> 12 Tronton 30T</span>
</div>
</div>
</div>
</section>
<!-- Filter & Sorting Control Bar -->
<div class="w-full bg-surface-container-lowest shadow-sm sticky top-[164px] z-30">
<div class="max-w-[1440px] mx-auto px-margin py-space-sm flex flex-wrap items-center justify-between gap-space-md">
<!-- Active Quick Pills -->
<div class="flex items-center gap-space-xs overflow-x-auto py-1">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider mr-1">Filter Aktif:</span>
@if (empty($filters))
<span class="font-label-sm text-label-sm text-secondary italic">Belum ada filter</span>
@else
@if (isset($filters['q']))
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
Cari: {{ $filters['q'] }}
<a class="hover:text-primary" href="{{ route('catalog.index', request()->except('q', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
@if (isset($filters['category']))
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
Kategori: {{ $categories->firstWhere('slug', $filters['category'])?->name }}
<a class="hover:text-primary" href="{{ route('catalog.index', request()->except('category', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
@if (isset($filters['brand']))
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
Merek: {{ $brands->firstWhere('slug', $filters['brand'])?->name }}
<a class="hover:text-primary" href="{{ route('catalog.index', request()->except('brand', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
@if (isset($filters['certification']))
<span class="inline-flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2.5 py-1 rounded font-bold">
{{ $certifications->firstWhere('type', $filters['certification'])?->name }}
<a class="hover:text-error" href="{{ route('catalog.index', request()->except('certification', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
@if (isset($filters['warehouse']))
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
Gudang: {{ $warehouses->firstWhere('id', (int) $filters['warehouse'])?->name }}
<a class="hover:text-primary" href="{{ route('catalog.index', request()->except('warehouse', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
@if (isset($filters['same_day']))
<span class="inline-flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2.5 py-1 rounded font-bold">
Siap Kirim Hari Ini
<a class="hover:text-error" href="{{ route('catalog.index', request()->except('same_day', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
@if (isset($filters['price_min']))
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
Min: Rp {{ number_format((int) $filters['price_min'], 0, ',', '.') }}
<a class="hover:text-primary" href="{{ route('catalog.index', request()->except('price_min', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
@if (isset($filters['price_max']))
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
Max: Rp {{ number_format((int) $filters['price_max'], 0, ',', '.') }}
<a class="hover:text-primary" href="{{ route('catalog.index', request()->except('price_max', 'page')) }}"><span class="material-symbols-outlined text-xs">close</span></a>
</span>
@endif
<a class="text-primary hover:underline font-label-sm text-label-sm font-bold ml-space-xs" href="{{ route('catalog.index') }}">Reset Semua</a>
@endif
</div>
<!-- Sorting & View Switcher -->
<div class="flex items-center gap-space-md shrink-0">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-secondary">Urutkan:</span>
<div class="relative">
<select class="bg-surface-container-low text-on-surface font-label-md text-label-md py-1.5 pl-3 pr-8 rounded focus:outline-none appearance-none cursor-pointer font-bold">
<option selected="">Paling Populer Proyek</option>
<option>Harga: Termurah ke Tertinggi</option>
<option>Harga: Tertinggi ke Termurah</option>
<option>Spesial Promo Partai Besar</option>
<option>Ketersediaan Stok Terbanyak</option>
</select>
<span class="material-symbols-outlined text-secondary text-base absolute right-2 top-2 pointer-events-none">arrow_drop_down</span>
</div>
</div>
<div class="hidden sm:flex items-center gap-1 bg-surface-container-low p-1 rounded">
<button class="p-1 bg-surface-container-lowest text-primary rounded shadow-sm"><span class="material-symbols-outlined text-lg">grid_view</span></button>
<button class="p-1 text-secondary hover:text-on-surface"><span class="material-symbols-outlined text-lg">view_list</span></button>
</div>
</div>
</div>
</div>
<!-- Main Layout: Sidebar & Catalog Grid -->
<main class="w-full max-w-[1440px] mx-auto px-margin py-space-lg flex flex-col lg:flex-row gap-gutter items-start">
<!-- LEFT FILTER SIDEBAR -->
<aside class="w-full lg:w-72 shrink-0 flex flex-col gap-space-md bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
<!-- Filter Header -->
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-xl">tune</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Filter Spesifikasi</span>
</div>
<span class="bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm px-1.5 py-0.5 rounded font-bold">B2B Ready</span>
</div>
<!-- Category Tree Section -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<div class="flex items-center justify-between font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">
<span>Kategori Material</span>
<span class="material-symbols-outlined text-sm text-secondary">expand_less</span>
</div>
<div class="flex flex-col gap-1 pl-1">
@foreach ($categories as $category)
<a class="flex items-center justify-between py-1 px-2 rounded transition-colors {{ ($filters['category'] ?? null) === $category->slug ? 'bg-primary-fixed/40 text-primary font-label-md text-label-md font-bold' : 'hover:bg-surface-container-low text-on-surface-variant font-body-md text-body-md' }}" href="{{ route('catalog.index', array_merge(request()->except('category', 'page'), ['category' => $category->slug])) }}">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base">{{ $category->icon ?: 'category' }}</span>
{{ $category->name }}
</span>
<span class="text-xs {{ ($filters['category'] ?? null) === $category->slug ? 'bg-primary text-on-primary rounded-full px-1.5' : 'text-secondary' }}">{{ $category->products_count }}</span>
</a>
@endforeach
</div>
</div>
<!-- Compliance & Certification Filters -->
<div class="flex flex-col gap-space-xs pt-space-xs bg-surface-container-low p-space-sm rounded-lg">
<div class="flex items-center justify-between font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary text-base">verified</span>
Sertifikasi Standar
</span>
</div>
<div class="flex flex-col gap-2 pt-1 font-body-md text-body-md">
@foreach ($certifications as $certification)
<a class="flex items-center gap-2 cursor-pointer" href="{{ route('catalog.index', array_merge(request()->except('certification', 'page'), ['certification' => $certification->type])) }}">
<span class="material-symbols-outlined text-base {{ ($filters['certification'] ?? null) === $certification->type ? 'text-primary' : 'text-outline' }}">{{ ($filters['certification'] ?? null) === $certification->type ? 'check_box' : 'check_box_outline_blank' }}</span>
<span class="text-on-surface font-semibold text-xs">{{ $certification->name }} ({{ $certification->products_count }})</span>
</a>
@endforeach
</div>
</div>
<!-- Price Range Slider Widget -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Rentang Harga Proyek</span>
<div class="flex items-center gap-2">
<div class="flex-1 bg-surface-container-low p-1.5 rounded">
<span class="text-[10px] text-secondary uppercase block font-bold">Min (Rp)</span>
<input class="w-full bg-transparent font-label-md text-label-md text-on-surface font-bold focus:outline-none" type="text" value="50.000">
</div>
<span class="text-secondary font-bold">-</span>
<div class="flex-1 bg-surface-container-low p-1.5 rounded">
<span class="text-[10px] text-secondary uppercase block font-bold">Max (Rp)</span>
<input class="w-full bg-transparent font-label-md text-label-md text-on-surface font-bold focus:outline-none" type="text" value="1.200.000">
</div>
</div>
<div class="w-full bg-surface-container rounded-full h-1.5 mt-1 relative">
<div class="bg-primary h-1.5 rounded-full absolute left-[10%] right-[25%]"></div>
<div class="w-3.5 h-3.5 bg-primary-container rounded-full absolute left-[10%] -top-1 shadow cursor-pointer"></div>
<div class="w-3.5 h-3.5 bg-primary-container rounded-full absolute right-[25%] -top-1 shadow cursor-pointer"></div>
</div>
</div>
<!-- Brand / Pabrikan Filter -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Merk &amp; Pabrik Utama</span>
<div class="flex flex-col gap-1.5 max-h-40 overflow-y-auto pr-1">
@foreach ($brands as $brand)
<a class="flex items-center justify-between text-xs cursor-pointer py-0.5" href="{{ route('catalog.index', array_merge(request()->except('brand', 'page'), ['brand' => $brand->slug])) }}">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base {{ ($filters['brand'] ?? null) === $brand->slug ? 'text-primary' : 'text-outline' }}">{{ ($filters['brand'] ?? null) === $brand->slug ? 'check_box' : 'check_box_outline_blank' }}</span>
<span class="text-on-surface font-medium">{{ $brand->name }}</span>
</span>
<span class="text-secondary">({{ $brand->products_count }})</span>
</a>
@endforeach
</div>
</div>
<!-- Logistics Availability -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Status Gudang &amp; Logistik</span>
<div class="flex flex-col gap-1.5">
<a class="flex items-center gap-2 text-xs cursor-pointer" href="{{ route('catalog.index', array_merge(request()->except('same_day', 'page'), ['same_day' => 1])) }}">
<span class="material-symbols-outlined text-base {{ isset($filters['same_day']) ? 'text-primary' : 'text-outline' }}">{{ isset($filters['same_day']) ? 'check_box' : 'check_box_outline_blank' }}</span>
<span class="text-tertiary font-bold flex items-center gap-1"><span class="material-symbols-outlined text-sm">bolt</span> Siap Kirim Hari Ini (Jabodetabek)</span>
</a>
@foreach ($warehouses as $warehouse)
<a class="flex items-center gap-2 text-xs cursor-pointer" href="{{ route('catalog.index', array_merge(request()->except('warehouse', 'page'), ['warehouse' => $warehouse->id])) }}">
<span class="material-symbols-outlined text-base {{ (int) ($filters['warehouse'] ?? 0) === $warehouse->id ? 'text-primary' : 'text-outline' }}">{{ (int) ($filters['warehouse'] ?? 0) === $warehouse->id ? 'check_box' : 'check_box_outline_blank' }}</span>
<span class="{{ (int) ($filters['warehouse'] ?? 0) === $warehouse->id ? 'text-primary font-bold' : 'text-on-surface' }}">{{ $warehouse->name }} ({{ $warehouse->stocks_count }})</span>
</a>
@endforeach
</div>
</div>
<!-- Scheme Type -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Tipe Pembelian</span>
<div class="grid grid-cols-2 gap-2 text-center font-label-sm text-label-sm">
<button class="bg-primary text-on-primary py-2 rounded font-bold shadow-sm">Retail &amp; DO</button>
<a class="bg-surface-container text-on-surface hover:bg-surface-container-high py-2 rounded font-bold transition-colors" href="{{ route('rfq.create', ['mode' => 'tender']) }}">Tender BoQ</a>
</div>
</div>
<!-- Sidebar Promo Callout -->
<div class="bg-inverse-surface text-inverse-on-surface p-space-sm rounded-lg flex flex-col gap-2 mt-2">
<div class="flex items-center gap-1.5 text-tertiary-fixed font-bold font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base">receipt_long</span>
<span>B2B CREDIT LINE</span>
</div>
<p class="text-xs text-surface-container-high leading-relaxed">Ajukan fasilitas pembayaran tempo termin 30 - 60 hari khusus General Contractor &amp; Subkon.</p>
<a class="bg-tertiary hover:bg-tertiary-container text-on-tertiary font-label-sm text-label-sm py-1.5 px-2 rounded font-bold transition-colors text-center w-full" href="{{ url('/layanan?type=credit_application#form-rfq') }}">
          Daftar Rekening Tempo
        </a>
</div>
</aside>
<!-- RIGHT MAIN PRODUCT GRID & CONTROLS -->
<div class="flex-1 flex flex-col gap-space-lg w-full">
<!-- B2B Category Banner -->
<div class="w-full bg-gradient-to-r from-inverse-surface via-inverse-surface to-primary-container p-space-lg rounded-xl text-inverse-on-surface flex flex-col md:flex-row justify-between items-start md:items-center gap-space-md shadow-md relative overflow-hidden">
<div class="relative z-10 max-w-xl">
<span class="bg-primary text-on-primary font-label-sm text-label-sm px-2 py-0.5 rounded font-bold uppercase tracking-wider inline-block mb-1">Pemberitahuan Suplai Proyek</span>
<h2 class="font-headline-md text-headline-md font-extrabold text-white">{{ \App\Models\Setting::get('catalog_banner_title', 'Pasokan Besi Beton & Semen Struktural Termurah') }}</h2>
<p class="font-body-md text-body-md text-surface-container-high mt-1">{{ \App\Models\Setting::get('catalog_banner_subtitle', 'Stok terjamin 100% toleransi presisi SNI 2052:2017 lengkap dengan sertifikat uji tarik pabrik & pengiriman armada tronton langsung ke site.') }}</p>
</div>
<div class="relative z-10 flex flex-col sm:flex-row items-center gap-2 shrink-0">
<a class="bg-white text-on-surface hover:bg-surface-container-low font-label-md text-label-md px-4 py-2.5 rounded font-bold shadow-md transition-all flex items-center gap-2" href="{{ route('pricelist.download') }}">
<span class="material-symbols-outlined text-primary text-base">download</span>
            Download Pricelist Besi PDF
          </a>
</div>
</div>
@if (session('status'))
<div class="w-full bg-tertiary-container text-on-tertiary-container font-body-md text-body-md px-space-md py-space-sm rounded-xl flex items-center gap-2" role="status">
<span class="material-symbols-outlined text-base">check_circle</span>
{{ session('status') }}
</div>
@endif
<!-- PRODUCT CARDS GRID (3 Columns Desktop) -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
@forelse ($products as $product)
@include('partials.product-card', ['product' => $product])
@empty
<div class="col-span-full bg-surface-container-lowest rounded-xl shadow-sm p-space-lg text-center">
<span class="material-symbols-outlined text-4xl text-secondary">search_off</span>
<p class="font-body-md text-body-md text-secondary mt-2">Tidak ada material yang cocok dengan filter Anda.</p>
<a class="text-primary font-bold" href="{{ route('catalog.index') }}">Reset filter</a>
</div>
@endforelse
</div>
<!-- Pagination Component -->
<div class="w-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm mt-space-sm">
<span class="font-body-sm text-body-sm text-secondary">
Menampilkan <span class="font-bold text-on-surface">{{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}</span> dari <span class="font-bold text-on-surface">{{ $products->total() }}</span> material konstruksi
</span>
@if ($products->hasPages())
<div class="flex items-center gap-1">
<a class="w-9 h-9 flex items-center justify-center rounded bg-surface-container-low text-secondary hover:text-on-surface {{ $products->onFirstPage() ? 'opacity-40 pointer-events-none' : '' }}" href="{{ $products->previousPageUrl() ?? '#' }}">
<span class="material-symbols-outlined text-sm">chevron_left</span>
</a>
@php
    $lastShown = 0;
@endphp
@foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
@if ($page !== 1 && $page !== $products->lastPage() && abs($page - $products->currentPage()) > 1)
@continue
@endif
@if ($page - $lastShown > 1)
<span class="px-2 text-secondary font-bold">...</span>
@endif
<a class="w-9 h-9 flex items-center justify-center rounded font-bold text-xs {{ $page === $products->currentPage() ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }}" href="{{ $url }}">{{ $page }}</a>
@php
    $lastShown = $page;
@endphp
@endforeach
<a class="w-9 h-9 flex items-center justify-center rounded bg-surface-container-low text-secondary hover:text-on-surface {{ $products->hasMorePages() ? '' : 'opacity-40 pointer-events-none' }}" href="{{ $products->nextPageUrl() ?? '#' }}">
<span class="material-symbols-outlined text-sm">chevron_right</span>
</a>
</div>
@endif
</div>
</div>
</main>
</main>
<!-- BOTTOM B2B QUOTATION CALLOUT & BOQ UPLOAD -->
<section class="w-full bg-inverse-surface text-inverse-on-surface py-space-xl mt-space-lg">
<div class="max-w-[1440px] mx-auto px-margin flex flex-col lg:flex-row items-center justify-between gap-space-lg">
<div class="flex items-start gap-space-md max-w-3xl">
<div class="w-12 h-12 rounded-xl bg-primary flex items-center justify-center text-on-primary shrink-0 shadow-md">
<span class="material-symbols-outlined text-2xl">post_add</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2 py-0.5 rounded font-bold uppercase tracking-wider">Layanan Tender Kontraktor</span>
<span class="text-tertiary-fixed text-xs font-semibold">• Respon Cepat &lt; 2 Jam</span>
</div>
<h3 class="font-headline-md text-headline-md text-white font-bold">Kebutuhan Material di Luar List atau Order Partai &gt; 5 Truk?</h3>
<p class="font-body-md text-body-md text-surface-container-high">Hubungi Desk Pengadaan Proyek KaryaMaterial. Unggah berkas BoQ (Bill of Quantities) atau file Excel Anda untuk mendapatkan kalkulasi harga pabrik langsung dengan termin pembayaran fleksibel.</p>
</div>
</div>
<div class="flex flex-col sm:flex-row items-center gap-space-sm w-full lg:w-auto shrink-0">
<a class="w-full sm:w-auto bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md px-6 py-3 rounded-lg font-bold shadow-md transition-colors flex items-center justify-center gap-2" href="{{ route('rfq.create') }}">
<span class="material-symbols-outlined text-lg">upload_file</span>
          Upload File BoQ (Excel/PDF)
        </a>
<a class="w-full sm:w-auto bg-surface-container-low/10 hover:bg-surface-container-low/20 text-white font-label-md text-label-md px-5 py-3 rounded-lg font-bold transition-colors flex items-center justify-center gap-2" href="https://wa.me/{{ \App\Models\Setting::get('whatsapp', '6281288990000') }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-lg text-tertiary-fixed">call</span>
          Hubungi Estimator Proyek
        </a>
</div>
</div>
</section>
@php
    $floatingCartCount = app(\App\Services\CartService::class)->count();
    $floatingCartSubtotal = app(\App\Services\CartService::class)->subtotal();
@endphp
<!-- FLOATING LIVE CART DRAWER TRIGGER -->
<div class="fixed bottom-6 right-6 z-40 flex items-center" data-floating-cart-count="{{ $floatingCartCount }}">
<div class="bg-inverse-surface text-inverse-on-surface pl-4 pr-3 py-2.5 rounded-full shadow-2xl flex items-center gap-4 border border-outline/20 backdrop-blur">
<div class="flex flex-col text-left">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-surface-container-high">Keranjang Proyek: {{ $floatingCartCount }} Item</span>
</div>
<span class="font-spec-numerical text-spec-numerical font-extrabold text-white">{{ \App\Support\Rupiah::format($floatingCartSubtotal) }}</span>
</div>
<a class="bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md px-4 py-2 rounded-full font-bold shadow-md transition-all flex items-center gap-1.5" href="{{ route('cart.index') }}">
<span>Lihat Keranjang</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
</div>
</div></main>
@endsection
