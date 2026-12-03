<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang nhân viên - Quản lý thiết bị</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 12px;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #172033;
        }

        .container {
            max-width: 1500px;
            margin: auto;
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .title {
            color: #2055d6;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 22px;
            gap: 15px;
        }

        .user-info strong {
            color: #2055d6;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 5px;
            padding: 9px 13px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-blue {
            background: #2563eb;
        }

        .btn-red {
            background: #dc2626;
        }

        h2 {
            margin-top: 0;
        }

        .summary {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            border: 1px solid #dbe1ed;
            padding: 12px 10px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #e8edff;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: #777;
        }

        .status {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 12px;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-maintenance {
            background: #fef3c7;
            color: #b45309;
        }

        .status-inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        @media (max-width: 600px) {
            .user-info {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="title">
        QUẢN LÝ THIẾT BỊ TIN HỌC CÔNG TY
    </div>

    <div class="user-info">
        <div>
            <strong>Xin chào, {{ $employee->user->name }}</strong><br>
            Email: {{ $employee->user->email }}<br>
            Phòng ban: {{ $employee->department }}
        </div>

        <div class="actions">
            <a href="{{ route('password.change') }}" class="btn btn-blue">
                Đổi mật khẩu
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-red">
                    Đăng xuất
                </button>
            </form>
        </div>
    </div>

    <h2>Thiết bị được phân công</h2>

    <div class="summary">
        Tổng số thiết bị được phân công:
        <strong>{{ $devices->count() }}</strong>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Mã thiết bị</th>
                    <th>Tên thiết bị</th>
                    <th>Loại thiết bị</th>
                    <th>Vị trí</th>
                    <th>Mô tả</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($devices as $device)
                    <tr>
                        <td>{{ $device->id }}</td>
                        <td>{{ $device->device_code }}</td>
                        <td>{{ $device->device_name }}</td>
                        <td>{{ $device->device_type }}</td>
                        <td>{{ $device->location }}</td>
                        <td>{{ $device->description ?? 'Không có' }}</td>
                        <td>
                            @if ($device->status == 'Đang hoạt động')
                                <span class="status status-active">
                                    Đang hoạt động
                                </span>
                            @elseif ($device->status == 'Cần bảo trì')
                                <span class="status status-maintenance">
                                    Cần bảo trì
                                </span>
                            @else
                                <span class="status status-inactive">
                                    {{ $device->status }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Hiện tại bạn chưa được phân công thiết bị nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>