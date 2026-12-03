<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý thiết bị</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
            color: #1f2937;
        }

        /* ==============================
           BỐ CỤC TỔNG THỂ
        ============================== */

        .app-layout {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            width: 100%;
            min-height: calc(100vh - 40px);
        }

        /* ==============================
           MENU BÊN TRÁI
        ============================== */

        .sidebar {
            width: 220px;
            min-width: 220px;
            padding: 20px 12px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            min-height: 500px;
        }

        .sidebar-title {
            padding: 0 12px 15px;
            margin-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 7px;
            color: #374151;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .sidebar a.active {
            background: #2563eb;
            color: white;
            font-weight: bold;
        }

        /* ==============================
           KHU VỰC NỘI DUNG CHÍNH
        ============================== */

        .container {
            flex: 1;
            width: auto;
            min-width: 0;
            margin: 0 auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .system-title {
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #1d4ed8;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 30px;
        }

        /* ==============================
           THÔNG TIN ADMIN
        ============================== */

        .admin-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 20px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
        }

        .admin-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 14px;
        }

        .admin-info strong {
            color: #1d4ed8;
        }

        .admin-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-actions form {
            margin: 0;
        }

        .button-change,
        .button-logout {
            display: inline-block;
            padding: 9px 13px;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            white-space: nowrap;
        }

        .button-change {
            background: #2563eb;
        }

        .button-change:hover {
            background: #1d4ed8;
        }

        .button-logout {
            background: #dc2626;
        }

        .button-logout:hover {
            background: #b91c1c;
        }

        /* ==============================
           TÌM KIẾM VÀ LỌC
        ============================== */

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .toolbar input,
        .toolbar select {
            height: 40px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        .toolbar input {
            width: 210px;
        }

        .toolbar select {
            min-width: 155px;
        }

        .button {
            display: inline-block;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .button-search {
            background: #2563eb;
        }

        .button-search:hover {
            background: #1d4ed8;
        }

        .button-reset {
            background: #6b7280;
        }

        .button-reset:hover {
            background: #4b5563;
        }

        .button-add {
            background: #16a34a;
        }

        .button-add:hover {
            background: #15803d;
        }

        /* ==============================
           NÚT CẬP NHẬT VÀ XÓA
        ============================== */

        .button-edit {
            display: inline-block;
            padding: 7px 10px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            white-space: nowrap;
        }

        .button-edit:hover {
            background: #1d4ed8;
        }

        .button-delete {
            padding: 7px 10px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
            white-space: nowrap;
        }

        .button-delete:hover {
            background: #b91c1c;
        }

        /* ==============================
           THỐNG KÊ THIẾT BỊ
        ============================== */

        .statistics {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .stat-item {
            padding: 9px 13px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 14px;
            background: #f9fafb;
            white-space: nowrap;
        }

        .stat-item strong {
            font-size: 16px;
        }

        .stat-total {
            color: #1d4ed8;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .stat-active {
            color: #15803d;
            background: #dcfce7;
            border-color: #bbf7d0;
        }

        .stat-maintenance {
            color: #b45309;
            background: #fef3c7;
            border-color: #fde68a;
        }

        .stat-stopped {
            color: #b91c1c;
            background: #fee2e2;
            border-color: #fecaca;
        }

        /* ==============================
           THÔNG BÁO
        ============================== */

        .alert-success {
            margin-bottom: 18px;
            padding: 12px 15px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
        }

        /* ==============================
           BẢNG DANH SÁCH THIẾT BỊ
        ============================== */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1500px;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 12px 10px;
            border: 1px solid #e0e4ec;
            text-align: left;
            vertical-align: middle;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        th {
            background: #e8edff;
            color: #111827;
            font-weight: bold;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        .description {
            min-width: 180px;
            max-width: 260px;
        }

        .employee-name {
            min-width: 150px;
            font-weight: 600;
            color: #1d4ed8;
        }

        .unassigned {
            color: #6b7280;
            font-style: italic;
            font-weight: normal;
        }

        /* ==============================
           TRẠNG THÁI THIẾT BỊ
        ============================== */

        .status {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 11px;
            white-space: nowrap;
        }

        .active {
            background: #dcfce7;
            color: #15803d;
        }

        .maintenance {
            background: #fef3c7;
            color: #b45309;
        }

        .inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status-reason {
            display: block;
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
            line-height: 1.5;
            min-width: 150px;
        }

        /* ==============================
           LỊCH SỬ BẢO TRÌ
        ============================== */

        .history-link {
            color: #6d28d9;
            text-decoration: underline;
            white-space: nowrap;
        }

        .history-date {
            display: block;
            margin-top: 3px;
            color: #4b5563;
            font-size: 12px;
            white-space: nowrap;
        }

        .actions {
            white-space: nowrap;
            min-width: 120px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #6b7280;
        }

        /* ==============================
           RESPONSIVE
        ============================== */

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .app-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 100%;
                min-height: auto;
            }

            .container {
                width: 100%;
                padding: 15px;
            }

            h1 {
                font-size: 24px;
            }

            .system-title {
                font-size: 18px;
            }

            .admin-bar {
                align-items: flex-start;
            }

            .admin-actions {
                flex-wrap: wrap;
            }

            .toolbar {
                align-items: stretch;
            }

            .toolbar input,
            .toolbar select {
                width: 100%;
            }

            .statistics {
                align-items: stretch;
                flex-direction: column;
            }

            .stat-item {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="app-layout">

        {{-- ==============================
             MENU BÊN TRÁI
        ============================== --}}

        <aside class="sidebar">

            <div class="sidebar-title">
                QUẢN LÝ
            </div>

            <a href="{{ route('devices.index') }}"
                class="{{ request()->routeIs('devices.*') ? 'active' : '' }}">
                Quản lý thiết bị
            </a>

            <a href="{{ route('employees.index') }}"
                class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
                Quản lý nhân viên
            </a>

            <a href="{{ url('/departments') }}"
                class="{{ request()->is('departments*') ? 'active' : '' }}">
                Quản lý phòng ban
            </a>

        </aside>


        {{-- ==============================
             NỘI DUNG CHÍNH
        ============================== --}}

        <div class="container">

            {{-- TÊN HỆ THỐNG --}}
            <div class="system-title">
                QUẢN LÝ THIẾT BỊ TIN HỌC CÔNG TY
            </div>


            {{-- THÔNG TIN ADMIN --}}
            <div class="admin-bar">

                <div class="admin-info">

                    <strong>
                        Xin chào, {{ Auth::user()->name }}
                    </strong>

                    <span>
                        Email: {{ Auth::user()->email }}
                    </span>

                </div>

                <div class="admin-actions">

                    <a href="{{ route('password.change') }}"
                        class="button-change">
                        Đổi mật khẩu
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="button-logout">
                            Đăng xuất
                        </button>
                    </form>

                </div>

            </div>


            <h1>Quản lý thiết bị</h1>


            {{-- THÔNG BÁO THÀNH CÔNG --}}
            @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
            @endif


            {{-- TÌM KIẾM VÀ LỌC THIẾT BỊ --}}
            <form action="{{ route('devices.index') }}" method="GET" class="toolbar">

                {{-- Tìm kiếm theo mã hoặc tên --}}
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nhập mã hoặc tên thiết bị">

                {{-- Lọc theo loại thiết bị --}}
                <select name="device_type_id">
                    <option value="">Tất cả loại thiết bị</option>

                    @foreach ($deviceTypes as $type)
                    <option
                        value="{{ $type->id }}"
                        {{ request('device_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                    @endforeach
                </select>

                {{-- Lọc theo phòng ban --}}
                <select name="location">

                    <option value="">Tất cả vị trí</option>

                    @foreach ($departments as $department)

                    <option
                        value="{{ $department->name }}"
                        {{ request('location') == $department->name ? 'selected' : '' }}>

                        {{ $department->name }}

                    </option>

                    @endforeach

                </select>


                {{-- Lọc theo trạng thái --}}
                <select name="status">

                    <option value="">Tất cả trạng thái</option>

                    @foreach (['Đang hoạt động', 'Cần bảo trì', 'Ngừng hoạt động'] as $status)

                    <option
                        value="{{ $status }}"
                        {{ request('status') == $status ? 'selected' : '' }}>

                        {{ $status }}

                    </option>

                    @endforeach

                </select>


                <button type="submit" class="button button-search">
                    Tìm kiếm
                </button>

                <a href="{{ route('devices.index') }}" class="button button-reset">
                    Làm mới
                </a>

                <a href="{{ route('devices.create') }}" class="button button-add">
                    Thêm thiết bị
                </a>

            </form>


            {{-- THỐNG KÊ SỐ LƯỢNG THIẾT BỊ --}}
            <div class="statistics">

                <div class="stat-item stat-total">
                    Tổng số thiết bị:
                    <strong>{{ $totalDevices }}</strong>
                </div>

                <div class="stat-item stat-active">
                    Đang hoạt động:
                    <strong>{{ $activeDevices }}</strong>
                </div>

                <div class="stat-item stat-maintenance">
                    Cần bảo trì:
                    <strong>{{ $maintenanceDevices }}</strong>
                </div>

                <div class="stat-item stat-stopped">
                    Ngừng hoạt động:
                    <strong>{{ $stoppedDevices }}</strong>
                </div>

            </div>


            {{-- BẢNG DANH SÁCH THIẾT BỊ --}}
            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Mã thiết bị</th>
                            <th>Tên thiết bị</th>
                            <th>Loại thiết bị</th>
                            <th>Vị trí</th>
                            <th>Nhân viên được phân công</th>
                            <th>Mô tả</th>
                            <th>Trạng thái</th>
                            <th>Lịch sử bảo trì/cập nhật</th>
                            <th>Ngày tạo</th>
                            <th>Ngày cập nhật</th>
                            <th>Thao tác</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($devices as $device)

                        @php

                        $statusClass = match ($device->status) {
                        'Đang hoạt động' => 'active',
                        'Cần bảo trì' => 'maintenance',
                        'Ngừng hoạt động' => 'inactive',
                        default => '',
                        };

                        $latestHistory = $device->maintenanceHistories
                        ->sortByDesc('created_at')
                        ->first();

                        @endphp


                        <tr>

                            {{-- ID --}}
                            <td>
                                {{ $device->id }}
                            </td>


                            {{-- MÃ THIẾT BỊ --}}
                            <td>
                                {{ $device->device_code }}
                            </td>


                            {{-- TÊN THIẾT BỊ --}}
                            <td>
                                {{ $device->device_name }}
                            </td>


                            {{-- LOẠI THIẾT BỊ --}}
                            <td>
                                {{ $device->deviceType->name ?? 'Chưa phân loại' }}
                            </td>


                            {{-- VỊ TRÍ --}}
                            <td>
                                {{ $device->location }}
                            </td>


                            {{-- NHÂN VIÊN ĐƯỢC PHÂN CÔNG --}}
                            <td class="employee-name">

                                @if ($device->employee && $device->employee->user)

                                {{ $device->employee->user->name }}

                                @else

                                <span class="unassigned">
                                    Chưa phân công
                                </span>

                                @endif

                            </td>


                            {{-- MÔ TẢ --}}
                            <td class="description">
                                {{ $device->description ?: 'Không có mô tả' }}
                            </td>


                            {{-- TRẠNG THÁI VÀ LÝ DO --}}
                            <td>

                                <span class="status {{ $statusClass }}">
                                    {{ $device->status }}
                                </span>

                                @if (in_array($device->status, ['Cần bảo trì', 'Ngừng hoạt động']))

                                <small class="status-reason">

                                    <strong>Lý do:</strong>

                                    {{ $latestHistory?->content ?: 'Chưa có thông tin' }}

                                </small>

                                @endif

                            </td>


                            {{-- LỊCH SỬ BẢO TRÌ --}}
                            <td>

                                @if ($device->maintenanceHistories->isNotEmpty())

                                <a
                                    href="{{ route('devices.maintenance.index', $device->id) }}"
                                    class="history-link">

                                    {{ $device->maintenanceHistories->count() }} lần cập nhật

                                </a>

                                <small class="history-date">

                                    Gần nhất:

                                    {{ $latestHistory?->maintenance_date
                                                ? \Illuminate\Support\Carbon::parse($latestHistory->maintenance_date)->format('d/m/Y')
                                                : 'Chưa xác định' }}

                                </small>

                                @else

                                <span>Chưa có lịch sử</span>

                                @endif

                            </td>


                            {{-- NGÀY TẠO --}}
                            <td>
                                {{ $device->created_at?->format('d/m/Y H:i:s') ?? '—' }}
                            </td>


                            {{-- NGÀY CẬP NHẬT --}}
                            <td>
                                {{ $device->updated_at?->format('d/m/Y H:i:s') ?? '—' }}
                            </td>


                            {{-- THAO TÁC --}}
                            <td class="actions">

                                <a
                                    href="{{ route('devices.edit', $device->id) }}"
                                    class="button-edit">

                                    Cập nhật

                                </a>


                                <form
                                    action="{{ route('devices.destroy', $device->id) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa thiết bị này không?');">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit" class="button-delete">
                                        Xóa
                                    </button>

                                </form>

                            </td>

                        </tr>


                        @empty

                        <tr>

                            <td colspan="12" class="empty">
                                Không tìm thấy thiết bị nào.
                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>