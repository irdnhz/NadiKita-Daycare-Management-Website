<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concern extends Model
{
    protected $fillable = ['child_id', 'caregiver_id', 'reported_by', 'description', 'reported_at'];

    protected $casts = ['reported_at' => 'datetime'];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function caregiver()
    {
        return $this->belongsTo(Caregiver::class);
    }
}