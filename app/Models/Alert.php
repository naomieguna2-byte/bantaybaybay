<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = ['title','message','severity','location','starts_at','ends_at','created_by'];
    protected $casts = ['starts_at'=>'datetime','ends_at'=>'datetime'];
}
