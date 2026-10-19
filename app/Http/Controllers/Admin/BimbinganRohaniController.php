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
        $query = BimbinganRohani::with(['unit', 'room.unit'])
            ->latest()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to));

        $permohonan = $query->paginate(20)->withQueryString();

        return view('admin.bimbingan_rohani.index', compact('permohonan'));
    }

    /**
     * Download laporan PDF (filter tanggal + status mengikuti query string).
     */
    public function exportPdf(Request $request)
    {
        $data = $this->filterQuery($request)->get();

        $periode = $request->filled('date_from') || $request->filled('date_to')
            ? ($request->filled('date_from') ? \Carbon\Carbon::parse($request->date_from)->isoFormat('D MMM YYYY') : '...')
                . ' — '
                . ($request->filled('date_to') ? \Carbon\Carbon::parse($request->date_to)->isoFormat('D MMM YYYY') : '...')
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
            . ($request->filled('date_from') ? '-' . $request->date_from : '')
            . ($request->filled('date_to') ? '-sd-' . $request->date_to : '')
            . '.pdf';

        return $pdf->download($nama);
    }

    private function filterQuery(Request $request)
    {
        return BimbinganRohani::with(['unit', 'room'])
            ->orderBy('created_at')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to));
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
