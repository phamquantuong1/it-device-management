<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa phòng ban</title>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
            color: #1f2937;
        }

        .layout { display: flex; gap: 15px; align-items: flex-start; }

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
        .sidebar a.active { background: #2563eb; color: white; font-weight: bold; }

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

        .button-change, .button-submit { background: #2563eb; }
        .button-logout { background: #dc2626; }
        .button-back { background: #6b7280; }

        h1 { margin: 0 0 20px; font-size: 28px; }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        textarea { min-height: 120px; resize: vertical; }

        input:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        .error-text { color: #dc2626; font-size: 13px; margin-top: 5px; }
        .form-actions { display: flex; gap: 10px; }

        @media (max-width: 768px) {
            body { padding: 10px; }
            .layout { flex-direction: column; }
            .sidebar { width: 100%; min-width: 100%; min-height: auto; }
            .container { width: 100%; padding: 15px; }
            .admin-bar { align-items: flex-start; }
            .admin-actions { flex-wrap: wrap; }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <div class="sidebar-title">QUẢN LÝ</div>

        <a href="{{ route('devices.index') }}">Quản lý thiết bị</a>
        <a href="{{ route('employees.index') }}">Quản lý nhân viên</a>
        <a href="{{ route('departments.index') }}" class="active">Quản lý phòng ban</a>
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
                    <button type="submit" class="button button-logout">Đăng xuất</button>
                </form>
            </div>
        </div>

        <h1>Chỉnh sửa phòng ban</h1>

        <form action="{{ route('departments.update', $department->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Tên phòng ban <span style="color:red">*</span></label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $department->name) }}"
                    placeholder="Nhập tên phòng ban"
                    required>

                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Mô tả</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Nhập mô tả phòng ban">{{ old('description', $department->description) }}</textarea>

                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button button-submit">
                    Cập nhật
                </button>

                <a href="{{ route('departments.index') }}" class="button button-back">
                    Quay lại
                </a>
            </div>
        </form>

    </main>
</div>

</body>
</html>