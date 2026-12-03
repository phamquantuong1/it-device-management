<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\MaintenanceHistoryController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeePortalController;

use App\Http\Middleware\AdminMiddleware;


// ==========================================
// TRANG CHỦ
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==========================================
// CÁC ROUTE DÀNH CHO NGƯỜI CHƯA ĐĂNG NHẬP
// ==========================================

Route::middleware('guest')->group(function () {

    // Hiển thị trang đăng nhập
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Xử lý đăng nhập
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

});


// ==========================================
// CÁC ROUTE YÊU CẦU ĐÃ ĐĂNG NHẬP
// ==========================================

Route::middleware('auth')->group(function () {


    // ==========================================
    // ĐĂNG XUẤT
    // DÀNH CHO CẢ ADMIN VÀ NHÂN VIÊN
    // ==========================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ==========================================
    // ĐỔI MẬT KHẨU
    // DÀNH CHO CẢ ADMIN VÀ NHÂN VIÊN
    // ==========================================

    // Hiển thị trang đổi mật khẩu
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])
        ->name('password.change');

    // Xử lý đổi mật khẩu
    Route::put('/change-password', [AuthController::class, 'updatePassword'])
        ->name('password.update');


    // ==========================================
    // TRANG CHỦ NHÂN VIÊN
    // CHỈ HIỂN THỊ THÔNG TIN CỦA NHÂN VIÊN ĐANG ĐĂNG NHẬP
    // ==========================================

    Route::get('/employee/dashboard', [
        EmployeePortalController::class,
        'index'
    ])->name('employee.dashboard');


    // ==========================================
    // CÁC CHỨC NĂNG CHỈ DÀNH CHO ADMIN
    // ==========================================

    Route::middleware(AdminMiddleware::class)->group(function () {


        // ==========================================
        // QUẢN LÝ THIẾT BỊ
        // ==========================================

        // Danh sách thiết bị
        Route::get('/devices', [DeviceController::class, 'index'])
            ->name('devices.index');

        // Hiển thị form thêm thiết bị
        Route::get('/devices/create', [DeviceController::class, 'create'])
            ->name('devices.create');

        // Lưu thiết bị mới
        Route::post('/devices', [DeviceController::class, 'store'])
            ->name('devices.store');

        // Hiển thị form chỉnh sửa thiết bị
        Route::get('/devices/{device}/edit', [DeviceController::class, 'edit'])
            ->name('devices.edit');

        // Cập nhật thông tin thiết bị
        Route::put('/devices/{device}', [DeviceController::class, 'update'])
            ->name('devices.update');

        // Xóa thiết bị
        Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])
            ->name('devices.destroy');


        // ==========================================
        // QUẢN LÝ NHÂN VIÊN
        // ==========================================

        // Danh sách nhân viên
        Route::get('/employees', [EmployeeController::class, 'index'])
            ->name('employees.index');

        // Hiển thị form thêm nhân viên
        Route::get('/employees/create', [EmployeeController::class, 'create'])
            ->name('employees.create');

        // Lưu nhân viên mới
        Route::post('/employees', [EmployeeController::class, 'store'])
            ->name('employees.store');

        // Hiển thị form chỉnh sửa nhân viên
        Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])
            ->name('employees.edit');

        // Cập nhật thông tin nhân viên
        Route::put('/employees/{id}', [EmployeeController::class, 'update'])
            ->name('employees.update');

        // Xóa nhân viên
        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
            ->name('employees.destroy');


        // ==========================================
        // QUẢN LÝ PHÒNG BAN
        // ==========================================

        // Danh sách phòng ban
        Route::get('/departments', [DepartmentController::class, 'index'])
            ->name('departments.index');

        // Hiển thị form thêm phòng ban
        Route::get('/departments/create', [DepartmentController::class, 'create'])
            ->name('departments.create');

        // Lưu phòng ban mới
        Route::post('/departments', [DepartmentController::class, 'store'])
            ->name('departments.store');

        // Hiển thị form chỉnh sửa phòng ban
        Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit'])
            ->name('departments.edit');

        // Cập nhật thông tin phòng ban
        Route::put('/departments/{id}', [DepartmentController::class, 'update'])
            ->name('departments.update');

        // Xóa phòng ban
        Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])
            ->name('departments.destroy');


        // ==========================================
        // QUẢN LÝ LỊCH SỬ BẢO TRÌ
        // ==========================================

        // Hiển thị lịch sử bảo trì
        Route::get('/devices/{device}/maintenance', [
            MaintenanceHistoryController::class,
            'index'
        ])->name('devices.maintenance.index');

        // Xuất Excel lịch sử bảo trì
        Route::get('/devices/{device}/maintenance/export', [
            MaintenanceHistoryController::class,
            'export'
        ])->name('devices.maintenance.export');

        // Hiển thị form thêm lịch sử bảo trì
        Route::get('/devices/{device}/maintenance/create', [
            MaintenanceHistoryController::class,
            'create'
        ])->name('devices.maintenance.create');

        // Lưu lịch sử bảo trì
        Route::post('/devices/{device}/maintenance', [
            MaintenanceHistoryController::class,
            'store'
        ])->name('devices.maintenance.store');


    });

});