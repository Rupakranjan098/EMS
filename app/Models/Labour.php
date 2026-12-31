<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Labour extends Model
{
    use HasFactory;

    protected $fillable = [
        'labour_code',
        'name',
        'phone',
        'address',
        'joining_date',
        'daily_wage',
        'weekly_off_day',
        'work_type',
        'status',
        'details',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'daily_wage' => 'decimal:2',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function projects(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_labour')
            ->withPivot(['assignment_date', 'status'])
            ->withTimestamps();
    }

    public function weeklyOff(): HasOne
    {
        return $this->hasOne(WeeklyOff::class);
    }

    public static function generateNextCode(): string
    {
        $last = static::orderByDesc('id')->first();
        $nextNumber = $last ? ($last->id + 1) : 1;

        return 'LAB-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
