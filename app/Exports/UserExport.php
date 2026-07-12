<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class UserExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    protected $no = 1;

    public function collection()
    {
        return User::latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Peran',
            'Status',
            'Tanggal Dibuat'
        ];
    }

    public function map($user): array
    {
        return [
            $this->no++,
            $user->name,
            $user->email,
            ucfirst($user->role),
            $user->status ? 'Aktif' : 'Tidak Aktif',
            $user->created_at->format('d-m-Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Sisipkan 3 baris di atas
                $sheet->insertNewRowBefore(1, 3);

                // Judul
                $sheet->mergeCells('A1:F1');
                $sheet->setCellValue('A1', 'LAPORAN DATA PENGGUNA');

                // Sub Judul
                $sheet->mergeCells('A2:F2');
                $sheet->setCellValue('A2', 'FreshStock Inventory Management');

                // Tanggal cetak
                $sheet->mergeCells('A3:F3');
                $sheet->setCellValue('A3', 'Dicetak: ' . now()->format('d F Y H:i'));

                // Style judul
                $sheet->getStyle('A1')->getFont()
                    ->setBold(true)
                    ->setSize(18);

                $sheet->getStyle('A2')->getFont()
                    ->setBold(true)
                    ->setSize(12);

                $sheet->getStyle('A3')->getFont()
                    ->setItalic(true);

                $sheet->getStyle('A1:A3')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Header tabel
                $sheet->getStyle('A4:F4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => [
                            'rgb' => 'FFFFFF'
                        ]
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => '16A34A'
                        ]
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER
                    ]
                ]);

                // Border seluruh tabel
                $lastRow = $sheet->getHighestRow();

                $sheet->getStyle("A4:F{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Rata tengah kolom tertentu
                $sheet->getStyle("A4:A{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("D4:E{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
        ];
    }
}
