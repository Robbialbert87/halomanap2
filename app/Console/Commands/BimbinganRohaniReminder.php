<?php

namespace App\Console\Commands;

use App\Services\BimbinganRohaniService;
use Illuminate\Console\Command;

class BimbinganRohaniReminder extends Command
{
    protected $signature = 'bimbingan-rohani:reminder';

    protected $description = 'Kirim pengingat WhatsApp 30 menit sebelum jadwal kunjungan bimbingan rohani';

    public function handle(BimbinganRohaniService $service): int
    {
        $count = $service->kirimReminder();

        $this->info("Reminder bimbingan rohani terkirim: {$count}");

        return self::SUCCESS;
    }
}
