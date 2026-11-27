@extends('layouts.admin')

@section('title', 'Detail Permohonan ' . $bimbinganRohani->kode_permohonan . ' - Admin')

@section('admin_content')
<div class="animate-fadeInUp">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 font-heading">Detail Permohonan Bimbingan Rohani</h1>
            <p class="text-sm text-gray-400 mt-1 font-mono">{{ $bimbinganRohani->kode_permohonan }}</p>
        </div>
        <a href="{{ route('admin.bimbingan-rohani.index') }}" class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-4 border border-green-200 flex items-center gap-2">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-4 border border-red-200 flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h2 class="font-semibold text-gray-700 mb-4">Informasi Permohonan</h2>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                    <div><dt class="text-gray-400 text-xs">Kode</dt><dd class="font-mono font-semibold">{{ $bimbinganRohani->kode_permohonan }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Status</dt><dd>
                        <span class="text-[10px] inline-flex px-2.5 py-1 rounded-full {{ $bimbinganRohani->status_badge['class'] }}">{{ $bimbinganRohani->status_badge['label'] }}</span>
                    </dd></div>
                    <div><dt class="text-gray-400 text-xs">Nama Pasien</dt><dd>{{ $bimbinganRohani->nama_pasien }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">No. HP</dt><dd>{{ $bimbinganRohani->no_hp }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Agama</dt><dd>{{ $bimbinganRohani->agama }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Unit / Ruangan</dt><dd>{{ $bimbinganRohani->unit->nama ?? '-' }}@if($bimbinganRohani->room) ({{ $bimbinganRohani->room->name }})@endif</dd></div>
                    <div><dt class="text-gray-400 text-xs">Asal Rohaniawan</dt><dd>{{ $bimbinganRohani->asal_rohaniawan }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Jadwal Kunjungan</dt><dd>{{ $bimbinganRohani->jadwal_kunjungan ? $bimbinganRohani->jadwal_kunjungan->isoFormat('DD MMM YYYY HH:mm') . ' WIB' : '-' }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Dibuat</dt><dd>{{ $bimbinganRohani->created_at->format('d M Y H:i') }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Nama Pemohon</dt><dd>{{ $bimbinganRohani->nama_pemohon ?: '-' }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Hubungan Pasien</dt><dd>{{ $bimbinganRohani->hubungan_pasien ?: '-' }}</dd></div>
                    <div><dt class="text-gray-400 text-xs">Jenis Layanan</dt><dd>{{ is_array($bimbinganRohani->jenis_layanan) ? implode(', ', $bimbinganRohani->jenis_layanan) : $bimbinganRohani->jenis_layanan }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h2 class="font-semibold text-gray-700 mb-4">Riwayat Status</h2>
                @if($bimbinganRohani->histories->count())
                <ul class="space-y-3">
                    @foreach($bimbinganRohani->histories as $h)
                    <li class="text-sm border-l-2 border-emerald-200 pl-3">
                        <div class="text-xs text-gray-400">{{ $h->created_at->format('d M Y H:i') }} @if($h->user) · {{ $h->user->name ?? $h->user->nama ?? '-' }}@endif</div>
                        <div class="font-medium text-gray-700">{{ $h->old_status ?: '-' }} → {{ $h->new_status }}</div>
                        @if($h->notes)<div class="text-xs text-gray-500 mt-0.5">{{ $h->notes }}</div>@endif
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-sm text-gray-400">Belum ada riwayat.</p>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            @if($bimbinganRohani->status === 'Pending' && (auth()->user()?->hasRole('Admin Rohani') || auth()->user()?->hasRole('Super Admin')))
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-3">
                <h2 class="font-semibold text-gray-700 mb-2">Verifikasi</h2>
                <form method="POST" action="{{ route('admin.bimbingan-rohani.verify', $bimbinganRohani) }}">
                    @csrf
                    <textarea name="notes" rows="2" placeholder="Catatan (opsional)" class="w-full text-xs border border-gray-200 rounded-lg px-2 py-1.5 mb-2"></textarea>
                    <button type="submit" onclick="return confirm('Verifikasi permohonan ini?')" class="w-full text-xs px-3 py-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100">Verifikasi (→ Diproses)</button>
                </form>
                <form method="POST" action="{{ route('admin.bimbingan-rohani.reject', $bimbinganRohani) }}">
                    @csrf
                    <textarea name="notes" rows="2" placeholder="Alasan penolakan (opsional)" class="w-full text-xs border border-gray-200 rounded-lg px-2 py-1.5 mb-2"></textarea>
                    <button type="submit" onclick="return confirm('Tolak permohonan ini?')" class="w-full text-xs px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100">Tolak (→ Dibatalkan)</button>
                </form>
            </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-2">
                <h2 class="font-semibold text-gray-700 mb-2">Ubah Jadwal</h2>
                <form method="POST" action="{{ route('admin.bimbingan-rohani.jadwal', $bimbinganRohani) }}" class="flex items-center gap-1.5">
                    @csrf
                    <input type="date" name="jadwal_kunjungan" value="{{ optional($bimbinganRohani->jadwal_kunjungan)->format('Y-m-d') }}" class="text-xs bg-white border border-gray-200 rounded-lg px-2 py-1.5 flex-1">
                    <button type="submit" class="text-xs px-2.5 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg">Simpan</button>
                </form>
                <form method="POST" action="{{ route('admin.bimbingan-rohani.status', $bimbinganRohani) }}" class="mt-2">
                    @csrf
                    <select name="status" onchange="if(confirm('Ubah status?')) this.form.submit()" class="w-full text-xs bg-white border border-gray-200 rounded-lg px-2 py-1.5">
                        @foreach(['Pending','Diproses','Selesai','Dibatalkan'] as $s)
                        <option value="{{ $s }}" {{ $bimbinganRohani->status === $s ? 'selected' : '' }}>{{ $s === 'Pending' ? 'Menunggu' : $s }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <form method="POST" action="{{ route('admin.bimbingan-rohani.destroy', $bimbinganRohani) }}" onsubmit="return confirm('Hapus permohonan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full text-xs px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100">Hapus Permohonan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection