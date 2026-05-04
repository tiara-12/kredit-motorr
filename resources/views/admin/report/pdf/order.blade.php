<!DOCTYPE html>
<html>
<head>
    <title>Laporan Order RidePay</title>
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
        <p>LAPORAN RINGKASAN OPERASIONAL</p>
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

    <div class="section-title">Ringkasan Operasional</div>
    <table class="grid">
        <tr>
            <td>
                <div class="card">
                    <h3>Total Unit Dipesan</h3>
                    <div class="value">{{ $orders->count() }} Unit</div>
                </div>
            </td>
            <td>
                <div class="card">
                    <h3>Rata-rata Transaksi</h3>
                    <div class="value">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</div>
                </div>
            </td>
            <td>
                <div class="card">
                    <h3>Top Motor</h3>
                    <div class="value">{{ $topMotors->first()->nama_motor ?? '-' }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Top 3 Motor Terlaris</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Nama Unit Motor</th>
                <th class="text-center">Jumlah Terjual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topMotors as $index => $m)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $m->nama_motor }}</td>
                    <td class="text-center">{{ $m->total_sales }} Unit</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Daftar Order Lengkap</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Motor</th>
                <th>Harga Cash</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
                <tr>
                    <td>{{ $o->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $o->motor->nama_motor ?? '-' }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($o->harga_cash, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @php $statusClass = $o->status_pengajuan == 'diterima' ? 'status-diterima' : ($o->status_pengajuan == 'menunggu_konfirmasi' ? 'status-proses' : 'status-batal'); @endphp
                        <span class="status-badge {{ $statusClass }}">{{ str_replace('_', ' ', $o->status_pengajuan) }}</span>
                    </td>
                    <td>{{ $o->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">Dokumen ini dihasilkan secara otomatis oleh sistem RidePay.</div>
</body>
</html>
