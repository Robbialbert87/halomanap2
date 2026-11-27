<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->boolean('bimbingan_rohani')->default(false)->after('status');
        });

        // Aktifkan default untuk unit yang dipakai bimbingan rohani (tanpa mempengaruhi pengaduan)
        DB::table('units')->whereIn('nama', [
            'IGD (Instalasi Gawat Darurat)',
            'Rawat Inap',
            'ICU / ICCU',
        ])->update(['bimbingan_rohani' => true]);
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('bimbingan_rohani');
        });
    }
};
