<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Assignment extends Model
{
    protected $fillable = [
        'schedule_id', 'user_id', 'status', 'completed_at',
        'catatan', 'foto', 'read_at', 'is_updated',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'read_at' => 'datetime',
            'is_updated' => 'boolean',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}