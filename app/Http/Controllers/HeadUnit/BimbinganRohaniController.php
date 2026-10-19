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

        $permohonan = $this->filterQuery($request)->reorder('created_at', 'desc')->paginate(20)->withQueryString();

        return view('head_unit.bimbingan_rohani.index', compact('permohonan'));
    }

    /**
     * Download laporan PDF (terbatas unit sendiri + filter tanggal/status).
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

        $unitNama = auth()->user()->unit->nama ?? '-';

        $pdf = Pdf::loadView('admin.bimbingan_rohani.pdf', compact('data', 'periode', 'ringkasan', 'unitNama'))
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
            ->where('unit_id', auth()->user()->unit_id)
            ->orderBy('created_at')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));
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
