@extends('layouts.app')

@section('title', "Kalkulator Material — KaryaMaterial")

@section('content')
@php
    $unitForRole = fn (string $role) => match ($role) {
        'coats' => 'lapis',
        'sides' => 'sisi',
        'area' => 'm²',
        default => 'm',
    };
@endphp
<main class="w-full pt-[164px] bg-background min-h-[calc(100vh-164px)]"><div class="flex flex-col w-full">
<script type="application/json" id="calculator-config">@json($config)</script>
<!-- Top Spec Bar & Header -->
<section class="bg-surface-container-low px-margin py-space-lg">
<div class="max-w-[1440px] mx-auto flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="max-w-3xl">
<div class="flex items-center gap-space-xs mb-space-xs">
<span class="bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-space-sm py-0.5 rounded font-bold uppercase tracking-wider">SNI 03-6861-2002 Standardized</span>
<span class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm px-space-sm py-0.5 rounded font-bold uppercase">Algoritma Toleransi Presisi v3.4</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight">Kalkulator Simulasi Kebutuhan Material Bangunan</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-xs">
          Hindari kehabisan material atau sisa berlebih di lapangan. Hitung estimasi volume material proyek Anda secara presisi dengan faktor toleransi teruji dan estimasi biaya langsung.
        </p>
</div>
<div class="flex items-center gap-space-sm self-start md:self-auto shrink-0 bg-surface-container-lowest p-space-xs rounded-xl shadow-sm">
<a class="flex items-center gap-space-xs px-space-md py-space-sm rounded font-label-md text-label-md text-on-surface bg-surface-container-low hover:bg-surface-container transition-colors" href="{{ url('/kalkulator/pdf') }}" data-download-pdf>
<span class="material-symbols-outlined text-base text-primary">picture_as_pdf</span>
<span>Unduh PDF</span>
</a>
<a class="flex items-center gap-space-xs px-space-md py-space-sm rounded font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="https://wa.me/6281288995279" target="_blank" rel="noopener" data-whatsapp>
<span class="material-symbols-outlined text-base text-secondary">chat</span>
<span>Kirim ke WhatsApp</span>
</a>
</div>
</div>
<!-- Active Preset Tabs -->
<div class="max-w-[1440px] mx-auto mt-space-lg">
<div class="flex items-center gap-space-xs overflow-x-auto pb-space-xs" id="module-tabs">
@foreach ($workTypes as $index => $type)
<a class="flex items-center gap-space-xs px-space-md py-2.5 rounded font-label-lg text-label-lg whitespace-nowrap transition-colors {{ $type->id === $workType->id ? 'bg-inverse-surface text-inverse-on-surface shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}" href="{{ route('calculator.index', ['work' => $type->slug]) }}">
<span class="material-symbols-outlined text-lg {{ $type->id === $workType->id ? 'text-primary-fixed' : '' }}">{{ $type->icon ?: 'calculate' }}</span>
<span>{{ $index + 1 }}. {{ $type->name }}</span>
</a>
@endforeach
</div>
</div>
</section>
<!-- Main Calculator Two-Column Engine -->
<section class="max-w-[1440px] w-full mx-auto px-margin py-space-xl" data-calculator>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- LEFT: Dynamic Input Panel -->
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<!-- Step 1: Dimensi Bidang -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed font-headline-sm text-headline-sm flex items-center justify-center font-bold">1</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Dimensi {{ $workType->name }}</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tentukan dimensi fisik total bentangan yang akan dikerjakan</p>
</div>
</div>
<span class="bg-surface-container px-space-sm py-1 rounded font-label-sm text-label-sm text-secondary font-bold">Satuan: m / {{ $workType->basis_unit_code }}</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
@foreach ($inputs as $input)
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold flex items-center justify-between" for="input-{{ $input->code }}">
<span>{{ $input->label }}</span>
<span class="text-secondary text-xs uppercase">{{ $input->code }}</span>
</label>
<div class="relative flex items-center">
<input class="w-full h-11 px-space-md pr-12 rounded bg-surface-container-low text-on-surface font-spec-numerical text-spec-numerical focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="input-{{ $input->code }}" data-input="{{ $input->code }}" min="{{ (float) $input->min_value }}" max="{{ (float) $input->max_value }}" step="{{ (float) $input->step }}" type="number" value="{{ $values[$input->code] ?? (float) $input->default_value }}">
<span class="absolute right-3 font-label-md text-label-md text-secondary font-semibold">{{ $unitForRole($input->role) }}</span>
</div>
<span class="font-body-sm text-body-sm text-secondary">Rentang {{ (float) $input->min_value }} - {{ (float) $input->max_value }}</span>
</div>
@endforeach
</div>
</div>

@if ($openings->isNotEmpty())
<!-- Step 2: Pengurangan Bukaan Pintu & Jendela -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed font-headline-sm text-headline-sm flex items-center justify-center font-bold">2</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pengurangan Bukaan (Kusen &amp; Void)</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Area bukaan tidak memerlukan batu bata atau mortar</p>
</div>
</div>
<span class="bg-surface-container-high px-space-sm py-1 rounded font-label-sm text-label-sm text-primary font-bold" data-bom-void-summary>Bukaan dihitung otomatis</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
@foreach ($openings as $opening)
<div class="p-space-md bg-surface-container-low rounded flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-2xl text-secondary">{{ $opening->icon ?: 'door_front' }}</span>
<div>
<span class="font-label-lg text-label-lg font-bold block text-on-surface">{{ $opening->label }}</span>
<span class="font-body-sm text-body-sm text-secondary">Luas: {{ (float) $opening->area_m2 }} m&sup2; / unit</span>
</div>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-lowest rounded p-1 shadow-sm">
<button class="w-8 h-8 rounded bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center font-bold text-lg" type="button" data-count-target="opening-{{ $opening->id }}" data-delta="-1">-</button>
<input class="w-10 text-center bg-transparent font-spec-numerical text-spec-numerical font-bold focus:outline-none" id="opening-{{ $opening->id }}" data-opening="{{ $opening->id }}" min="0" max="50" step="1" type="number" value="{{ (int) $opening->default_count }}">
<button class="w-8 h-8 rounded bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center font-bold text-lg" type="button" data-count-target="opening-{{ $opening->id }}" data-delta="1">+</button>
</div>
</div>
@endforeach
</div>
</div>
@endif

<!-- Step {{ $openings->isNotEmpty() ? 3 : 2 }}: Pilihan Metode Material -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed font-headline-sm text-headline-sm flex items-center justify-center font-bold">{{ $openings->isNotEmpty() ? 3 : 2 }}</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pilihan Metode Material</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pilih metode yang paling sesuai dengan spesifikasi proyek</p>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
@foreach ($methods as $option)
<label class="relative p-space-md rounded-lg cursor-pointer bg-surface-container-low hover:bg-surface-container transition-all has-[:checked]:ring-2 has-[:checked]:ring-primary has-[:checked]:bg-primary-fixed/30">
<input class="sr-only" name="method" value="{{ $option->code }}" @checked($option->code === $method->code) type="radio">
<div class="flex items-start justify-between gap-2">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded bg-primary-container text-on-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-xl">view_in_ar</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ $option->name }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $option->note }}</p>
</div>
</div>
@if ($option->badge)
<span class="bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-2 py-0.5 rounded font-bold uppercase whitespace-nowrap">{{ $option->badge }}</span>
@endif
</div>
</label>
@endforeach
</div>
</div>

<!-- Step {{ $openings->isNotEmpty() ? 4 : 3 }}: Safety Waste Factor Slider -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed font-headline-sm text-headline-sm flex items-center justify-center font-bold">{{ $openings->isNotEmpty() ? 4 : 3 }}</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Toleransi Kehilangan &amp; Pemotongan (Wastage)</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Faktor safety untuk sisa potong sudut, retak muatan armada, dan bevel</p>
</div>
</div>
<span class="font-headline-sm text-headline-sm font-bold text-primary bg-primary-fixed/40 px-space-md py-0.5 rounded" data-wastage-display>{{ (float) $workType->default_wastage }}%</span>
</div>
<div class="flex flex-col gap-space-xs">
<input class="w-full accent-primary h-2 bg-surface-container-high rounded cursor-pointer" data-wastage min="3" max="15" step="1" type="range" value="{{ (float) $workType->default_wastage }}">
<div class="flex justify-between font-label-sm text-label-sm text-secondary font-semibold">
<span>Minimal (3-5% proyek rapi)</span>
<span>Rekomendasi SNI (10%)</span>
<span>Tinggi (15% bentuk non-linear)</span>
</div>
</div>
</div>
</div>

<!-- RIGHT: Sticky Bill of Materials (BOM) & Quotation Engine -->
<div class="lg:col-span-5 sticky top-[180px] flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl shadow-md overflow-hidden">
<!-- Card Top Bar -->
<div class="bg-inverse-surface text-inverse-on-surface px-space-lg py-space-md flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary-fixed text-2xl">receipt_long</span>
<div>
<h3 class="font-headline-sm text-headline-sm font-bold leading-tight">Bill of Materials (BOM)</h3>
<span class="font-label-sm text-label-sm text-tertiary-fixed tracking-wide uppercase">Real-time Calculation</span>
</div>
</div>
<div class="text-right">
<span class="font-label-sm text-label-sm opacity-80 block">Luas Efektif</span>
<span class="font-spec-numerical text-spec-numerical font-extrabold text-tertiary-fixed"><span data-bom-basis>0</span> {{ $workType->basis_unit_code }}</span>
</div>
</div>
<!-- Formula Inset Summary -->
<div class="bg-surface-container-low px-space-lg py-space-sm flex items-center justify-between gap-2 font-label-sm text-label-sm text-secondary">
<span>Dimensi: <strong class="text-on-surface" data-bom-dims>-</strong></span>
@if ($openings->isNotEmpty())
<span>Bukaan: <strong class="text-on-surface" data-bom-void>-</strong></span>
@endif
<span>Wastage: <strong class="text-primary font-bold" data-bom-waste>+{{ (float) $workType->default_wastage }}%</strong></span>
</div>
<!-- Breakdown List -->
<div class="p-space-lg flex flex-col gap-space-md">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-secondary">Rincian Komponen Material Utama</span>
<div class="flex flex-col gap-space-sm" data-bom-components>
<p class="font-body-sm text-body-sm text-secondary italic">Menghitung kebutuhan material...</p>
</div>
<!-- Tonnage & Delivery Specs -->
<div class="bg-surface-container p-space-sm rounded-lg flex items-center justify-between text-on-surface">
<div class="flex items-center gap-space-xs font-label-md text-label-md font-bold">
<span class="material-symbols-outlined text-primary text-base">local_shipping</span>
<span>Estimasi Beban Logistik:</span>
</div>
<div class="font-label-md text-label-md text-on-surface text-right">
<strong data-bom-weight>0 Ton</strong> / <span data-bom-truck>-</span>
</div>
</div>
<!-- Financial Summary Box -->
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col gap-space-xs">
<div class="flex items-center justify-between font-body-md text-body-md text-secondary">
<span>Subtotal Material</span>
<span class="font-bold text-on-surface" data-bom-subtotal>Rp 0</span>
</div>
<div class="flex items-center justify-between font-body-md text-body-md text-tertiary">
<span class="flex items-center gap-1">
<span>Diskon Bundling Paket Proyek (-{{ (float) $config['discount'] }}%)</span>
<span class="material-symbols-outlined text-sm">verified</span>
</span>
<span class="font-bold" data-bom-discount>-Rp 0</span>
</div>
<div class="flex items-center justify-between font-body-md text-body-md text-secondary">
<span>PPN Resmi Faktur ({{ (float) $config['tax'] }}%)</span>
<span class="font-bold text-on-surface" data-bom-tax>Rp 0</span>
</div>
<div class="h-px bg-outline-variant my-1"></div>
<div class="flex items-end justify-between">
<div>
<span class="font-label-sm text-label-sm uppercase font-bold text-secondary block">Total Estimasi Siap Kirim</span>
<span class="font-body-sm text-body-sm text-tertiary font-bold">Ongkir final ditetapkan dalam penawaran sales</span>
</div>
<div class="text-right">
<span class="font-headline-lg text-headline-lg font-black text-primary leading-tight" data-bom-total>Rp 0</span>
</div>
</div>
</div>
<!-- Primary CTAs -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<form id="bom-cart-form" action="{{ url('/kalkulator/keranjang') }}" method="POST" class="hidden">@csrf</form>
<button class="w-full bg-primary hover:bg-primary-container text-on-primary font-headline-sm text-headline-sm py-3 rounded-lg shadow-sm font-bold flex items-center justify-center gap-space-sm transition-transform active:scale-[0.99]" id="btn-add-cart" type="button" data-add-to-cart>
<span class="material-symbols-outlined text-xl">shopping_cart_checkout</span>
<span>Masukkan Semua Item ke Keranjang</span>
</button>
<div class="grid grid-cols-2 gap-space-xs">
<a class="flex items-center justify-center gap-space-xs py-2.5 rounded font-label-md text-label-md font-bold bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" href="{{ url('/kalkulator/pdf') }}" data-download-pdf>
<span class="material-symbols-outlined text-base">picture_as_pdf</span>
<span>Unduh Rekap PDF</span>
</a>
<a class="flex items-center justify-center gap-space-xs py-2.5 rounded font-label-md text-label-md font-bold bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" href="https://wa.me/6281288995279" target="_blank" rel="noopener" data-whatsapp>
<span class="material-symbols-outlined text-base text-tertiary">chat</span>
<span>Review via WhatsApp</span>
</a>
</div>
</div>
</div>
</div>
<!-- Trust & Guarantee Micro-Banner -->
<div class="p-space-md bg-surface-container-low rounded-xl flex items-center gap-space-md">
<div class="w-10 h-10 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-xl">format_image_left</span>
</div>
<div>
<span class="font-label-md text-label-md font-bold text-on-surface block">Jaminan Kuantitas &amp; Pengembalian Sisa</span>
<p class="font-body-sm text-body-sm text-secondary">Jika terjadi kelebihan sak mortar belum terbuka segel pabrik, garansi buy-back 100% berlaku dalam 14 hari.</p>
</div>
</div>
</div>
</div>
</section>
<!-- Section: Secondary Preset Quick Calculators -->
<section class="bg-surface-container-low px-margin py-space-xl">
<div class="max-w-[1440px] mx-auto flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div>
<span class="font-label-sm text-label-sm text-primary font-bold uppercase tracking-wider">Simulasi Pekerjaan Lainnya</span>
<h2 class="font-headline-lg text-headline-lg font-bold text-on-surface">Pilih Modul Spesifik Sesuai Tahap Konstruksi Anda</h2>
</div>
<a class="font-label-md text-label-md font-bold text-primary flex items-center gap-1 hover:underline" href="#">
<span>Lihat Semua 12 Alat Simulasi Bangunan</span>
<span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Preset Card 1: Granit Tile -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-2xl">texture</span>
</span>
<span class="bg-surface-container text-secondary font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">Modul Lantai</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Kalkulator Granit Tile 60x60</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Otomatis menghitung jumlah dus, semen instan perekat granit (tile adhesive), serta nat anti-jamur dengan faktor sudut potongan diagonal.
            </p>
</div>
<div class="mt-space-md pt-space-md bg-surface-container-low -mx-space-lg -mb-space-lg p-space-md rounded-b-xl flex items-center justify-between">
<span class="font-label-sm text-label-sm font-bold text-secondary">Rekomendasi Wastage: 10%</span>
<a class="bg-inverse-surface hover:bg-on-surface text-inverse-on-surface font-label-md text-label-md px-space-md py-1.5 rounded font-bold transition-colors" href="{{ route('calculator.index', ['work' => 'lantai-keramik']) }}">
              Buka Modul
            </a>
</div>
</div>
<!-- Preset Card 2: Atap Baja Ringan -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-2xl">roofing</span>
</span>
<span class="bg-surface-container text-secondary font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">Modul Atap</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Kalkulator Rangka Baja &amp; Spandek</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Simulasi jumlah kanal C-75, reng asimetris, sekrup roofing hexagonal, dan luas efektif lembar atap spandek pasir terhadap sudut kemiringan (derajat).
            </p>
</div>
<div class="mt-space-md pt-space-md bg-surface-container-low -mx-space-lg -mb-space-lg p-space-md rounded-b-xl flex items-center justify-between">
<span class="font-label-sm text-label-sm font-bold text-secondary">Standar Profil: C75.75 SNI</span>
<a class="bg-inverse-surface hover:bg-on-surface text-inverse-on-surface font-label-md text-label-md px-space-md py-1.5 rounded font-bold transition-colors" href="{{ route('catalog.index', ['category' => 'baja-ringan']) }}">
              Buka Modul
            </a>
</div>
</div>
<!-- Preset Card 3: Pengecatan Dinding -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-2xl">format_paint</span>
</span>
<span class="bg-surface-container text-secondary font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">Modul Finishing</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Kalkulator Cat Tembok 3 Lapis</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Rasio tepat untuk 1 lapis Alkali Sealer Primer + 2 lapis cat finishing exterior/interior galon 2.5L dan pail 20L dengan daya sebar 12m²/liter.
            </p>
</div>
<div class="mt-space-md pt-space-md bg-surface-container-low -mx-space-lg -mb-space-lg p-space-md rounded-b-xl flex items-center justify-between">
<span class="font-label-sm text-label-sm font-bold text-secondary">Daya Sebar Rata: 12 m²/kg</span>
<a class="bg-inverse-surface hover:bg-on-surface text-inverse-on-surface font-label-md text-label-md px-space-md py-1.5 rounded font-bold transition-colors" href="{{ route('calculator.index', ['work' => 'pengecatan']) }}">
              Buka Modul
            </a>
</div>
</div>
</div>
</div>
</section>
<!-- Section: Panduan Teknis SNI & Rasio Campuran Proyek -->
<section class="max-w-[1440px] w-full mx-auto px-margin py-space-xl">
<div class="bg-surface-container-lowest rounded-xl p-space-xl shadow-sm flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div>
<span class="font-label-sm text-label-sm font-bold text-tertiary uppercase tracking-wider">Referensi Standar Pekerjaan Lapangan</span>
<h2 class="font-headline-lg text-headline-lg font-bold text-on-surface">Panduan Standar SNI Plesteran &amp; Pasangan Dinding</h2>
</div>
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-tertiary">verified_user</span>
<span class="font-label-md text-label-md font-bold text-on-surface">Sesuai Peraturan Menteri PUPR No. 28/PRT/M/2016</span>
</div>
</div>
<!-- 3 Technical Guide Columns -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Guide 1 -->
<div class="p-space-md bg-surface-container-low rounded-lg flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-primary font-bold font-label-lg text-label-lg">
<span class="material-symbols-outlined text-xl">water_drop</span>
<span>Rasio Trasraam Kedap Air (1:2 - 1:3)</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Untuk dinding kamar mandi dan dinding luar minimal setinggi 30–50 cm dari atas sloof sloof beton, wajib memakai rasio adukan 1 semen : 3 pasir cor halus guna mencegah naiknya air kapiler tanah (dinding lembab dan jamur).
          </p>
<div class="mt-auto pt-space-xs text-secondary font-label-sm text-label-sm font-semibold">
            Toleransi Ketebalan: 15 mm s/d 20 mm
          </div>
</div>
<!-- Guide 2 -->
<div class="p-space-md bg-surface-container-low rounded-lg flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-primary font-bold font-label-lg text-label-lg">
<span class="material-symbols-outlined text-xl">straighten</span>
<span>Ketebalan Spesi Thinbed Presisi (3 mm)</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Pemasangan Bata Ringan AAC tidak memerlukan spesi tebal. Gunakan roskam bergerigi 6 mm untuk menarik adukan mortar tipis merata 3 mm. Penggunaan adukan semen pasir biasa pada hebel akan mereduksi kuat lekat struktural hingga 40%.
          </p>
<div class="mt-auto pt-space-xs text-secondary font-label-sm text-label-sm font-semibold">
            Standar Mortar: Kategori M4 DIN 18555
          </div>
</div>
<!-- Guide 3 -->
<div class="p-space-md bg-surface-container-low rounded-lg flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-primary font-bold font-label-lg text-label-lg">
<span class="material-symbols-outlined text-xl">construction</span>
<span>Jarak Kolom Praktis &amp; Angkur Dinding</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Dinding bata maksimal memiliki bentangan luas 12 m² tanpa perkuatan. Pasang kolom praktis (11x11cm atau 15x15cm) setiap interval bentang 3 s/d 3.5 meter, serta besi angkur diameter 8mm per 3 susunan blok bata yang tertanam di kolom.
          </p>
<div class="mt-auto pt-space-xs text-secondary font-label-sm text-label-sm font-semibold">
            Ketahanan Gempa: SNI 1726:2019
          </div>
</div>
</div>
<!-- Technical Help Desk Banner -->
<div class="p-space-lg bg-surface-container rounded-xl flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-full bg-surface-container-lowest text-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-2xl">engineering</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm font-bold text-on-surface">Punya Gambar Arsitektur atau Format RAB Kompleks?</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tim Estimator &amp; Quantity Surveyor KaryaMaterial siap mengonversi gambar kerja CAD/PDF proyek Anda menjadi Bill of Quantities (BQ) siap tender secara cuma-cuma.</p>
</div>
</div>
<button class="bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg px-space-lg py-3 rounded-lg font-bold shrink-0 shadow-sm transition-colors whitespace-nowrap">
          Upload Gambar &amp; Konsultasi B2B
        </button>
</div>
</div>
</section>
</div>
<!-- Interactive Engine Logic Script -->
</main>
@endsection
