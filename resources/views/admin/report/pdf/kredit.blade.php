<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kredit RidePay</title>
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
        <p>LAPORAN ANALISA KREDIT & PIUTANG</p>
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

    <div class="section-title">Ringkasan Kredit</div>
    <table class="grid">
        <tr>
            <td>
                <div class="card">
                    <h3>Total Kontrak</h3>
                    <div class="value">{{ $kredits->count() }} Kontrak</div>
                </div>
            </td>
            <td>
                <div class="card">
                    <h3>Tenor Favorit</h3>
                    <div class="value">{{ $popularTenor->lama_cicilan ?? '0' }} Bulan</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Analisa Rasio Pembayaran</div>
    <div class="card" style="text-align: left;">
        @php 
            $total = $ratio['lancar'] + $ratio['macet'];
            $lancarPct = $total > 0 ? ($ratio['lancar'] / $total) * 100 : 0;
        @endphp
        <div style="margin-bottom: 10px;">
            <span style="font-weight: bold;">Kredit Lancar / Lunas:</span> {{ $ratio['lancar'] }} ({{ number_format($lancarPct, 1) }}%)
            <div class="ratio-bar"><div class="ratio-fill" style="width: {{ $lancarPct }}%; background: #059669;"></div></div>
        </div>
        <div>
            <span style="font-weight: bold;">Kredit Macet:</span> {{ $ratio['macet'] }} ({{ number_format(100 - $lancarPct, 1) }}%)
            <div class="ratio-bar"><div class="ratio-fill" style="width: {{ 100 - $lancarPct }}%; background: #dc2626;"></div></div>
        </div>
    </div>

    <div class="section-title">Daftar Kontrak Kredit Aktif</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Sisa Kredit</th>
                <th>Status</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kredits as $k)
                <tr>
                    <td>#{{ $k->id }}</td>
                    <td>{{ $k->pengajuan->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($k->sisa_kredit, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @php $statusClass = 'status-' . $k->status_kredit; @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $k->status_kredit }}</span>
                    </td>
                    <td class="text-center">
                        @php 
                            $totalLoan = $k->pengajuan->harga_kredit ?? 0;
                            $paid = $totalLoan - $k->sisa_kredit;
                            $pct = $totalLoan > 0 ? ($paid / $totalLoan) * 100 : 0;
                        @endphp
                        {{ number_format($pct, 0) }}%
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">Dokumen ini dihasilkan secara otomatis oleh sistem RidePay.</div>
</body>
</html>
