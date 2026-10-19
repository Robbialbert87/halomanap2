<?php

namespace App\Http\Controllers\HeadUnit;

use App\Http\Controllers\Controller;
use App\Models\BimbinganRohani;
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

        $query = BimbinganRohani::with(['unit', 'room'])
            ->where('unit_id', $user->unit_id)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $permohonan = $query->paginate(20)->withQueryString();

        return view('head_unit.bimbingan_rohani.index', compact('permohonan'));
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
