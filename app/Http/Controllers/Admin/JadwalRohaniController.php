<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalRohani;
use Illuminate\Http\Request;

class JadwalRohaniController extends Controller
{
    public function index()
    {
        $jadwal = JadwalRohani::orderBy('agama')->orderBy('jam_mulai')->get();

        return view('admin.jadwal_rohani.index', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'agama'            => 'required|string|max:50',
            'nama_rohaniawan'  => 'required|string|max:100',
            'telepon'          => 'nullable|string|max:20',
            'hari'             => 'required|array|min:1',
            'hari.*'           => 'integer|between:1,7',
            'jam_mulai'        => 'required|date_format:H:i',
            'jam_selesai'      => 'required|date_format:H:i|after:jam_mulai',
            'keterangan'       => 'nullable|string|max:255',
        ]);

        JadwalRohani::create($data);

        return back()->with('success', 'Jadwal rohani berhasil ditambahkan.');
    }

    public function update(Request $request, JadwalRohani $jadwalRohani)
    {
        $data = $request->validate([
            'agama'            => 'required|string|max:50',
            'nama_rohaniawan'  => 'required|string|max:100',
            'telepon'          => 'nullable|string|max:20',
            'hari'             => 'required|array|min:1',
            'hari.*'           => 'integer|between:1,7',
            'jam_mulai'        => 'required|date_format:H:i',
            'jam_selesai'      => 'required|date_format:H:i|after:jam_mulai',
            'keterangan'       => 'nullable|string|max:255',
        ]);

        $jadwalRohani->update($data);

        return back()->with('success', 'Jadwal rohani berhasil diperbarui.');
    }

    public function toggleAktif(JadwalRohani $jadwalRohani)
    {
        $jadwalRohani->update(['aktif' => !$jadwalRohani->aktif]);

        return back()->with('success', 'Status jadwal berhasil diubah.');
    }

    public function destroy(JadwalRohani $jadwalRohani)
    {
        $jadwalRohani->delete();

        return back()->with('success', 'Jadwal rohani berhasil dihapus.');
    }
}
