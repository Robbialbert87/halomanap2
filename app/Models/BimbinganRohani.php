<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BimbinganRohani extends Model
{
    protected $fillable = [
        'kode_permohonan',
        'nama_pasien',
        'tgl_lahir',
        'room_id',
        'unit_id',
        'agama',
        'nama_pemohon',
        'hubungan_pasien',
        'no_hp',
        'jenis_layanan',
        'asal_rohaniawan',
        'nama_rohaniawan_luar',
        'jadwal_kunjungan',
        'reminder_sent_at',
        'status',
    ];

    protected $casts = [
        'tgl_lahir'          => 'date',
        'jenis_layanan'      => 'array',
        'jadwal_kunjungan'   => 'datetime',
        'reminder_sent_at'   => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function histories()
    {
        return $this->hasMany(BimbinganRohaniHistory::class)->orderBy('created_at', 'desc');
    }

    /**
     * Label & kelas badge status untuk tampilan.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'Pending'    => ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-700'],
            'Diproses'   => ['label' => 'Diproses', 'class' => 'bg-blue-100 text-blue-700'],
            'Selesai'    => ['label' => 'Selesai',  'class' => 'bg-green-100 text-green-700'],
            'Dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-700'],
            default      => ['label' => $this->status, 'class' => 'bg-gray-100 text-gray-600'],
        };
    }
}
