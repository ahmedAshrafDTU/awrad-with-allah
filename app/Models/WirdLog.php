<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WirdLog extends Model
{
    protected $fillable = ['user_id', 'wird_id', 'completed_date', 'is_completed'];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function wird()
    {
        return $this->belongsTo(\App\Models\Wird::class);
    }
}
