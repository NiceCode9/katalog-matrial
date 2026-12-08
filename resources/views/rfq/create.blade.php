@extends('layouts.app')

@section('title', 'Pengajuan RFQ — KaryaMaterial')

@section('content')
@php
    use App\Support\Rupiah;

    $subtotal = array_sum(array_column($items, 'subtotal'));
@endphp
<main class="w-full pt-[var(--header-h)] bg-background min-h-[calc(100vh-var(--header-h))]">
<div class="max-w-[1440px] mx-auto px-margin py-space-lg flex flex-col gap-space-lg">
<nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-secondary">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
<span class="material-symbols-outlined text-sm">home</span>Beranda
</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-bold">Pengajuan RFQ</span>
</nav>

<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="bg-accent text-on-accent font-label-sm text-label-sm px-2 py-0.5 rounded font-bold uppercase tracking-wider">Respon &lt; 4 Jam Kerja</span>
<span class="text-secondary font-label-sm text-label-sm">Tanpa login, tanpa komitmen pembelian</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Pusat Penawaran Resmi (RFQ)</h1>
<p class="font-body-md text-body-md text-secondary max-w-2xl">Kirim kebutuhan material proyek Anda. Tim sales KaryaMaterial akan mengirim penawaran resmi berisi harga final, ongkos kirim, termin, dan PPN.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<div class="lg:col-span-7 bg-surface-container-lowest p-space-lg rounded-lg shadow-md">
@include('partials.rfq-form')
</div>

<div class="lg:col-span-5 flex flex-col gap-space-md lg:sticky lg:top-[180px]">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Ringkasan Permintaan</h2>
@forelse ($items as $item)
<div class="flex items-start justify-between gap-2 text-sm border-b border-outline-variant/40 pb-2">
<div class="flex flex-col">
<span class="font-bold text-on-surface">{{ $item['product']->name }}</span>
<span class="text-secondary text-xs">{{ (float) $item['qty'] }} {{ $item['product']->sellUnit?->symbol }} &times; {{ Rupiah::format($item['unit_price']) }}</span>
</div>
<span class="font-bold text-on-surface whitespace-nowrap">{{ Rupiah::format($item['subtotal']) }}</span>
</div>
@empty
<div class="bg-surface-container-low rounded p-3 text-sm text-secondary">
<span class="material-symbols-outlined text-base align-middle">info</span>
Keranjang kosong. Form ini akan dikirim sebagai <strong>RFQ umum</strong>; Anda tetap dapat melampirkan BoQ.
</div>
@endforelse
@if (! empty($items))
<div class="flex items-center justify-between">
<span class="text-secondary text-sm">Subtotal estimasi</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">{{ Rupiah::format($subtotal) }}</span>
</div>
<a class="text-primary hover:underline font-label-sm text-label-sm font-bold" href="{{ route('cart.index') }}">Ubah isi keranjang</a>
@endif
<p class="text-[11px] text-secondary leading-relaxed">Harga di atas adalah estimasi. Penawaran resmi sales menjadi acuan final.</p>
</div>

<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-2">
<h3 class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Butuh Respon Cepat?</h3>
<p class="font-body-sm text-body-sm text-secondary">Hubungi Kepala Divisi B2B langsung untuk kebutuhan tender atau partai besar.</p>
<a class="flex items-center gap-2 text-primary font-bold font-body-md text-body-md hover:underline" href="https://wa.me/6281288995279" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-base">call</span>
0812-8899-5279
</a>
</div>
</div>
</div>
</div>
</main>
@endsection
