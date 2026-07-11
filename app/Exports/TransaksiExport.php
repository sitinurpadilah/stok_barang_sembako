<?php

namespace App\Exports;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TransaksiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    protected $request;
    protected $no = 1;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Transaksi::with('barang')->latest();

        if ($this->request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $this->request->tanggal_awal);
        }

        if ($this->request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $this->request->tanggal_akhir);
        }

        if ($this->request->filled('category_id')) {
            $query->whereHas('barang', function ($q) {
                $q->where('category_id', $this->request->category_id);
            });
        }

        if ($this->request->filled('supplier_id')) {
            $query->whereHas('barang', function ($q) {
                $q->where('supplier_id', $this->request->supplier_id);
            });
        }

        if ($this->request->filled('stock_status')) {
            $query->whereHas('barang', function ($q) {
                switch ($this->request->stock_status) {
                    case 'in_stock':
                        $q->where('stok', '>', 0);
                        break;
                    case 'out_of_stock':
                        $q->where('stok', 0);
                        break;
                    case 'low_stock':
                        $q->where('stok', '>', 0)->where('stok', '<=', 10);
                        break;
                }
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Barang',
            'Jenis Transaksi',
            'Jumlah',
            'Keterangan'
        ];
    }

    public function map($transaksi): array
    {
        return [
            $this->no++,
            $transaksi->tanggal->format('d-m-Y'),
            $transaksi->barang->nama,
            ucfirst($transaksi->jenis_transaksi),
            $transaksi->jumlah,
            $transaksi->keterangan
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
                $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI BARANG');

                // Sub Judul
                $sheet->mergeCells('A2:F2');
                $sheet->setCellValue('A2', 'FreshStock Inventory Management');

                // Periode
                if($this->request->filled('tanggal_awal') && $this->request->filled('tanggal_akhir')){
                    $periode = 'Periode : '.$this->request->tanggal_awal.' s/d '.$this->request->tanggal_akhir;
                }else{
                    $periode = 'Semua Data';
                }

                $sheet->mergeCells('A3:F3');
                $sheet->setCellValue('A3', $periode);

                // Judul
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
                $sheet->getStyle("A4:B{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("D4:E{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            }

        ];
    }
}