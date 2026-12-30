<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Farmer extends Model
{
    protected $fillable = [
        'centre_id',
        'farmer_type',
        'farmer_code',
        'first_name',
        'last_name',
        'name_english',
        'phone_number',
        'email',
        'gender',
        'vlc_name',
        'milk_type',
        'cow_milk_rate',
        'buffalo_milk_rate',
        'bank_branch',
        'bank_name',
        'account_number',
        'ifsc_code',
        'fssai_code',
        'fssai_expiry_date',
        'aadhar_number',
        'farmer_id_code',
        'status',
        'etc_rate',
        'commission_cow',
        'commission_buffalo',
        'anamat_cow',
        'anamat_buffalo',
        'transport',
        'installment_type',
    ];

    protected $casts = [
        'fssai_expiry_date' => 'date',
    ];

    public function centre(): BelongsTo
    {
        return $this->belongsTo(Centre::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
