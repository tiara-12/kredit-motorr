<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $no }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 40px;
        }

        .header {
            border-bottom: 2px solid #001f3f;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .header table {
            width: 100%;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #001f3f;
        }

        .invoice-title {
            text-align: right;
            font-size: 24px;
            font-weight: bold;
            color: #001f3f;
            text-transform: uppercase;
        }

        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }

        .info-table td {
            vertical-align: top;
            width: 50%;
        }

        .label {
            font-size: 10px;
            font-weight: bold;
            color: #777;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .value {
            font-size: 14px;
            font-weight: bold;
        }

        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .item-table th {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
            color: #475569;
        }

        .item-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px;
            font-size: 13px;
        }

        .total-table {
            width: 100%;
            margin-top: 20px;
        }

        .total-box {
            width: 250px;
            background: #001f3f;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
        }

        .total-label {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .total-value {
            font-size: 20px;
            font-weight: bold;
        }

        .footer {
            margin-top: 50px;
            font-size: 10px;
            color: #94a3b8;
            text-align: center !important;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #10b981;
            color: #fff;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <table>
                <tr>
                    <td>
                        <div class="logo">RIDEPAY</div>
                        <div style="font-size: 12px; color: #64748b;">Solusi Kredit Motor Modern</div>
                    </td>
                    <td class="invoice-title">{{ $type }}</td>
                </tr>
            </table>
        </div>

        <table class="info-table">
            <tr>
                <td>
                    <div class="label">Diterbitkan Untuk:</div>
                    <div class="value">{{ $pelanggan->nama_pelanggan }}</div>
                    <div style="font-size: 12px; color: #64748b;">
                        {{ $pelanggan->no_telp }}<br>
                        {{ $pelanggan->email }}
                    </div>
                </td>
                <td style="text-align: right;">
                    <div class="label">Nomor {{ $type }}:</div>
                    <div class="value">{{ $no }}</div>
                    <div class="label" style="margin-top: 15px;">Tanggal Pembayaran:</div>
                    <div class="value">{{ $payment->tanggal_bayar->format('d F Y') }}</div>
                </td>
            </tr>
        </table>

        <div class="label">Detail Kendaraan:</div>
        <div class="value" style="margin-bottom: 20px; font-size: 16px;">{{ $motor->nama_motor }} — {{ $motor->warna }}
            ({{ $motor->tahun_produksi }})</div>

        <table class="item-table">
            <thead>
                <tr>
                    <th>Deskripsi Pembayaran</th>
                    <th style="text-align: center;">Angsuran Ke</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Angsuran Kredit Motor</strong><br>
                        <span style="font-size: 11px; color: #64748b;">ID Kontrak:
                            #{{ str_pad($kredit->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td style="text-align: center;">{{ $payment->angsuran_ke }}</td>
                    <td style="text-align: right; font-weight: bold;">Rp
                        {{ number_format($payment->total_bayar, 0, ',', '.') }}</td>
                </tr>
                @if ($payment->keterangan)
                    <tr>
                        <td colspan="3" style="font-size: 11px; font-style: italic; color: #64748b;">
                            Catatan: {{ $payment->keterangan }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        <table style="width: 100%; margin-top: 20px;">
            <tr>
                <td style="width: 50%; vertical-align: bottom;">
                    <div class="label">Metode Pembayaran:</div>
                    <div class="value" style="color: #001f3f;">{{ $payment->metodePembayaran->nama_metode ?? 'Cash' }}
                    </div>
                    <div class="status-badge">LUNAS / PAID</div>
                </td>
                <td style="width: 50%; text-align: right; vertical-align: bottom;">
                    <div style="display: inline-block; width: 250px; background: #001f3f; color: #fff; padding: 20px; border-radius: 8px; text-align: left;">
                        <div class="total-label">Total Dibayar:</div>
                        <div class="total-value">Rp {{ number_format($payment->total_bayar, 0, ',', '.') }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer" style="clear: both; width: 100%; text-align: center;">
            Harap simpan {{ $type }} ini sebagai bukti pembayaran yang sah.<br>
            &copy; {{ date('Y') }} RidePay System. All rights reserved.
        </div>
    </div>
</body>

</html>
