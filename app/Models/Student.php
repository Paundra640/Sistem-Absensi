<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'name',
        'nis',
        'class',
        'photo_path',
        'face_descriptor',
        'is_active'
    ];

    protected $casts = [
        'face_descriptor' => 'array',
        'is_active' => 'boolean'
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'employee_id', 'nis');
    }
}
