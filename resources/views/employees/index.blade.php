<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý nhân viên</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            background: #f3f4f6;
            color: #1f2937;
        }

        /* Bố cục chính */
        .app-layout {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            width: 100%;
            min-height: calc(100vh - 20px);
        }

        /* Menu bên trái */
        .sidebar {
            width: 196px;
            min-width: 196px;
            min-height: 445px;
            padding: 15px 10px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .sidebar-title {
            padding: 3px 10px 14px;
            margin-bottom: 13px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 11px 10px;
            margin-bottom: 5px;
            color: #1f2937;
            text-decoration: none;
            font-size: 13px;
            border-radius: 7px;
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

        /* Nội dung bên phải */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 22px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .system-title {
            margin: 0 0 18px;
            color: #1d4ed8;
            font-size: 18px;
            font-weight: bold;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 18px;
            font-size: 28px;
        }

        /* Thanh thông tin Admin */
        .admin-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 14px;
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

        .admin-actions form,
        .action-form {
            margin: 0;
        }

        /* Nút chức năng */
        .button {
            display: inline-block;
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }

        .button-change {
            background: #2563eb;
        }

        .button-logout {
            background: #dc2626;
        }

        .button-add {
            background: #16a34a;
            margin-bottom: 18px;
        }

        .button-edit {
            display: inline-block;
            padding: 7px 10px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
        }

        .button-delete {
            padding: 7px 10px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
        }

        .button:hover {
            opacity: 0.9;
        }

        /* Thông báo */
        .alert-success {
            margin-bottom: 18px;
            padding: 12px 15px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
        }

        .alert-error {
            margin-bottom: 18px;
            padding: 12px 15px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 6px;
        }

        /* Thống kê */
        .statistics {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .stat-item {
            padding: 10px 15px;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            background: #eff6ff;
            color: #1d4ed8;
        }

        /* Bảng nhân viên */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1100px;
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

        .device-code {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 8px;
            margin: 2px;
            border-radius: 5px;
            font-size: 12px;
            white-space: nowrap;
        }

        .not-assigned {
            color: #9ca3af;
            font-style: italic;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #6b7280;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 8px;
            }

            .app-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                min-height: auto;
            }

            .sidebar a {
                display: inline-block;
                margin-bottom: 3px;
            }

            .main-content {
                width: 100%;
                padding: 15px;
            }

            .admin-bar {
                align-items: flex-start;
            }

            .statistics {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="app-layout">

        {{-- MENU BÊN TRÁI --}}
        <aside class="sidebar">

            <div class="sidebar-title">
                QUẢN LÝ
            </div>

            <a href="{{ route('devices.index') }}">
                Quản lý thiết bị
            </a>

            <a href="{{ route('employees.index') }}" class="active">
                Quản lý nhân viên
            </a>

            <a href="{{ route('departments.index') }}">
                Quản lý phòng ban
            </a>

        </aside>

        {{-- NỘI DUNG CHÍNH --}}
        <main class="main-content">

            <div class="system-title">
                QUẢN LÝ THIẾT BỊ TIN HỌC CÔNG TY
            </div>

            {{-- Thông tin Admin --}}
            <div class="admin-bar">

                <div class="admin-info">
                    <strong>Xin chào, {{ Auth::user()->name }}</strong>

                    <span>
                        Email: {{ Auth::user()->email }}
                    </span>
                </div>

                <div class="admin-actions">

                    <a href="{{ route('password.change') }}"
                        class="button button-change">
                        Đổi mật khẩu
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="button button-logout">
                            Đăng xuất
                        </button>
                    </form>

                </div>

            </div>

            <h1>Quản lý nhân viên</h1>

            {{-- Thông báo thành công --}}
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Thông báo lỗi --}}
            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Lỗi validation --}}
            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Nút thêm nhân viên --}}
            <a href="{{ route('employees.create') }}"
                class="button button-add">
                + Thêm nhân viên
            </a>

            {{-- Thống kê --}}
            <div class="statistics">

                <div class="stat-item">
                    Tổng số nhân viên:
                    <strong>{{ $employees->count() }}</strong>
                </div>

            </div>

            {{-- Danh sách nhân viên --}}
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Phòng ban</th>
                            <th>Số điện thoại</th>
                            <th>Số thiết bị được phân công</th>
                            <th>Mã thiết bị</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($employees as $employee)

                            <tr>

                                <td>{{ $employee->id }}</td>

                                <td>
                                    {{ $employee->user->name ?? '—' }}
                                </td>

                                <td>
                                    {{ $employee->user->email ?? '—' }}
                                </td>

                                <td>
                                    {{ $employee->department }}
                                </td>

                                <td>
                                    {{ $employee->phone ?: 'Chưa cập nhật' }}
                                </td>

                                <td>
                                    {{ $employee->devices_count }}
                                </td>

                                <td>
                                    @forelse ($employee->devices as $device)

                                        <span class="device-code">
                                            {{ $device->device_code }}
                                        </span>

                                    @empty

                                        <span class="not-assigned">
                                            Chưa phân công
                                        </span>

                                    @endforelse
                                </td>

                                {{-- Thao tác sửa và xóa --}}
                                <td>

                                    <div class="action-buttons">

                                        {{-- Nút sửa --}}
                                        <a href="{{ route('employees.edit', $employee->id) }}"
                                            class="button-edit">
                                            Sửa
                                        </a>

                                        {{-- Nút xóa --}}
                                        <form action="{{ route('employees.destroy', $employee->id) }}"
                                            method="POST"
                                            class="action-form"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa nhân viên này không?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="button-delete">
                                                Xóa
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    Chưa có nhân viên nào.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </main>

    </div>

</body>

</html>