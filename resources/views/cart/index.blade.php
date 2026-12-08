@extends('layouts.app')

@section('title', 'Keranjang Proyek — KaryaMaterial')

@section('content')
@php
    use App\Support\Rupiah;

    $subtotal = array_sum(array_column($items, 'subtotal'));
    $itemCount = count($items);
@endphp
<main class="w-full pt-[var(--header-h)] bg-background min-h-[calc(100vh-var(--header-h))]">
<div class="max-w-[1440px] mx-auto px-margin py-space-lg flex flex-col gap-space-lg">
<!-- Breadcrumb -->
<nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-secondary">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
<span class="material-symbols-outlined text-sm">home</span>Beranda
</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-bold">Keranjang Proyek</span>
</nav>

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Keranjang Proyek</h1>
<span class="bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm px-2 py-0.5 rounded font-bold">{{ $itemCount }} Item</span>
</div>
<a class="text-primary hover:underline font-label-md text-label-md font-bold flex items-center gap-1" href="{{ route('catalog.index') }}">
<span class="material-symbols-outlined text-base">arrow_back</span>
Lanjut Belanja
</a>
</div>

@if (session('status'))
<div class="bg-tertiary-container text-on-tertiary-container font-body-md text-body-md px-space-md py-space-sm rounded-xl flex items-center gap-2" role="status">
<span class="material-symbols-outlined text-base">check_circle</span>
{{ session('status') }}
</div>
@endif

@if (empty($items))
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-xl flex flex-col items-center text-center gap-space-sm">
<span class="material-symbols-outlined text-5xl text-secondary">shopping_cart</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Keranjang masih kosong</h2>
<p class="font-body-md text-body-md text-secondary max-w-md">Tambahkan material dari katalog, lalu ajukan penawaran resmi (RFQ) ke tim sales KaryaMaterial.</p>
<a class="bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md px-5 py-2.5 rounded font-bold transition-colors" href="{{ route('catalog.index') }}">Buka Katalog Material</a>
</div>
@else
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter items-start">
<!-- Items -->
<div class="lg:col-span-2 flex flex-col gap-space-md">
@foreach ($items as $item)
@php
    $product = $item['product'];
    $unit = $product->sellUnit?->symbol ?? '';
    $step = max((float) $product->sell_rounding, 0.01);
@endphp
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col sm:flex-row gap-space-md">
<div class="w-full sm:w-28 h-28 shrink-0 bg-surface-container-low rounded-lg overflow-hidden flex items-center justify-center">
@if ($product->imageUrl())
<img class="w-full h-full object-cover" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
@else
<span class="material-symbols-outlined text-4xl text-secondary">inventory_2</span>
@endif
</div>
<div class="flex-1 flex flex-col gap-2">
<div class="flex items-start justify-between gap-2">
<div class="flex flex-col gap-0.5">
<a class="font-headline-sm text-headline-sm text-on-surface hover:text-primary font-bold transition-colors" href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
<p class="font-body-sm text-body-sm text-secondary">SKU: {{ $product->sku }} | Satuan: {{ $unit }}</p>
</div>
<form action="{{ route('cart.destroy', $product) }}" method="POST">
@csrf
@method('DELETE')
<button class="text-secondary hover:text-error transition-colors" type="submit" title="Hapus item">
<span class="material-symbols-outlined text-lg">delete</span>
</button>
</form>
</div>
<div class="flex flex-wrap items-end justify-between gap-space-sm mt-auto">
<div class="flex flex-col gap-1">
<span class="text-xs text-secondary font-medium">Harga Satuan</span>
<span class="font-spec-numerical text-spec-numerical text-accent font-bold">{{ Rupiah::format($item['unit_price']) }} <span class="text-xs text-secondary font-bold">/ {{ mb_strtolower($unit) }}</span></span>
@if ($item['tier_label'])
<span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm px-2 py-0.5 rounded font-bold w-fit">{{ $item['tier_label'] }}</span>
@endif
</div>
<form x-data="{ qty: {{ (float) $item['qty'] }} }" action="{{ route('cart.update', $product) }}" method="POST" class="flex items-center gap-2">
@csrf
@method('PATCH')
<div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm" type="button" @click="qty = Math.max({{ $step }}, qty - {{ $step }})">-</button>
<input class="w-14 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" name="qty" x-model.number="qty" min="{{ (float) $product->moq }}" step="{{ $step }}">
<button class="text-secondary hover:text-on-surface font-bold px-1 text-sm" type="button" @click="qty = qty + {{ $step }}">+</button>
</div>
<button class="bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm px-3 py-2 rounded font-bold transition-colors" type="submit">Perbarui</button>
</form>
<div class="flex flex-col items-end gap-0.5">
<span class="text-xs text-secondary font-medium">Subtotal</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ Rupiah::format($item['subtotal']) }}</span>
</div>
</div>
</div>
</div>
@endforeach
</div>

<!-- Summary -->
<div class="lg:col-span-1 bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm sticky top-[180px]">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Ringkasan Proyek</h2>
<div class="flex items-center justify-between text-sm">
<span class="text-secondary">Jumlah item</span>
<span class="font-bold text-on-surface">{{ $itemCount }} item</span>
</div>
<div class="flex items-center justify-between text-sm">
<span class="text-secondary">Subtotal estimasi</span>
<span class="font-headline-md text-headline-md text-accent font-bold">{{ Rupiah::format($subtotal) }}</span>
</div>
<p class="text-[11px] text-secondary leading-relaxed bg-surface-container-low rounded p-2">Harga web adalah estimasi. Harga final, ongkos kirim, termin, dan PPN ditetapkan dalam penawaran resmi sales setelah RFQ diterima.</p>
<a class="w-full bg-accent hover:bg-accent-hover text-on-accent font-label-md text-label-md py-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-2" href="{{ url('/rfq') }}">
<span class="material-symbols-outlined text-base">request_quote</span>
Lanjut Isi Data RFQ
</a>
<a class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md py-2.5 rounded font-bold transition-colors flex items-center justify-center gap-2" href="{{ route('catalog.index') }}">
Lanjut Belanja
</a>
</div>
</div>
@endif
</div>
</main>
@endsection
