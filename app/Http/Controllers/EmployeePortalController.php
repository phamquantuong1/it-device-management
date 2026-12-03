<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Employee;

class EmployeePortalController extends Controller
{
    // Trang chủ dành cho nhân viên
    public function index()
    {
        $employee = Employee::with('devices')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $devices = $employee->devices;

        return view('employees.dashboard', compact('employee', 'devices'));
    }
}