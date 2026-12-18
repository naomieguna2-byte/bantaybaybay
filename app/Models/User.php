<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed']; }

    // A user has many reports (reports.user_id)
    public function reports(): HasMany { return $this->hasMany(Report::class); }

    // A user has many incidents (incidents.user_id)
    public function incidents(): HasMany { return $this->hasMany(Incident::class); }

    // An admin has many coastal alerts they created (coastal_alerts.created_by)
    public function coastalAlerts(): HasMany { return $this->hasMany(CoastalAlert::class, 'created_by'); }

    // An admin has many report actions they performed (report_actions.admin_id)
    public function reportActions(): HasMany { return $this->hasMany(ReportAction::class, 'admin_id'); }
}