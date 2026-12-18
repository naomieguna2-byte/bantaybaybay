<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'report_code',
        'reference_no',
        'title',
        'category',
        'incident_type',
        'specific_incident',
        'description',
        'location',
        'latitude',
        'longitude',
        'evidence',
        'anonymous',
        'remarks',
        'status',
        'priority',
        'reported_at',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'anonymous'   => 'boolean',
    ];

    // The resident who submitted the report
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Actions admins took on this report (report_actions.report_id)
    public function actions(): HasMany
    {
        return $this->hasMany(ReportAction::class);
    }

    // $report->code
    public function getCodeAttribute()
    {
        return $this->report_code ?: 'BB-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    // $report->status_label
    public function getStatusLabelAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }
}