<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Device;
use App\Models\DeviceType;
use App\Models\Employee;
use App\Models\Department;
use App\Models\MaintenanceHistory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class DeviceController extends Controller
{
    // =====================================================
    // 1. HIỂN THỊ DANH SÁCH VÀ THỐNG KÊ THIẾT BỊ
    // =====================================================
    public function index(Request $request)
    {
        // Thống kê tổng số thiết bị
        $totalDevices = Device::count();

        $activeDevices = Device::where(
            'status',
            'Đang hoạt động'
        )->count();

        $maintenanceDevices = Device::where(
            'status',
            'Cần bảo trì'
        )->count();

        $stoppedDevices = Device::where(
            'status',
            'Ngừng hoạt động'
        )->count();

        // Lấy danh sách phòng ban từ database
        $departments = Department::orderBy('name')->get();

        // Lấy danh sách loại thiết bị từ database
        $deviceTypes = DeviceType::orderBy('name')->get();

        // Khởi tạo truy vấn
        $query = Device::query();

        // Tìm kiếm theo mã hoặc tên thiết bị
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('device_code', 'like', "%{$search}%")
                    ->orWhere('device_name', 'like', "%{$search}%");
            });
        }

        // Lọc theo loại thiết bị bằng ID
        if ($request->filled('device_type_id')) {
            $query->where(
                'device_type_id',
                $request->device_type_id
            );
        }

        // Lọc theo phòng ban
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Lấy danh sách thiết bị cùng loại thiết bị,
        // nhân viên và lịch sử bảo trì
        $devices = $query
            ->with([
                'deviceType',
                'maintenanceHistories' => function ($q) {
                    $q->orderByDesc('maintenance_date')
                        ->orderByDesc('id');
                },
                'employee.user'
            ])
            ->orderBy('id')
            ->get();

        return view('devices.index', compact(
            'devices',
            'totalDevices',
            'activeDevices',
            'maintenanceDevices',
            'stoppedDevices',
            'departments',
            'deviceTypes'
        ));
    }


    // =====================================================
    // 2. HIỂN THỊ FORM THÊM THIẾT BỊ
    // =====================================================
    public function create()
    {
        // Lấy danh sách nhân viên kèm tài khoản người dùng
        $employees = Employee::with('user')
            ->orderBy('id')
            ->get();

        // Lấy danh sách phòng ban từ database
        $departments = Department::orderBy('name')->get();

        // Lấy danh sách loại thiết bị từ database
        $deviceTypes = DeviceType::orderBy('name')->get();

        return view('devices.create', compact(
            'employees',
            'departments',
            'deviceTypes'
        ));
    }


    // =====================================================
    // 3. THÊM THIẾT BỊ MỚI
    // =====================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices', 'device_code'),
            ],

            'device_name' => 'required|string|max:255',

            // Kiểm tra loại thiết bị có tồn tại trong database
            'device_type_id' => [
                'required',
                'integer',
                Rule::exists('device_types', 'id'),
            ],

            // Kiểm tra phòng ban có tồn tại trong database
            'location' => [
                'required',
                Rule::exists('departments', 'name'),
            ],

            // Nhân viên được phân công, có thể để trống
            // Nhân viên phải thuộc phòng ban đã chọn
            'employee_id' => [
                'nullable',
                Rule::exists('employees', 'id')
                    ->where('department', $request->input('location')),
            ],

            'purchase_date' => 'nullable|date',

            'warranty_expiry_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    $purchaseDate = $request->input('purchase_date');

                    if (
                        $value &&
                        $purchaseDate &&
                        strtotime($value) < strtotime($purchaseDate)
                    ) {
                        $fail('Ngày hết hạn bảo hành không được nhỏ hơn ngày mua.');
                    }
                },
            ],

            'status' => [
                'required',
                Rule::in(['Đang hoạt động']),
            ],

            'description' => 'nullable|string|max:2000',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

        ], [
            'device_code.required' => 'Vui lòng nhập mã thiết bị.',
            'device_code.unique' => 'Mã thiết bị đã tồn tại.',
            'device_name.required' => 'Vui lòng nhập tên thiết bị.',
            'device_type_id.required' => 'Vui lòng chọn loại thiết bị.',
            'device_type_id.exists' => 'Loại thiết bị không tồn tại trong hệ thống.',
            'location.required' => 'Vui lòng chọn phòng ban.',
            'location.exists' => 'Phòng ban không tồn tại trong hệ thống.',
            'employee_id.exists' => 'Nhân viên không hợp lệ hoặc không thuộc phòng ban đã chọn.',
            'status.in' => 'Thiết bị mới phải có trạng thái Đang hoạt động.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Chỉ chấp nhận JPG, JPEG, PNG hoặc WEBP.',
            'image.max' => 'Dung lượng hình ảnh không được vượt quá 5MB.',
        ]);

        // Lấy thông tin loại thiết bị được chọn
        $deviceType = DeviceType::findOrFail(
            $validated['device_type_id']
        );

        // Upload ảnh nếu có
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('devices', 'public')
            : null;

        DB::transaction(function () use (
            $validated,
            $imagePath,
            $deviceType
        ) {
            $admin = Auth::user();

            // Tạo thiết bị mới
            $device = Device::create([
                'device_code' => $validated['device_code'],
                'device_name' => $validated['device_name'],
                'device_type_id' => $validated['device_type_id'],
                'location' => $validated['location'],

                // Lưu nhân viên được phân công
                // Nếu không chọn thì employee_id = null
                'employee_id' => $validated['employee_id'] ?? null,

                'purchase_date' => $validated['purchase_date'] ?? null,
                'warranty_expiry_date' => $validated['warranty_expiry_date'] ?? null,
                'status' => 'Đang hoạt động',
                'description' => $validated['description'] ?? null,
                'image_path' => $imagePath,
            ]);

            // Đồng bộ tên loại thiết bị vào cột cũ
            // Tạm thời giữ lại để tương thích với hệ thống hiện tại
            $device->device_type = $deviceType->name;
            $device->save();

            // Lấy tên nhân viên được phân công
            $device->load('employee.user');

            $assignedEmployeeName = $device->employee?->user?->name;

            // Tạo lịch sử ban đầu cho thiết bị
            MaintenanceHistory::create([
                'device_id' => $device->id,
                'maintenance_date' => now()->toDateString(),
                'status' => 'Đang hoạt động',
                'content' => 'Khởi tạo thiết bị',
                'performed_by' => $admin->name,
                'assigned_employee_name' => $assignedEmployeeName,
                'note' => null,
                'image_path' => $imagePath,
            ]);
        });

        return redirect()
            ->route('devices.index')
            ->with('success', 'Thêm thiết bị thành công!');
    }


    // =====================================================
    // 4. HIỂN THỊ FORM CHỈNH SỬA THIẾT BỊ
    // =====================================================
    public function edit(Device $device)
    {
        // Lấy thông tin Admin hiện tại
        $admins = collect([Auth::user()]);

        // Lấy danh sách nhân viên kèm tài khoản
        $employees = Employee::with('user')
            ->orderBy('id')
            ->get();

        // Lấy danh sách phòng ban từ database
        $departments = Department::orderBy('name')->get();

        // Lấy danh sách loại thiết bị từ database
        $deviceTypes = DeviceType::orderBy('name')->get();

        return view('devices.edit', compact(
            'device',
            'admins',
            'employees',
            'departments',
            'deviceTypes'
        ));
    }


    // =====================================================
    // 5. CẬP NHẬT THIẾT BỊ
    // =====================================================
    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'device_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices', 'device_code')
                    ->ignore($device->id),
            ],

            'device_name' => 'required|string|max:255',

            // Kiểm tra loại thiết bị có tồn tại trong database
            'device_type_id' => [
                'required',
                'integer',
                Rule::exists('device_types', 'id'),
            ],

            // Kiểm tra phòng ban có tồn tại trong database
            'location' => [
                'required',
                Rule::exists('departments', 'name'),
            ],

            // Cho phép thay đổi hoặc bỏ phân công nhân viên
            // Nhân viên phải thuộc phòng ban đang chọn
            'employee_id' => [
                'nullable',
                Rule::exists('employees', 'id')
                    ->where('department', $request->input('location')),
            ],

            'purchase_date' => 'nullable|date',

            'warranty_expiry_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    $purchaseDate = $request->input('purchase_date');

                    if (
                        $value &&
                        $purchaseDate &&
                        strtotime($value) < strtotime($purchaseDate)
                    ) {
                        $fail('Ngày hết hạn bảo hành không được nhỏ hơn ngày mua.');
                    }
                },
            ],

            'status' => [
                'required',
                Rule::in([
                    'Đang hoạt động',
                    'Cần bảo trì',
                    'Ngừng hoạt động',
                ]),
            ],

            'description' => 'nullable|string|max:2000',

            'status_reason' => 'nullable|string|max:2000',

            'maintenance_remark' => 'nullable|string|max:2000',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

        ], [
            'device_code.required' => 'Vui lòng nhập mã thiết bị.',
            'device_code.unique' => 'Mã thiết bị đã tồn tại.',
            'device_code.max' => 'Mã thiết bị không được vượt quá 255 ký tự.',

            'device_name.required' => 'Vui lòng nhập tên thiết bị.',
            'device_name.max' => 'Tên thiết bị không được vượt quá 255 ký tự.',

            'device_type_id.required' => 'Vui lòng chọn loại thiết bị.',
            'device_type_id.exists' => 'Loại thiết bị không tồn tại trong hệ thống.',

            'location.required' => 'Vui lòng chọn phòng ban.',
            'location.exists' => 'Phòng ban không tồn tại trong hệ thống.',

            'employee_id.exists' => 'Nhân viên không hợp lệ hoặc không thuộc phòng ban đã chọn.',

            'status.required' => 'Vui lòng chọn trạng thái thiết bị.',
            'status.in' => 'Trạng thái thiết bị không hợp lệ.',

            'description.max' => 'Mô tả không được vượt quá 2000 ký tự.',
            'status_reason.max' => 'Lý do không được vượt quá 2000 ký tự.',
            'maintenance_remark.max' => 'Ghi chú bảo trì không được vượt quá 2000 ký tự.',

            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Chỉ chấp nhận JPG, JPEG, PNG hoặc WEBP.',
            'image.max' => 'Dung lượng hình ảnh không được vượt quá 5MB.',
        ]);

        // Lấy loại thiết bị được chọn
        $deviceType = DeviceType::findOrFail(
            $validated['device_type_id']
        );

        // Kiểm tra trạng thái có thay đổi hay không
        $statusChanged = $device->status !== $validated['status'];

        // Kiểm tra nhân viên được phân công có thay đổi hay không
        $oldEmployeeId = $device->employee_id;
        $newEmployeeId = $validated['employee_id'] ?? null;

        $employeeChanged = (string) $oldEmployeeId !== (string) $newEmployeeId;

        // Nếu thay đổi trạng thái thì bắt buộc nhập lý do
        if (
            $statusChanged &&
            empty(trim($validated['status_reason'] ?? ''))
        ) {
            return back()
                ->withErrors([
                    'status_reason' => 'Vui lòng nhập lý do khi thay đổi trạng thái thiết bị.',
                ])
                ->withInput();
        }

        // Upload ảnh mới nếu Admin có chọn
        $newImagePath = $request->hasFile('image')
            ? $request->file('image')->store('devices', 'public')
            : null;

        // Lưu đường dẫn ảnh cũ
        $oldImagePath = $device->image_path;

        DB::transaction(function () use (
            $validated,
            $device,
            $statusChanged,
            $employeeChanged,
            $newImagePath,
            $oldImagePath,
            $deviceType
        ) {
            // Có ảnh mới thì sử dụng ảnh mới
            // Không có ảnh mới thì giữ ảnh cũ
            $currentImagePath = $newImagePath ?? $oldImagePath;

            // 1. Cập nhật thông tin thiết bị
            $device->update([
                'device_code' => $validated['device_code'],
                'device_name' => $validated['device_name'],
                'device_type_id' => $validated['device_type_id'],
                'location' => $validated['location'],

                'purchase_date' => $validated['purchase_date'] ?? null,
                'warranty_expiry_date' => $validated['warranty_expiry_date'] ?? null,

                'status' => $validated['status'],
                'description' => $validated['description'] ?? null,
                'image_path' => $currentImagePath,

                // Cập nhật nhân viên được phân công
                // Nếu bỏ chọn thì employee_id sẽ trở thành null
                'employee_id' => $validated['employee_id'] ?? null,
            ]);

            // Đồng bộ tên loại thiết bị vào cột cũ
            $device->device_type = $deviceType->name;
            $device->save();

            // 2. Nếu trạng thái hoặc nhân viên thay đổi thì tạo lịch sử mới
            if ($statusChanged || $employeeChanged) {

                // Lấy thông tin nhân viên sau khi cập nhật
                $device->load('employee.user');

                $assignedEmployeeName = $device->employee?->user?->name;

                // Tạo nội dung lịch sử
                $historyContents = [];

                if ($statusChanged) {
                    $historyContents[] = 'Thay đổi trạng thái: '
                        . trim($validated['status_reason']);
                }

                if ($employeeChanged) {
                    if ($assignedEmployeeName) {
                        $historyContents[] = 'Thay đổi nhân viên được phân công: '
                            . $assignedEmployeeName;
                    } else {
                        $historyContents[] = 'Đã hủy phân công nhân viên';
                    }
                }

                // Tạo một bản ghi lịch sử mới
                MaintenanceHistory::create([
                    'device_id' => $device->id,
                    'maintenance_date' => now()->toDateString(),
                    'status' => $validated['status'],
                    'content' => implode(' | ', $historyContents),
                    'performed_by' => Auth::user()->name,
                    'assigned_employee_name' => $assignedEmployeeName,
                    'note' => $validated['maintenance_remark'] ?? null,
                    'image_path' => $currentImagePath,
                ]);

            } else {

                // Nếu chỉ đổi ảnh, không đổi trạng thái hoặc nhân viên:
                // Cập nhật ảnh vào bản ghi lịch sử gần nhất.
                // Không tạo ID lịch sử mới.
                if ($newImagePath) {

                    $latestHistory = MaintenanceHistory::where(
                        'device_id',
                        $device->id
                    )
                        ->orderByDesc('id')
                        ->first();

                    if ($latestHistory) {
                        $latestHistory->update([
                            'image_path' => $newImagePath,
                        ]);
                    }
                }
            }
        });

        // Thông báo sau khi cập nhật
        if ($statusChanged && $employeeChanged) {
            $message = 'Cập nhật thiết bị, trạng thái và nhân viên thành công!';

        } elseif ($statusChanged) {
            $message = 'Cập nhật thiết bị và ghi lịch sử trạng thái thành công!';

        } elseif ($employeeChanged) {
            $message = 'Cập nhật thiết bị và ghi lịch sử phân công thành công!';

        } else {
            $message = 'Cập nhật thông tin thiết bị thành công!';
        }

        return redirect()
            ->route('devices.index')
            ->with('success', $message);
    }


    // =====================================================
    // 6. XÓA THIẾT BỊ
    // =====================================================
    public function destroy(Device $device)
    {
        $device->delete();

        return redirect()
            ->route('devices.index')
            ->with('success', 'Xóa thiết bị thành công!');
    }
}