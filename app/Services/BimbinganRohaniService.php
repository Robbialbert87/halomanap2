<?php

namespace App\Services;

use App\Jobs\SendWhatsAppNotification;
use App\Models\AppNotification;
use App\Models\BimbinganRohani;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BimbinganRohaniService
{
    /**
     * Hitung jadwal kunjungan berikutnya berdasarkan agama.
     * Mengembalikan Carbon datetime slot terdekat, atau null bila On-Call / tanpa jadwal.
     */
    public function nextJadwal(string $agama, ?Carbon $from = null): ?Carbon
    {
        $from  = $from ?: now();
        $slots = config("rohaniawan.jadwal.{$agama}", []);

        if (empty($slots)) {
            return null;
        }

        $best = null;

        for ($i = 0; $i <= 14; $i++) {
            $date = $from->copy()->startOfDay()->addDays($i);
            $dow  = (int) $date->dayOfWeekIso; // 1 = Senin ... 7 = Minggu

            foreach ($slots as $slot) {
                if (! in_array($dow, $slot['hari'] ?? [], true)) {
                    continue;
                }

                [$h, $m] = array_map('intval', explode(':', $slot['mulai']));
                $candidate = $date->copy()->setTime($h, $m, 0);

                if ($candidate->lte($from)) {
                    continue;
                }

                if ($best === null || $candidate->lt($best)) {
                    $best = $candidate;
                }
            }

            // Berhenti setelah menemukan slot pada hari valid paling awal.
            if ($best !== null && $best->isSameDay($date)) {
                break;
            }
        }

        return $best;
    }

    /**
     * Hitung jadwal kunjungan berikutnya dari slot DB (JadwalRohani model).
     */
    public function nextJadwalFromSlot(\App\Models\JadwalRohani $slot, ?Carbon $from = null, ?int $hari = null): ?Carbon
    {
        $from = $from ?: now();

        // Bila user memilih satu hari spesifik, batasi ke hari itu saja.
        $hariArr = $hari !== null ? [(int) $hari] : ($slot->hari ?? []);

        if (empty($hariArr)) {
            return null;
        }

        for ($i = 0; $i <= 14; $i++) {
            $date = $from->copy()->startOfDay()->addDays($i);
            $dow  = (int) $date->dayOfWeekIso;

            if (! in_array($dow, $hariArr, true)) {
                continue;
            }

            [$h, $m] = array_map('intval', explode(':', $slot->jam_mulai));
            $candidate = $date->copy()->setTime($h, $m, 0);

            if ($candidate->gt($from)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Dapatkan daftar user Kepala Ruangan untuk suatu unit.
     */
    public function kepalaRuanganUntukUnit(?int $unitId): Collection
    {
        if (empty($unitId)) {
            return collect();
        }

        return User::query()
            ->where('unit_id', $unitId)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereHas('jabatan', fn ($j) => $j->where('kategori_jabatan', 'Kepala Ruangan'))
                    ->orWhereHas('roles', fn ($r) => $r->where('name', 'Kepala Ruangan'));
            })
            ->get();
    }

    /**
     * Kirim seluruh notifikasi WhatsApp untuk permohonan baru.
     */
    public function kirimNotifikasiPermohonan(BimbinganRohani $item): void
    {
        $ruangan = $item->unit->nama ?? '-';
        $kamar   = $item->room->name ?? '-';
        $lokasi  = $ruangan . ($kamar !== '-' && $kamar !== '' ? " ({$kamar})" : '');
        $jadwal  = $item->jadwal_kunjungan
            ? $item->jadwal_kunjungan->isoFormat('dddd, D MMMM YYYY') . ' pukul ' . $item->jadwal_kunjungan->format('H:i') . ' WIB'
            : 'On-Call (menunggu konfirmasi petugas)';
        $layanan = is_array($item->jenis_layanan) ? implode(', ', $item->jenis_layanan) : '-';

        // 1) Notifikasi ke Admin Rohani (user dengan role "Admin Rohani")
        $adminRohaniUsers = User::query()
            ->where('status', 'active')
            ->role('Admin Rohani')
            ->get();

        $pesanAdminRohani = implode("\n", [
            "*PERMOHONAN BIMBINGAN ROHANI BARU (UNTUK VERIFIKASI)*",
            "─────────────────────",
            "🕌 *Agama:* {$item->agama}",
            "🧑 *Pasien:* {$item->nama_pasien}",
            "🏥 *Ruangan:* {$lokasi}",
            "📋 *Kode:* {$item->kode_permohonan}",
            "🙏 *Jenis Layanan:* {$layanan}",
            "🗓️ *Jadwal:* {$jadwal}",
            "📞 *Kontak Pemohon:* {$item->no_hp}",
            "─────────────────────",
            "_RSUD H. Abdul Manap Kota Jambi_",
        ]);

        foreach ($adminRohaniUsers as $adminRohani) {
            // In-app notification (lonceng di panel Admin Rohani)
            AppNotification::create([
                'user_id' => $adminRohani->id,
                'type'    => 'bimbingan_rohani_baru',
                'title'   => 'Permohonan Bimbingan Rohani Baru (Verifikasi)',
                'message' => "{$item->nama_pasien} memohon bimbingan rohani di ruangan {$lokasi} ({$item->kode_permohonan}).",
                'data'    => [
                    'bimbingan_kode' => $item->kode_permohonan,
                    'unit_id'        => $item->unit_id,
                    'url'            => route('admin.bimbingan-rohani.show', $item),
                ],
            ]);

            if (empty($adminRohani->phone_number)) {
                continue;
            }
            SendWhatsAppNotification::dispatchSync($adminRohani->phone_number, $pesanAdminRohani);
        }

        if ($adminRohaniUsers->isEmpty()) {
            \Illuminate\Support\Facades\Log::info('Tidak ada user aktif dengan role Admin Rohani untuk notifikasi bimbingan ' . $item->kode_permohonan);
        }
        // Laporan ke Kasubag Umum & Kabag TU
        $this->kirimLaporanKeBagianUmum($item);

        // 2) Notifikasi ke Kepala Ruangan unit terkait
        foreach ($this->kepalaRuanganUntukUnit($item->unit_id) as $kepala) {
            // In-app notification (lonceng di panel Kepala Ruangan)
            AppNotification::create([
                'user_id' => $kepala->id,
                'type'    => 'bimbingan_rohani_baru',
                'title'   => 'Permohonan Bimbingan Rohani Baru',
                'message' => "{$item->nama_pasien} memohon bimbingan rohani di ruangan {$lokasi} ({$item->kode_permohonan}).",
                'data'    => [
                    'bimbingan_kode' => $item->kode_permohonan,
                    'unit_id'        => $item->unit_id,
                ],
            ]);

            if (empty($kepala->phone_number)) {
                continue;
            }
            $pesanKepala = implode("\n", [
                "*PERMOHONAN BIMBINGAN ROHANI BARU*",
                "─────────────────────",
                "Ada permohonan bimbingan rohani di unit Anda.",
                "🧑 *Pasien:* {$item->nama_pasien}",
                "🏥 *Ruangan:* {$lokasi}",
                "🕌 *Agama:* {$item->agama}",
                "📋 *Kode:* {$item->kode_permohonan}",
                "🗓️ *Jadwal:* {$jadwal}",
                "─────────────────────",
                "_RSUD H. Abdul Manap Kota Jambi_",
            ]);
            SendWhatsAppNotification::dispatchSync($kepala->phone_number, $pesanKepala);
        }

        // 3) Konfirmasi ke pemohon
        $pesanPemohon = implode("\n", [
            "*PERMOHONAN BIMBINGAN ROHANI DITERIMA*",
            "─────────────────────",
            "📋 *Kode:* {$item->kode_permohonan}",
            "🧑 *Pasien:* {$item->nama_pasien}",
            "🏥 *Ruangan:* {$lokasi}",
            "🗓️ *Jadwal Kunjungan:* {$jadwal}",
            "",
            "Petugas rohani akan mengunjungi sesuai jadwal di atas.",
            "Mohon simpan kode permohonan Anda.",
            "─────────────────────",
            "_RSUD H. Abdul Manap Kota Jambi_",
        ]);
        SendWhatsAppNotification::dispatchSync($item->no_hp, $pesanPemohon);
    }

    /**
     * Kirim pengingat WhatsApp 30 menit sebelum jadwal kunjungan.
     * Mengembalikan jumlah reminder yang terkirim.
     */
    public function kirimReminder(): int
    {
        $now   = now();
        $batas = $now->copy()->addMinutes(30);

        $items = BimbinganRohani::with(['unit', 'room'])
            ->whereNull('reminder_sent_at')
            ->whereIn('status', ['Pending', 'Diproses'])
            ->whereNotNull('jadwal_kunjungan')
            ->where('jadwal_kunjungan', '>=', $now)
            ->where('jadwal_kunjungan', '<=', $batas)
            ->get();

        $count = 0;

        foreach ($items as $item) {
            $ruangan = $item->unit->nama ?? '-';
            $kamar   = $item->room->name ?? '-';
            $lokasi  = $ruangan . ($kamar !== '-' && $kamar !== '' ? " ({$kamar})" : '');
            $jadwal  = $item->jadwal_kunjungan->isoFormat('dddd, D MMMM YYYY')
                . ' pukul ' . $item->jadwal_kunjungan->format('H:i') . ' WIB';

            $pesan = implode("\n", [
                "*PENGINGAT KUNJUNGAN BIMBINGAN ROHANI*",
                "─────────────────────",
                "Petugas rohani akan berkunjung sebentar lagi:",
                "🧑 *Pasien:* {$item->nama_pasien}",
                "🏥 *Ruangan:* {$lokasi}",
                "🗓️ *Jadwal:* {$jadwal}",
                "📋 *Kode:* {$item->kode_permohonan}",
                "",
                "Mohon bersiap. Terima kasih.",
                "─────────────────────",
                "_RSUD H. Abdul Manap Kota Jambi_",
            ]);

            SendWhatsAppNotification::dispatchSync($item->no_hp, $pesan);

            $item->update(['reminder_sent_at' => now()]);
            $count++;
        }

        return $count;
    }
    /**
     * Kirim laporan permohonan ke Kasubag Umum, Humas & Rekam Medis serta Kabag TU.
     */
    public function kirimLaporanKeBagianUmum(BimbinganRohani $item): void
    {
        $ruangan = $item->unit->nama ?? '-';
        $kamar   = $item->room->name ?? '-';
        $lokasi  = $ruangan . ($kamar !== '-' && $kamar !== '' ? " ({$kamar})" : '');
        $jadwal  = $item->jadwal_kunjungan
            ? $item->jadwal_kunjungan->isoFormat('dddd, D MMMM YYYY') . ' pukul ' . $item->jadwal_kunjungan->format('H:i') . ' WIB'
            : 'On-Call (menunggu konfirmasi petugas)';
        $layanan = is_array($item->jenis_layanan) ? implode(', ', $item->jenis_layanan) : '-';

        $penerima = User::query()
            ->where('status', 'active')
            ->whereHas('jabatan', function ($q) {
                $q->whereIn('nama', [
                    'Kasubag Umum, Humas dan Rekam Medis',
                    'Kabag TU',
                ]);
            })
            ->get();

        $pesan = implode("\n", [
            "*LAPORAN PERMOHONAN BIMBINGAN ROHANI*",
            "─────────────────────",
            "🕌 *Agama:* {$item->agama}",
            "🧑 *Pasien:* {$item->nama_pasien}",
            "🏥 *Ruangan:* {$lokasi}",
            "📋 *Kode:* {$item->kode_permohonan}",
            "🙏 *Jenis Layanan:* {$layanan}",
            "🗓️ *Jadwal:* {$jadwal}",
            "📞 *Kontak Pemohon:* {$item->no_hp}",
            "─────────────────────",
            "_RSUD H. Abdul Manap Kota Jambi_",
        ]);

        foreach ($penerima as $user) {
            AppNotification::create([
                'user_id' => $user->id,
                'type'    => 'bimbingan_rohani_laporan',
                'title'   => 'Laporan Permohonan Bimbingan Rohani',
                'message' => "{$item->nama_pasien} memohon bimbingan rohani di ruangan {$lokasi} ({$item->kode_permohonan}).",
                'data'    => [
                    'bimbingan_kode' => $item->kode_permohonan,
                    'unit_id'        => $item->unit_id,
                    'url'            => route('admin.bimbingan-rohani.show', $item),
                ],
            ]);

            if (empty($user->phone_number)) {
                continue;
            }
            SendWhatsAppNotification::dispatchSync($user->phone_number, $pesan);
        }

        if ($penerima->isEmpty()) {
            \Illuminate\Support\Facades\Log::info('Tidak ada user aktif dengan jabatan Kasubag Umum, Humas dan Rekam Medis / Kabag TU untuk laporan bimbingan ' . $item->kode_permohonan);
        }
    }
}