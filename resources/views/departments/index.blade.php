<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phòng ban</title>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
            color: #1f2937;
        }

        .layout {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .sidebar {
            width: 220px;
            min-width: 220px;
            min-height: 500px;
            padding: 20px 12px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        .sidebar-title {
            padding: 0 12px 15px;
            margin-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 7px;
            color: #374151;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .sidebar a:hover { background: #eff6ff; color: #2563eb; }

        .sidebar a.active {
            background: #2563eb;
            color: white;
            font-weight: bold;
        }

        .container {
            flex: 1;
            min-width: 0;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        .system-title {
            margin-bottom: 20px;
            color: #1d4ed8;
            font-size: 20px;
            font-weight: bold;
        }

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

        .admin-info { display: flex; flex-direction: column; gap: 5px; font-size: 14px; }
        .admin-info strong { color: #1d4ed8; }
        .admin-actions { display: flex; align-items: center; gap: 10px; }
        .admin-actions form { margin: 0; }

        .button {
            display: inline-block;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }

        .button-change { background: #2563eb; }
        .button-logout, .button-delete { background: #dc2626; }
        .button-add { background: #16a34a; }
        .button-edit { background: #2563eb; }
        .button-back { background: #6b7280; }

        h1 { margin: 0 0 20px; font-size: 28px; }

        .alert {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }

        .toolbar { margin-bottom: 18px; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 12px;
            border: 1px solid #e0e4ec;
            text-align: left;
            font-size: 14px;
        }

        th { background: #e8edff; }
        tbody tr:hover { background: #f9fafb; }

        .actions { white-space: nowrap; }
        .actions form { display: inline; }

        .empty {
            text-align: center;
            padding: 25px;
            color: #6b7280;
        }

        @media (max-width: 768px) {
            body { padding: 10px; }
            .layout { flex-direction: column; }
            .sidebar { width: 100%; min-width: 100%; min-height: auto; }
            .container { width: 100%; padding: 15px; }
            .admin-bar { align-items: flex-start; }
            .admin-actions { flex-wrap: wrap; }
            .table-wrapper { overflow-x: auto; }
            table { min-width: 650px; }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <div class="sidebar-title">QUẢN LÝ</div>

        <a href="{{ route('devices.index') }}"
           class="{{ request()->routeIs('devices.*') ? 'active' : '' }}">
            Quản lý thiết bị
        </a>

        <a href="{{ route('employees.index') }}"
           class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
            Quản lý nhân viên
        </a>

        <a href="{{ route('departments.index') }}"
           class="{{ request()->routeIs('departments.*') ? 'active' : '' }}">
            Quản lý phòng ban
        </a>
    </aside>

    <main class="container">

        <div class="system-title">
            QUẢN LÝ THIẾT BỊ TIN HỌC CÔNG TY
        </div>

        <div class="admin-bar">
            <div class="admin-info">
                <strong>Xin chào, {{ Auth::user()->name }}</strong>
                <span>Email: {{ Auth::user()->email }}</span>
            </div>

            <div class="admin-actions">
                <a href="{{ route('password.change') }}" class="button button-change">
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

        <h1>Quản lý phòng ban</h1>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="toolbar">
            <a href="{{ route('departments.create') }}" class="button button-add">
                + Thêm phòng ban
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên phòng ban</th>
                        <th>Mô tả</th>
                        <th>Số nhân viên</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td>{{ $department->id }}</td>
                            <td>{{ $department->name }}</td>
                            <td>{{ $department->description ?: 'Không có mô tả' }}</td>
                            <td>{{ $department->employees_count }}</td>
                            <td>{{ $department->created_at?->format('d/m/Y H:i') }}</td>

                            <td class="actions">
                                <a href="{{ route('departments.edit', $department->id) }}"
                                   class="button button-edit">
                                    Sửa
                                </a>

                                <form action="{{ route('departments.destroy', $department->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng ban này không?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="button button-delete">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Chưa có phòng ban nào.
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