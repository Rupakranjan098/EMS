<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklyOff extends Model
{
    protected $fillable = [
        'labour_id',
        'off_day',
        'details',
    ];

    public function labour(): BelongsTo
    {
        return $this->belongsTo(Labour::class);
    }
}
