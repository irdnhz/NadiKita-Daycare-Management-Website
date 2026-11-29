<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['child_id', 'date', 'checked_in_at', 'checked_out_at', 'recorded_by'];

    protected $casts = [
        'date' => 'date',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    // Present = checked in and not yet checked out (same rule as the frontend's "here")
    public function getIsPresentAttribute(): bool
    {
        return $this->checked_in_at !== null && $this->checked_out_at === null;
    }
}