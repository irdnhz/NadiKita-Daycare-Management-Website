<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    // Fields we allow to be saved from a form
    protected $fillable = ['name', 'age_group', 'behaviour', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // Gives us C001, C002... just like the frontend ($child->code)
    public function getCodeAttribute(): string
    {
        return 'C' . str_pad($this->id, 3, '0', STR_PAD_LEFT);

    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}