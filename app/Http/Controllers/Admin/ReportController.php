<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Kredit;
use App\Models\PengajuanKredit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function order(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $data = $this->getOrderData(true, $startDate, $endDate);
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        return view('admin.report.order', $data);
    }

    public function orderPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $data = $this->getOrderData(false, $startDate, $endDate);
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        $data['logo'] = $this->getLogoBase64();
        $pdf = Pdf::loadView('admin.report.pdf.order', $data);
        return $pdf->download('Laporan-Order-' . now()->format('d-m-Y') . '.pdf');
    }

    public function kredit(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $data = $this->getKreditData(true, $startDate, $endDate);
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        return view('admin.report.kredit', $data);
    }

    public function kreditPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $data = $this->getKreditData(false, $startDate, $endDate);
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        $data['logo'] = $this->getLogoBase64();
        $pdf = Pdf::loadView('admin.report.pdf.kredit', $data);
        return $pdf->download('Laporan-Kredit-' . now()->format('d-m-Y') . '.pdf');
    }

    public function payment(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $data = $this->getPaymentData(true, $startDate, $endDate);
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        return view('admin.report.payment', $data);
    }

    public function paymentPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $data = $this->getPaymentData(false, $startDate, $endDate);
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        $data['logo'] = $this->getLogoBase64();
        $pdf = Pdf::loadView('admin.report.pdf.payment', $data);
        return $pdf->download('Laporan-Pembayaran-' . now()->format('d-m-Y') . '.pdf');
    }

    private function getOrderData(bool $paginate = true, ?string $start = null, ?string $end = null): array
    {
        $queryBase = DB::table('pengajuan_kredit');
        if ($start) $queryBase->where('tanggal_pengajuan', '>=', $start);
        if ($end) $queryBase->where('tanggal_pengajuan', '<=', $end);

        $topMotors = (clone $queryBase)
            ->join('motor', 'pengajuan_kredit.id_motor', '=', 'motor.id')
            ->select(['motor.nama_motor', DB::raw('count(*) as total_sales')])
            ->whereIn('pengajuan_kredit.status_pengajuan', ['diterima'])
            ->groupBy(['motor.nama_motor', 'motor.id'])
            ->orderBy('total_sales', 'desc')
            ->limit(3)
            ->get();

        $statusDistribution = (clone $queryBase)
            ->select(['status_pengajuan', DB::raw('count(*) as total')])
            ->groupBy('status_pengajuan')
            ->get();

        $avgTransaction = (clone $queryBase)->where('status_pengajuan', 'diterima')->avg('harga_cash');

        $query = PengajuanKredit::with(['pelanggan', 'motor'])->latest();
        if ($start) $query->where('tanggal_pengajuan', '>=', $start);
        if ($end) $query->where('tanggal_pengajuan', '<=', $end);

        $orders = $paginate ? $query->paginate(15)->withQueryString() : $query->get();

        return compact('topMotors', 'statusDistribution', 'avgTransaction', 'orders');
    }

    private function getKreditData(bool $paginate = true, ?string $start = null, ?string $end = null): array
    {
        $queryBase = Kredit::query();
        if ($start) $queryBase->where('tanggal_mulai', '>=', $start);
        if ($end) $queryBase->where('tanggal_mulai', '<=', $end);

        $ratio = [
            'lancar' => (clone $queryBase)->whereIn('status_kredit', ['dicicil', 'lunas'])->count(),
            'macet' => (clone $queryBase)->where('status_kredit', 'macet')->count(),
        ];

        $popularTenorQuery = DB::table('pengajuan_kredit')
            ->join('jenis_cicilan', 'pengajuan_kredit.id_jenis_cicilan', '=', 'jenis_cicilan.id');
        if ($start) $popularTenorQuery->where('tanggal_pengajuan', '>=', $start);
        if ($end) $popularTenorQuery->where('tanggal_pengajuan', '<=', $end);

        $popularTenor = $popularTenorQuery
            ->select(['jenis_cicilan.lama_cicilan', DB::raw('count(*) as total')])
            ->groupBy('jenis_cicilan.lama_cicilan')
            ->orderBy('total', 'desc')
            ->first();

        $query = Kredit::with(['pengajuan.pelanggan', 'pengajuan.motor'])->latest();
        if ($start) $query->where('tanggal_mulai', '>=', $start);
        if ($end) $query->where('tanggal_mulai', '<=', $end);

        $kredits = $paginate ? $query->paginate(15)->withQueryString() : $query->get();

        return compact('ratio', 'popularTenor', 'kredits');
    }

    private function getPaymentData(bool $paginate = true, ?string $start = null, ?string $end = null): array
    {
        $queryBase = DB::table('angsuran');
        if ($start) $queryBase->where('tanggal_bayar', '>=', $start);
        if ($end) $queryBase->where('tanggal_bayar', '<=', $end);

        $favoriteMethods = (clone $queryBase)
            ->join('metode_pembayaran', 'angsuran.id_metode_pembayaran', '=', 'metode_pembayaran.id')
            ->select(['metode_pembayaran.metode_pembayaran', DB::raw('count(*) as total')])
            ->groupBy('metode_pembayaran.metode_pembayaran')
            ->orderBy('total', 'desc')
            ->get();

        $revenueTrend = (clone $queryBase)
            ->select([
                DB::raw('DATE_FORMAT(tanggal_bayar, "%Y-%u") as week'),
                DB::raw('SUM(total_bayar) as total')
            ])
            ->groupBy('week')
            ->orderBy('week', 'desc')
            ->limit(8)
            ->get();

        $query = Angsuran::with(['kredit.pengajuan.pelanggan', 'metodePembayaran'])->latest();
        if ($start) $query->where('tanggal_bayar', '>=', $start);
        if ($end) $query->where('tanggal_bayar', '<=', $end);

        $payments = $paginate ? $query->paginate(15)->withQueryString() : $query->get();

        return compact('favoriteMethods', 'revenueTrend', 'payments');
    }

    private function getLogoBase64()
    {
        $logoPath = public_path('images/system/logo.png');
        if (file_exists($logoPath)) {
            return 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }
        return null;
    }
}
