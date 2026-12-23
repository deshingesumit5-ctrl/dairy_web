<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'user_type',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function centres(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Centre::class, 'centre_user')
            ->withPivot(['role_id', 'is_active', 'deactivation_reason', 'deactivated_at', 'deactivated_by'])
            ->withTimestamps();
    }

    public function centreUsers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CentreUser::class);
    }

    public function isMainDairyAdmin(): bool
    {
        return $this->user_type === 'main_dairy_admin';
    }

    public function isCentreAdmin(): bool
    {
        return $this->user_type === 'centre_admin';
    }

    public function activeCentreId(): ?int
    {
        return session('active_centre_id');
    }

    public function hasPermission(string $module, string $action, ?int $centreId = null): bool
    {
        if ($this->isMainDairyAdmin()) {
            return true;
        }

        $targetCentreId = $centreId ?? $this->activeCentreId();
        if (! $targetCentreId) {
            return false;
        }

        $mapping = $this->centreUsers()
            ->where('centre_id', $targetCentreId)
            ->where('is_active', true)
            ->with('role.permissions')
            ->first();

        if (! $mapping || ! $mapping->role || ! $mapping->role->is_active) {
            return false;
        }

        return $mapping->role->permissions
            ->contains(fn ($p) => $p->module === $module && $p->action === $action);
    }

    public function hasCentreFeature(string $featureKey, ?int $centreId = null): bool
    {
        if ($this->isMainDairyAdmin()) {
            return true;
        }

        $targetCentreId = $centreId ?? $this->activeCentreId();
        if (! $targetCentreId) {
            return false;
        }

        $feature = CentreFeature::where('centre_id', $targetCentreId)
            ->where('feature_key', $featureKey)
            ->first();

        return $feature ? $feature->is_enabled : true;
    }
}
