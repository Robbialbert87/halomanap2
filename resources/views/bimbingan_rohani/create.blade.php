@extends('layouts.app')

@section('title', 'Layanan Bimbingan Rohani - Halo MANAP')

@section('content')
<div class="bg-[#F3F4F6] min-h-screen">

    {{-- DESKTOP HEADER --}}
    <header class="hidden md:block bg-white/70 backdrop-blur-xl sticky top-0 z-50 border-b border-white/30" style="background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.5) 100%); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 hover:opacity-80 transition-opacity">
                <picture>
                    <source srcset="{{ asset('assets/images/halomanaplogo.webp') }}" type="image/webp">
                    <img src="{{ asset('assets/images/halomanaplogo.png') }}" alt="Halo MANAP" class="w-8 h-8 object-contain">
                </picture>
                <div>
                    <span class="font-heading font-bold text-lg text-blue-800 leading-tight">Halo <span class="text-green-600">MANAP</span></span>
                    <p class="text-[8px] text-gray-400 leading-none -mt-0.5">RSUD H. Abdul Manap</p>
                </div>
            </a>
            <a href="/" class="text-sm font-medium text-gray-400 hover:text-blue-600 flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>
    </header>

    {{-- MOBILE HEADER --}}
    <header class="md:hidden bg-white/70 backdrop-blur-xl sticky top-0 z-50 border-b border-white/30" style="background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.5) 100%); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 hover:opacity-80 transition-opacity">
                <picture>
                    <source srcset="{{ asset('assets/images/halomanaplogo.webp') }}" type="image/webp">
                    <img src="{{ asset('assets/images/halomanaplogo.png') }}" alt="Halo MANAP" class="w-8 h-8 object-contain">
                </picture>
                <div>
                    <span class="font-bold text-lg text-blue-800 leading-tight">Halo <span class="text-green-600">MANAP</span></span>
                    <p class="text-[8px] text-gray-400 leading-none -mt-0.5">RSUD H. Abdul Manap</p>
                </div>
            </a>
        </div>
    </header>

    <div class="max-w-5xl mx-auto px-4 pt-5 pb-28">

        {{-- HERO BANNER --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-5 lg:p-8 shadow-sm border border-white/30 mb-4 lg:mb-6" style="background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.5) 100%);">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <span class="w-14 h-14 lg:w-20 lg:h-20 rounded-2xl lg:rounded-3xl bg-gradient-to-br from-teal-400 to-emerald-600 flex items-center justify-center shadow-md shadow-emerald-200/50 flex-shrink-0">
                    <i class="fa-solid fa-hands-praying text-white text-2xl lg:text-4xl"></i>
                </span>
                <div class="flex-1 text-center md:text-left">
                    <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] lg:text-xs font-bold mb-2 uppercase tracking-wider">
                        <i class="fa-solid fa-hands-praying"></i> Layanan Khusus Pendampingan Batin & Doa
                    </span>
                    <h1 class="text-lg lg:text-2xl font-bold text-gray-800 leading-tight mt-1 font-heading">Layanan Bimbingan Rohani</h1>
                    <p class="text-sm lg:text-base text-emerald-700 font-semibold mt-0.5">Kami Siap Membantu Anda Merasa Lebih Tenang</p>
                    <p class="text-xs lg:text-sm text-gray-500 leading-relaxed mt-2">
                        Kami memahami masa perawatan medis seringkali menghadirkan rasa cemas dan kelelahan emosional.
                        RSUD H. Abdul Manap menyediakan layanan bimbingan rohani yang <span class="font-semibold text-gray-600">inklusif, sukarela, dan menghormati keyakinan</span> Anda maupun keluarga.
                    </p>
                </div>
            </div>

            {{-- Keunggulan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5">
                <div class="bg-emerald-50/70 rounded-xl p-3.5 border border-emerald-100 flex items-start gap-2.5">
                    <i class="fa-solid fa-user-group text-emerald-600 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-gray-700">Untuk Siapa Saja</p>
                        <p class="text-[11px] text-gray-500 leading-snug">Pasien rawat inap & keluarga, tanpa biaya tambahan.</p>
                    </div>
                </div>
                <div class="bg-blue-50/70 rounded-xl p-3.5 border border-blue-100 flex items-start gap-2.5">
                    <i class="fa-solid fa-scale-balanced text-blue-600 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-gray-700">Lintas Agama</p>
                        <p class="text-[11px] text-gray-500 leading-snug">Islam, Kristen Protestan, Katolik, Hindu, Buddha.</p>
                    </div>
                </div>
                <div class="bg-violet-50/70 rounded-xl p-3.5 border border-violet-100 flex items-start gap-2.5">
                    <i class="fa-solid fa-shield-halved text-violet-600 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-gray-700">Privasi Terjaga</p>
                        <p class="text-[11px] text-gray-500 leading-snug">Ditangani secara etis, penuh empati, dan rahasia.</p>
                    </div>
                </div>
            </div>

            {{-- Ketersediaan pembimbing --}}
            <div class="mt-5 pt-4 border-t border-gray-100">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2.5">Ketersediaan Pembimbing Rohani Resmi</p>
                <div class="flex flex-wrap gap-2">
                    @forelse(array_keys($jadwalPerAgama->toArray()) as $agamaChip)
                    <span class="inline-flex items-center gap-1.5 bg-white/80 border border-emerald-100 text-emerald-700 text-[11px] font-semibold px-3 py-1.5 rounded-full shadow-sm">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-[10px]"></i> {{ $agamaChip }}
                    </span>
                    @empty
                    <span class="inline-flex items-center gap-1.5 bg-white/80 border border-gray-100 text-gray-500 text-[11px] font-semibold px-3 py-1.5 rounded-full shadow-sm">
                        <i class="fa-regular fa-clock text-gray-400 text-[10px]"></i> Jadwal sedang diperbarui
                    </span>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- FORM --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-white/30 overflow-hidden" style="background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.5) 100%);">
            <div class="border-b border-white/30 px-5 lg:px-6 py-4">
                <h2 class="text-base lg:text-xl font-heading font-bold text-gray-800 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shadow-md shadow-blue-200/50">
                        <i class="fa-regular fa-pen-to-square text-white text-xs"></i>
                    </span> Form Permintaan Bimbingan Rohani
                </h2>
                <p class="text-[11px] text-gray-400 mt-1.5">Semua kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>
            </div>

            <form method="POST" action="{{ route('bimbingan-rohani.store') }}" class="px-5 lg:px-6 py-5">
                @csrf

                @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                    <p class="text-xs font-semibold text-red-600 mb-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> Mohon periksa kembali:</p>
                    <ul class="list-disc list-inside text-[11px] text-red-500 space-y-0.5">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    {{-- Nama pasien --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap Pasien <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pasien" value="{{ old('nama_pasien') }}" placeholder="Nama pasien"
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                    </div>

                    {{-- Tanggal lahir --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Lahir Pasien</label>
                        <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}"
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                    </div>

                    {{-- Unit pelayanan + ruangan --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Unit Pelayanan <span class="text-red-500">*</span></label>
                        <select name="unit_id" id="unit_id" required
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                            <option value="">-- Pilih Unit --</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                {{ $unit->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Ruangan <span class="text-red-500">*</span></label>
                        <select name="room_id" id="room_id" required
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                            <option value="">-- Pilih Unit dahulu --</option>
                        </select>
                    </div>

                    {{-- Agama --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Agama <span class="text-red-500">*</span></label>
                        <select name="agama" id="agamaSelect"
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                            <option value="">-- Pilih Agama --</option>
                            @php
                                $agamaOptions = !empty($agamaList) ? $agamaList : ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu', 'Lainnya'];
                            @endphp
                            @foreach($agamaOptions as $agama)
                            <option value="{{ $agama }}" {{ old('agama') == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nama pemohon --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Pemohon <span class="text-gray-300 font-normal">(diisi jika diwakilkan keluarga)</span></label>
                        <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}" placeholder="Nama keluarga / pemohon"
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                    </div>

                    {{-- Hubungan --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Hubungan dengan Pasien</label>
                        <select name="hubungan_pasien"
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                            <option value="">-- Pilih Hubungan --</option>
                            @foreach(['Diri Sendiri', 'Suami/Istri', 'Anak', 'Orang Tua', 'Saudara', 'Lainnya'] as $hub)
                            <option value="{{ $hub }}" {{ old('hubungan_pasien') == $hub ? 'selected' : '' }}>{{ $hub }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- No HP --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor Telepon Aktif (WhatsApp) <span class="text-red-500">*</span></label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                            class="w-full bg-white/70 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                        <p class="text-[10px] text-gray-400 mt-1">Notifikasi & pengingat kunjungan dikirim ke nomor ini.</p>
                    </div>

                </div>

                {{-- Pemilih Jadwal (dari database, per agama) --}}
                <div class="mt-5 bg-emerald-50/60 border border-emerald-100 rounded-2xl p-4">
                    <div class="flex items-start justify-between gap-3 mb-1.5">
                        <div>
                            <label class="block text-xs font-semibold text-emerald-800">Jadwal Kunjungan yang Diinginkan <span class="text-gray-400 font-normal">(opsional)</span></label>
                            <p class="text-[10px] text-emerald-700/70 mt-0.5">Pilih agama terlebih dahulu, lalu pilih slot jadwal yang tersedia.</p>
                        </div>
                        <span id="jadwalCount" class="hidden shrink-0 bg-white border border-emerald-200 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded-full"></span>
                    </div>

                    <div id="jadwalEmpty" class="text-[11px] text-gray-500 bg-white/70 border border-dashed border-emerald-200 rounded-xl px-3 py-3 text-center">
                        <i class="fa-regular fa-hand-point-up mr-1 text-emerald-400"></i> Pilih agama Anda untuk melihat jadwal yang tersedia.
                    </div>

                    <div id="jadwalGrid" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2"></div>

                    <input type="hidden" name="jadwal_id" id="jadwalIdInput" value="{{ old('jadwal_id') }}">
                    <input type="hidden" name="jadwal_hari" id="jadwalHariInput" value="{{ old('jadwal_hari') }}">

                    <p class="text-[10px] text-emerald-700/60 mt-2.5">
                        <i class="fa-solid fa-circle-info mr-1"></i> Jika tidak memilih, jadwal kunjungan akan ditentukan otomatis sesuai jadwal rohaniawan agama Anda.
                    </p>
                </div>

                {{-- Jenis layanan --}}
                <div class="mt-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Jenis Layanan <span class="text-red-500">*</span> <span class="text-gray-300 font-normal">(boleh pilih lebih dari satu)</span></label>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2">
                        @foreach(['Ibadah Rutin', 'Doa Khusus', 'Ritual Keagamaan', 'Masa Kritis'] as $layanan)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="jenis_layanan[]" value="{{ $layanan }}" class="peer sr-only"
                                {{ in_array($layanan, old('jenis_layanan', [])) ? 'checked' : '' }}>
                            <div class="border border-gray-200 rounded-xl px-3 py-2.5 text-xs text-center font-medium text-gray-500 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition-all">
                                {{ $layanan }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full mt-6 bg-gradient-to-br from-emerald-500 to-emerald-700 text-white font-semibold rounded-xl px-5 py-3.5 text-sm shadow-md shadow-emerald-200/50 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Permintaan Bimbingan Rohani
                </button>
            </form>
        </div>

        {{-- Footer note --}}
        <div class="text-center mt-5">
            <p class="text-[11px] text-gray-400 leading-relaxed">
                Layanan ini bersifat sukarela dan tanpa biaya tambahan.<br>
                Setiap permintaan ditangani dengan etis serta menjaga kerahasiaan pasien.
            </p>
        </div>
    </div>

    {{-- BOTTOM NAV MOBILE --}}
    <nav class="md:hidden fixed bottom-3 left-3 right-3 bg-white/70 backdrop-blur-xl border border-white/30 rounded-2xl flex justify-around items-center px-2 pt-1.5 pb-5 z-50 shadow-[0_-4px_30px_rgba(0,0,0,0.08)]" style="background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.5) 100%); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
        <a href="/" class="flex flex-col items-center gap-0.5 w-14 py-1 {{ request()->is('/') ? 'text-blue-600' : 'text-gray-400' }}">
            <i class="fa-solid fa-house text-xl"></i>
            <span class="text-[9px] {{ request()->is('/') ? 'font-semibold' : 'font-medium' }}">Beranda</span>
        </a>
        <a href="{{ route('pengaduan.track') }}" class="flex flex-col items-center gap-0.5 w-14 py-1 {{ request()->is('lacak*') ? 'text-blue-600' : 'text-gray-400' }}">
            <i class="fa-solid fa-magnifying-glass text-xl"></i>
            <span class="text-[9px] {{ request()->is('lacak*') ? 'font-semibold' : 'font-medium' }}">Cek Status</span>
        </a>
        <div class="relative w-14 flex flex-col items-center">
            <a href="/pengaduan/buat" class="absolute -top-7 w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-full flex items-center justify-center shadow-lg shadow-blue-500/40 border-[3px] border-white active:scale-90 transition-transform">
                <i class="fa-solid fa-plus text-xl"></i>
            </a>
            <span class="text-[9px] font-medium {{ request()->is('pengaduan/buat*') ? 'text-blue-600 font-semibold' : 'text-gray-400' }} mt-6 text-center leading-tight">Buat<br>Laporan</span>
        </div>
        <a href="https://skm.go.id/share/instansi/cf0fe4fb-d51e-40e0-a3e7-4b6fbb5918b8/2" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-0.5 w-14 py-1 text-gray-400">
            <i class="fa-solid fa-square-poll-vertical text-xl"></i>
            <span class="text-[9px] font-medium">Survei</span>
        </a>
        <a href="{{ route('bimbingan-rohani.create') }}" class="flex flex-col items-center gap-0.5 w-14 py-1 {{ request()->is('bimbingan-rohani*') ? 'text-emerald-600' : 'text-gray-400' }}">
            <i class="fa-solid fa-hands-praying text-xl"></i>
            <span class="text-[9px] {{ request()->is('bimbingan-rohani*') ? 'font-semibold' : 'font-medium' }}">Rohani</span>
        </a>
    </nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /* ---- Cascade: Unit -> Ruangan (seperti halaman pengaduan) ---- */
    var roomsByUnit = @json($rooms);
    var oldRoomId = '{{ old('room_id') }}';
    var unitSelect = document.getElementById('unit_id');
    var roomSelect = document.getElementById('room_id');

    if (unitSelect && roomSelect) {
        function updateRooms() {
            var uid = unitSelect.value;
            roomSelect.innerHTML = '<option value="">-- Pilih Ruangan --</option>';
            if (uid && roomsByUnit[uid]) {
                roomsByUnit[uid].forEach(function (room) {
                    var opt = document.createElement('option');
                    opt.value = room.id;
                    opt.textContent = room.name;
                    if (String(room.id) === String(oldRoomId)) opt.selected = true;
                    roomSelect.appendChild(opt);
                });
            } else {
                roomSelect.innerHTML = '<option value="">-- Pilih Unit dahulu --</option>';
            }
        }

        unitSelect.addEventListener('change', updateRooms);
        if (unitSelect.value) updateRooms();
    }

    /* ---- Pemilih jadwal dinamis, satu kartu per hari (dari $jadwalPerAgama) ---- */
    var jadwalData = @json($jadwalPerAgama->toArray());
    var agamaSelect = document.getElementById('agamaSelect');
    var jadwalGrid = document.getElementById('jadwalGrid');
    var jadwalEmpty = document.getElementById('jadwalEmpty');
    var jadwalIdInput = document.getElementById('jadwalIdInput');
    var jadwalHariInput = document.getElementById('jadwalHariInput');
    var jadwalCount = document.getElementById('jadwalCount');
    if (!agamaSelect || !jadwalGrid) return;

    function setSelected(id, hari) {
        jadwalIdInput.value = id ? String(id) : '';
        jadwalHariInput.value = hari ? String(hari) : '';
    }

    function paintCards() {
        var key = jadwalIdInput.value + '-' + jadwalHariInput.value;
        Array.prototype.forEach.call(jadwalGrid.querySelectorAll('.jadwal-card'), function (box) {
            var on = box.dataset.key === key;
            box.classList.toggle('border-emerald-500', on);
            box.classList.toggle('ring-1', on);
            box.classList.toggle('ring-emerald-400', on);
            box.classList.toggle('bg-emerald-50', on);
            box.classList.toggle('border-emerald-100', !on);
            box.classList.toggle('bg-white/80', !on);
            var radio = box.parentElement.querySelector('input');
            if (radio) { radio.checked = on; }
        });
    }

    function renderJadwal() {
        var agama = agamaSelect.value;
        var slots = jadwalData[agama] || [];
        jadwalGrid.innerHTML = '';

        if (!agama) {
            jadwalGrid.classList.add('hidden');
            jadwalEmpty.classList.remove('hidden');
            jadwalEmpty.innerHTML = '<i class="fa-regular fa-hand-point-up mr-1 text-emerald-400"></i> Pilih agama Anda untuk melihat jadwal yang tersedia.';
            jadwalCount.classList.add('hidden');
            setSelected('', '');
            return;
        }

        if (!slots.length) {
            jadwalGrid.classList.add('hidden');
            jadwalEmpty.classList.remove('hidden');
            jadwalEmpty.innerHTML = '<i class="fa-regular fa-clock mr-1 text-emerald-400"></i> Belum ada jadwal tetap untuk <strong>' + agama + '</strong>. Jadwal akan ditentukan on-call oleh rumah sakit.';
            jadwalCount.classList.add('hidden');
            setSelected('', '');
            return;
        }

        // Buang pilihan lama bila tidak lagi valid untuk agama ini
        var key = jadwalIdInput.value + '-' + jadwalHariInput.value;
        var stillValid = slots.some(function (s) { return (s.jadwal_id + '-' + s.hari) === key; });
        if (!stillValid) { setSelected('', ''); }

        jadwalEmpty.classList.add('hidden');
        jadwalGrid.classList.remove('hidden');
        jadwalCount.classList.remove('hidden');
        jadwalCount.textContent = slots.length + ' pilihan hari';

        slots.forEach(function (slot) {
            var cardKey = slot.jadwal_id + '-' + slot.hari;
            var label = document.createElement('label');
            label.className = 'cursor-pointer block';
            label.innerHTML =
                '<input type="radio" name="jadwal_pick" value="' + cardKey + '" class="peer sr-only">' +
                '<div class="jadwal-card bg-white/80 border border-emerald-100 rounded-xl px-3.5 py-3 flex items-center gap-3 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:ring-1 peer-checked:ring-emerald-400 transition-all" data-key="' + cardKey + '">' +
                    '<span class="w-9 h-9 shrink-0 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 text-white flex items-center justify-center shadow-sm">' +
                        '<i class="fa-regular fa-calendar-days text-xs"></i>' +
                    '</span>' +
                    '<span class="min-w-0">' +
                        '<span class="block text-xs font-bold text-gray-700 leading-tight">' + slot.hari_label + '</span>' +
                        '<span class="block text-[11px] text-emerald-700 font-semibold mt-0.5">' + slot.jam + '</span>' +
                    '</span>' +
                '</div>';
            var radio = label.querySelector('input');
            radio.addEventListener('change', function () {
                setSelected(slot.jadwal_id, slot.hari);
                paintCards();
            });
            jadwalGrid.appendChild(label);
        });

        paintCards();
    }

    agamaSelect.addEventListener('change', function () {
        setSelected('', '');
        renderJadwal();
    });
    renderJadwal();
});
</script>
@endsection
