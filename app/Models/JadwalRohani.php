<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalRohani extends Model
{
    protected $fillable = [
        'agama',
        'nama_rohaniawan',
        'telepon',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'keterangan',
        'aktif',
    ];

    protected $casts = [
        'hari'  => 'array',
        'aktif' => 'boolean',
    ];

    public const HARI_MAP = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function getHariAttribute($value): array
    {
        if (is_array($value)) {
            return array_map('intval', $value);
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            if (is_array($decoded)) {
                return array_map('intval', $decoded);
            }

            $cleaned = trim($value, '[]"');
            if ($cleaned !== '') {
                return array_map('intval', explode(',', $cleaned));
            }
        }

        return [];
    }

    public function getHariLabelAttribute(): string
    {
        return collect($this->hari)
            ->sort()
            ->map(fn ($h) => self::HARI_MAP[$h] ?? $h)
            ->implode(', ');
    }
}
