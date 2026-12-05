<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Harga KaryaMaterial</title>
    <style>
        @page { margin: 24px 28px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1a1c1e; margin: 0; }
        h1 { font-size: 16px; margin: 0; }
        .muted { color: #5f6368; }
        .header { border-bottom: 2px solid #1a1c1e; padding-bottom: 8px; margin-bottom: 12px; }
        .header td { vertical-align: bottom; }
        table.list { width: 100%; border-collapse: collapse; }
        table.list th { background: #eef0f2; text-align: left; padding: 6px 5px; border: 1px solid #c4c7cc; font-size: 8px; text-transform: uppercase; letter-spacing: 0.4px; }
        table.list td { padding: 5px; border: 1px solid #d8dade; vertical-align: top; }
        table.list tr:nth-child(even) td { background: #f7f8f9; }
        .num { text-align: right; white-space: nowrap; }
        .footer { margin-top: 10px; font-size: 7.5px; }
    </style>
</head>
<body>
    <table class="header" style="width: 100%;">
        <tr>
            <td>
                <h1>KaryaMaterial</h1>
                <div class="muted">Solusi Bahan Bangunan &amp; Besi Baja untuk Proyek Kontraktor</div>
            </td>
            <td class="num">
                <div><strong>Daftar Harga Material</strong></div>
                <div class="muted">Diperbarui {{ now()->translatedFormat('d F Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="list">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Merek</th>
                <th>Satuan Jual</th>
                <th class="num">Harga Eceran</th>
                <th class="num">Harga Partai</th>
                <th class="num">Total Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                @php
                    $unit = $product->sellUnit?->symbol ?? '';
                    $tier = $product->priceTiers->sortBy('min_qty')->first();
                    $stock = $product->stocks->sum('qty') / max((float) $product->sell_unit_qty, 0.0001);
                @endphp
                <tr>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->brand?->name ?? '—' }}</td>
                    <td>{{ $unit }}</td>
                    <td class="num">{{ \App\Support\Rupiah::format($product->base_price) }}</td>
                    <td class="num">
                        @if ($tier)
                            {{ \App\Support\Rupiah::format($tier->price) }} (&ge;{{ number_format($tier->min_qty, 0, ',', '.') }} {{ $unit }})
                        @else
                            —
                        @endif
                    </td>
                    <td class="num">{{ number_format($stock, 0, ',', '.') }} {{ $unit }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 16px;">Belum ada produk aktif</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer muted">
        Harga di atas adalah estimasi. Harga final, ongkos kirim, termin pembayaran, dan PPN ditetapkan dalam penawaran resmi sales.
        Hotline Proyek: 0812-8899-KARYA
    </div>
</body>
</html>
