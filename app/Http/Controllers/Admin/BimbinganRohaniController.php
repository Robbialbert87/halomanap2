<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbinganRohani;
use Illuminate\Http\Request;

class BimbinganRohaniController extends Controller
{
    public function index(Request $request)
    {
        $query = BimbinganRohani::with(['unit', 'room.unit'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $permohonan = $query->paginate(20)->withQueryString();

        return view('admin.bimbingan_rohani.index', compact('permohonan'));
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
