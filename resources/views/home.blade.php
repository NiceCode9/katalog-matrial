@extends('layouts.app')

@section('title', "KaryaMaterial — Solusi Bahan Bangunan")

@section('content')
<main class="w-full pt-[164px] bg-background min-h-[calc(100vh-164px)]">
      <div class="flex flex-col w-full">
        <!-- HERO SECTION -->
        <section
          class="relative w-full overflow-hidden bg-surface-container-low pt-space-xl pb-24"
        >
          <!-- Subtle architectural blueprint background lines -->
          <div
            class="absolute inset-0 pointer-events-none opacity-40 [background-image:linear-gradient(to_right,#bec6e0_1px,transparent_1px),linear-gradient(to_bottom,#bec6e0_1px,transparent_1px)] [background-size:48px_48px]"
          ></div>
          <div class="relative max-w-[1440px] mx-auto px-margin">
            <div
              class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center"
            >
              <!-- Hero Text & Value Prop -->
<div class="lg:col-span-7 flex flex-col gap-space-md z-10">
<div class="inline-flex items-center gap-space-xs bg-primary-fixed text-on-primary-fixed px-space-md py-1.5 rounded-full w-fit">
<span class="material-symbols-outlined text-sm font-bold text-primary">verified</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider font-extrabold">{{ $settings['hero_badge'] }}</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight font-extrabold">
{{ $settings['hero_title'] }}
<span class="text-primary">{{ $settings['hero_title_accent'] }}</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">{{ $settings['hero_subtitle'] }}</p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg px-space-lg py-3 rounded-lg shadow-md transition-all duration-200 hover:shadow-lg" href="{{ $settings['hero_cta_url'] }}">
<span class="material-symbols-outlined text-xl">calculate</span>
<span>{{ $settings['hero_cta_label'] }}</span>
</a>
<a class="inline-flex items-center gap-space-xs bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg px-space-lg py-3 rounded-lg shadow-sm transition-all duration-200" href="{{ route('pricelist.download') }}">
<span class="material-symbols-outlined text-xl text-primary">download</span>
<span>Unduh Katalog Harga PDF</span>
</a>
</div>
<!-- Trust Badges Bar -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-md pt-space-md">
@foreach ($stats as $stat)
@php
    $statTone = match ($stat->tone) { 'tertiary' => 'text-tertiary', 'primary' => 'text-primary', default => 'text-on-surface' };
@endphp
<div class="flex flex-col bg-surface-container-lowest p-space-sm rounded-lg shadow-sm">
<span class="font-headline-sm text-headline-sm font-bold {{ $statTone }}">{{ $stat->value }}</span>
<span class="font-body-sm text-body-sm text-secondary">{{ $stat->label }}</span>
</div>
@endforeach
</div>
</div>
<!-- Hero Visual / Real Warehouse Showcase -->
              <div class="lg:col-span-5 relative">
                <div
                  class="relative rounded-xl overflow-hidden shadow-xl bg-surface-container-lowest"
                >
                  <div class="relative h-96 w-full">
                    <img
                      class="w-full h-full object-cover"
                      data-alt="Massive organized industrial warehouse interior loaded with stacked pallets of certified cement bags, neatly arranged structural steel rebar bundles, and yellow overhead gantry crane in pristine modern lighting"
                      src="{{ $settings['hero_image'] }}"
                    />
                    <div
                      class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 via-inverse-surface/20 to-transparent"
                    ></div>
                    <!-- Floating Live Dispatch Card -->
                    <div
                      class="absolute bottom-4 left-4 right-4 bg-surface-container-lowest/95 backdrop-blur-md p-space-md rounded-lg shadow-lg flex items-center justify-between"
                    >
                      <div class="flex items-center gap-space-sm">
                        <div
                          class="w-10 h-10 rounded bg-tertiary-container flex items-center justify-center text-on-tertiary-container"
                        >
                          <span class="material-symbols-outlined text-2xl"
                            >local_shipping</span
                          >
                        </div>
                        <div>
                          <span
                            class="font-label-sm text-label-sm uppercase font-bold text-tertiary block"
                            >Armada Sedang Bergerak</span
                          >
                          <span
                            class="font-label-md text-label-md font-bold text-on-surface block"
                            >Tronton Cikarang → Grand Wisata</span
                          >
                        </div>
                      </div>
                      <div class="text-right">
                        <span
                          class="font-label-sm text-label-sm text-secondary block"
                          >Muatan Besi Beton</span
                        >
                        <span
                          class="font-label-md text-label-md font-bold text-primary"
                          >18.4 Ton</span
                        >
                      </div>
                    </div>
                  </div>
                  <!-- Certs sub-strip -->
                  <div
                    class="bg-surface-container px-space-md py-space-sm flex items-center justify-between"
                  >
                    <span
                      class="font-label-sm text-label-sm font-bold text-secondary"
                      >UJI LAB SNI: 2052:2017</span
                    >
                    <div class="flex items-center gap-space-sm">
                      <span
                        class="font-label-sm text-label-sm text-on-surface font-semibold flex items-center gap-1"
                      >
                        <span
                          class="material-symbols-outlined text-sm text-tertiary"
                          >check_circle</span
                        >
                        Timbangan Digital Kalibrasi
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- QUICK ESTIMATOR / MINI CALCULATOR WIDGET -->
<section class="relative max-w-[1440px] mx-auto px-margin -mt-12 z-20 w-full mb-space-xl" id="kalkulator-cepat">
<div class="bg-surface-container-lowest rounded-xl shadow-xl p-space-lg" data-mini-calculator data-config="{{ json_encode($miniConfig) }}">
<form id="mini-csrf" class="hidden">@csrf</form>
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md pb-space-md">
<div>
<div class="flex items-center gap-space-xs text-primary font-bold">
<span class="material-symbols-outlined text-xl">analytics</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">Kalkulator Simulasi Instan</span>
</div>
<h2 class="font-headline-md text-headline-md font-bold text-on-surface">Hitung Kebutuhan Bahan Konstruksi Dalam 10 Detik</h2>
</div>
<p class="font-body-sm text-body-sm text-secondary max-w-md">Hindari kelebihan atau kekurangan material di lokasi. Formula kami mengacu pada standar SNI Analisis Harga Satuan Pekerjaan (AHSP).</p>
</div>
<!-- Segmented Calculator Types -->
<div class="flex flex-wrap gap-space-xs pb-space-md">
@foreach ($miniWorkTypes as $index => $type)
<button class="calc-tab px-space-md py-space-sm rounded font-label-md text-label-md transition-colors flex items-center gap-1.5 {{ $index === 0 ? 'font-bold bg-primary text-on-primary' : 'font-semibold bg-surface-container text-on-surface hover:bg-surface-container-high' }}" data-mini-work="{{ $type->slug }}" type="button">
<span class="material-symbols-outlined text-base">{{ $type->icon ?: 'square_foot' }}</span>
{{ $type->name }}
</button>
@endforeach
</div>
<!-- Estimator Body -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center bg-surface-container-low p-space-lg rounded-lg">
<!-- Input Fields -->
<div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-space-md">
@foreach ([0, 1] as $sliderIndex)
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md font-bold text-on-surface flex justify-between">
<span data-mini-slider-label="{{ $sliderIndex }}">-</span>
<span class="text-primary font-bold" data-mini-slider-value="{{ $sliderIndex }}">-</span>
</label>
<div class="relative flex items-center">
<input class="w-full h-2 bg-surface-container-highest rounded-lg appearance-none cursor-pointer accent-primary" data-mini-slider-input="{{ $sliderIndex }}" max="50" min="1" step="0.1" type="range" value="1">
</div>
<div class="flex justify-between font-label-sm text-label-sm text-secondary">
<span data-mini-slider-min="{{ $sliderIndex }}">1 m</span>
<span data-mini-slider-mid="{{ $sliderIndex }}">25 m</span>
<span data-mini-slider-max="{{ $sliderIndex }}">50 m</span>
</div>
</div>
@endforeach
<div class="sm:col-span-2 flex items-center justify-between pt-space-xs font-body-sm text-body-sm text-secondary">
<span class="flex items-center gap-1 text-tertiary font-bold">
<span class="material-symbols-outlined text-sm">tune</span>
Toleransi Waste / Susut Material: 5% Otomatis Dihitung
</span>
<span class="text-on-surface font-semibold">Total Luas: <span class="text-primary font-bold" data-mini-basis>0</span> <span data-mini-basis-unit>m²</span></span>
</div>
</div>
<!-- Instant Calculation Result Summary -->
<div class="lg:col-span-5 bg-surface-container-lowest p-space-md rounded-lg shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase font-bold text-secondary">Estimasi Kebutuhan Anda</span>
<span class="bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">AHSP Standar SNI</span>
</div>
<div class="grid grid-cols-2 gap-space-sm pt-space-xs">
<div class="bg-surface-container-low p-space-sm rounded">
<span class="font-body-sm text-body-sm text-secondary block" data-mini-item1-label>-</span>
<span class="font-spec-numerical text-spec-numerical text-on-surface font-extrabold" data-mini-item1-value>-</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded">
<span class="font-body-sm text-body-sm text-secondary block" data-mini-item2-label>-</span>
<span class="font-spec-numerical text-spec-numerical text-on-surface font-extrabold" data-mini-item2-value>-</span>
</div>
</div>
<div class="flex items-center justify-between pt-space-xs">
<div>
<span class="font-label-sm text-label-sm text-secondary block">Estimasi Biaya Material</span>
<span class="font-headline-sm text-headline-sm font-bold text-primary" data-mini-total>Rp 0*</span>
</div>
<a class="bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-bold px-space-md py-2.5 rounded transition-colors inline-flex items-center gap-1" href="{{ route('calculator.index', ['work' => $miniWorkTypes->first()?->slug]) }}" data-mini-link>
<span>Buka Rincian &amp; Order</span>
<span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- KATEGORI BAHAN BANGUNAN UNGGULAN -->
        <section class="max-w-[1440px] mx-auto px-margin py-space-lg w-full">
          <div
            class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-sm"
          >
            <div>
              <span
                class="font-label-sm text-label-sm uppercase tracking-wider font-extrabold text-primary"
                >Katalog Konstruksi Terpadu</span
              >
              <h2
                class="font-headline-xl text-headline-xl font-bold text-on-surface"
              >
                Kategori Bahan Bangunan Unggulan
              </h2>
            </div>
            <a
              class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:underline"
              href="#"
            >
              Lihat Semua 24+ Kategori Proyek
              <span class="material-symbols-outlined text-base">east</span>
            </a>
          </div>
          <!-- Category Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
@foreach ($categories as $category)
<div class="group bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-md">
<div class="w-12 h-12 rounded bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-2xl">{{ $category->icon ?: 'category' }}</span>
</div>
<span class="font-label-sm text-label-sm bg-surface-container text-secondary px-2.5 py-1 rounded font-bold">{{ $category->products_count }} Produk</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-xs group-hover:text-primary transition-colors">{{ $category->name }}</h3>
<p class="font-body-sm text-body-sm text-secondary mb-space-md">{{ $category->description }}</p>
<div class="space-y-1.5 pb-space-md">
@foreach (collect($category->highlights ?? [])->take(3) as $highlight)
<div class="flex items-center justify-between text-body-sm font-body-sm text-on-surface-variant">
<span>{{ $highlight['label'] ?? '' }}</span>
<span class="font-semibold text-on-surface">{{ $highlight['note'] ?? '' }}</span>
</div>
@endforeach
</div>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary group-hover:translate-x-1 transition-transform" href="{{ route('catalog.index', ['category' => $category->slug]) }}">
Buka Katalog {{ $category->name }}
<span class="material-symbols-outlined text-base">chevron_right</span>
</a>
</div>
@endforeach
</div>
<!-- PRODUK TERLARIS & PROMO GROSIR KONTRAKTOR -->
        <section class="max-w-[1440px] mx-auto px-margin py-space-xl w-full">
          <div
            class="bg-surface-container-low rounded-2xl p-space-lg md:p-space-xl"
          >
            <div
              class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-sm"
            >
              <div>
                <div
                  class="flex items-center gap-space-xs text-primary font-bold"
                >
                  <span class="material-symbols-outlined text-lg"
                    >local_fire_department</span
                  >
                  <span
                    class="font-label-sm text-label-sm uppercase tracking-wider font-extrabold"
                    >Stok Siap Kirim Hari Ini</span
                  >
                </div>
                <h2
                  class="font-headline-xl text-headline-xl font-bold text-on-surface"
                >
                  Produk Terlaris &amp; Harga Grosir Kontraktor
                </h2>
                <p class="font-body-md text-body-md text-secondary mt-1">
                  Tier diskon otomatis berlaku untuk pembelian volume proyek dan
                  kontraktor rekanan.
                </p>
              </div>
              <div class="flex items-center gap-space-sm">
                <span
                  class="font-label-md text-label-md font-bold text-tertiary flex items-center gap-1 bg-tertiary-container px-3 py-1.5 rounded-lg"
                >
                  <span class="material-symbols-outlined text-base"
                    >check_circle</span
                  >
                  Update Harga Real-time (PPN 11%)
                </span>
              </div>
            </div>
            <!-- Product Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
@foreach ($products as $product)
@php
    $tier = $product->priceTiers->sortBy('min_qty')->first();
    $unit = $product->sellUnit?->symbol ?? '';
    $stock = $product->stocks->sum('qty') / max((float) $product->sell_unit_qty, 0.0001);
@endphp
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col justify-between">
<div>
<a class="block relative w-full h-44 rounded bg-surface-container overflow-hidden mb-space-sm" href="{{ route('catalog.show', $product) }}">
@if ($product->imageUrl())
<img class="w-full h-full object-cover" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
@else
<span class="material-symbols-outlined text-5xl text-secondary absolute inset-0 flex items-center justify-center">inventory_2</span>
@endif
@if ($product->standard_code)
<span class="absolute top-2 left-2 bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-2 py-0.5 rounded font-bold uppercase">{{ $product->standard_code }}</span>
@endif
<span class="absolute bottom-2 right-2 bg-surface-container-lowest/90 text-on-surface font-label-sm text-label-sm px-1.5 py-0.5 rounded font-bold">SKU: {{ $product->sku }}</span>
</a>
<span class="font-label-sm text-label-sm font-bold text-secondary uppercase tracking-wider">{{ $product->brand?->name ?? $product->category?->name }}</span>
<h4 class="font-headline-sm text-headline-sm font-bold text-on-surface leading-snug">
<a class="hover:text-primary transition-colors" href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
</h4>
<div class="mt-space-sm pt-space-xs">
<div class="flex items-baseline gap-1">
<span class="font-spec-numerical text-spec-numerical font-extrabold text-on-surface">{{ \App\Support\Rupiah::format($product->base_price) }}</span>
<span class="font-body-sm text-body-sm text-secondary">/{{ mb_strtolower($unit) }}</span>
</div>
@if ($tier)
<div class="bg-surface-container p-2 rounded mt-1 flex items-center justify-between">
<span class="font-label-sm text-label-sm font-bold text-primary">Min. {{ number_format($tier->min_qty, 0, ',', '.') }} {{ $unit }}:</span>
<span class="font-label-md text-label-md font-extrabold text-primary">{{ \App\Support\Rupiah::format($tier->price) }} /{{ mb_strtolower($unit) }}</span>
</div>
@endif
</div>
</div>
<div class="pt-space-md">
<div class="flex items-center gap-1 text-tertiary font-label-sm text-label-sm font-bold mb-2">
<span class="w-2 h-2 rounded-full bg-tertiary"></span> Stok Gudang: {{ number_format($stock, 0, ',', '.') }} {{ $unit }}
</div>
<form action="{{ route('cart.store') }}" method="POST" class="flex items-center gap-2">
@csrf
<input type="hidden" name="product_id" value="{{ $product->id }}">
<input class="w-14 h-9 text-center bg-surface-container-low rounded text-xs font-bold text-on-surface focus:outline-none" type="number" name="qty" value="{{ (int) max(1, $product->moq) }}" min="{{ (int) max(1, $product->moq) }}" step="{{ $product->sellUnit?->is_discrete ? 1 : '0.01' }}">
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-bold py-2.5 rounded transition-colors flex items-center justify-center gap-1.5" type="submit">
<span class="material-symbols-outlined text-base">add_shopping_cart</span>
<span>+ Keranjang Proyek</span>
</button>
</form>
</div>
</div>
@endforeach
</div>
<!-- VALUE PILLARS / MENGAPA MEMILIH KARYAMATERIAL -->
<section class="max-w-[1440px] mx-auto px-margin py-space-xl w-full">
<div class="text-center max-w-2xl mx-auto mb-space-xl">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-extrabold text-primary">Kemitraan Terpercaya</span>
<h2 class="font-headline-xl text-headline-xl font-bold text-on-surface mt-1">Mengapa Kontraktor &amp; Pengembang Memilih KaryaMaterial?</h2>
<p class="font-body-md text-body-md text-secondary mt-2">Infrastruktur pasokan terintegrasi yang dirancang untuk mencegah keterlambatan jadwal konstruksi dan menjaga efisiensi cashflow.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
@foreach ($features as $feature)
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-2xl">{{ $feature->icon ?: 'verified' }}</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ $feature->title }}</h3>
<p class="font-body-sm text-body-sm text-secondary">{{ $feature->description }}</p>
</div>
@endforeach
</div>
</section>
<!-- TESTIMONI KONTRAKTOR & GALERI PROYEK -->
<section class="max-w-[1440px] mx-auto px-margin py-space-xl w-full">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-sm">
<div>
<span class="font-label-sm text-label-sm uppercase tracking-wider font-extrabold text-primary">Rekam Jejak Lapangan</span>
<h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Proyek yang Telah Kami Suplai</h2>
</div>
<span class="font-body-sm text-body-sm text-secondary">Telah dipercaya menyuplai lebih dari 1.200 cluster hunian, pergudangan, dan gedung komersial di Indonesia.</span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
@foreach ($testimonials as $index => $testimonial)
@php($project = $projects[$index] ?? null)
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm flex flex-col">
<div class="relative h-60 w-full">
@if ($project?->image)
<img class="w-full h-full object-cover" src="{{ $project->image }}" alt="{{ $project->title }}">
@endif
<div class="absolute top-3 left-3 bg-inverse-surface/85 backdrop-blur-sm text-inverse-on-surface px-2.5 py-1 rounded font-label-sm text-label-sm font-bold">{{ $project?->title ?? $testimonial->project_label }}</div>
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-primary mb-2">
@for ($star = 0; $star < ($testimonial->rating ?: 5); $star++)
<span class="material-symbols-outlined text-sm" style="font-variation-settings: &quot;FILL&quot; 1">star</span>
@endfor
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic mb-space-md">"{{ $testimonial->quote }}"</p>
</div>
<div class="pt-space-sm flex items-center justify-between">
<div>
<span class="font-label-md text-label-md font-bold text-on-surface block">{{ $testimonial->name }}</span>
<span class="font-label-sm text-label-sm text-secondary block">{{ $testimonial->role }} • {{ $testimonial->company }}</span>
</div>
<span class="bg-surface-container text-secondary font-label-sm text-label-sm px-2 py-1 rounded font-semibold">{{ $testimonial->project_meta }}</span>
</div>
</div>
</div>
@endforeach
</div>
</section>
<!-- CTA BANNER KONSULTASI RAB & BoQ MATERIAL -->
        <section class="max-w-[1440px] mx-auto px-margin pb-space-xl w-full">
          <div
            class="bg-inverse-surface text-inverse-on-surface rounded-2xl p-space-lg md:p-space-xl relative overflow-hidden shadow-2xl"
          >
            <!-- Glow ambient accent -->
            <div
              class="absolute top-0 right-0 w-96 h-96 bg-primary/20 rounded-full blur-3xl pointer-events-none -mr-20 -mt-20"
            ></div>
            <div
              class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center"
            >
              <div class="lg:col-span-8 flex flex-col gap-space-sm">
                <div
                  class="inline-flex items-center gap-space-xs bg-tertiary-container text-on-tertiary-container px-space-sm py-1 rounded font-label-sm text-label-sm font-bold uppercase w-fit"
                >
                  <span class="material-symbols-outlined text-sm"
                    >engineering</span
                  >
                  <span>Layanan Engineer Gratis</span>
                </div>
                <h2
                  class="font-headline-xl text-headline-xl font-bold tracking-tight text-inverse-on-surface"
                >
                  Punya Gambar Kerja atau Bill of Quantity (BoQ)?
                </h2>
                <p
                  class="font-body-lg text-body-lg text-secondary-container max-w-2xl"
                >
                  Kirimkan berkas tender atau daftar kebutuhan material Anda.
                  Tim Quantity Surveyor &amp; Technical Engineer KaryaMaterial
                  akan menghitungkan estimasi volume tepat &amp; penawaran harga
                  grosir terbaik dalam 2 jam kerja.
                </p>
                <div
                  class="flex flex-wrap items-center gap-space-md pt-space-xs text-body-sm font-body-sm text-inverse-on-surface/80"
                >
                  <span class="flex items-center gap-1">
                    <span
                      class="material-symbols-outlined text-sm text-tertiary-fixed"
                      >check_circle</span
                    >
                    Format PDF / CAD / Excel
                  </span>
                  <span class="flex items-center gap-1">
                    <span
                      class="material-symbols-outlined text-sm text-tertiary-fixed"
                      >check_circle</span
                    >
                    Penawaran Resmi Bermaterai &amp; Faktur PPN
                  </span>
                  <span class="flex items-center gap-1">
                    <span
                      class="material-symbols-outlined text-sm text-tertiary-fixed"
                      >check_circle</span
                    >
                    Tanpa Biaya Konsultasi
                  </span>
                </div>
              </div>
              <div
                class="lg:col-span-4 flex flex-col gap-space-sm bg-surface-container-lowest/10 backdrop-blur-md p-space-md rounded-xl"
              >
                <span
                  class="font-label-md text-label-md font-bold text-inverse-on-surface"
                  >Upload Berkas Proyek Cepat:</span
                >
                <label
                  class="flex flex-col items-center justify-center p-space-md bg-surface-container-lowest/5 hover:bg-surface-container-lowest/15 rounded-lg cursor-pointer transition-colors text-center"
                >
                  <span
                    class="material-symbols-outlined text-3xl text-primary-fixed mb-1"
                    >upload_file</span
                  >
                  <span
                    class="font-label-md text-label-md font-semibold text-inverse-on-surface"
                    >Klik atau Tarik File BoQ / RAB</span
                  >
                  <span
                    class="font-label-sm text-label-sm text-secondary-container"
                    >PDF, XLSX, DWG (Maks. 25MB)</span
                  >
                  <input
                    class="hidden"
                    type="file"
                  />
                </label>
                <a
                  class="w-full bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-bold py-3 rounded text-center transition-colors flex items-center justify-center gap-2"
                  href="https://wa.me/6281288995279?text=Halo%20KaryaMaterial,%20saya%20ingin%20konsultasi%20RAB%20material%20proyek"
                  target="_blank"
                >
                  <span class="material-symbols-outlined text-xl">chat</span>
                  <span>Kirim via WhatsApp Proyek</span>
                </a>
              </div>
            </div>
          </div>
        </section>
        <!-- FLOATING TOAST NOTIFICATION -->
        <div
          class="fixed bottom-6 right-6 z-50 bg-inverse-surface text-inverse-on-surface px-space-md py-space-sm rounded-lg shadow-2xl flex items-center gap-space-sm transform translate-y-32 opacity-0 transition-all duration-300 pointer-events-none"
          id="cart-toast"
        >
          <span class="material-symbols-outlined text-tertiary-fixed text-xl"
            >check_circle</span
          >
          <div>
            <span
              class="font-label-md text-label-md font-bold block"
              id="toast-title"
              >Material Ditambahkan</span
            >
            <span
              class="font-body-sm text-body-sm text-secondary-container block"
              id="toast-sub"
              >Berhasil masuk ke daftar pesanan proyek</span
            >
          </div>
        </div>
      </div>
      
    </main>
@endsection
