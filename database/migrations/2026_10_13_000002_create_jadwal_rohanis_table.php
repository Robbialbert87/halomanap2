<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_rohanis', function (Blueprint $table) {
            $table->id();
            $table->string('agama');
            $table->string('nama_rohaniawan');
            $table->string('telepon')->nullable();
            $table->json('hari');          // e.g. [1,4] → Senin & Kamis
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index('agama');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_rohanis');
    }
};
