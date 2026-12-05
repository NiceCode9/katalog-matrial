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
<span class="bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">148 SKU Terverifikasi</span>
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
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
          Kategori: Besi &amp; Baja Beton
          <button class="hover:text-primary"><span class="material-symbols-outlined text-xs">close</span></button>
</span>
<span class="inline-flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2.5 py-1 rounded font-bold">
          SNI Wajib
          <button class="hover:text-error"><span class="material-symbols-outlined text-xs">close</span></button>
</span>
<span class="inline-flex items-center gap-1 bg-surface-container text-on-surface font-label-sm text-label-sm px-2.5 py-1 rounded">
          Gudang: Jabodetabek
          <button class="hover:text-primary"><span class="material-symbols-outlined text-xs">close</span></button>
</span>
<button class="text-primary hover:underline font-label-sm text-label-sm font-bold ml-space-xs">Reset Semua</button>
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
<label class="flex items-center justify-between py-1 px-2 rounded bg-primary-fixed/40 text-primary font-label-md text-label-md font-bold cursor-pointer">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base">architecture</span>
              Besi &amp; Baja Konstruksi
            </span>
<span class="text-xs bg-primary text-on-primary rounded-full px-1.5">42</span>
</label>
<label class="flex items-center justify-between py-1 px-2 rounded hover:bg-surface-container-low text-on-surface-variant font-body-md text-body-md cursor-pointer transition-colors">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-secondary">domain</span>
              Semen &amp; Adukan Instan
            </span>
<span class="text-xs text-secondary">28</span>
</label>
<label class="flex items-center justify-between py-1 px-2 rounded hover:bg-surface-container-low text-on-surface-variant font-body-md text-body-md cursor-pointer transition-colors">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-secondary">layers</span>
              Pasir, Split &amp; Bata Ringan
            </span>
<span class="text-xs text-secondary">19</span>
</label>
<label class="flex items-center justify-between py-1 px-2 rounded hover:bg-surface-container-low text-on-surface-variant font-body-md text-body-md cursor-pointer transition-colors">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-secondary">grid_4x4</span>
              Keramik &amp; Granit Lantai
            </span>
<span class="text-xs text-secondary">31</span>
</label>
<label class="flex items-center justify-between py-1 px-2 rounded hover:bg-surface-container-low text-on-surface-variant font-body-md text-body-md cursor-pointer transition-colors">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-secondary">roofing</span>
              Baja Ringan &amp; Spandek
            </span>
<span class="text-xs text-secondary">14</span>
</label>
<label class="flex items-center justify-between py-1 px-2 rounded hover:bg-surface-container-low text-on-surface-variant font-body-md text-body-md cursor-pointer transition-colors">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-secondary">plumbing</span>
              Pipa &amp; Sanitari
            </span>
<span class="text-xs text-secondary">8</span>
</label>
<label class="flex items-center justify-between py-1 px-2 rounded hover:bg-surface-container-low text-on-surface-variant font-body-md text-body-md cursor-pointer transition-colors">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-secondary">format_paint</span>
              Cat &amp; Waterproofing
            </span>
<span class="text-xs text-secondary">6</span>
</label>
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
<label class="flex items-center gap-2 cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary focus:ring-0 accent-primary" type="checkbox">
<span class="text-on-surface font-semibold text-xs">SNI Wajib &amp; Berstempel (42)</span>
</label>
<label class="flex items-center gap-2 cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary focus:ring-0 accent-primary" type="checkbox">
<span class="text-on-surface font-semibold text-xs">Mill Certificate / Uji Tarik (35)</span>
</label>
<label class="flex items-center gap-2 cursor-pointer">
<input class="w-4 h-4 rounded text-primary focus:ring-0 accent-primary" type="checkbox">
<span class="text-on-surface font-semibold text-xs">TKDN &gt; 40% (Kemenperin) (29)</span>
</label>
<label class="flex items-center gap-2 cursor-pointer">
<input class="w-4 h-4 rounded text-primary focus:ring-0 accent-primary" type="checkbox">
<span class="text-on-surface font-semibold text-xs">Green Label Indonesia (12)</span>
</label>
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
<label class="flex items-center justify-between text-xs cursor-pointer py-0.5">
<span class="flex items-center gap-2">
<input checked="" class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface font-medium">Krakatau Steel (KS)</span>
</span>
<span class="text-secondary">(24)</span>
</label>
<label class="flex items-center justify-between text-xs cursor-pointer py-0.5">
<span class="flex items-center gap-2">
<input checked="" class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface font-medium">Master Steel (MS)</span>
</span>
<span class="text-secondary">(18)</span>
</label>
<label class="flex items-center justify-between text-xs cursor-pointer py-0.5">
<span class="flex items-center gap-2">
<input class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface font-medium">Semen Gresik / SIG</span>
</span>
<span class="text-secondary">(12)</span>
</label>
<label class="flex items-center justify-between text-xs cursor-pointer py-0.5">
<span class="flex items-center gap-2">
<input class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface font-medium">Semen Tiga Roda (INTP)</span>
</span>
<span class="text-secondary">(15)</span>
</label>
<label class="flex items-center justify-between text-xs cursor-pointer py-0.5">
<span class="flex items-center gap-2">
<input class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface font-medium">Roman Granit Ceramics</span>
</span>
<span class="text-secondary">(22)</span>
</label>
<label class="flex items-center justify-between text-xs cursor-pointer py-0.5">
<span class="flex items-center gap-2">
<input class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface font-medium">Citicon Hebel Ringan</span>
</span>
<span class="text-secondary">(9)</span>
</label>
</div>
</div>
<!-- Logistics Availability -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Status Gudang &amp; Logistik</span>
<div class="flex flex-col gap-1.5">
<label class="flex items-center gap-2 text-xs cursor-pointer">
<input checked="" class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-tertiary font-bold flex items-center gap-1"><span class="material-symbols-outlined text-sm">bolt</span> Siap Kirim Hari Ini (Jabodetabek)</span>
</label>
<label class="flex items-center gap-2 text-xs cursor-pointer">
<input checked="" class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface">Hub Utama Cikarang Barat</span>
</label>
<label class="flex items-center gap-2 text-xs cursor-pointer">
<input class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface">Hub Pulogadung Logistik</span>
</label>
<label class="flex items-center gap-2 text-xs cursor-pointer">
<input class="w-3.5 h-3.5 rounded accent-primary" type="checkbox">
<span class="text-on-surface">Hub Surabaya Margomulyo</span>
</label>
</div>
</div>
<!-- Scheme Type -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Tipe Pembelian</span>
<div class="grid grid-cols-2 gap-2 text-center font-label-sm text-label-sm">
<button class="bg-primary text-on-primary py-2 rounded font-bold shadow-sm">Retail &amp; DO</button>
<button class="bg-surface-container text-on-surface hover:bg-surface-container-high py-2 rounded font-bold transition-colors">Tender BoQ</button>
</div>
</div>
<!-- Sidebar Promo Callout -->
<div class="bg-inverse-surface text-inverse-on-surface p-space-sm rounded-lg flex flex-col gap-2 mt-2">
<div class="flex items-center gap-1.5 text-tertiary-fixed font-bold font-label-sm text-label-sm">
<span class="material-symbols-outlined text-base">receipt_long</span>
<span>B2B CREDIT LINE</span>
</div>
<p class="text-xs text-surface-container-high leading-relaxed">Ajukan fasilitas pembayaran tempo termin 30 - 60 hari khusus General Contractor &amp; Subkon.</p>
<button class="bg-tertiary hover:bg-tertiary-container text-on-tertiary font-label-sm text-label-sm py-1.5 px-2 rounded font-bold transition-colors text-center w-full">
          Daftar Rekening Tempo
        </button>
</div>
</aside>
<!-- RIGHT MAIN PRODUCT GRID & CONTROLS -->
<div class="flex-1 flex flex-col gap-space-lg w-full">
<!-- B2B Category Banner -->
<div class="w-full bg-gradient-to-r from-inverse-surface via-inverse-surface to-primary-container p-space-lg rounded-xl text-inverse-on-surface flex flex-col md:flex-row justify-between items-start md:items-center gap-space-md shadow-md relative overflow-hidden">
<div class="relative z-10 max-w-xl">
<span class="bg-primary text-on-primary font-label-sm text-label-sm px-2 py-0.5 rounded font-bold uppercase tracking-wider inline-block mb-1">Pemberitahuan Suplai Proyek</span>
<h2 class="font-headline-md text-headline-md font-extrabold text-white">Pasokan Besi Beton &amp; Semen Struktural Termurah</h2>
<p class="font-body-md text-body-md text-surface-container-high mt-1">Stok terjamin 100% toleransi presisi SNI 2052:2017 lengkap dengan sertifikat uji tarik pabrik &amp; pengiriman armada tronton langsung ke site.</p>
</div>
<div class="relative z-10 flex flex-col sm:flex-row items-center gap-2 shrink-0">
<a class="bg-white text-on-surface hover:bg-surface-container-low font-label-md text-label-md px-4 py-2.5 rounded font-bold shadow-md transition-all flex items-center gap-2" href="#">
<span class="material-symbols-outlined text-primary text-base">download</span>
            Download Pricelist Besi PDF
          </a>
</div>
</div>
<!-- PRODUCT CARDS GRID (3 Columns Desktop) -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
<!-- CARD 1: Besi Beton Ulir D13 SNI -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden relative group">
<!-- Card Header & Badges -->
<div class="p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="text-xs font-bold text-secondary tracking-widest uppercase">KRAKATAU STEEL (KS)</span>
<span class="bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">verified</span> SNI ASLI
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold group-hover:text-primary transition-colors">
              Besi Beton Ulir D13 SNI TS420 Krakatau Steel
            </h3>
<p class="font-body-sm text-body-sm text-secondary">SKU: KS-DEF-13-12M | SNI 2052:2017</p>
<!-- Technical Specification Table Inset -->
<div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 mt-1 text-xs">
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Panjang Resmi:</span>
<span class="font-bold">12.0 Meter Full</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Berat Standar:</span>
<span class="font-bold">12.50 kg / batang</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Toleransi Diameter:</span>
<span class="font-bold text-tertiary">± 0.20 mm (Full Banci Nol)</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Sertifikasi:</span>
<span class="font-bold text-primary">TKDN 62.4% &amp; Uji Tarik</span>
</div>
</div>
<!-- Image Thumbnail -->
<div class="relative w-full h-36 bg-surface-container-low rounded-lg overflow-hidden my-2 flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="Industrial close up photograph of bundled high-grade deformed steel rebar D13 with Krakatau Steel markings stacked neatly in a modern construction warehouse logistics depot under clean daylight with cold metal tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBc0YnpUl61VdQ9HoF1Bwiah1w_Lj6HR5ksVJQR8m5-JZRunAV_d2SrPDdPmAVHMTzyW2qRXHkXSuEvnIxWCohjlJfl8qYmdKvaHThiOMhooK2tn9y_bPVSGEgqRJZa_nSb0X7mB0tscNHzD9W380aQNgjQIzCnsPcWG6-5sLcKso9AGgn7_ijkSPbcIxzIDLPaNxtEI5ufb_RRU8HPfxM3bO7H_PP7yJH8a_lBCMCLNHtGnA-6EqAg">
<div class="absolute bottom-2 left-2 bg-on-surface/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded">
                Gudang Cikarang: 2.400 Btg
              </div>
</div>
<!-- Price Tier Matrix -->
<div class="flex flex-col gap-1 bg-surface-container/60 p-2 rounded">
<div class="flex items-baseline justify-between">
<span class="text-xs text-secondary font-medium">Eceran Satuan:</span>
<div class="text-right">
<span class="font-spec-numerical text-spec-numerical text-primary font-bold">Rp 142.000</span>
<span class="text-xs text-secondary font-bold">/ batang</span>
</div>
</div>
<div class="flex items-center justify-between text-xs bg-surface-container-lowest px-2 py-1 rounded">
<span class="text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">local_offer</span> Partai &gt;100 Batang:
                </span>
<span class="font-bold text-on-surface">Rp 134.500 / btg</span>
</div>
</div>
</div>
<!-- Card Actions -->
<div class="p-space-md pt-0 flex flex-col gap-2">
<div class="flex items-center gap-2">
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">-</button>
<input class="w-12 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" value="120">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">+</button>
</div>
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2 px-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-base">shopping_cart</span>
                + Keranjang
              </button>
</div>
<button class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm py-1.5 rounded font-bold transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-sm text-secondary">description</span>
              Request Surat Uji Tarik Pabrik
            </button>
</div>
</div>
<!-- CARD 2: Semen Gresik PPC 40 Kg -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="text-xs font-bold text-secondary tracking-widest uppercase">SEMEN GRESIK (SIG)</span>
<span class="bg-secondary-container text-on-secondary-container font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
                READY 800 SAK
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold group-hover:text-primary transition-colors">
              Semen Gresik PPC 40 Kg Kantong Kraft Kokoh
            </h3>
<p class="font-body-sm text-body-sm text-secondary">SKU: SIG-PPC-40KG | SNI 15-0302-2004</p>
<div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 mt-1 text-xs">
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Tipe Aplikasi:</span>
<span class="font-bold">Struktur Beton &amp; Pasangan Bata</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Berat Bersih:</span>
<span class="font-bold">40.0 kg / Zak</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Kekuatan Tekan 28 Hari:</span>
<span class="font-bold text-tertiary">≥ 350 kg/cm²</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Pengiriman:</span>
<span class="font-bold text-on-surface">Truk Crane / Kuli Bongkar Site</span>
</div>
</div>
<div class="relative w-full h-36 bg-surface-container-low rounded-lg overflow-hidden my-2 flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="Neat pallets loaded with Semen Gresik cement bags wrapped in industrial protective shrink film inside a logistics cross-dock center with clean lighting and warehouse racking background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA25IxMUzdSJ_3uRxQvJNMwC9oDVTq0pcs--iE0h6ujdFU2nag6qQiTKRly_9Ku6giddlPKG4UYJQzxHUEXfX3ZRFWwEsdJsVcij31_KqEZpDAlMiVUEOaRRgfinmvXqeSFkIcZTTuyhC0hwhmcSmaUlPdqwfEz1u8FHUhb1_Js3Nc7JU0Rm327_Dad_EXMGr7TXyBI4z2pgr2KwBNqdPL6fYi1UFr1bgeujBAyR6YrVH7i6F03sm9O">
<div class="absolute bottom-2 left-2 bg-on-surface/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded">
                Gudang Bekasi &amp; Pulogadung
              </div>
</div>
<div class="flex flex-col gap-1 bg-surface-container/60 p-2 rounded">
<div class="flex items-baseline justify-between">
<span class="text-xs text-secondary font-medium">Eceran Toko:</span>
<div class="text-right">
<span class="font-spec-numerical text-spec-numerical text-primary font-bold">Rp 53.000</span>
<span class="text-xs text-secondary font-bold">/ sak</span>
</div>
</div>
<div class="flex items-center justify-between text-xs bg-surface-container-lowest px-2 py-1 rounded">
<span class="text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">local_shipping</span> 1 DO Truk (200 Sak):
                </span>
<span class="font-bold text-on-surface">Rp 49.500 / sak</span>
</div>
</div>
</div>
<div class="p-space-md pt-0 flex flex-col gap-2">
<div class="flex items-center gap-2">
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">-</button>
<input class="w-12 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" value="200">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">+</button>
</div>
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2 px-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-base">shopping_cart</span>
                + Keranjang
              </button>
</div>
<button class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm py-1.5 rounded font-bold transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-sm text-secondary">calculate</span>
              Hitung Kubikasi Adukan
            </button>
</div>
</div>
<!-- CARD 3: Granit Tile 60x60 Roman Calacatta -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="text-xs font-bold text-secondary tracking-widest uppercase">ROMAN CERAMICS</span>
<span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
                GRADE 1 AAA
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold group-hover:text-primary transition-colors">
              Granit Tile 60x60 Glazed Polished Roman Calacatta
            </h3>
<p class="font-body-sm text-body-sm text-secondary">SKU: RMN-CALA-6060-GP | SNI ISO 13006</p>
<div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 mt-1 text-xs">
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Ukuran Keping:</span>
<span class="font-bold">60 cm x 60 cm (Rectified)</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Isi per Dus:</span>
<span class="font-bold">4 Keping (1.44 m²)</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Finishing Permukaan:</span>
<span class="font-bold text-tertiary">Glazed Mirror Polished Nano</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Ketahanan Beban:</span>
<span class="font-bold text-on-surface">Commercial Heavy Traffic</span>
</div>
</div>
<div class="relative w-full h-36 bg-surface-container-low rounded-lg overflow-hidden my-2 flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="High quality architectural showroom display of polished white marble Calacatta porcelain granite tiles 60x60 cm reflecting warm architectural downlight in a modern interior setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDw60leRFEzFiCkRqJy3UPRNiPMpf2YvgEE5XRcw4M-3OZUP1AUx0dhzKMC7SRb2lqBwulEQQ8-fbfefgK6t0Y1_UjTLD8fMBH9mu-HhP8Ulu41fTUaI1a5jl04rwR38LjknxVDJOuCQG1NPqOScRcQw93BXv76HDnupKQzaNNanuM31P6mA0CvOhu4D23Vq_21L_3fRo0RFZa9GN6hsgRxoZQvGXI8zJjKkZ0u0fy3_kufo_yHoAve">
<div class="absolute bottom-2 left-2 bg-on-surface/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded">
                Ready 450 Dus di Gudang
              </div>
</div>
<div class="flex flex-col gap-1 bg-surface-container/60 p-2 rounded">
<div class="flex items-baseline justify-between">
<span class="text-xs text-secondary font-medium">Harga Per Dus:</span>
<div class="text-right">
<span class="font-spec-numerical text-spec-numerical text-primary font-bold">Rp 185.000</span>
<span class="text-xs text-secondary font-bold">/ box</span>
</div>
</div>
<div class="flex items-center justify-between text-xs bg-surface-container-lowest px-2 py-1 rounded">
<span class="text-secondary font-medium">Setara Meter Persegi:</span>
<span class="font-bold text-on-surface">Rp 128.472 / m²</span>
</div>
</div>
</div>
<div class="p-space-md pt-0 flex flex-col gap-2">
<div class="flex items-center gap-2">
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">-</button>
<input class="w-12 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" value="30">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">+</button>
</div>
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2 px-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-base">shopping_cart</span>
                + Keranjang
              </button>
</div>
<button class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm py-1.5 rounded font-bold transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-sm text-secondary">palette</span>
              Kirim Sampel Gratis ke Kantor Proyek
            </button>
</div>
</div>
<!-- CARD 4: Bata Ringan Hebel Citicon Tebal 10cm -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="text-xs font-bold text-secondary tracking-widest uppercase">CITICON AAC BLOCK</span>
<span class="bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
                PRESISI TINGGI
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold group-hover:text-primary transition-colors">
              Bata Ringan Hebel Citicon AAC Tebal 10 cm (SNI)
            </h3>
<p class="font-body-sm text-body-sm text-secondary">SKU: CTC-AAC-100MM | SNI 8640:2018</p>
<div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 mt-1 text-xs">
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Dimensi Balok:</span>
<span class="font-bold">60 x 20 x 10 cm</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Isi Per 1 Kubik:</span>
<span class="font-bold">83.33 Keping / m³</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Kuat Tekan Rata-rata:</span>
<span class="font-bold text-tertiary">≥ 4.0 N/mm²</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Ketahanan Api:</span>
<span class="font-bold text-on-surface">Class A1 (4 Jam)</span>
</div>
</div>
<div class="relative w-full h-36 bg-surface-container-low rounded-lg overflow-hidden my-2 flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="Stockyard of light grey autoclaved aerated concrete AAC Citicon blocks stacked in neat cubical pallets with strapping bands ready for logistics flatbed delivery." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCE9ElGhOpckxbIMs35vP79OEfZCjMoRXRYfnFbRT1tAfsvuKQYHWuLibIwBl7P-6FfdLaHxqneifHfzNdQGRwfBb87pA0gauosqCUUjxtWnkOFXpVbVQasQ8Iht9dtr1rHnkIJPBg4YdXSXI7lUpMpR1kfQdSb-aDRR62wIJeVKtMpKDtIVns1fwqTDqDelLWwZAl0OzcwmLNHENdFVFdARWx0KucNQYHk9bJQLN9px34DGYnjIhU4">
<div class="absolute bottom-2 left-2 bg-on-surface/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded">
                Ready 120 m³ Gudang Cikarang
              </div>
</div>
<div class="flex flex-col gap-1 bg-surface-container/60 p-2 rounded">
<div class="flex items-baseline justify-between">
<span class="text-xs text-secondary font-medium">Eceran per Kubik:</span>
<div class="text-right">
<span class="font-spec-numerical text-spec-numerical text-primary font-bold">Rp 630.000</span>
<span class="text-xs text-secondary font-bold">/ m³</span>
</div>
</div>
<div class="flex items-center justify-between text-xs bg-surface-container-lowest px-2 py-1 rounded">
<span class="text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">local_shipping</span> 1 Truk CDD (10.8 m³):
                </span>
<span class="font-bold text-on-surface">Rp 595.000 / m³</span>
</div>
</div>
</div>
<div class="p-space-md pt-0 flex flex-col gap-2">
<div class="flex items-center gap-2">
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">-</button>
<input class="w-12 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" value="11">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">+</button>
</div>
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2 px-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-base">shopping_cart</span>
                + Keranjang
              </button>
</div>
<button class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm py-1.5 rounded font-bold transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-sm text-secondary">view_in_ar</span>
              Simulasi Luas Dinding Proyek
            </button>
</div>
</div>
<!-- CARD 5: Baja Ringan Kanal C75 0.75mm BMT SNI -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="text-xs font-bold text-secondary tracking-widest uppercase">ZINCALUME STEEL</span>
<span class="bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
                G550 HIGH TENSILE
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold group-hover:text-primary transition-colors">
              Baja Ringan Kanal C75 Tebal 0.75mm BMT Standar SNI
            </h3>
<p class="font-body-sm text-body-sm text-secondary">SKU: BJ-C75-075-6M | SNI 8399:2017</p>
<div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 mt-1 text-xs">
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Panjang Batang:</span>
<span class="font-bold">6.0 Meter</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Lapisan Proteksi:</span>
<span class="font-bold">AZ 100 g/m² (Tahan Karat)</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Tegangan Tarik:</span>
<span class="font-bold text-tertiary">550 MPa (Baja Mutu Tinggi)</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Kesesuaian Rangka:</span>
<span class="font-bold text-on-surface">Atap Genteng Metal &amp; Spandek</span>
</div>
</div>
<div class="relative w-full h-36 bg-surface-container-low rounded-lg overflow-hidden my-2 flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="Close up profile view of silver galvalume C-channel 75mm cold formed light gauge steel trusses neatly stacked with embossed manufacturer stamp in a modern logistics yard." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDE_xk61OHFxMAulDE0-dwtf1uZMR1gwjgdKkYdQzFCh4ETYD62SFV0YomrJ2holUUeOqJPZ35o7bNivyExuSykibr7Zvspre4svUCPm4XJWlHmQtNWs1A8VsgtNkTheN9zAVbxtuFiYBp85OIwE29Wi88zxhOm0UmVAfXo26uxzl-itW6ZHRMqDHYbvuvPqB3UF_-gBLTF0jmCHHCiHrYsF7wNkr3Arvht7vyQUiKZlb3tME0mg7IG">
<div class="absolute bottom-2 left-2 bg-on-surface/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded">
                Ready 1.250 Batang
              </div>
</div>
<div class="flex flex-col gap-1 bg-surface-container/60 p-2 rounded">
<div class="flex items-baseline justify-between">
<span class="text-xs text-secondary font-medium">Harga Satuan Ecer:</span>
<div class="text-right">
<span class="font-spec-numerical text-spec-numerical text-primary font-bold">Rp 88.000</span>
<span class="text-xs text-secondary font-bold">/ batang</span>
</div>
</div>
<div class="flex items-center justify-between text-xs bg-surface-container-lowest px-2 py-1 rounded">
<span class="text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">inventory_2</span> Bundle &gt;200 Batang:
                </span>
<span class="font-bold text-on-surface">Rp 82.500 / btg</span>
</div>
</div>
</div>
<div class="p-space-md pt-0 flex flex-col gap-2">
<div class="flex items-center gap-2">
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">-</button>
<input class="w-12 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" value="50">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">+</button>
</div>
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2 px-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-base">shopping_cart</span>
                + Keranjang
              </button>
</div>
<button class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm py-1.5 rounded font-bold transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-sm text-secondary">shield</span>
              Garansi Anti Karat 15 Tahun
            </button>
</div>
</div>
<!-- CARD 6: Cat Pelapis Anti Bocor Aquaproof 20 Kg -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="text-xs font-bold text-secondary tracking-widest uppercase">AQUAPROOF INDONESIA</span>
<span class="bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
                ELASTIS 500-600%
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold group-hover:text-primary transition-colors">
              Cat Pelapis Anti Bocor Aquaproof 20 Kg (Pail Besar)
            </h3>
<p class="font-body-sm text-body-sm text-secondary">SKU: AQP-GREY-20KG | ISO 9001:2015</p>
<div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 mt-1 text-xs">
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Kemasan Produk:</span>
<span class="font-bold">Pail Segel 20 Kilogram</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Daya Sebar Rata-rata:</span>
<span class="font-bold">20 m² (2 lapis pelapisan)</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Ketahanan Cuaca:</span>
<span class="font-bold text-tertiary">UV Resistant &amp; Anti Jamur</span>
</div>
<div class="flex justify-between text-on-surface">
<span class="text-secondary font-medium">Varian Warna:</span>
<span class="font-bold text-on-surface">Abu-Abu / Transparan / Hitam</span>
</div>
</div>
<div class="relative w-full h-36 bg-surface-container-low rounded-lg overflow-hidden my-2 flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="Industrial 20kg plastic pails of professional waterproofing elastomeric coating stacked neatly on wooden logistics pallets in a hardware warehouse distributor." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAKkKSiq3AiWsgS9heCEXrzBTF5QHRcWKm2PHyQiF0cPZMng_o4tLN0B1O8aApTai6n-N7AV8U8RLl9DS8QE12lSLglUq7F5R8G1FRcSQ_UoPWc43RqGRRsW3pMisdpZ5ueZcEwzzDZxLVAUR8tIOJC2A7FA3qV5l6PG02NIEi5hZC14Ux0gWhcwyfInA2Y3fri39cXyEgKO1ZV7cLS-o4oWZ98IUOtfWWup0wO9277ByQNnPETvF6i">
<div class="absolute bottom-2 left-2 bg-on-surface/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded">
                Ready 180 Pail di Gudang
              </div>
</div>
<div class="flex flex-col gap-1 bg-surface-container/60 p-2 rounded">
<div class="flex items-baseline justify-between">
<span class="text-xs text-secondary font-medium">Harga Satuan Pail:</span>
<div class="text-right">
<span class="font-spec-numerical text-spec-numerical text-primary font-bold">Rp 890.000</span>
<span class="text-xs text-secondary font-bold">/ pail</span>
</div>
</div>
<div class="flex items-center justify-between text-xs bg-surface-container-lowest px-2 py-1 rounded">
<span class="text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">local_shipping</span> Grosir &gt;10 Pail:
                </span>
<span class="font-bold text-on-surface">Rp 845.000 / pail</span>
</div>
</div>
</div>
<div class="p-space-md pt-0 flex flex-col gap-2">
<div class="flex items-center gap-2">
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">-</button>
<input class="w-12 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" value="6">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm">+</button>
</div>
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2 px-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-base">shopping_cart</span>
                + Keranjang
              </button>
</div>
<button class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm py-1.5 rounded font-bold transition-colors flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-sm text-secondary">handyman</span>
              Download Metode Kerja (Method Statement)
            </button>
</div>
</div>
</div>
<!-- Pagination Component -->
<div class="w-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm mt-space-sm">
<span class="font-body-sm text-body-sm text-secondary">
          Menampilkan <span class="font-bold text-on-surface">1 - 6</span> dari <span class="font-bold text-on-surface">148</span> material konstruksi
        </span>
<div class="flex items-center gap-1">
<button class="w-9 h-9 flex items-center justify-center rounded bg-surface-container-low text-secondary hover:text-on-surface cursor-pointer">
<span class="material-symbols-outlined text-sm">chevron_left</span>
</button>
<button class="w-9 h-9 flex items-center justify-center rounded bg-primary text-on-primary font-bold text-xs shadow-sm">1</button>
<button class="w-9 h-9 flex items-center justify-center rounded bg-surface-container-low hover:bg-surface-container text-on-surface font-bold text-xs">2</button>
<button class="w-9 h-9 flex items-center justify-center rounded bg-surface-container-low hover:bg-surface-container text-on-surface font-bold text-xs">3</button>
<span class="px-2 text-secondary font-bold">...</span>
<button class="w-9 h-9 flex items-center justify-center rounded bg-surface-container-low hover:bg-surface-container text-on-surface font-bold text-xs">25</button>
<button class="w-9 h-9 flex items-center justify-center rounded bg-surface-container-low text-secondary hover:text-on-surface cursor-pointer">
<span class="material-symbols-outlined text-sm">chevron_right</span>
</button>
</div>
</div>
</div>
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
<button class="w-full sm:w-auto bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md px-6 py-3 rounded-lg font-bold shadow-md transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-lg">upload_file</span>
          Upload File BoQ (Excel/PDF)
        </button>
<button class="w-full sm:w-auto bg-surface-container-low/10 hover:bg-surface-container-low/20 text-white font-label-md text-label-md px-5 py-3 rounded-lg font-bold transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-lg text-tertiary-fixed">call</span>
          Hubungi Estimator Proyek
        </button>
</div>
</div>
</section>
<!-- FLOATING LIVE CART DRAWER TRIGGER -->
<div class="fixed bottom-6 right-6 z-40 flex items-center">
<div class="bg-inverse-surface text-inverse-on-surface pl-4 pr-3 py-2.5 rounded-full shadow-2xl flex items-center gap-4 border border-outline/20 backdrop-blur">
<div class="flex flex-col text-left">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-surface-container-high">Keranjang Proyek: 3 Item</span>
</div>
<span class="font-spec-numerical text-spec-numerical font-extrabold text-white">Rp 28.520.000</span>
</div>
<button class="bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md px-4 py-2 rounded-full font-bold shadow-md transition-all flex items-center gap-1.5">
<span>Kalkulasi Kirim</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</div>
</div>
</div></main>
@endsection
