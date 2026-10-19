@extends('layouts.admin')

@section('title', 'Permohonan Bimbingan Rohani - Admin')

@section('admin_content')
<div class="animate-fadeInUp">
    {{-- Mobile Header --}}
    <div class="md:hidden mb-3">
        <div class="flex items-center gap-2.5 p-1">
            <span class="w-9 h-9 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-sm shadow-emerald-200/50 flex-shrink-0">
                <i class="fa-solid fa-hands-praying text-white text-sm"></i>
            </span>
            <div>
                <p class="text-[9px] text-emerald-500 font-semibold tracking-wider uppercase font-heading">Bimbingan</p>
                <h1 class="text-base font-bold text-gray-800 font-heading">Rohani</h1>
            </div>
        </div>
    </div>

    {{-- Desktop Header --}}
    <div class="hidden md:flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 font-heading">Permohonan Bimbingan Rohani</h1>
            <p class="text-sm text-gray-400 mt-1">Daftar permohonan layanan bimbingan rohani</p>
        </div>
        <div class="text-sm text-gray-400">
            Total: <span class="font-bold text-gray-700">{{ $permohonan->total() }}</span>
        </div>
    </div>

    {{-- Filter --}}
    @php
        $fmtTanggal = function ($v) {
            if (!$v) return '';
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m)) return "{$m[3]}/{$m[2]}/{$m[1]}";
            if (preg_match('/^(\d{2})[\/\-](\d{2})[\/\-](\d{4})$/', $v)) return str_replace('-', '/', $v);
            return '';
        };
    @endphp
    <div class="mb-4 flex flex-wrap items-end gap-2 justify-between">
        <form method="GET" class="flex flex-wrap items-end gap-2">
            <select name="status" onchange="this.form.submit()" class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Semua Status</option>
                @foreach(['Pending', 'Diproses', 'Selesai', 'Dibatalkan'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <div>
                <label class="block text-[10px] text-gray-400 mb-0.5">Dari Tanggal</label>
                <input type="text" name="date_from" value="{{ $fmtTanggal(request('date_from')) }}" placeholder="dd/mm/yyyy"
                    inputmode="numeric" autocomplete="off"
                    class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 w-28 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-[10px] text-gray-400 mb-0.5">Sampai Tanggal</label>
                <input type="text" name="date_to" value="{{ $fmtTanggal(request('date_to')) }}" placeholder="dd/mm/yyyy"
                    inputmode="numeric" autocomplete="off"
                    class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 w-28 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <button type="submit" class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl px-3 py-2 hover:bg-emerald-100">Filter</button>
            @if(request()->filled('status') || request()->filled('date_from') || request()->filled('date_to'))
            <a href="{{ route('admin.bimbingan-rohani.index') }}" class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 text-gray-500 hover:text-gray-700">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.bimbingan-rohani.pdf', request()->query()) }}"
            class="inline-flex items-center gap-2 bg-gradient-to-br from-emerald-500 to-emerald-700 hover:from-emerald-600 hover:to-emerald-800 text-white text-xs font-semibold rounded-xl px-4 py-2 shadow-sm">
            <i class="fa-solid fa-file-pdf"></i> Download PDF
        </a>
    </div>

    {{-- Mobile List --}}
    <div class="md:hidden space-y-2.5">
        @forelse($permohonan as $p)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden active:scale-[0.99] transition-transform">
            <div class="flex items-start gap-3 px-3.5 py-3">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-sm shadow-emerald-200/50 flex-shrink-0 text-white text-sm">
                    <i class="fa-solid fa-hands-praying"></i>
                </span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-gray-800 truncate">{{ $p->kode_permohonan }}</span>
                        <span class="text-[10px] text-gray-400 whitespace-nowrap">{{ $p->created_at->format('d M Y') }}</span>
                    </div>
                    <p class="text-xs text-gray-600 truncate">{{ $p->nama_pasien }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span class="text-[10px] inline-flex px-2 py-0.5 rounded-full {{ $p->status_badge['class'] }}">{{ $p->status_badge['label'] }}</span>
                        <span class="text-[10px] text-gray-400">{{ $p->agama }} • {{ $p->unit->nama ?? '-' }}@if($p->room) ({{ $p->room->name }})@endif</span>
                    </div>
                    @if($p->jadwal_kunjungan)
                    <p class="text-[10px] text-gray-500 mt-1">Jadwal: {{ $p->jadwal_kunjungan->isoFormat('DD/MM/YYYY HH:mm') }} WIB</p>
                    @endif
                    <div class="flex gap-2 mt-2.5">
                        <form method="POST" action="{{ route('admin.bimbingan-rohani.status', $p) }}">
                            @csrf
                            <select name="status" onchange="if(confirm('Ubah status?')) this.form.submit()" class="text-[10px] bg-white border border-gray-200 rounded-lg px-2 py-1">
                                @foreach(['Pending','Diproses','Selesai','Dibatalkan'] as $s)
                                <option value="{{ $s }}" {{ $p->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </form>
                        <form method="POST" action="{{ route('admin.bimbingan-rohani.jadwal', $p) }}" class="flex items-center gap-1.5">
                            @csrf
                            <input type="date" name="jadwal_kunjungan" value="{{ optional($p->jadwal_kunjungan)->format('Y-m-d') }}" class="text-[10px] bg-white border border-gray-200 rounded-lg px-2 py-1">
                            <button type="submit" class="text-[10px] px-2 py-1 bg-emerald-50 text-emerald-600 rounded-lg">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400">
            <i class="fa-solid fa-hands-praying text-3xl mb-2 block"></i>
            <span class="text-sm">Belum ada permohonan</span>
        </div>
        @endforelse
        @if($permohonan->hasPages())
        <div class="pt-2">
            {{ $permohonan->links() }}
        </div>
        @endif
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Kode</th>
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Pasien</th>
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Agama</th>
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Ruangan</th>
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Asal Rohaniawan</th>
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Jadwal Kunjungan</th>
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2.5 font-semibold text-gray-500 text-[11px] uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($permohonan as $p)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-2.5 text-gray-600 font-mono text-[11px]">{{ $p->kode_permohonan }}</td>
                        <td class="px-4 py-2.5">
                            <div class="font-medium text-gray-700">{{ $p->nama_pasien }}</div>
                            <div class="text-[11px] text-gray-400">{{ $p->no_hp }}</div>
                        </td>
                        <td class="px-4 py-2.5 text-gray-600">{{ $p->agama }}</td>
                        <td class="px-4 py-2.5 text-gray-600">{{ $p->unit->nama ?? '-' }}@if($p->room) <span class="text-[11px] text-gray-400">({{ $p->room->name }})</span>@endif</td>
                        <td class="px-4 py-2.5 text-gray-600">{{ $p->asal_rohaniawan }}</td>
                        <td class="px-4 py-2.5 text-gray-600 text-[11px]">
                            @if($p->jadwal_kunjungan)
                            {{ $p->jadwal_kunjungan->isoFormat('DD MMM YY HH:mm') }} WIB
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="text-[10px] inline-flex px-2.5 py-1 rounded-full {{ $p->status_badge['class'] }}">{{ $p->status_badge['label'] }}</span>
                        </td>
                        <td class="px-4 py-2.5 flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.bimbingan-rohani.status', $p) }}">
                                @csrf
                                <select name="status" onchange="if(confirm('Ubah status permohonan?')) this.form.submit()" class="text-[11px] bg-white border border-gray-200 rounded-lg px-2 py-1 focus:ring-emerald-500 focus:border-emerald-500">
                                    @foreach(['Pending','Diproses','Selesai','Dibatalkan'] as $s)
                                    <option value="{{ $s }}" {{ $p->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <form method="POST" action="{{ route('admin.bimbingan-rohani.jadwal', $p) }}" class="flex items-center gap-1.5">
                                @csrf
                                <input type="date" name="jadwal_kunjungan" value="{{ optional($p->jadwal_kunjungan)->format('Y-m-d') }}" class="text-[11px] bg-white border border-gray-200 rounded-lg px-2 py-1 focus:ring-emerald-500 focus:border-emerald-500">
                                <button type="submit" class="text-[11px] px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100">Ubah Jadwal</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-gray-400">
                            <i class="fa-solid fa-hands-praying text-2xl mb-2 block"></i>
                            Belum ada permohonan bimbingan rohani
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($permohonan->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $permohonan->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
