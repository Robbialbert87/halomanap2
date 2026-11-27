<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitType;
use Illuminate\Http\Request;
use App\Models\Unit;
use Illuminate\Support\Facades\Schema;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::orderBy('jenis')->orderBy('nama');

        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode', 'like', '%' . $request->search . '%');
        }

        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis', $request->jenis);
        }

        $units = $query->paginate(7)->withQueryString()->onEachSide(2);
        
        $jenisList = $this->getJenisList();
        
        return view('admin.units.index', compact('units', 'jenisList'));
    }

    public function create()
    {
        $jenisList = $this->getJenisList();
        return view('admin.units.create', compact('jenisList'));
    }

    public function store(Request $request)
    {
        $jenisList = $this->getJenisList()->toArray();

        $validated = $request->validate([
            'kode'   => 'required|string|max:125|unique:units,kode',
            'nama'   => 'required|string|max:255',
            'jenis'  => 'required|in:' . implode(',', $jenisList),
            'status' => 'required|in:active,inactive',
        ]);

        $validated['bimbingan_rohani'] = $request->boolean('bimbingan_rohani');

        Unit::create($validated);
        return redirect()->route('admin.units.index')->with('success', 'Master Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        $jenisList = $this->getJenisList();
        return view('admin.units.edit', compact('unit', 'jenisList'));
    }

    public function update(Request $request, Unit $unit)
    {
        $jenisList = $this->getJenisList()->toArray();

        $validated = $request->validate([
            'kode'   => 'required|string|max:125|unique:units,kode,' . $unit->id,
            'nama'   => 'required|string|max:255',
            'jenis'  => 'required|in:' . implode(',', $jenisList),
            'status' => 'required|in:active,inactive',
        ]);

        $validated['bimbingan_rohani'] = $request->boolean('bimbingan_rohani');

        $unit->update($validated);
        return redirect()->route('admin.units.index')->with('success', 'Master Unit berhasil diperbarui.');
    }

    public function toggleBimbingan(Unit $unit)
    {
        $unit->update(['bimbingan_rohani' => !$unit->bimbingan_rohani]);
        return back()->with('success', 'Status unit untuk bimbingan rohani berhasil diubah.');
    }

    public function destroy(Unit $unit)
    {
        $unit->forceDelete();
        return redirect()->route('admin.units.index')->with('success', 'Master Unit berhasil dihapus.');
    }

    private function getJenisList()
    {
        if (Schema::hasTable('unit_types')) {
            return UnitType::where('is_active', true)->orderBy('name')->pluck('name');
        }

        return collect(['RAWAT INAP', 'RAWAT JALAN', 'IGD', 'ICU', 'POLI', 'PENUNJANG', 'NON MEDIS']);
    }
}
