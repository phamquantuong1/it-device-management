<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceType extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    // Một loại thiết bị có nhiều thiết bị
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }
}