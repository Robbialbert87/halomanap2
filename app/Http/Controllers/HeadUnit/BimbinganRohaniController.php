<?php

namespace App\Http\Controllers\HeadUnit;

use App\Http\Controllers\Controller;
use App\Models\BimbinganRohani;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BimbinganRohaniController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Tandai notifikasi in-app bimbingan rohani sudah dibaca
        \App\Models\AppNotification::where('user_id', $user->id)
            ->where('type', 'bimbingan_rohani_baru')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $permohonan = $this->filterQuery($request)->paginate(20)->withQueryString();

        return view('head_unit.bimbingan_rohani.index', compact('permohonan'));
    }

    /**
     * Download laporan PDF (terbatas unit sendiri + filter tanggal/status).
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

        $unitNama = auth()->user()->unit->nama ?? '-';

        $pdf = Pdf::loadView('admin.bimbingan_rohani.pdf', compact('data', 'periode', 'ringkasan', 'unitNama'))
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
            ->where('unit_id', auth()->user()->unit_id)
            ->orderBy('created_at')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to));
    }

    public function updateStatus(Request $request, BimbinganRohani $bimbinganRohani)
    {
        if ($bimbinganRohani->unit_id !== auth()->user()->unit_id) {
            abort(403, 'Permohonan ini bukan untuk unit Anda.');
        }

        $request->validate([
            'status' => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
        ]);

        $bimbinganRohani->update(['status' => $request->status]);

        return back()->with('success', 'Status permohonan berhasil diperbarui.');
    }
}
