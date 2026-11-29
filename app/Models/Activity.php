<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['child_id', 'caregiver_id', 'activity', 'meal', 'nap', 'recorded_at'];

    protected $casts = ['recorded_at' => 'datetime'];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function caregiver()
    {
        return $this->belongsTo(Caregiver::class);
    }
}