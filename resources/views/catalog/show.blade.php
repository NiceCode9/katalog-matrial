@extends('layouts.app')

@section('title', $product->name.' — KaryaMaterial')

@section('content')
@php
    use App\Support\Rupiah;
    use Illuminate\Support\Str;

    $unit = $product->sellUnit?->symbol ?? '';
    $unitLower = Str::lower($unit);
    $tiers = $product->priceTiers->sortBy('min_qty');
    $stocks = $product->stocks->sortByDesc('qty');
    $imageUrl = $product->imageUrl();
    $badgeClasses = $product->badgeToneClasses();
@endphp
<main class="w-full pt-[164px] bg-background min-h-[calc(100vh-164px)]">
<div class="max-w-[1440px] mx-auto px-margin py-space-lg flex flex-col gap-space-lg">
<!-- Breadcrumb -->
<nav class="flex flex-wrap items-center gap-space-xs font-label-sm text-label-sm text-secondary">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
<span class="material-symbols-outlined text-sm">home</span>Beranda
</a>
<span class="text-outline">/</span>
<a class="hover:text-primary transition-colors" href="{{ route('catalog.index') }}">Katalog Material</a>
<span class="text-outline">/</span>
<a class="hover:text-primary transition-colors" href="{{ route('catalog.index', ['category' => $product->category?->slug]) }}">{{ $product->category?->name }}</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-bold">{{ $product->name }}</span>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- Product Photo -->
<div class="lg:col-span-5 w-full bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="relative w-full aspect-square bg-surface-container-low rounded-lg overflow-hidden flex items-center justify-center">
@if ($imageUrl)
<img class="w-full h-full object-cover" src="{{ $imageUrl }}" alt="{{ $product->name }}">
@else
<span class="material-symbols-outlined text-6xl text-secondary">inventory_2</span>
@endif
@if ($product->badge_note)
<span class="{{ $badgeClasses }} absolute top-3 left-3 font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
@if ($product->badge_tone === 'success')
<span class="material-symbols-outlined text-xs">verified</span>
@endif
{{ mb_strtoupper($product->badge_note) }}
</span>
@endif
</div>
<div class="grid grid-cols-2 gap-2 text-xs">
<div class="bg-surface-container-low rounded p-2">
<span class="block uppercase text-secondary font-bold text-[10px] tracking-wider">Kategori</span>
<span class="font-bold text-on-surface">{{ $product->category?->name ?? '—' }}</span>
</div>
<div class="bg-surface-container-low rounded p-2">
<span class="block uppercase text-secondary font-bold text-[10px] tracking-wider">Merek</span>
<span class="font-bold text-on-surface">{{ $product->brand?->name ?? 'KaryaMaterial' }}</span>
</div>
</div>
</div>

<!-- Product Info -->
<div class="lg:col-span-7 w-full flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between gap-2">
<span class="text-xs font-bold text-secondary tracking-widest uppercase">{{ $product->brand?->name ?? $product->category?->name }}</span>
@if ($product->standard_code)
<span class="bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">{{ $product->standard_code }}</span>
@endif
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">{{ $product->name }}</h1>
<p class="font-body-sm text-body-sm text-secondary">SKU: {{ $product->sku }} | Satuan jual: {{ $unit }}</p>
@if ($product->description)
<p class="font-body-md text-body-md text-on-surface-variant">{{ $product->description }}</p>
@endif

<!-- Price & Tiers -->
<div class="flex flex-col gap-2 bg-surface-container/60 p-3 rounded-lg">
<div class="flex items-baseline justify-between gap-2">
<span class="text-sm text-secondary font-medium">Harga Eceran</span>
<div class="text-right">
<span class="font-headline-md text-headline-md text-primary font-bold">{{ Rupiah::format($product->base_price) }}</span>
<span class="text-xs text-secondary font-bold">/ {{ $unitLower }}</span>
</div>
</div>
@if ($tiers->isNotEmpty())
<div class="flex flex-col gap-1">
@foreach ($tiers as $tier)
<div class="flex items-center justify-between gap-2 text-xs bg-surface-container-lowest px-2 py-1.5 rounded">
<span class="text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">local_offer</span> {{ $tier->label }} &ge; {{ number_format($tier->min_qty, 0, ',', '.') }} {{ $unit }}:
</span>
<span class="font-bold text-on-surface">{{ Rupiah::format($tier->price) }} / {{ $unitLower }}</span>
</div>
@endforeach
</div>
@endif
<p class="text-[11px] text-secondary">Harga web adalah estimasi. Harga final, ongkos kirim, termin, dan PPN ditetapkan dalam penawaran resmi sales.</p>
</div>

<!-- Add to Cart & RFQ -->
<form action="{{ url('/keranjang') }}" method="POST" class="flex flex-col sm:flex-row items-stretch gap-2">
@csrf
<input type="hidden" name="product_id" value="{{ $product->id }}">
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-11 sm:w-40">
<button class="text-secondary hover:text-on-surface font-bold px-2 text-base" type="button">-</button>
<input class="w-full text-center bg-transparent text-sm font-bold text-on-surface focus:outline-none" type="number" name="qty" value="{{ (int) max(1, $product->moq) }}" min="{{ (int) max(1, $product->moq) }}" step="{{ $product->sellUnit?->is_discrete ? 1 : '0.01' }}">
<button class="text-secondary hover:text-on-surface font-bold px-2 text-base" type="button">+</button>
</div>
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2.5 px-4 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-2" type="submit">
<span class="material-symbols-outlined text-base">shopping_cart</span>
+ Keranjang
</button>
</form>
<a class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md py-2.5 rounded font-bold transition-colors flex items-center justify-center gap-2" href="{{ url('/rfq?type=rfq&source=product&product='.$product->slug) }}">
<span class="material-symbols-outlined text-base text-secondary">request_quote</span>
Request Penawaran (RFQ) untuk Item Ini
</a>

<!-- Warehouse Stock -->
<div class="bg-surface-container-low rounded-lg p-3 text-xs flex flex-col gap-1.5">
<span class="block uppercase text-secondary font-bold text-[10px] tracking-wider">Ketersediaan Gudang</span>
@forelse ($stocks as $stock)
<div class="flex items-center justify-between gap-2">
<span class="text-on-surface">{{ $stock->warehouse?->name }}</span>
<span class="font-bold text-on-surface">{{ number_format($stock->qty / max((float) $product->sell_unit_qty, 0.0001), 0, ',', '.') }} {{ $unit }}</span>
</div>
@empty
<span class="text-secondary">Stok sedang kosong, hubungi sales untuk ketersediaan.</span>
@endforelse
</div>
</div>
</div>
</div>

<!-- Specifications & Certifications -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter items-start">
@if ($product->productSpecs->isNotEmpty())
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Spesifikasi Teknis</h2>
<div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 text-xs">
@foreach ($product->productSpecs as $spec)
<div class="flex justify-between gap-2 text-on-surface">
<span class="text-secondary font-medium">{{ $spec->label }}:</span>
<span class="font-bold text-right">{{ $spec->value }}</span>
</div>
@endforeach
</div>
</div>
@endif
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Sertifikasi &amp; Standar</h2>
@if ($product->certifications->isNotEmpty())
<div class="flex flex-wrap gap-2">
@foreach ($product->certifications as $certification)
<span class="bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-2.5 py-1 rounded font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">verified</span>
{{ $certification->name }}
</span>
@endforeach
</div>
@else
<p class="font-body-sm text-body-sm text-secondary">Dokumen sertifikasi belum tersedia untuk produk ini. Ajukan permintaan dokumen melalui RFQ.</p>
@endif
@if ($product->standard_code)
<div class="flex items-center justify-between text-xs bg-surface-container-low px-2 py-1.5 rounded">
<span class="text-secondary font-medium">Standar Acuan</span>
<span class="font-bold text-on-surface">{{ $product->standard_code }}</span>
</div>
@endif
</div>
</div>

@if ($related->isNotEmpty())
<section class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Produk Terkait</h2>
<a class="text-primary hover:underline font-label-sm text-label-sm font-bold" href="{{ route('catalog.index', ['category' => $product->category?->slug]) }}">Lihat Semua Kategori</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-gutter">
@foreach ($related as $relatedProduct)
@include('partials.product-card', ['product' => $relatedProduct])
@endforeach
</div>
</section>
@endif
</div>
</main>
@endsection
