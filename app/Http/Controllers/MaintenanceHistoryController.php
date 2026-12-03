<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Exports\MaintenanceHistoryExport;
use Maatwebsite\Excel\Facades\Excel;

class MaintenanceHistoryController extends Controller
{
    // Hiển thị lịch sử trạng thái của một thiết bị
    public function index(Device $device)
    {
        $histories = $device->maintenanceHistories()
            ->orderBy('id', 'asc')
            ->get();

        return view('maintenance.index', compact('device', 'histories'));
    }

    // Xuất Excel lịch sử trạng thái của thiết bị
    public function export(Device $device)
    {
        $fileName = 'Lich_su_thiet_bi_' . $device->device_code . '.xlsx';

        return Excel::download(
            new MaintenanceHistoryExport($device),
            $fileName
        );
    }
}