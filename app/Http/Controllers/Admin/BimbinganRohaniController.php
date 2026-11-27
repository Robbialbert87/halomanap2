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

    public function destroy(BimbinganRohani $bimbinganRohani)
    {
        $bimbinganRohani->delete();

        return back()->with('success', 'Permohonan bimbingan rohani berhasil dihapus.');
    }

    public function show(BimbinganRohani $bimbinganRohani)
    {
        $bimbinganRohani->load(['unit', 'room', 'histories.user']);

        return view('admin.bimbingan_rohani.show', compact('bimbinganRohani'));
    }

    private function canVerify(): bool
    {
        $user = auth()->user();
        return $user && ($user->hasRole('Admin Rohani') || $user->hasRole('Super Admin'));
    }

    public function verify(Request $request, BimbinganRohani $bimbinganRohani)
    {
        if (! $this->canVerify()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk memverifikasi permohonan bimbingan rohani.');
        }
        if ($bimbinganRohani->status !== 'Pending') {
            return back()->with('error', 'Hanya permohonan dengan status Pending yang dapat diverifikasi.');
        }

        $old = $bimbinganRohani->status;
        $bimbinganRohani->update(['status' => 'Diproses']);

        $bimbinganRohani->histories()->create([
            'user_id'    => auth()->id(),
            'old_status' => $old,
            'new_status' => 'Diproses',
            'notes'      => 'Permohonan diverifikasi oleh Admin.' . ($request->notes ? ' Catatan: ' . $request->notes : ''),
        ]);

        return back()->with('success', 'Permohonan ' . $bimbinganRohani->kode_permohonan . ' berhasil diverifikasi.');
    }

    public function reject(Request $request, BimbinganRohani $bimbinganRohani)
    {
        if (! $this->canVerify()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk menolak permohonan bimbingan rohani.');
        }
        $request->validate(['notes' => 'nullable|string']);

        if ($bimbinganRohani->status !== 'Pending') {
            return back()->with('error', 'Hanya permohonan dengan status Pending yang dapat ditolak.');
        }

        $old = $bimbinganRohani->status;
        $bimbinganRohani->update(['status' => 'Dibatalkan']);

        $bimbinganRohani->histories()->create([
            'user_id'    => auth()->id(),
            'old_status' => $old,
            'new_status' => 'Dibatalkan',
            'notes'      => 'Permohonan ditolak oleh Admin.' . ($request->notes ? ' Alasan: ' . $request->notes : ''),
        ]);

        return back()->with('success', 'Permohonan ' . $bimbinganRohani->kode_permohonan . ' berhasil ditolak.');
    }

    /**
     * Server-side data untuk DataTables (desktop).
     */
    public function dataTable(Request $request)
    {
        $query = BimbinganRohani::query()
            ->with(['unit', 'room'])
            ->leftJoin('units', 'units.id', '=', 'bimbingan_rohanis.unit_id')
            ->leftJoin('rooms', 'rooms.id', '=', 'bimbingan_rohanis.room_id')
            ->select('bimbingan_rohanis.*');

        $recordsTotal = (clone $query)->count();

        // Filter status
        if ($request->filled('status')) {
            $query->where('bimbingan_rohanis.status', $request->status);
        }

        // Filter tanggal
        $from = $this->normalizeDate($request->date_from);
        $to   = $this->normalizeDate($request->date_to);
        if ($from) {
            $query->whereDate('bimbingan_rohanis.created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('bimbingan_rohanis.created_at', '<=', $to);
        }

        // Global search
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('bimbingan_rohanis.kode_permohonan', 'like', "%{$search}%")
                  ->orWhere('bimbingan_rohanis.nama_pasien', 'like', "%{$search}%")
                  ->orWhere('bimbingan_rohanis.agama', 'like', "%{$search}%")
                  ->orWhere('bimbingan_rohanis.asal_rohaniawan', 'like', "%{$search}%")
                  ->orWhere('units.nama', 'like', "%{$search}%")
                  ->orWhere('rooms.name', 'like', "%{$search}%");
            });
        }

        // Column search (footer selects)
        $columnSearch = [
            2 => 'bimbingan_rohanis.agama',
            6 => 'bimbingan_rohanis.status',
        ];
        foreach ($columnSearch as $idx => $column) {
            $value = $request->input("columns.{$idx}.search.value");
            if ($value !== null && $value !== '') {
                $query->where($column, $value);
            }
        }

        $recordsFiltered = (clone $query)->count();

        $orderColumns = [
            0 => 'bimbingan_rohanis.kode_permohonan',
            1 => 'bimbingan_rohanis.nama_pasien',
            2 => 'bimbingan_rohanis.agama',
            3 => 'units.nama',
            4 => 'bimbingan_rohanis.asal_rohaniawan',
            5 => 'bimbingan_rohanis.jadwal_kunjungan',
            6 => 'bimbingan_rohanis.status',
            7 => 'bimbingan_rohanis.created_at',
        ];
        $orderIdx = (int) $request->input('order.0.column', 7);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        if (isset($orderColumns[$orderIdx])) {
            $query->orderBy($orderColumns[$orderIdx], $orderDir);
        } else {
            $query->orderBy('bimbingan_rohanis.created_at', 'desc');
        }

        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        if ($length < 0) {
            $length = max($recordsFiltered, 1);
        }

        $items = $query->offset($start)->limit($length)->get();

        $badgeClass = function ($status) {
            return match ($status) {
                'Pending'    => 'bg-amber-100 text-amber-700',
                'Diproses'   => 'bg-blue-100 text-blue-700',
                'Selesai'    => 'bg-green-100 text-green-700',
                'Dibatalkan' => 'bg-red-100 text-red-700',
                default      => 'bg-gray-100 text-gray-600',
            };
        };
        $badgeLabel = function ($status) {
            return match ($status) {
                'Pending' => 'Menunggu',
                default   => $status,
            };
        };

        $data = $items->map(function ($p) use ($badgeClass, $badgeLabel) {
            return [
                'id'             => $p->id,
                'kode_permohonan'=> $p->kode_permohonan,
                'nama_pasien'    => $p->nama_pasien,
                'no_hp'          => $p->no_hp,
                'agama'          => $p->agama,
                'unit_nama'      => $p->unit->nama ?? '-',
                'room_name'      => $p->room->name ?? '',
                'asal_rohaniawan'=> $p->asal_rohaniawan,
                'jadwal_date'    => optional($p->jadwal_kunjungan)->format('Y-m-d') ?? '',
                'jadwal_label'   => $p->jadwal_kunjungan ? $p->jadwal_kunjungan->isoFormat('DD MMM YY HH:mm') . ' WIB' : '',
                'status'         => $p->status,
                'status_label'   => $badgeLabel($p->status),
                'status_class'   => $badgeClass($p->status),
                'created_date'   => $p->created_at->format('d M Y'),
                'created_time'   => $p->created_at->format('H:i'),
            ];
        })->values();

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }
}
