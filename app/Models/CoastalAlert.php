<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoastalAlert extends Model
{
    protected $table = 'coastal_alerts';

    protected $fillable = [
        'created_by',
        'title',
        'type',
        'area',
        'severity',
        'message',
        'status',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    // The admin who created the alert (foreign key is created_by, not user_id)
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}