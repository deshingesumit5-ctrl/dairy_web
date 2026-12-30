<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collection extends Model
{
    protected $fillable = [
        'centre_id',
        'farmer_id',
        'farmer_code',
        'farmer_name',
        'collection_date',
        'shift',
        'milk_type',
        'quantity',
        'fat',
        'clr',
        'snf',
        'rate',
        'amount',
        'cans',
        'bad_cans',
        'milk_status',
        'reject_reason',
    ];

    protected $casts = [
        'collection_date' => 'date',
    ];

    public function centre(): BelongsTo
    {
        return $this->belongsTo(Centre::class);
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }
}
