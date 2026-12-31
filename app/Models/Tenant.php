<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'plan',
        'status',
        'max_employees',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'expires_at' => 'date',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function labours(): HasMany
    {
        return $this->hasMany(Labour::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
