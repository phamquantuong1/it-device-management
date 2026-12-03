<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: #f3f4f6;
            color: #1f2937;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
        }

        .error {
            margin-top: 6px;
            color: #dc2626;
            font-size: 13px;
        }

        .alert {
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 6px;
            background: #fef2f2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .button {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .button-save {
            background: #16a34a;
        }

        .button-save:hover {
            background: #15803d;
        }

        .button-back {
            background: #6b7280;
        }

        .button-back:hover {
            background: #4b5563;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Đổi mật khẩu</h1>

        @if ($errors->any())
            <div class="alert">
                <strong>Vui lòng kiểm tra lại thông tin:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Mật khẩu hiện tại</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    placeholder="Nhập mật khẩu hiện tại"
                    required>

                @error('current_password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <input
                    type="password"
                    id="new_password"
                    name="new_password"
                    placeholder="Nhập mật khẩu mới (ít nhất 8 ký tự)"
                    required>

                @error('new_password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Xác nhận mật khẩu mới</label>
                <input
                    type="password"
                    id="new_password_confirmation"
                    name="new_password_confirmation"
                    placeholder="Nhập lại mật khẩu mới"
                    required>
            </div>

            <div class="actions">
                <button type="submit" class="button button-save">
                    Lưu mật khẩu
                </button>

                <a href="{{ route('devices.index') }}" class="button button-back">
                    Quay lại
                </a>
            </div>
        </form>

    </div>
</body>

</html>