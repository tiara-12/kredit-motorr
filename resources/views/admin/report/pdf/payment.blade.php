<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pembayaran RidePay</title>
    <style>
        {!! file_get_contents(resource_path('css/pdf-report.css')) !!}
    </style>
</head>
<body>
    <div class="header">
        @if ($logo)
            <img src="{{ $logo }}" style="height: 35px; margin-bottom: 5px;">
        @else
            <h1>RIDEPAY</h1>
        @endif
        <p>LAPORAN PENERIMAAN PEMBAYARAN</p>
        <p style="font-size: 10px; color: #64748b; margin-top: 5px;">
            Periode: 
            @if($startDate || $endDate)
                {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} - 
                {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
            @else
                Semua Waktu
            @endif
        </p>
        <p>Tanggal Cetak: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="section-title">Ringkasan Pembayaran</div>
    <table class="grid">
        <tr>
            <td>
                <div class="card">
                    <h3>Total Transaksi</h3>
                    <div class="value">{{ $payments->count() }} Trx</div>
                </div>
            </td>
            <td>
                <div class="card">
                    <h3>Total Terkumpul</h3>
                    <div class="value">Rp {{ number_format($payments->sum('total_bayar'), 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Metode Pembayaran Terfavorit</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Metode Pembayaran</th>
                <th class="text-center">Jumlah Penggunaan</th>
                <th class="text-center">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @php $totalTrx = $favoriteMethods->sum('total'); @endphp
            @foreach($favoriteMethods as $fm)
                @php $pct = $totalTrx > 0 ? ($fm->total / $totalTrx) * 100 : 0; @endphp
                <tr>
                    <td>{{ $fm->metode_pembayaran }}</td>
                    <td class="text-center font-bold">{{ $fm->total }} Kali</td>
                    <td class="text-center" style="color: #64748b; font-size: 11px;">{{ number_format($pct, 1) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Riwayat Pembayaran Terbaru</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Jumlah Bayar</th>
                <th>Metode</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td>{{ $p->kredit->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td class="text-right font-bold" style="color: #059669;">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $p->metodePembayaran->metode_pembayaran ?? '-' }}</td>
                    <td class="text-center">{{ $p->tanggal_bayar?->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">Dokumen ini dihasilkan secara otomatis oleh sistem RidePay.</div>
</body>
</html>
