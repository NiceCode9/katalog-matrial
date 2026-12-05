@php
    use App\Support\Rupiah;
    use Illuminate\Support\Str;

    $detailUrl = url('/katalog/'.$product->slug);
    $brandLabel = mb_strtoupper($product->brand?->name ?? $product->category?->name ?? 'KaryaMaterial');
    $imageUrl = $product->imageUrl();
    $unit = $product->sellUnit?->symbol ?? '';
    $unitLower = Str::lower($unit);
    $tier = $product->priceTiers->sortBy('min_qty')->first();
    $stock = $product->stocks->sortByDesc('qty')->first();
    $stockQty = $stock ? $stock->qty / max((float) $product->sell_unit_qty, 0.0001) : 0;
    $toneClasses = match ($product->badge_tone) {
        'success' => 'bg-tertiary-container text-on-tertiary-container',
        'info' => 'bg-tertiary-fixed text-on-tertiary-fixed',
        'primary' => 'bg-primary-fixed text-on-primary-fixed',
        'promo' => 'bg-secondary-container text-on-secondary-container',
        default => 'bg-surface-container-highest text-on-surface-variant',
    };
    $secondary = match ($product->category?->slug) {
        'semen-mortar' => ['label' => 'Hitung Kubikasi Adukan', 'icon' => 'calculate', 'url' => route('calculator.index', ['work' => 'cor'])],
        'keramik-granit' => ['label' => 'Kirim Sampel Gratis', 'icon' => 'palette', 'url' => url('/rfq?type=sample_request&product='.$product->slug)],
        'pasir-bata' => ['label' => 'Simulasi Luas Dinding Proyek', 'icon' => 'view_in_ar', 'url' => route('calculator.index', ['work' => 'dinding'])],
        'baja-ringan' => ['label' => 'Garansi Anti Karat', 'icon' => 'shield', 'url' => route('services').'#layanan-b2b'],
        'cat-waterproofing' => ['label' => 'Download Metode Kerja', 'icon' => 'handyman', 'url' => url('/rfq?type=document_request&product='.$product->slug)],
        default => ['label' => 'Request Surat Uji Tarik Pabrik', 'icon' => 'description', 'url' => url('/rfq?type=document_request&product='.$product->slug)],
    };
@endphp
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden relative group">
    <!-- Card Header & Badges -->
    <div class="p-space-md flex flex-col gap-space-xs">
        <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-secondary tracking-widest uppercase">{{ $brandLabel }}</span>
            @if ($product->badge_note)
                <span class="{{ $toneClasses }} font-label-sm text-label-sm px-2 py-0.5 rounded font-bold flex items-center gap-1">
                    @if ($product->badge_tone === 'success')
                        <span class="material-symbols-outlined text-xs">verified</span>
                    @endif
                    {{ mb_strtoupper($product->badge_note) }}
                </span>
            @endif
        </div>
        <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold group-hover:text-primary transition-colors">
            <a href="{{ $detailUrl }}">{{ $product->name }}</a>
        </h3>
        <p class="font-body-sm text-body-sm text-secondary">SKU: {{ $product->sku }}@if ($product->standard_code) | {{ $product->standard_code }}@endif</p>
        <!-- Technical Specification Table Inset -->
        @if ($product->productSpecs->isNotEmpty())
            <div class="bg-surface-container-low p-2 rounded-lg flex flex-col gap-1 mt-1 text-xs">
                @foreach ($product->productSpecs->take(4) as $spec)
                    @php
                        $specTone = match ($spec->tone) {
                            'tertiary' => 'text-tertiary',
                            'primary' => 'text-primary',
                            default => '',
                        };
                    @endphp
                    <div class="flex justify-between text-on-surface gap-2">
                        <span class="text-secondary font-medium">{{ $spec->label }}:</span>
                        <span class="font-bold {{ $specTone }} text-right">{{ $spec->value }}</span>
                    </div>
                @endforeach
            </div>
        @endif
        <!-- Image Thumbnail -->
        <div class="relative w-full h-36 bg-surface-container-low rounded-lg overflow-hidden my-2 flex items-center justify-center">
            <a class="w-full h-full flex items-center justify-center" href="{{ $detailUrl }}">
                @if ($imageUrl)
                    <img class="w-full h-full object-cover" src="{{ $imageUrl }}" alt="{{ $product->name }}">
                @else
                    <span class="material-symbols-outlined text-4xl text-secondary">inventory_2</span>
                @endif
            </a>
            <div class="absolute bottom-2 left-2 bg-on-surface/80 backdrop-blur text-white text-[10px] font-bold px-2 py-0.5 rounded">
                @if ($stock)
                    Gudang {{ $stock->warehouse->name }}: {{ number_format($stockQty, 0, ',', '.') }} {{ $unit }}
                @else
                    Stok habis
                @endif
            </div>
        </div>
        <!-- Price Tier Matrix -->
        <div class="flex flex-col gap-1 bg-surface-container/60 p-2 rounded">
            <div class="flex items-baseline justify-between">
                <span class="text-xs text-secondary font-medium">Harga Eceran:</span>
                <div class="text-right">
                    <span class="font-spec-numerical text-spec-numerical text-primary font-bold">{{ Rupiah::format($product->base_price) }}</span>
                    <span class="text-xs text-secondary font-bold">/ {{ $unitLower }}</span>
                </div>
            </div>
            @if ($tier)
                <div class="flex items-center justify-between gap-2 text-xs bg-surface-container-lowest px-2 py-1 rounded">
                    <span class="text-tertiary font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">local_offer</span> Partai &ge;{{ number_format($tier->min_qty, 0, ',', '.') }} {{ $unit }}:
                    </span>
                    <span class="font-bold text-on-surface">{{ Rupiah::format($tier->price) }} / {{ $unitLower }}</span>
                </div>
            @endif
        </div>
    </div>
    <!-- Card Actions -->
    <div class="p-space-md pt-0 flex flex-col gap-2">
        <form action="{{ url('/keranjang') }}" method="POST" class="flex items-center gap-2">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="flex items-center bg-surface-container-low rounded px-2 py-1 h-9">
                <button class="text-secondary hover:text-on-surface font-bold px-1 text-sm" type="button">-</button>
                <input class="w-12 text-center bg-transparent text-xs font-bold text-on-surface focus:outline-none" type="number" name="qty" value="{{ (int) max(1, $product->moq) }}" min="{{ (int) max(1, $product->moq) }}" step="{{ $product->sellUnit?->is_discrete ? 1 : '0.01' }}">
                <button class="text-secondary hover:text-on-surface font-bold px-1 text-sm" type="button">+</button>
            </div>
            <button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-2 px-3 rounded font-bold shadow-sm transition-colors flex items-center justify-center gap-1" type="submit">
                <span class="material-symbols-outlined text-base">shopping_cart</span>
                + Keranjang
            </button>
        </form>
        <a class="w-full bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm py-1.5 rounded font-bold transition-colors flex items-center justify-center gap-1" href="{{ $secondary['url'] }}">
            <span class="material-symbols-outlined text-sm text-secondary">{{ $secondary['icon'] }}</span>
            {{ $secondary['label'] }}
        </a>
    </div>
</div>
