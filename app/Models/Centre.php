<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Centre extends Model
{
    protected $fillable = [
        'organization_id',
        'centre_code',
        'name',
        'admin_user_id',
        'user_limit',
        'email',
        'mobile',
        'address',
        'city',
        'state',
        'pin_code',
        'status',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function adminUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'centre_user')
            ->withPivot(['role_id', 'is_active', 'deactivation_reason', 'deactivated_at', 'deactivated_by'])
            ->withTimestamps();
    }

    public function centreUsers(): HasMany
    {
        return $this->hasMany(CentreUser::class);
    }

    public function features(): HasMany
    {
        return $this->hasMany(CentreFeature::class);
    }

    public function activeUserCount(): int
    {
        return $this->centreUsers()
            ->where('is_active', true)
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->count();
    }

    public function availableSlots(): int
    {
        return max(0, $this->user_limit - $this->activeUserCount());
    }
}
