<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật thiết bị</title>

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

        .hint {
            display: block;
            margin-top: 6px;
            color: #6b7280;
            font-size: 13px;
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
            display: block;
            margin-top: 12px;
            max-width: 250px;
            max-height: 200px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            object-fit: contain;
        }

        .image-note {
            display: block;
            margin-top: 6px;
            color: #6b7280;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Cập nhật thiết bị</h1>

        {{-- Hiển thị lỗi --}}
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

        {{-- Form cập nhật thiết bị --}}
        <form
            action="{{ route('devices.update', $device->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Mã thiết bị --}}
            <div class="form-group">
                <label for="device_code">
                    Mã thiết bị <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="device_code"
                    name="device_code"
                    value="{{ old('device_code', $device->device_code) }}"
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
                    value="{{ old('device_name', $device->device_name) }}"
                    placeholder="Ví dụ: Máy tính phòng IT"
                    required>

                @error('device_name')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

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
                        {{ old('device_type_id', $device->device_type_id) == $type->id ? 'selected' : '' }}>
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
                        {{ old('location', $device->location) == $department->name ? 'selected' : '' }}>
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
                        {{ (string) old('employee_id', $device->employee_id) === (string) $employee->id ? 'selected' : '' }}>
                        {{ $employee->user->name ?? 'Nhân viên #' . $employee->id }}
                    </option>
                    @endforeach
                </select>

                @error('employee_id')
                <div class="error">{{ $message }}</div>
                @enderror

                <small class="hint">
                    Chỉ hiển thị nhân viên thuộc phòng ban đã chọn.
                    Chọn "Chưa phân công" nếu muốn bỏ phân công thiết bị.
                </small>
            </div>

            {{-- Mô tả thiết bị --}}
            <div class="form-group">
                <label for="description">Mô tả</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Nhập hãng sản xuất, cấu hình và thông tin bổ sung...">{{ old('description', $device->description) }}</textarea>

                @error('description')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Hình ảnh thiết bị --}}
            <div class="form-group">
                <label for="image">Hình ảnh thiết bị</label>

                @if ($device->image_path)
                <div>
                    <p>Hình ảnh hiện tại:</p>

                    <img
                        src="{{ asset('storage/' . $device->image_path) }}"
                        class="image-preview"
                        alt="Hình ảnh thiết bị hiện tại">
                </div>
                @else
                <p class="hint">Thiết bị chưa có hình ảnh.</p>
                @endif

                <label for="image" style="margin-top: 15px;">
                    Chọn hình ảnh mới (nếu muốn thay đổi)
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp">

                <small class="image-note">
                    Chỉ chấp nhận JPG, JPEG, PNG, WEBP.
                    Dung lượng tối đa 5MB.
                    Không chọn ảnh mới nếu muốn giữ ảnh hiện tại.
                </small>

                @error('image')
                <div class="error">{{ $message }}</div>
                @enderror

                {{-- Xem trước ảnh mới --}}
                <img
                    id="newImagePreview"
                    class="image-preview"
                    alt="Ảnh mới được chọn"
                    style="display: none;">
            </div>

            {{-- Ngày mua --}}
            <div class="form-group">
                <label for="purchase_date">Ngày mua</label>

                <input
                    type="date"
                    id="purchase_date"
                    name="purchase_date"
                    value="{{ old('purchase_date', $device->purchase_date?->format('Y-m-d')) }}">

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
                    value="{{ old('warranty_expiry_date', $device->warranty_expiry_date?->format('Y-m-d')) }}">

                @error('warranty_expiry_date')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Trạng thái thiết bị --}}
            <div class="form-group">
                <label for="status">
                    Trạng thái <span class="required">*</span>
                </label>

                <select id="status" name="status" required>
                    @foreach (['Đang hoạt động', 'Cần bảo trì', 'Ngừng hoạt động'] as $status)
                    <option
                        value="{{ $status }}"
                        {{ old('status', $device->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                    @endforeach
                </select>

                @error('status')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Lý do thay đổi trạng thái --}}
            <div class="form-group">
                <label for="status_reason">
                    Lý do bảo trì / ngừng hoạt động
                </label>

                <textarea
                    id="status_reason"
                    name="status_reason"
                    rows="3"
                    placeholder="Nhập lý do thay đổi trạng thái thiết bị...">{{ old('status_reason') }}</textarea>

                <small class="hint">
                    Bắt buộc nhập lý do khi thay đổi trạng thái thiết bị.
                </small>

                @error('status_reason')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ghi chú bảo trì --}}
            <div class="form-group">
                <label for="maintenance_remark">Ghi chú (Bảo trì)</label>

                <textarea
                    id="maintenance_remark"
                    name="maintenance_remark"
                    rows="3"
                    placeholder="Nhập ghi chú, ví dụ: Đã thay linh kiện mới, đã bàn giao vào kho...">{{ old('maintenance_remark') }}</textarea>

                @error('maintenance_remark')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Người thực hiện --}}
            <div class="form-group">
                <label for="performed_by">
                    Người thực hiện <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="performed_by"
                    value="{{ auth()->user()->name }}"
                    class="readonly-field"
                    readonly>
            </div>

            {{-- Nút thao tác --}}
            <div class="actions">
                <button type="submit" class="button button-save">
                    Lưu thay đổi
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

            // Chỉ thêm nhân viên thuộc phòng ban được chọn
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

        // Lọc ngay khi mở trang
        filterEmployees();

        // Xem trước hình ảnh mới
        document.getElementById('image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('newImagePreview');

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