<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wird extends Model
{
    protected $fillable = ['user_id', 'title', 'period'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function logs()
    {
        return $this->hasMany(\App\Models\WirdLog::class);
    }
}
