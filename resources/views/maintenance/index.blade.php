<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lịch sử trạng thái thiết bị</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 25px;
            background: #f3f4f6;
            color: #333;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        .device-info {
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .button-back {
            background: #6b7280;
        }

        .button-back:hover {
            background: #4b5563;
        }

        .button-export {
            background: #16a34a;
        }

        .button-export:hover {
            background: #15803d;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            background: #dcfce7;
            color: #166534;
            border-radius: 5px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            min-width: 1250px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #e8edff;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
            white-space: nowrap;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-maintenance {
            background: #fef3c7;
            color: #92400e;
        }

        .status-stopped {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* Link xem hình ảnh */
        .image-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .image-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .no-image {
            color: #9ca3af;
            font-size: 13px;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 25px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Lịch sử trạng thái thiết bị</h1>

        {{-- Thông tin thiết bị --}}
        <div class="device-info">

            <strong>Mã thiết bị:</strong>
            {{ $device->device_code }}<br>

            <strong>Tên thiết bị:</strong>
            {{ $device->device_name }}<br>

            <strong>Loại thiết bị:</strong>
            {{ $device->device_type }}<br>

            <strong>Vị trí:</strong>
            {{ $device->location }}<br>

            <strong>Ngày mua:</strong>
            {{ $device->purchase_date
                ? $device->purchase_date->format('d/m/Y')
                : 'Chưa cập nhật' }}
            <br>

            <strong>Hết hạn bảo hành:</strong>
            {{ $device->warranty_expiry_date
                ? $device->warranty_expiry_date->format('d/m/Y')
                : 'Chưa cập nhật' }}

        </div>

        {{-- Thông báo --}}
        @if (session('success'))
            <div class="message">
                {{ session('success') }}
            </div>
        @endif

        {{-- Các nút chức năng --}}
        <div style="display: flex; gap: 10px; margin-bottom: 15px;">

            <a href="{{ route('devices.index') }}"
                class="button button-back">
                Quay lại danh sách
            </a>

            <a href="{{ route('devices.maintenance.export', $device->id) }}"
                class="button button-export">
                Xuất Excel
            </a>

        </div>

        {{-- Bảng lịch sử --}}
        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ngày ghi nhận</th>
                        <th>Trạng thái</th>
                        <th>Lý do thay đổi trạng thái</th>
                        <th>Hình ảnh</th>
                        <th>Người thực hiện</th>
                        <th>Nhân viên được phân công</th>
                        <th>Ghi chú (Bảo trì)</th>
                        <th>Ngày tạo bản ghi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($histories as $history)

                        <tr>

                            {{-- ID --}}
                            <td>
                                {{ $history->id }}
                            </td>

                            {{-- Ngày ghi nhận --}}
                            <td>
                                {{ $history->maintenance_date
                                    ? $history->maintenance_date->format('d/m/Y')
                                    : '—' }}
                            </td>

                            {{-- Trạng thái --}}
                            <td>

                                @if ($history->status == 'Đang hoạt động')

                                    <span class="status status-active">
                                        Đang hoạt động
                                    </span>

                                @elseif ($history->status == 'Cần bảo trì')

                                    <span class="status status-maintenance">
                                        Cần bảo trì
                                    </span>

                                @elseif ($history->status == 'Ngừng hoạt động')

                                    <span class="status status-stopped">
                                        Ngừng hoạt động
                                    </span>

                                @else

                                    —

                                @endif

                            </td>

                            {{-- Lý do thay đổi trạng thái --}}
                            <td>
                                {{ $history->content ?: 'Không có lý do' }}
                            </td>

                            {{-- Hình ảnh riêng của từng bản ghi lịch sử --}}
                            <td>
                                @if ($history->image_path)

                                    <a
                                        href="{{ asset('storage/' . $history->image_path) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="image-link">
                                        Xem
                                    </a>

                                @else

                                    <span class="no-image">
                                        Không có hình ảnh
                                    </span>

                                @endif
                            </td>

                            {{-- Người thực hiện --}}
                            <td>
                                {{ $history->performed_by ?: 'Chưa cập nhật' }}
                            </td>

                            {{-- Nhân viên được phân công --}}
                            <td>
                                {{ $history->assigned_employee_name ?: 'Chưa cập nhật' }}
                            </td>

                            {{-- Ghi chú bảo trì --}}
                            <td>
                                {{ $history->note ?: 'Không có ghi chú' }}
                            </td>

                            {{-- Ngày tạo bản ghi --}}
                            <td>
                                {{ $history->created_at
                                    ? $history->created_at->format('d/m/Y H:i:s')
                                    : '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty">
                                Thiết bị chưa có lịch sử trạng thái.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>