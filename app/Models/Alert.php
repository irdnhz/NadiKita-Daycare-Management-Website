<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = ['reference', 'child_id', 'source', 'risk', 'status', 'details', 'detected_at'];

    protected $casts = ['detected_at' => 'datetime'];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    // Oldest first, so the history reads top to bottom
    public function reviews()
    {
        return $this->hasMany(AlertReview::class)->oldest();
    }

    // Urgent = high risk and not yet resolved (this is what turns red)
    public function getIsUrgentAttribute(): bool
    {
        return $this->risk === 'high' && $this->status !== 'Resolved';
    }

    // CSS class for the status tag
    public function getStatusClassAttribute(): string
    {
        return ['New' => 'new', 'Under Review' => 'review', 'Resolved' => 'done'][$this->status] ?? '';
    }
}