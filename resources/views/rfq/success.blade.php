@extends('layouts.app')

@section('title', 'RFQ Terkirim — KaryaMaterial')

@section('content')
@php
    use App\Models\Setting;
    use App\Support\Rupiah;

    $whatsapp = Setting::get('whatsapp', '6281288990000');
    $message = rawurlencode('Halo KaryaMaterial, saya ingin menindaklanjuti RFQ '.$inquiry->code.'.');
@endphp
<main class="w-full pt-[var(--header-h)] bg-background min-h-[calc(100vh-var(--header-h))]">
<div class="max-w-[900px] mx-auto px-margin py-space-lg flex flex-col gap-space-lg">
<nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-secondary">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
<span class="material-symbols-outlined text-sm">home</span>Beranda
</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-bold">RFQ Terkirim</span>
</nav>

<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col items-center text-center gap-space-sm">
<div class="w-16 h-16 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center">
<span class="material-symbols-outlined text-4xl">check_circle</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Permintaan Penawaran Terkirim</h1>
<p class="font-body-md text-body-md text-secondary max-w-xl">Tim sales KaryaMaterial akan menghubungi <strong>{{ $inquiry->pic_name }}</strong> melalui WhatsApp atau email dalam <strong>&lt; 4 jam kerja</strong>.</p>
<div class="bg-surface-container-low rounded-lg px-space-lg py-space-sm">
<span class="block text-xs uppercase tracking-wider text-secondary font-bold">Kode RFQ</span>
<span class="font-headline-md text-headline-md text-primary font-bold">{{ $inquiry->code }}</span>
</div>
<div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
<a class="bg-accent hover:bg-accent-hover text-on-accent font-label-md text-label-md px-5 py-2.5 rounded font-bold transition-colors flex items-center justify-center gap-2" href="https://wa.me/{{ $whatsapp }}?text={{ $message }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-base">chat</span>
Tindak Lanjuti via WhatsApp
</a>
<a class="bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md px-5 py-2.5 rounded font-bold transition-colors flex items-center justify-center gap-2" href="{{ route('catalog.index') }}">
Kembali ke Katalog
</a>
</div>
</div>

@if ($inquiry->items->isNotEmpty())
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Ringkasan Item</h2>
@foreach ($inquiry->items as $item)
<div class="flex items-start justify-between gap-2 text-sm border-b border-outline-variant/40 pb-2">
<div class="flex flex-col">
<span class="font-bold text-on-surface">{{ $item->product_name }}</span>
<span class="text-secondary text-xs">SKU: {{ $item->sku }} | {{ (float) $item->qty }} {{ $item->unit }}</span>
</div>
<span class="font-bold text-on-surface whitespace-nowrap">{{ Rupiah::format($item->unit_price) }} / {{ mb_strtolower($item->unit) }}</span>
</div>
@endforeach
<p class="text-[11px] text-secondary">Harga di atas adalah estimasi web. Penawaran resmi sales menjadi acuan final.</p>
</div>
@endif
</div>
</main>
@endsection
