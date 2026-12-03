<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm nhân viên</title>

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

        .container {
            max-width: 750px;
            margin: 20px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
        }

        .required {
            color: #dc2626;
        }

        .error {
            margin-top: 5px;
            color: #dc2626;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .button {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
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

        .note {
            margin-bottom: 20px;
            padding: 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            color: #1d4ed8;
            font-size: 13px;
            line-height: 1.5;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Thêm nhân viên</h1>

        <div class="note">
            Nhập thông tin nhân viên bên dưới.
            Email và mật khẩu sẽ được sử dụng để đăng nhập hệ thống.
        </div>

        <form action="{{ route('employees.store') }}" method="POST">
            @csrf

            {{-- Họ và tên --}}
            <div class="form-group">
                <label>
                    Họ và tên <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nhập họ và tên nhân viên"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label>
                    Email đăng nhập <span class="required">*</span>
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="example@gmail.com"
                    required
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Mật khẩu --}}
            <div class="form-group">
                <label>
                    Mật khẩu <span class="required">*</span>
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Nhập mật khẩu"
                    required
                >

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Xác nhận mật khẩu --}}
            <div class="form-group">
                <label>
                    Xác nhận mật khẩu <span class="required">*</span>
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Nhập lại mật khẩu"
                    required
                >
            </div>

            {{-- Phòng ban --}}
            <div class="form-group">
                <label>
                    Phòng ban <span class="required">*</span>
                </label>

                <select name="department_id" required>
                    <option value="">-- Chọn phòng ban --</option>

                    @foreach ($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            {{ old('department_id') == $department->id ? 'selected' : '' }}
                        >
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>

                @error('department_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Số điện thoại --}}
            <div class="form-group">
                <label>Số điện thoại</label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Nhập số điện thoại"
                >

                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nút thao tác --}}
            <div class="form-actions">

                <button type="submit" class="button button-save">
                    Thêm nhân viên
                </button>

                <a href="{{ route('employees.index') }}"
                   class="button button-back">
                    Quay lại
                </a>

            </div>

        </form>

    </div>

</body>

</html>