<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAction extends Model
{
    protected $table = 'report_actions';

    protected $fillable = [
        'report_id',
        'admin_id',
        'status',
        'action_taken',
    ];

    // The report this action was taken on
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    // The admin who took the action (foreign key is admin_id)
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}