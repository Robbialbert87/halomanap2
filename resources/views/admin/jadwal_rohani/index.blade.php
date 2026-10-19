@extends('layouts.admin')

@section('title', 'Jadwal Rohani - Admin')

@section('admin_content')
<div class="animate-fadeInUp">
    {{-- Mobile Header --}}
    <div class="md:hidden mb-3">
        <div class="flex items-center gap-2.5 p-1">
            <span class="w-9 h-9 rounded-2xl bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center shadow-sm shadow-teal-200/50 flex-shrink-0">
                <i class="fa-solid fa-calendar-alt text-white text-sm"></i>
            </span>
            <div>
                <p class="text-[9px] text-teal-500 font-semibold tracking-wider uppercase font-heading">Jadwal</p>
                <h1 class="text-base font-bold text-gray-800 font-heading">Rohani</h1>
            </div>
        </div>
    </div>

    {{-- Desktop Header --}}
    <div class="hidden md:flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 font-heading">Jadwal Rohani</h1>
            <p class="text-sm text-gray-400 mt-1">Kelola jadwal layanan bimbingan rohani per agama</p>
        </div>
        <button onclick="document.getElementById('formTambah').classList.toggle('hidden')" class="bg-gradient-to-br from-teal-500 to-teal-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm shadow-teal-200/50 hover:shadow-md transition-all active:scale-[0.98] flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Jadwal
        </button>
    </div>

    {{-- Mobile Add Button --}}
    <div class="md:hidden mb-3">
        <button onclick="document.getElementById('formTambah').classList.toggle('hidden')" class="w-full bg-gradient-to-br from-teal-500 to-teal-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm active:scale-[0.98] flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Jadwal
        </button>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">
        <i class="fa-solid fa-check-circle mr-1"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Form Tambah --}}
    <div id="formTambah" class="{{ $errors->any() ? '' : 'hidden' }} mb-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
            <h2 class="text-sm font-bold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-teal-500"></i> Tambah Jadwal Baru
            </h2>
            <form method="POST" action="{{ route('admin.jadwal-rohani.store') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Agama <span class="text-red-500">*</span></label>
                        <select name="agama" required class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-teal-500 focus:border-teal-500">
                            <option value="">Pilih Agama</option>
                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha'] as $agama)
                            <option value="{{ $agama }}" {{ old('agama') === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                            @endforeach
                        </select>
                        @error('agama') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Rohaniawan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_rohaniawan" value="{{ old('nama_rohaniawan') }}" required class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-teal-500 focus:border-teal-500" placeholder="Nama pembimbing rohani">
                        @error('nama_rohaniawan') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon') }}" class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-teal-500 focus:border-teal-500" placeholder="08xxxxxxxxxx">
                        @error('telepon') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Hari Layanan <span class="text-red-500">*</span></label>
                        <div class="flex flex-wrap gap-2 mt-1">
                            @foreach([1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'] as $num => $label)
                            <label class="flex items-center gap-1 text-xs cursor-pointer">
                                <input type="checkbox" name="hari[]" value="{{ $num }}" {{ in_array($num, old('hari', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                                {{ $label }}
                            </label>
                            @endforeach
                        </div>
                        @error('hari') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-teal-500 focus:border-teal-500">
                        @error('jam_mulai') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Jam Selesai <span class="text-red-500">*</span></label>
                        <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-teal-500 focus:border-teal-500">
                        @error('jam_selesai') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Keterangan</label>
                        <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-teal-500 focus:border-teal-500" placeholder="Opsional, mis: On-Call, Khusus ICU, dll">
                        @error('keterangan') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="document.getElementById('formTambah').classList.add('hidden')" class="px-4 py-2 text-sm text-gray-500 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm text-white bg-gradient-to-br from-teal-500 to-teal-700 rounded-lg shadow-sm active:scale-[0.98]">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Mobile List --}}
    <div class="md:hidden space-y-2.5">
        @forelse($jadwal as $j)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-3.5 py-3">
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <span class="text-sm font-semibold text-gray-800">{{ $j->nama_rohaniawan }}</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full {{ $j->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-[10px] bg-teal-50 text-teal-700 px-2 py-0.5 rounded-full font-semibold">{{ $j->agama }}</span>
                    @if($j->telepon)
                    <span class="text-[10px] text-gray-400"><i class="fa-solid fa-phone text-[8px]"></i> {{ $j->telepon }}</span>
                    @endif
                </div>
                <div class="text-xs text-gray-500 mt-1.5">
                    <i class="fa-regular fa-calendar text-[10px] text-gray-400"></i> {{ $j->hari_label }}
                </div>
                <div class="text-xs text-gray-500 mt-0.5">
                    <i class="fa-regular fa-clock text-[10px] text-gray-400"></i>
                    {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }} WIB
                </div>
                @if($j->keterangan)
                <p class="text-[10px] text-gray-400 mt-1 italic">{{ $j->keterangan }}</p>
                @endif
                <div class="flex gap-2 mt-2.5 border-t border-gray-50 pt-2.5">
                    <form method="POST" action="{{ route('admin.jadwal-rohani.toggle', $j) }}">
                        @csrf
                        <button type="submit" class="text-[10px] px-2.5 py-1 rounded-lg {{ $j->aktif ? 'bg-amber-50 text-amber-600' : 'bg-green-50 text-green-600' }}">
                            {{ $j->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <button onclick="editJadwal({{ $j->id }})" class="text-[10px] px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg">Edit</button>
                    <form method="POST" action="{{ route('admin.jadwal-rohani.destroy', $j) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-[10px] px-2.5 py-1 bg-red-50 text-red-600 rounded-lg">Hapus</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Inline Edit Form (hidden) --}}
        <div id="edit-{{ $j->id }}" class="hidden">
            <div class="bg-blue-50/50 rounded-xl border border-blue-100 p-3.5">
                <form method="POST" action="{{ route('admin.jadwal-rohani.update', $j) }}">
                    @csrf @method('PUT')
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Agama</label>
                            <select name="agama" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs">
                                @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha'] as $agama)
                                <option value="{{ $agama }}" {{ $j->agama === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Nama Rohaniawan</label>
                            <input type="text" name="nama_rohaniawan" value="{{ $j->nama_rohaniawan }}" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Telepon</label>
                            <input type="text" name="telepon" value="{{ $j->telepon }}" class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Hari</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach([1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'] as $num => $label)
                                <label class="flex items-center gap-1 text-[10px]">
                                    <input type="checkbox" name="hari[]" value="{{ $num }}" {{ in_array($num, $j->hari ?? []) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500 w-3 h-3">
                                    {{ $label }}
                                </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Jam Mulai</label>
                                <input type="time" name="jam_mulai" value="{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Jam Selesai</label>
                                <input type="time" name="jam_selesai" value="{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Keterangan</label>
                            <input type="text" name="keterangan" value="{{ $j->keterangan }}" class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs">
                        </div>
                    </div>
                    <div class="flex gap-2 mt-3">
                        <button type="submit" class="text-[10px] px-3 py-1.5 bg-blue-600 text-white rounded-lg">Simpan</button>
                        <button type="button" onclick="document.getElementById('edit-{{ $j->id }}').classList.add('hidden')" class="text-[10px] px-3 py-1.5 bg-gray-100 text-gray-600 rounded-lg">Batal</button>
                    </div>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400">
            <i class="fa-regular fa-calendar text-3xl mb-2 block"></i>
            <span class="text-sm">Belum ada jadwal rohani</span>
        </div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Agama</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Rohaniawan</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Telepon</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Hari</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Jam</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Keterangan</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($jadwal as $j)
                    <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $j->id }}">
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs bg-teal-50 text-teal-700 px-2 py-0.5 rounded-full font-semibold">{{ $j->agama }}</span>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-700">{{ $j->nama_rohaniawan }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $j->telepon ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-600 text-xs">{{ $j->hari_label }}</td>
                        <td class="px-4 py-3 text-gray-600 text-xs whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                        </td>
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $j->keterangan ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="text-[10px] px-2 py-0.5 rounded-full {{ $j->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1.5">
                                <form method="POST" action="{{ route('admin.jadwal-rohani.toggle', $j) }}">
                                    @csrf
                                    <button type="submit" class="text-[10px] px-2 py-1 rounded-lg {{ $j->aktif ? 'bg-amber-50 text-amber-600 hover:bg-amber-100' : 'bg-green-50 text-green-600 hover:bg-green-100' }}">
                                        {{ $j->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <button onclick="editJadwal({{ $j->id }})" class="text-[10px] px-2 py-1 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100">Edit</button>
                                <form method="POST" action="{{ route('admin.jadwal-rohani.destroy', $j) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[10px] px-2 py-1 bg-red-50 text-red-600 rounded-lg hover:bg-red-100">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Inline Edit Row --}}
                    <tr id="edit-row-{{ $j->id }}" class="hidden bg-blue-50/30">
                        <td colspan="9" class="px-4 py-4">
                            <form method="POST" action="{{ route('admin.jadwal-rohani.update', $j) }}">
                                @csrf @method('PUT')
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Agama</label>
                                        <select name="agama" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs focus:ring-teal-500 focus:border-teal-500">
                                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha'] as $agama)
                                            <option value="{{ $agama }}" {{ $j->agama === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Nama Rohaniawan</label>
                                        <input type="text" name="nama_rohaniawan" value="{{ $j->nama_rohaniawan }}" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Telepon</label>
                                        <input type="text" name="telepon" value="{{ $j->telepon }}" class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Keterangan</label>
                                        <input type="text" name="keterangan" value="{{ $j->keterangan }}" class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Hari</label>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach([1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'] as $num => $label)
                                            <label class="flex items-center gap-1 text-xs">
                                                <input type="checkbox" name="hari[]" value="{{ $num }}" {{ in_array($num, $j->hari ?? []) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                                                {{ $label }}
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Jam Mulai</label>
                                        <input type="time" name="jam_mulai" value="{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Jam Selesai</label>
                                        <input type="time" name="jam_selesai" value="{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}" required class="w-full bg-white border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                </div>
                                <div class="flex gap-2 mt-3">
                                    <button type="submit" class="text-xs px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
                                    <button type="button" onclick="editJadwal({{ $j->id }})" class="text-xs px-3 py-1.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">Batal</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-10 text-center text-gray-400">
                            <i class="fa-regular fa-calendar text-2xl mb-2 block"></i>
                            Belum ada jadwal rohani
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editJadwal(id) {
    // Mobile
    const mobileEdit = document.getElementById('edit-' + id);
    if (mobileEdit) mobileEdit.classList.toggle('hidden');

    // Desktop
    const desktopEdit = document.getElementById('edit-row-' + id);
    if (desktopEdit) desktopEdit.classList.toggle('hidden');
}
</script>
@endsection
