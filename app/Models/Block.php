<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Block extends Model
{
    public const STATUS = [
        'aktif' => 'Aktif',
        'istirahat' => 'Istirahat / Pemulihan',
        'panen' => 'Masa Panen',
        'bermasalah' => 'Bermasalah',
    ];

    protected $fillable = ['kode', 'nama', 'lokasi', 'luas', 'komoditas', 'status', 'catatan'];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}