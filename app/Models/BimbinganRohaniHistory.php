<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BimbinganRohaniHistory extends Model
{
    protected $fillable = [
        'bimbingan_rohani_id',
        'user_id',
        'old_status',
        'new_status',
        'notes',
    ];

    public function bimbinganRohani(): BelongsTo
    {
        return $this->belongsTo(BimbinganRohani::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}