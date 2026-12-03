<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'department',
        'phone',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function departmentInfo(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }
}