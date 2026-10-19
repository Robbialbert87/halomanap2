<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kontak Pembimbing Rohani Resmi
    |--------------------------------------------------------------------------
    | Daftar rohaniawan per agama. Dipakai untuk notifikasi WhatsApp saat ada
    | permohonan baru dengan asal rohaniawan "Internal RS".
    */

    'kontak' => [
        'Islam'   => ['nama' => 'Dr. Rajo Bungsu',           'telepon' => '081366060866'],
        'Kristen' => ['nama' => 'Emma Monica Siahaan, S.Th', 'telepon' => '087782983840'],
        'Katolik' => ['nama' => 'Enilia Suci Astutik, S.Ag', 'telepon' => '081278909674'],
        'Hindu'   => ['nama' => 'I Wayan Widiarta',          'telepon' => '08127442354'],
        'Buddha'  => ['nama' => 'Dwiyanti, S.Ag',            'telepon' => '081278212120'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Jadwal Layanan (untuk perhitungan otomatis jadwal kunjungan)
    |--------------------------------------------------------------------------
    | 'hari' memakai ISO day of week: 1 = Senin ... 7 = Minggu.
    | Agama tanpa slot (mis. Hindu / On-Call) memakai array kosong.
    | Jadwal kunjungan otomatis = slot terdekat pada/atau setelah permohonan.
    */

    'jadwal' => [
        'Islam' => [
            ['hari' => [1, 4], 'mulai' => '09:00', 'selesai' => '12:00'],
        ],
        'Kristen' => [
            ['hari' => [2, 3, 4], 'mulai' => '13:00', 'selesai' => '16:00'],
        ],
        'Katolik' => [
            ['hari' => [1, 2], 'mulai' => '10:00', 'selesai' => '16:00'],
            ['hari' => [3, 4], 'mulai' => '13:00', 'selesai' => '16:00'],
        ],
        'Hindu' => [], // On-Call
        'Buddha' => [
            ['hari' => [1, 2], 'mulai' => '10:00', 'selesai' => '16:00'],
            ['hari' => [3, 4], 'mulai' => '13:00', 'selesai' => '16:00'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tampilan Tabel Jadwal di Halaman Publik
    |--------------------------------------------------------------------------
    */

    'jadwal_tampilan' => [
        ['agama' => 'Islam',             'hari' => 'Senin & Kamis',                  'jam' => '09.00 – 12.00 WIB'],
        ['agama' => 'Kristen Protestan', 'hari' => 'Selasa, Rabu & Kamis',           'jam' => '13.00 – 16.00 WIB'],
        ['agama' => 'Kristen Katolik',   'hari' => 'Senin & Selasa / Rabu & Kamis',  'jam' => '10.00 – 16.00 WIB / 13.00 – 16.00 WIB'],
        ['agama' => 'Hindu',             'hari' => 'On-Call',                        'jam' => 'On-Call'],
        ['agama' => 'Buddha',            'hari' => 'Senin & Selasa / Rabu & Kamis',  'jam' => '10.00 – 16.00 WIB / 13.00 – 16.00 WIB'],
    ],

];
