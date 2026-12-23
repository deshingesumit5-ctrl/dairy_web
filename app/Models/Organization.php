<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'is_main_dairy',
        'logo_path',
        'email',
        'mobile',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'pin_code',
        'gst_number',
        'registration_number',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_main_dairy' => 'boolean',
        ];
    }

    public function centres(): HasMany
    {
        return $this->hasMany(Centre::class);
    }
}
