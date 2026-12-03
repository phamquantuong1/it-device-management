<?php
namespace App\Exports;

use App\Models\Device;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class MaintenanceHistoryExport implements FromArray, ShouldAutoSize, WithEvents
{
    protected $device;

    public function __construct(Device $device)
    {
        $this->device = $device;
    }

    // Dữ liệu xuất ra Excel
    public function array(): array
    {
        $device = $this->device;

        // Thông tin thiết bị
        $data = [
            ['THÔNG TIN THIẾT BỊ'],
            ['Mã thiết bị:', $device->device_code],
            ['Tên thiết bị:', $device->device_name],
            ['Loại thiết bị:', $device->device_type],
            ['Vị trí:', $device->location],
            [
                'Ngày mua:',
                $device->purchase_date
                    ? $device->purchase_date->format('d/m/Y')
                    : 'Chưa cập nhật'
            ],
            [
                'Hết hạn bảo hành:',
                $device->warranty_expiry_date
                    ? $device->warranty_expiry_date->format('d/m/Y')
                    : 'Chưa cập nhật'
            ],

            [],

            // Tiêu đề bảng lịch sử
            [
                'ID',
                'Ngày ghi nhận',
                'Trạng thái',
                'Lý do thay đổi trạng thái',
                'Hình ảnh',
                'Người thực hiện',
                'Nhân viên được phân công',
                'Ghi chú bảo trì',
                'Ngày tạo bản ghi',
            ],
        ];

        // Lấy lịch sử của thiết bị
        $histories = $device->maintenanceHistories()
            ->orderBy('id', 'asc')
            ->get();

        // Thêm dữ liệu từng bản ghi lịch sử vào Excel
        foreach ($histories as $history) {

            $imagePath = $history->image_path
                ? asset('storage/' . $history->image_path)
                : 'Không có hình ảnh';

            $data[] = [
                $history->id,

                $history->maintenance_date
                    ? $history->maintenance_date->format('d/m/Y')
                    : '',

                $history->status,

                $history->content,

                // Ảnh riêng của từng bản ghi lịch sử
                $imagePath,

                $history->performed_by,

                // Tên nhân viên được lưu tại thời điểm tạo lịch sử
                $history->assigned_employee_name ?: 'Chưa cập nhật',

                $history->note,

                $history->created_at
                    ? $history->created_at->format('d/m/Y H:i:s')
                    : '',
            ];
        }

        return $data;
    }

    // Định dạng Excel sau khi tạo dữ liệu
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Gộp ô tiêu đề thông tin thiết bị
                $sheet->mergeCells('A1:I1');

                // Gộp ô giá trị thông tin thiết bị
                for ($row = 2; $row <= 7; $row++) {
                    $sheet->mergeCells("B{$row}:I{$row}");
                }

                // Định dạng tiêu đề chính
                $sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                ]);

                // Định dạng nhãn thông tin thiết bị
                $sheet->getStyle('A2:A7')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                ]);

                // Định dạng tiêu đề bảng lịch sử (dòng 9)
                $sheet->getStyle('A9:I9')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'E8EDFF',
                        ],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);

                // Kẻ viền bảng lịch sử
                $lastRow = $sheet->getHighestRow();

                if ($lastRow >= 10) {
                    $sheet->getStyle("A10:I{$lastRow}")
                        ->applyFromArray([
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                ],
                            ],
                        ]);
                }

                // Định dạng độ rộng từng cột
                $sheet->getColumnDimension('A')->setWidth(12);
                $sheet->getColumnDimension('B')->setWidth(20);
                $sheet->getColumnDimension('C')->setWidth(22);
                $sheet->getColumnDimension('D')->setWidth(35);
                $sheet->getColumnDimension('E')->setWidth(45);
                $sheet->getColumnDimension('F')->setWidth(22);
                $sheet->getColumnDimension('G')->setWidth(28);
                $sheet->getColumnDimension('H')->setWidth(30);
                $sheet->getColumnDimension('I')->setWidth(25);
            },
        ];
    }
}