<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Nota {{ $transaksi->nomor_nota }} - {{ $settings['nama_koperasi'] }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 10px;
        }
        .receipt-box {
            max-width: 340px;
            margin: 0 auto;
            border: 1px dashed #000;
            padding: 15px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 3px 0;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .receipt-box { border: none; max-width: 100%; width: 100%; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="text-align: center; margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 14px; font-weight: bold; background: #006a60; color: #fff; border: none; border-radius: 8px; cursor: pointer;">
            🖨️ Cetak Ulang Struk
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 14px; font-weight: bold; background: #72787f; color: #fff; border: none; border-radius: 8px; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <div class="receipt-box">
        <div class="text-center">
            <h2 style="margin: 0 0 4px 0; font-size: 16px;">{{ strtoupper($settings['nama_koperasi']) }}</h2>
            <div class="bold">{{ strtoupper($settings['nama_sekolah']) }}</div>
            <div style="font-size: 11px;">{{ $settings['alamat'] }}</div>
            <div style="font-size: 11px;">Telp: {{ $settings['telepon'] }}</div>
        </div>

        <div class="divider"></div>

        <div>
            <div>Nota  : <span class="bold">{{ $transaksi->nomor_nota }}</span></div>
            <div>Waktu : {{ $transaksi->created_at->format('d/m/Y H:i') }} WIB</div>
            <div>Kasir : {{ $transaksi->user?->name ?: 'Kasir' }}</div>
            <div>Buyer : {{ $transaksi->nama_pembeli }}</div>
        </div>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th style="text-align: left;">Item</th>
                    <th style="text-align: center;">Qty</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $d)
                    <tr>
                        <td colspan="4" class="bold">{{ $d->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td style="text-align: center;">{{ $d->jumlah }}x</td>
                        <td class="text-right">{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table>
            <tr>
                <td class="bold">TOTAL BELANJA:</td>
                <td class="text-right bold" style="font-size: 15px;">Rp {{ number_format($transaksi->total_belanja, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>TUNAI DITERIMA:</td>
                <td class="text-right">Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold">KEMBALIAN:</td>
                <td class="text-right bold">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>STATUS:</td>
                <td class="text-right bold">{{ strtoupper($transaksi->status) }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="text-center" style="font-size: 11px; margin-top: 8px;">
            <div>{{ $settings['footer_struk'] }}</div>
            <div style="margin-top: 4px;">*** Terima Kasih ***</div>
        </div>
    </div>

</body>
</html>
