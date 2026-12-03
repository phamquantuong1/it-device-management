<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Hiển thị danh sách phòng ban
     */
    public function index()
    {
        $departments = Department::withCount('employees')
            ->orderBy('id', 'asc')
            ->get();

        return view('departments.index', compact('departments'));
    }

    /**
     * Hiển thị form thêm phòng ban
     */
    public function create()
    {
        return view('departments.create');
    }

    /**
     * Lưu phòng ban mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:departments,name',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'name.required' => 'Vui lòng nhập tên phòng ban.',
            'name.unique' => 'Tên phòng ban đã tồn tại.',
            'name.max' => 'Tên phòng ban không được vượt quá 255 ký tự.',
        ]);

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Thêm phòng ban thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa phòng ban
     */
    public function edit($id)
    {
        $department = Department::findOrFail($id);

        return view('departments.edit', compact('department'));
    }

    /**
     * Cập nhật thông tin phòng ban
     */
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments', 'name')->ignore($department->id),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'name.required' => 'Vui lòng nhập tên phòng ban.',
            'name.unique' => 'Tên phòng ban đã tồn tại.',
            'name.max' => 'Tên phòng ban không được vượt quá 255 ký tự.',
        ]);

        $department->update($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Cập nhật phòng ban thành công!');
    }

    /**
     * Xóa phòng ban
     */
    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        // Kiểm tra phòng ban có nhân viên hay không
        if ($department->employees()->exists()) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'Không thể xóa phòng ban đang có nhân viên!');
        }

        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Xóa phòng ban thành công!');
    }
}