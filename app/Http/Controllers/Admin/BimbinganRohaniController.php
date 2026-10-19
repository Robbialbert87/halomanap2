<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganRohani;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BimbinganRohaniController extends Controller
{
    public function index(Request $request)
    {
        $permohonan = $this->filterQuery($request)->reorder('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.bimbingan_rohani.index', compact('permohonan'));
    }

    /**
     * Download laporan PDF (filter tanggal + status mengikuti query string).
     */
    public function exportPdf(Request $request)
    {
        $data = $this->filterQuery($request)->get();

        $from = $this->normalizeDate($request->date_from);
        $to   = $this->normalizeDate($request->date_to);

        $periode = $from || $to
            ? ($from ? \Carbon\Carbon::createFromFormat('Y-m-d', $from)->isoFormat('D MMM YYYY') : '...')
                . ' — '
                . ($to ? \Carbon\Carbon::createFromFormat('Y-m-d', $to)->isoFormat('D MMM YYYY') : '...')
            : 'Seluruh Periode';

        $ringkasan = [
            'total'   => $data->count(),
            'Pending' => $data->where('status', 'Pending')->count(),
            'Diproses'=> $data->where('status', 'Diproses')->count(),
            'Selesai' => $data->where('status', 'Selesai')->count(),
            'Dibatalkan' => $data->where('status', 'Dibatalkan')->count(),
        ];

        $pdf = Pdf::loadView('admin.bimbingan_rohani.pdf', compact('data', 'periode', 'ringkasan'))
            ->setPaper('a4', 'landscape');

        $nama = 'laporan-bimbingan-rohani'
            . ($from ? '-' . $from : '')
            . ($to ? '-sd-' . $to : '')
            . '.pdf';

        return $pdf->download($nama);
    }

    /**
     * Normalisasi tanggal filter: menerima Y-m-d maupun d/m/Y -> Y-m-d.
     */
    protected function normalizeDate(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $value = trim($value);

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value)) {
            return $value;
        }
        if (preg_match('/^(\d{2})[\/\-](\d{2})[\/\-](\d{4})$/', $value, $m)) {
            return "{$m[3]}-{$m[2]}-{$m[1]}";
        }

        return null;
    }

    private function filterQuery(Request $request)
    {
        $from = $this->normalizeDate($request->date_from);
        $to   = $this->normalizeDate($request->date_to);

        return BimbinganRohani::with(['unit', 'room'])
            ->orderBy('created_at')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));
    }

    public function updateStatus(Request $request, BimbinganRohani $bimbinganRohani)
    {
        $request->validate([
            'status' => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
        ]);

        $bimbinganRohani->update(['status' => $request->status]);

        return back()->with('success', 'Status permohonan berhasil diperbarui.');
    }

    public function updateJadwal(Request $request, BimbinganRohani $bimbinganRohani)
    {
        $request->validate([
            'jadwal_kunjungan' => 'nullable|date',
        ]);

        $bimbinganRohani->update([
            'jadwal_kunjungan' => $request->jadwal_kunjungan ?: null,
            'reminder_sent_at' => null,
        ]);

        return back()->with('success', 'Jadwal kunjungan berhasil diperbarui.');
    }
}
