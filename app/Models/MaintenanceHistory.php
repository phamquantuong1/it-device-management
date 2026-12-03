<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Device;

class MaintenanceHistory extends Model
{
    protected $fillable = [
        'device_id',
        'maintenance_date',
        'content',
        'status',
        'performed_by',
        'assigned_employee_name',
        'note',
        'image_path',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
    ];

    // Một lịch sử thuộc về một thiết bị
    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}