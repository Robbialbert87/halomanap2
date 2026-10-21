@extends('layouts.app')

@section('title', 'Panduan Memberikan Ulasan - Halo MANAP')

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
            <a href="/" class="text-xs font-medium text-gray-400 hover:text-blue-600 flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>
    </header>

    <div class="max-w-3xl mx-auto px-4 pt-5 pb-28">

        {{-- HERO --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-5 lg:p-8 shadow-sm border border-white/30 mb-4 lg:mb-6" style="background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.5) 100%);">
            <div class="flex flex-col items-center text-center gap-3">
                <span class="w-16 h-16 lg:w-20 lg:h-20 rounded-2xl lg:rounded-3xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-md shadow-amber-200/50">
                    <i class="fa-brands fa-google text-white text-2xl lg:text-4xl"></i>
                </span>
                <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full bg-amber-100 text-amber-700 text-[10px] lg:text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-star"></i> Google Review
                </span>
                <h1 class="text-lg lg:text-2xl font-bold text-gray-800 leading-tight font-heading">
                    Panduan Memberikan Ulasan RSUD H. Abdul Manap Jambi
                </h1>
                <p class="text-xs lg:text-sm text-gray-500 leading-relaxed max-w-xl">
                    Terima kasih telah mempercayakan pelayanan kesehatan Anda kepada kami.
                    Masukan dan ulasan Anda sangat berharga bagi kami untuk terus meningkatkan kualitas pelayanan.
                </p>
            </div>
        </div>

        {{-- LANGKAH-LANGKAH --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-5 lg:p-6 shadow-sm border border-white/30 mb-4" style="background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.5) 100%);">
            <h2 class="text-sm lg:text-base font-heading font-bold text-gray-800 mb-4 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-md shadow-amber-200/50 flex-shrink-0">
                    <i class="fa-solid fa-list-check text-white text-sm"></i>
                </span>
                Langkah-langkah Pengisian
            </h2>

            <div class="space-y-3">
                {{-- Step 1 --}}
                <div class="flex items-start gap-3 bg-white/70 rounded-xl p-4 border border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-sm">1</span>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">Buka Halaman</p>
                        <p class="text-xs text-gray-500 leading-relaxed mt-0.5">
                            Klik tombol di bawah ini untuk langsung menuju halaman ulasan kami.
                        </p>
                    </div>
                </div>

                {{-- Step 2 --}}
                <div class="flex items-start gap-3 bg-white/70 rounded-xl p-4 border border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-sm">2</span>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">Pilih Ulasan / Tulis Ulasan</p>
                        <p class="text-xs text-gray-500 leading-relaxed mt-0.5">
                            Pilih opsi untuk menulis ulasan pada halaman yang terbuka.
                        </p>
                    </div>
                </div>

                {{-- Step 3 --}}
                <div class="flex items-start gap-3 bg-white/70 rounded-xl p-4 border border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-sm">3</span>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">Beri Jumlah Bintang (Rating)</p>
                        <p class="text-xs text-gray-500 leading-relaxed mt-0.5">
                            Ketuk jumlah bintang (1 sampai 5) sesuai dengan tingkat kepuasan Anda terhadap pelayanan kami.
                        </p>
                        <div class="flex items-center gap-1 mt-2 text-amber-400 text-sm">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <span class="text-[11px] text-gray-400 ml-1">1 – 5 bintang</span>
                        </div>
                    </div>
                </div>

                {{-- Step 4 --}}
                <div class="flex items-start gap-3 bg-white/70 rounded-xl p-4 border border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-sm">4</span>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">Tuliskan Pengalaman Anda</p>
                        <p class="text-xs text-gray-500 leading-relaxed mt-0.5">
                            Pada kolom "Berikan pengalaman Anda", ketik ulasan atau pesan dan kesan Anda selama
                            berobat/berkunjung ke RSUD H. Abdul Manap Jambi (misalnya terkait pelayanan, kebersihan,
                            atau keramahan petugas).
                        </p>
                    </div>
                </div>

                {{-- Step 5 --}}
                <div class="flex items-start gap-3 bg-white/70 rounded-xl p-4 border border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-sm">5</span>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">Tambahkan Foto (Opsional)</p>
                        <p class="text-xs text-gray-500 leading-relaxed mt-0.5">
                            Jika ingin, Anda juga bisa mengetuk fitur tambah foto untuk menyertakan gambar pendukung.
                        </p>
                    </div>
                </div>

                {{-- Step 6 --}}
                <div class="flex items-start gap-3 bg-white/70 rounded-xl p-4 border border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-sm">6</span>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">Kirim Ulasan</p>
                        <p class="text-xs text-gray-500 leading-relaxed mt-0.5">
                            Terakhir, ketuk tombol "Posting" di bagian sudut untuk mengirim ulasan Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOMBOL CTA --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-5 lg:p-6 shadow-sm border border-white/30 text-center" style="background: linear-gradient(135deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.5) 100%);">
            <a href="https://www.google.com/search?q=rsud+h.+abdul+manap+jambi+ulasan" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center justify-center gap-2 w-full lg:w-auto bg-gradient-to-br from-amber-400 to-amber-600 hover:from-amber-500 hover:to-amber-700 text-white font-bold px-6 lg:px-10 py-4 rounded-2xl transition-all shadow-lg shadow-amber-200/50 hover:shadow-xl active:scale-[0.98]">
                <i class="fa-solid fa-star"></i> Klik di Sini untuk Memberikan Ulasan Sekarang
            </a>

            <p class="text-[11px] lg:text-xs text-gray-400 leading-relaxed mt-4">
                <i class="fa-solid fa-circle-info text-amber-500 mr-1"></i>
                <span class="font-semibold text-gray-500">Catatan:</span> Anda mungkin akan diminta masuk (sign-in) terlebih dahulu
                menggunakan akun Google Anda jika belum login di perangkat HP Anda.
            </p>
        </div>

    </div>
</div>
@endsection
