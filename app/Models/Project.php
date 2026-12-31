<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code',
        'project_name',
        'project_location',
        'start_date',
        'end_date',
        'description',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function labours(): BelongsToMany
    {
        return $this->belongsToMany(Labour::class, 'project_labour')
            ->withPivot(['assignment_date', 'status'])
            ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public static function generateNextCode(): string
    {
        $last = static::orderByDesc('id')->first();
        $nextNumber = $last ? ($last->id + 1) : 1;

        return 'PRJ-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Divide the project's date range (or custom range) into 7-day weekly chunks.
     */
    public function getWeeks(?string $customStart = null, ?string $customEnd = null): array
    {
        $start = $customStart ? Carbon::parse($customStart)->startOfDay() : $this->start_date->copy()->startOfDay();
        $end = $customEnd ? Carbon::parse($customEnd)->startOfDay() : $this->end_date->copy()->startOfDay();

        if ($end->lt($start)) {
            return [];
        }

        $weeks = [];
        $weekNum = 1;
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $weekStart = $cursor->copy();
            $weekEnd = $cursor->copy()->addDays(6);
            if ($weekEnd->gt($end)) {
                $weekEnd = $end->copy();
            }

            $weeks[] = [
                'week_number' => $weekNum,
                'start_date' => $weekStart->toDateString(),
                'end_date' => $weekEnd->toDateString(),
                'label' => "Week {$weekNum}: " . $weekStart->format('d M') . ' – ' . $weekEnd->format('d M Y'),
                'days' => $weekStart->diffInDays($weekEnd) + 1,
            ];

            $cursor = $weekEnd->copy()->addDay();
            $weekNum++;
        }

        return $weeks;
    }
}
