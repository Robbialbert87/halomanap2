<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bimbingan_rohanis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_permohonan')->unique();
            $table->string('nama_pasien');
            $table->date('tgl_lahir')->nullable();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('agama');
            $table->string('nama_pemohon')->nullable();
            $table->string('hubungan_pasien')->nullable();
            $table->string('no_hp');
            $table->json('jenis_layanan')->nullable();
            $table->string('asal_rohaniawan')->default('Internal RS');
            $table->string('nama_rohaniawan_luar')->nullable();
            $table->dateTime('jadwal_kunjungan')->nullable();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->string('status')->default('Pending');
            $table->timestamps();

            $table->index(['status', 'jadwal_kunjungan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bimbingan_rohanis');
    }
};
