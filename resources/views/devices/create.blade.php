<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm thiết bị</title>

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
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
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

        .required {
            color: red;
        }

        .readonly-field {
            background: #e9f0fb;
            cursor: not-allowed;
        }

        .image-preview {
            display: none;
            margin-top: 12px;
            max-width: 250px;
            max-height: 200px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            object-fit: contain;
        }

        .image-note {
            margin-top: 6px;
            color: #6b7280;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Thêm thiết bị mới</h1>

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

        <form action="{{ route('devices.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Mã thiết bị --}}
            <div class="form-group">
                <label for="device_code">
                    Mã thiết bị <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="device_code"
                    name="device_code"
                    value="{{ old('device_code') }}"
                    placeholder="Ví dụ: PC001"
                    required>

                @error('device_code')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tên thiết bị --}}
            <div class="form-group">
                <label for="device_name">
                    Tên thiết bị <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="device_name"
                    name="device_name"
                    value="{{ old('device_name') }}"
                    placeholder="Ví dụ: Máy tính phòng kế toán"
                    required>

                @error('device_name')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Loại thiết bị --}}
            {{-- Loại thiết bị --}}
            <div class="form-group">
                <label for="device_type_id">
                    Loại thiết bị <span class="required">*</span>
                </label>

                <select id="device_type_id" name="device_type_id" required>
                    <option value="">-- Chọn loại thiết bị --</option>

                    @foreach ($deviceTypes as $type)
                    <option
                        value="{{ $type->id }}"
                        {{ old('device_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                    @endforeach
                </select>

                @error('device_type_id')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Phòng ban --}}
            <div class="form-group">
                <label for="location">
                    Phòng ban <span class="required">*</span>
                </label>

                <select id="location" name="location" required>
                    <option value="">-- Chọn phòng ban --</option>

                    @forelse ($departments as $department)
                    <option
                        value="{{ $department->name }}"
                        {{ old('location') == $department->name ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                    @empty
                    <option value="" disabled>Chưa có phòng ban nào</option>
                    @endforelse
                </select>

                @error('location')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nhân viên được phân công --}}
            <div class="form-group">
                <label for="employee_id">Nhân viên được phân công</label>

                <select id="employee_id" name="employee_id">
                    <option value="">-- Chưa phân công --</option>

                    @foreach ($employees as $employee)
                    <option
                        value="{{ $employee->id }}"
                        data-department="{{ $employee->department }}"
                        {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->user->name ?? 'Nhân viên #' . $employee->id }}
                    </option>
                    @endforeach
                </select>

                @error('employee_id')
                <div class="error">{{ $message }}</div>
                @enderror

                <div class="image-note">
                    Danh sách nhân viên sẽ được lọc theo phòng ban đã chọn.
                    Có thể để trống nếu thiết bị chưa được phân công.
                </div>
            </div>

            {{-- Ngày mua --}}
            <div class="form-group">
                <label for="purchase_date">Ngày mua</label>

                <input
                    type="date"
                    id="purchase_date"
                    name="purchase_date"
                    value="{{ old('purchase_date') }}">

                @error('purchase_date')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Hết hạn bảo hành --}}
            <div class="form-group">
                <label for="warranty_expiry_date">Hết hạn bảo hành</label>

                <input
                    type="date"
                    id="warranty_expiry_date"
                    name="warranty_expiry_date"
                    value="{{ old('warranty_expiry_date') }}">

                @error('warranty_expiry_date')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Trạng thái mặc định --}}
            <div class="form-group">
                <label for="status">Trạng thái</label>

                <input
                    type="text"
                    id="status"
                    value="Đang hoạt động"
                    class="readonly-field"
                    readonly>

                <input
                    type="hidden"
                    name="status"
                    value="Đang hoạt động">
            </div>

            {{-- Mô tả --}}
            <div class="form-group">
                <label for="description">Mô tả</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Nhập hãng sản xuất, cấu hình và thông tin bổ sung...">{{ old('description') }}</textarea>

                @error('description')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Hình ảnh thiết bị --}}
            <div class="form-group">
                <label for="image">Hình ảnh thiết bị</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp">

                <div class="image-note">
                    Chỉ chấp nhận JPG, JPEG, PNG, WEBP. Dung lượng tối đa 5MB.
                </div>

                @error('image')
                <div class="error">{{ $message }}</div>
                @enderror

                <img
                    id="imagePreview"
                    class="image-preview"
                    alt="Ảnh thiết bị xem trước">
            </div>

            {{-- Người thực hiện --}}
            <div class="form-group">
                <label for="created_by">Người thực hiện</label>

                <input
                    type="text"
                    id="created_by"
                    value="{{ auth()->user()->name }} ({{ auth()->user()->email }})"
                    class="readonly-field"
                    readonly>
            </div>

            {{-- Hai nút thao tác --}}
            <div class="actions">
                <button type="submit" class="button button-save">
                    Lưu thiết bị
                </button>

                <a href="{{ route('devices.index') }}" class="button button-back">
                    Quay lại
                </a>
            </div>

        </form>
    </div>

    <script>
        // Lọc nhân viên theo phòng ban
        const locationSelect = document.getElementById('location');
        const employeeSelect = document.getElementById('employee_id');

        // Lưu danh sách nhân viên ban đầu
        const allEmployeeOptions = Array.from(employeeSelect.options)
            .filter(option => option.value !== '');

        function filterEmployees() {
            const selectedDepartment = locationSelect.value;
            const previousEmployeeId = employeeSelect.value;

            // Xóa danh sách nhân viên hiện tại
            employeeSelect.innerHTML = '';

            // Thêm lựa chọn chưa phân công
            const unassignedOption = document.createElement('option');
            unassignedOption.value = '';
            unassignedOption.textContent = '-- Chưa phân công --';
            employeeSelect.appendChild(unassignedOption);

            // Chỉ hiển thị nhân viên thuộc phòng ban đã chọn
            allEmployeeOptions.forEach(option => {
                if (option.dataset.department === selectedDepartment) {
                    employeeSelect.appendChild(option.cloneNode(true));
                }
            });

            // Giữ lựa chọn cũ nếu nhân viên vẫn thuộc phòng ban
            const employeeStillExists = Array.from(employeeSelect.options)
                .some(option =>
                    option.value === previousEmployeeId &&
                    previousEmployeeId !== ''
                );

            if (employeeStillExists) {
                employeeSelect.value = previousEmployeeId;
            } else {
                employeeSelect.value = '';
            }
        }

        // Lọc khi thay đổi phòng ban
        locationSelect.addEventListener('change', filterEmployees);

        // Lọc ngay khi tải trang
        filterEmployees();

        // Xem trước ảnh thiết bị
        document.getElementById('image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.removeAttribute('src');
                preview.style.display = 'none';
            }
        });
    </script>

</body>

</html>