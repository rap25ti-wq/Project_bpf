<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    public const JENIS = [
        'Pemupukan', 'Penyiraman', 'Pemangkasan', 'Pengendalian Hama',
        'Penyiangan Gulma', 'Panen', 'Lainnya',
    ];

    public const STATUS_LABEL = [
        'menunggu' => 'Menunggu',
        'berjalan' => 'Sedang Dikerjakan',
        'terlambat' => 'Terlambat',
        'selesai' => 'Selesai',
    ];

    public const STATUS_COLOR = [
        'menunggu' => 'secondary',
        'berjalan' => 'info',
        'terlambat' => 'danger',
        'selesai' => 'success',
    ];

    protected $fillable = ['block_id', 'jenis', 'judul', 'instruksi', 'tanggal', 'tenggat', 'created_by'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'tenggat' => 'date'];
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'assignments');
    }

    /** Status gabungan dari seluruh pelaksana yang ditugaskan. */
    public function getStatusAttribute(): string
    {
        $items = $this->assignments;
        $total = $items->count();
        $done = $items->where('status', 'selesai')->count();

        if ($total > 0 && $done === $total) {
            return 'selesai';
        }
        if ($this->tenggat && $this->tenggat->lt(today())) {
            return 'terlambat';
        }

        return $done > 0 ? 'berjalan' : 'menunggu';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABEL[$this->status];
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLOR[$this->status];
    }
}