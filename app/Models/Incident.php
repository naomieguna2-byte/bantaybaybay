<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    protected $table = 'incidents';

    protected $fillable = [
        'user_id',
        'title',
        'incident_type',
        'location',
        'latitude',
        'longitude',
        'description',
        'status',
        'incident_date',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'latitude'      => 'float',
        'longitude'     => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}