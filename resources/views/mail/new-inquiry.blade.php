<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>RFQ Baru {{ $inquiry->code }}</title>
</head>
<body style="font-family: Arial, sans-serif; font-size: 14px; color: #1a1c1e; line-height: 1.5;">
    <h1 style="font-size: 20px;">RFQ Baru — {{ $inquiry->code }}</h1>
    <p>Permintaan penawaran baru masuk melalui situs KaryaMaterial.</p>

    <table cellpadding="4" cellspacing="0" style="border-collapse: collapse; width: 100%; margin-bottom: 16px;">
        <tr><td style="font-weight: bold; width: 160px;">Tipe</td><td>{{ $inquiry->type }}</td></tr>
        <tr><td style="font-weight: bold;">Sumber</td><td>{{ $inquiry->source }}</td></tr>
        <tr><td style="font-weight: bold;">Perusahaan</td><td>{{ $inquiry->company_name ?: '—' }}</td></tr>
        <tr><td style="font-weight: bold;">PIC</td><td>{{ $inquiry->pic_name }}</td></tr>
        <tr><td style="font-weight: bold;">WhatsApp</td><td>{{ $inquiry->phone }}</td></tr>
        <tr><td style="font-weight: bold;">Email</td><td>{{ $inquiry->email }}</td></tr>
        <tr><td style="font-weight: bold;">Proyek</td><td>{{ $inquiry->project_name ?: '—' }}</td></tr>
        <tr><td style="font-weight: bold;">Nilai Pengadaan</td><td>{{ $inquiry->project_value_range ?: '—' }}</td></tr>
        <tr><td style="font-weight: bold;">Pembayaran</td><td>{{ $inquiry->payment_pref ?: '—' }}</td></tr>
        <tr><td style="font-weight: bold;">Lampiran BoQ</td><td>{{ $inquiry->file_name ?: 'Tidak ada' }}</td></tr>
    </table>

    @if ($inquiry->message)
        <h2 style="font-size: 16px;">Catatan</h2>
        <p style="white-space: pre-line;">{{ $inquiry->message }}</p>
    @endif

    <h2 style="font-size: 16px;">Item Permintaan</h2>
    @if ($inquiry->items->isEmpty())
        <p>Tidak ada item keranjang; ini RFQ umum.</p>
    @else
        <table cellpadding="6" cellspacing="0" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr style="background: #eef0f2;">
                    <th align="left">SKU</th>
                    <th align="left">Produk</th>
                    <th align="right">Qty</th>
                    <th align="left">Satuan</th>
                    <th align="right">Harga Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inquiry->items as $item)
                    <tr>
                        <td>{{ $item->sku }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td align="right">{{ (float) $item->qty }}</td>
                        <td>{{ $item->unit }}</td>
                        <td align="right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p style="margin-top: 16px;">Buka panel admin untuk menindaklanjuti RFQ ini.</p>
</body>
</html>
