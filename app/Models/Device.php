<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    protected $fillable = [
        'device_code',
        'device_name',
        'device_type_id',
        'location',
        'purchase_date',
        'warranty_expiry_date',
        'status',
        'description',
        'maintenance_note',
        'created_by',
        'image_path',
        'employee_id',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_expiry_date' => 'date',
    ];

    // Một thiết bị có nhiều lịch sử bảo trì
    public function maintenanceHistories(): HasMany
    {
        return $this->hasMany(MaintenanceHistory::class);
    }

    // Một thiết bị được phân công cho một nhân viên
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Một thiết bị thuộc về một loại thiết bị
    public function deviceType(): BelongsTo
    {
        return $this->belongsTo(DeviceType::class);
    }
}