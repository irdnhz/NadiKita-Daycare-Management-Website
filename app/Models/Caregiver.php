<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caregiver extends Model
{
    protected $fillable = ['name', 'room', 'on_duty'];

    protected $casts = ['on_duty' => 'boolean'];
}