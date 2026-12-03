<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{

    // Hiển thị danh sách nhân viên
    public function index()
    {
        $employees = Employee::with(['user', 'devices', 'departmentInfo'])
            ->withCount('devices')
            ->orderBy('id', 'asc')
            ->get();

        return view('employees.index', compact('employees'));
    }

    // Hiển thị form thêm nhân viên
    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('employees.create', compact('departments'));
    }

    // Xử lý thêm nhân viên
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'department_id' => 'required|exists:departments,id',
            'phone' => 'nullable|string|max:20',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'department_id.required' => 'Vui lòng chọn phòng ban.',
            'department_id.exists' => 'Phòng ban không hợp lệ.',
        ]);

        DB::transaction(function () use ($validated) {

            // Tạo tài khoản đăng nhập
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'user',
            ]);

            // Lấy phòng ban được chọn
            $department = Department::findOrFail(
                $validated['department_id']
            );

            // Tạo hồ sơ nhân viên
            Employee::create([
                'user_id' => $user->id,
                'department_id' => $department->id,
                'department' => $department->name,
                'phone' => $validated['phone'] ?? null,
            ]);
        });

        return redirect()
            ->route('employees.index')
            ->with('success', 'Thêm nhân viên thành công!');
    }

    // Hiển thị form chỉnh sửa nhân viên
    public function edit($id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        $departments = Department::orderBy('name')->get();

        return view('employees.edit', compact(
            'employee',
            'departments'
        ));
    }

    // Xử lý cập nhật nhân viên
    public function update(Request $request, $id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->user_id),
            ],

            'department_id' => 'required|exists:departments,id',
            'phone' => 'nullable|string|max:20',

        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'department_id.required' => 'Vui lòng chọn phòng ban.',
            'department_id.exists' => 'Phòng ban không hợp lệ.',
        ]);

        DB::transaction(function () use ($employee, $validated) {

            // Cập nhật tài khoản
            $employee->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            // Lấy phòng ban mới
            $department = Department::findOrFail(
                $validated['department_id']
            );

            // Cập nhật hồ sơ nhân viên
            $employee->update([
                'department_id' => $department->id,
                'department' => $department->name,
                'phone' => $validated['phone'] ?? null,
            ]);
        });

        return redirect()
            ->route('employees.index')
            ->with('success', 'Cập nhật nhân viên thành công!');
    }

    // Xử lý xóa nhân viên
    public function destroy($id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        // Không cho phép tự xóa tài khoản đang đăng nhập
        if ($employee->user_id == Auth::id()) {
            return redirect()
                ->route('employees.index')
                ->with('error', 'Bạn không thể xóa tài khoản đang đăng nhập!');
        }

        DB::transaction(function () use ($employee) {

            // Xóa tài khoản User.
            // Employee tự động bị xóa theo cascadeOnDelete().
            // Thiết bị vẫn được giữ lại và employee_id chuyển thành NULL
            // theo nullOnDelete() trong migration.
            $employee->user->delete();
        });

        return redirect()
            ->route('employees.index')
            ->with('success', 'Xóa nhân viên thành công!');
    }
}
