<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PpdbPeriod extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['name', 'start_date', 'end_date', 'quota', 'last_sequence', 'is_active'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];

    public function registrations(): HasMany
    {
        return $this->hasMany(PpdbRegistration::class, 'period_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Sisa kuota, atau null bila gelombang tidak dibatasi (quota 0).
     */
    public function remainingQuota(): ?int
    {
        if ($this->quota <= 0) {
            return null;
        }

        $registered = $this->registrations_count ?? $this->registrations()->count();

        return max(0, $this->quota - $registered);
    }

    public function isFull(): bool
    {
        return $this->remainingQuota() === 0;
    }
}
