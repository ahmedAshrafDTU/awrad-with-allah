<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DayLog extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'is_finished',
    ];

    protected $casts = [
        'date' => 'date',
        'is_finished' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
