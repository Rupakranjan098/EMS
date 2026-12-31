<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklyPayment extends Model
{
    protected $fillable = [
        'project_id',
        'labour_id',
        'week_number',
        'week_start_date',
        'week_end_date',
        'present_days',
        'absent_days',
        'half_days',
        'daily_wage',
        'total_payment',
    ];

    protected $casts = [
        'week_start_date' => 'date',
        'week_end_date' => 'date',
        'daily_wage' => 'decimal:2',
        'total_payment' => 'decimal:2',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function labour(): BelongsTo
    {
        return $this->belongsTo(Labour::class);
    }
}
