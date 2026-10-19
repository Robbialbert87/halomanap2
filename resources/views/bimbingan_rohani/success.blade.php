@extends('layouts.app')

@section('title', 'Permohonan Bimbingan Rohani Berhasil - Halo MANAP')

@section('content')
<div class="bg-[#F3F4F6] min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xl w-full">
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-white/30 p-8 md:p-12 text-center" style="background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.5) 100%);">

            <!-- Success Icon -->
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mx-auto mb-5 shadow-md shadow-emerald-200/50">
                <i class="fa-solid fa-check text-4xl text-white"></i>
            </div>

            <h1 class="font-heading text-2xl md:text-3xl font-bold text-gray-800 mb-3">
                Permohonan Bimbingan Rohani Berhasil
            </h1>

            <p class="text-gray-500 text-sm mb-6 leading-relaxed">
                Permintaan Anda telah diterima. Petugas rohani akan menghubungi Anda sesuai jadwal yang telah ditentukan.
            </p>

            <div class="bg-emerald-50/80 backdrop-blur-sm border border-emerald-100 rounded-2xl p-6 mb-5 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 text-emerald-100">
                    <i class="fa-solid fa-hands-praying text-8xl"></i>
                </div>
                <div class="relative z-10">
                    <p class="text-xs text-emerald-600 font-semibold mb-2 uppercase tracking-widest">Kode Permohonan</p>
                    <span id="kodePermohonan" class="text-3xl md:text-4xl font-black text-emerald-900 font-mono tracking-wider">
                        {{ $permohonan->kode_permohonan }}
                    </span>
                    <p class="text-[11px] text-emerald-600 mt-3">
                        Simpan kode ini untuk referensi permohonan Anda.
                    </p>
                </div>
            </div>

            {{-- Jadwal kunjungan --}}
            @if($permohonan->jadwal_kunjungan)
            <div class="bg-white/80 border border-gray-200 rounded-2xl p-5 mb-6 text-left">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-sm flex-shrink-0">
                        <i class="fa-regular fa-calendar-days text-white text-sm"></i>
                    </span>
                    <div class="flex-1">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Jadwal Kunjungan</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $permohonan->jadwal_kunjungan->isoFormat('dddd, D MMMM YYYY') }} • {{ $permohonan->jadwal_kunjungan->format('H:i') }} WIB
                        </p>
                        <p class="text-[11px] text-gray-500 mt-1 leading-snug">
                            Pengingat WhatsApp akan dikirimkan 30 menit sebelum jadwal kunjungan ke nomor yang Anda masukkan.
                        </p>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-6">
                <p class="text-xs text-blue-700">
                    <i class="fa-solid fa-info-circle mr-1"></i>
                    Agama yang dipilih (Hindu / On-Call atau tanpa jadwal tetap) akan dikonfirmasi oleh petugas rohani.
                </p>
            </div>
            @endif

            <div class="flex flex-col gap-3">
                <div class="grid grid-cols-2 gap-3">
                    <button onclick="copyKode()"
                        class="bg-white/80 backdrop-blur-sm border border-gray-200 hover:border-emerald-300 text-gray-700 font-semibold rounded-xl text-sm px-5 py-3.5 transition-all flex items-center justify-center gap-2 active:scale-[0.98]">
                        <i class="fa-regular fa-copy text-emerald-500"></i> Salin Kode
                    </button>
                    <a href="{{ route('bimbingan-rohani.create') }}"
                        class="bg-white/80 backdrop-blur-sm border border-gray-200 hover:border-emerald-300 text-gray-700 font-semibold rounded-xl text-sm px-5 py-3.5 transition-all flex items-center justify-center gap-2 active:scale-[0.98]">
                        <i class="fa-solid fa-plus text-gray-500"></i> Permohonan Baru
                    </a>
                </div>
                <a href="/"
                    class="bg-gradient-to-br from-emerald-500 to-emerald-700 hover:from-emerald-600 hover:to-emerald-800 text-white font-semibold rounded-xl text-sm px-5 py-3.5 transition-all shadow-sm shadow-emerald-200/50 flex items-center justify-center gap-2 active:scale-[0.98]">
                    <i class="fa-solid fa-house"></i> Kembali ke Beranda
                </a>
            </div>

        </div>

        <div class="mt-4 text-center">
            <p class="text-xs text-gray-400">
                Layanan bimbingan rohani ini bersifat sukarela dan tanpa biaya tambahan.
            </p>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyKode() {
        var kode = document.getElementById('kodePermohonan').innerText;
        navigator.clipboard.writeText(kode).then(function() {
            var btn = document.querySelector('button[onclick="copyKode()"]');
            var original = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Tersalin!';
            btn.classList.add('!border-emerald-400', '!text-emerald-600');
            setTimeout(function() {
                btn.innerHTML = original;
                btn.classList.remove('!border-emerald-400', '!text-emerald-600');
            }, 2000);
        });
    }
</script>
@endpush
