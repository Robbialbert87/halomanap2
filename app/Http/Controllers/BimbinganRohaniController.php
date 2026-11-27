<?php

namespace App\Http\Controllers;

use App\Models\BimbinganRohani;
use App\Models\Room;
use App\Models\Unit;
use App\Services\BimbinganRohaniService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BimbinganRohaniController extends Controller
{
    public function __construct(
        private readonly BimbinganRohaniService $service,
    ) {}

    public function create()
    {
        $units  = Unit::where('bimbingan_rohani', true)->orderBy('nama')->get();
        $rooms  = Room::orderBy('name')->get()->groupBy('unit_id');
        $kontak = config('rohaniawan.kontak', []);

        // Jadwal dari database
        $jadwalDb = \App\Models\JadwalRohani::where('aktif', true)
            ->orderBy('agama')->orderBy('jam_mulai')
            ->get();

        // Label hari tunggal (1 = Senin ... 7 = Minggu)
        $hariMap = \App\Models\JadwalRohani::HARI_MAP;
        $hariNama = fn ($d) => $hariMap[(int) $d] ?? $d;
        $jamLabel = fn ($j) => \Carbon\Carbon::parse($j->jam_mulai)->format('H:i')
            . ' – ' . \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') . ' WIB';

        // Pemilih jadwal: satu entri per hari (mis. Senin & Kamis -> dua entri)
        $jadwalPerAgama = $jadwalDb
            ->groupBy('agama')
            ->map(fn ($items) => $items->flatMap(fn ($j) =>
                collect($j->hari)->map(fn ($d) => [
                    'jadwal_id'  => $j->id,
                    'hari'       => (int) $d,
                    'hari_label' => $hariNama($d),
                    'jam'        => $jamLabel($j),
                ])
            )->sortBy('hari')->values());

        // Ambil daftar agama unik dari database (yang punya jadwal aktif)
        $agamaList = $jadwalDb->pluck('agama')->unique()->sort()->values()->all();

        return view('bimbingan_rohani.create', compact('units', 'rooms', 'kontak', 'jadwalPerAgama', 'agamaList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien'          => 'required|string|max:255',
            'tgl_lahir'            => 'nullable|date',
            'unit_id'              => ['required', Rule::exists('units', 'id')->where(fn ($q) => $q->where('bimbingan_rohani', true))],
            'room_id'              => [
                'required',
                Rule::exists('rooms', 'id')->where(fn ($q) => $q->where('unit_id', $request->input('unit_id'))),
            ],
            'agama'                => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu,Lainnya',
            'nama_pemohon'         => 'nullable|string|max:255',
            'hubungan_pasien'      => 'nullable|in:Diri Sendiri,Suami/Istri,Anak,Orang Tua,Saudara,Lainnya',
            'no_hp'                => 'required|string|max:20',
            'jenis_layanan'        => 'required|array|min:1',
            'jenis_layanan.*'      => 'in:Ibadah Rutin,Doa Khusus,Ritual Keagamaan,Masa Kritis',
            'jadwal_id'            => 'nullable|exists:jadwal_rohanis,id',
            'jadwal_hari'          => 'nullable|integer|between:1,7',
        ], [
            'nama_pasien.required'   => 'Nama pasien wajib diisi.',
            'unit_id.required'       => 'Unit wajib dipilih.',
            'room_id.required'       => 'Ruangan wajib dipilih.',
            'room_id.exists'         => 'Ruangan tidak sesuai dengan unit yang dipilih.',
            'agama.required'         => 'Agama wajib dipilih.',
            'no_hp.required'         => 'Nomor telepon wajib diisi.',
            'jenis_layanan.required' => 'Pilih minimal satu jenis layanan.',
            'jenis_layanan.min'      => 'Pilih minimal satu jenis layanan.',
        ]);

        $unit   = Unit::find($validated['unit_id']);
        $kode   = $this->generateKode();

        // Hitung jadwal kunjungan: dari slot + hari yang dipilih user, atau fallback ke config
        $jadwal = null;
        if (!empty($validated['jadwal_id'])) {
            $slot = \App\Models\JadwalRohani::find($validated['jadwal_id']);
            if ($slot) {
                $jadwal = $this->service->nextJadwalFromSlot($slot, null, $validated['jadwal_hari'] ?? null);
            }
        }
        if (!$jadwal) {
            $jadwal = $this->service->nextJadwal($validated['agama']);
        }

        $permohonan = BimbinganRohani::create([
            'kode_permohonan'      => $kode,
            'nama_pasien'          => $validated['nama_pasien'],
            'tgl_lahir'            => $validated['tgl_lahir'] ?? null,
            'room_id'              => $validated['room_id'],
            'unit_id'              => $unit?->id,
            'agama'                => $validated['agama'],
            'nama_pemohon'         => $validated['nama_pemohon'] ?? null,
            'hubungan_pasien'      => $validated['hubungan_pasien'] ?? null,
            'no_hp'                => $validated['no_hp'],
            'jenis_layanan'        => $validated['jenis_layanan'],
            'asal_rohaniawan'      => 'Internal RS',
            'jadwal_kunjungan'     => $jadwal,
            'status'               => 'Pending',
        ]);

        try {
            $this->service->kirimNotifikasiPermohonan($permohonan);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Gagal kirim notifikasi bimbingan rohani: ' . $e->getMessage());
        }

        return redirect()->route('bimbingan-rohani.sukses', ['kode' => $kode]);
    }

    public function success($kode)
    {
        $permohonan = BimbinganRohani::with('unit', 'room')
            ->where('kode_permohonan', $kode)
            ->firstOrFail();

        return view('bimbingan_rohani.success', compact('permohonan'));
    }

    /**
     * Generate kode permohonan unik: BR-YYMMDD-XXXX
     */
    private function generateKode(): string
    {
        $datePrefix = Carbon::now()->format('ymd');

        $last = BimbinganRohani::where('kode_permohonan', 'like', 'BR-' . $datePrefix . '-%')
            ->orderBy('id', 'desc')
            ->first();

        $sequence = 1;
        if ($last) {
            $sequence = ((int) substr($last->kode_permohonan, -4)) + 1;
        }

        return 'BR-' . $datePrefix . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
