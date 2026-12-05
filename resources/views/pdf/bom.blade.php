<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap BOM KaryaMaterial</title>
    <style>
        @page { margin: 24px 28px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1a1c1e; margin: 0; }
        h1 { font-size: 16px; margin: 0; }
        .muted { color: #5f6368; }
        .header { border-bottom: 2px solid #1a1c1e; padding-bottom: 8px; margin-bottom: 12px; }
        .header td { vertical-align: bottom; }
        table.list { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.list th { background: #eef0f2; text-align: left; padding: 6px 5px; border: 1px solid #c4c7cc; font-size: 8px; text-transform: uppercase; letter-spacing: 0.4px; }
        table.list td { padding: 5px; border: 1px solid #d8dade; vertical-align: top; }
        .num { text-align: right; white-space: nowrap; }
        .summary td { padding: 3px 8px 3px 0; }
        .totals { margin-top: 10px; width: 55%; margin-left: auto; }
        .totals td { padding: 3px 5px; }
        .totals .grand td { border-top: 2px solid #1a1c1e; font-weight: bold; font-size: 11px; }
        .footer { margin-top: 14px; font-size: 7.5px; }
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
                <div><strong>Rekap Bill of Materials</strong></div>
                <div class="muted">{{ now()->translatedFormat('d F Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td class="muted">Pekerjaan</td>
            <td><strong>{{ $workType->name }}</strong></td>
            <td class="muted">Metode</td>
            <td><strong>{{ $method->name }}</strong></td>
        </tr>
        <tr>
            <td class="muted">Luas / Volume Efektif</td>
            <td><strong>{{ number_format($result['basis'], 2, ',', '.') }} {{ $result['basis_unit'] }}</strong></td>
            <td class="muted">Wastage</td>
            <td><strong>{{ number_format($wastage, 0, ',', '.') }}%</strong></td>
        </tr>
        <tr>
            <td class="muted">Dimensi</td>
            <td colspan="3">
                @foreach ($workType->inputs as $input)
                    {{ $input->label }}: <strong>{{ $inputs[$input->code] ?? 0 }}</strong>{{ $loop->last ? '' : ' | ' }}
                @endforeach
            </td>
        </tr>
        @if ($workType->openings->isNotEmpty())
            <tr>
                <td class="muted">Bukaan</td>
                <td colspan="3">
                    @foreach ($workType->openings as $opening)
                        @if (($inputs['openings'][$opening->id] ?? 0) > 0)
                            {{ $opening->label }}: <strong>{{ $inputs['openings'][$opening->id] }}</strong> unit{{ $loop->last ? '' : ' | ' }}
                        @endif
                    @endforeach
                </td>
            </tr>
        @endif
    </table>

    <table class="list">
        <thead>
            <tr>
                <th>Produk</th>
                <th>SKU</th>
                <th class="num">Qty Jual</th>
                <th>Satuan</th>
                <th class="num">Harga Satuan</th>
                <th class="num">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($result['components'] as $component)
                <tr>
                    <td>{{ $component['name'] }}</td>
                    <td>{{ $component['sku'] }}</td>
                    <td class="num">{{ number_format($component['qty_sell'], 3, ',', '.') }}</td>
                    <td>{{ $component['sell_unit'] }}</td>
                    <td class="num">{{ \App\Support\Rupiah::format($component['unit_price']) }}</td>
                    <td class="num">{{ \App\Support\Rupiah::format($component['subtotal']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 14px;">Tidak ada komponen material.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="muted">Subtotal Material</td>
            <td class="num">{{ \App\Support\Rupiah::format($result['subtotal']) }}</td>
        </tr>
        <tr>
            <td class="muted">Diskon Bundling ({{ number_format($result['discount_percent'], 0, ',', '.') }}%)</td>
            <td class="num">-{{ \App\Support\Rupiah::format($result['discount']) }}</td>
        </tr>
        <tr>
            <td class="muted">PPN ({{ number_format($result['tax_percent'], 0, ',', '.') }}%)</td>
            <td class="num">{{ \App\Support\Rupiah::format($result['tax']) }}</td>
        </tr>
        <tr class="grand">
            <td>Total Estimasi</td>
            <td class="num">{{ \App\Support\Rupiah::format($result['grand_total']) }}</td>
        </tr>
    </table>

    <div style="margin-top: 10px;">
        <strong>Estimasi Beban Logistik:</strong>
        {{ number_format($result['weight_kg'] / 1000, 2, ',', '.') }} Ton
        @if ($result['truck'])
            / {{ $result['truck']['count'] }} {{ $result['truck']['name'] }}
        @else
            / tidak perlu armada
        @endif
    </div>

    <div class="footer muted">
        Harga di atas adalah estimasi. Harga final, ongkos kirim, termin pembayaran, dan PPN ditetapkan dalam penawaran resmi sales.
        Hotline Proyek: 0812-8899-KARYA
    </div>
</body>
</html>
