<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CandidatesExport implements FromCollection, ShouldAutoSize, WithCustomStartCell, WithEvents, WithHeadings, WithMapping
{
    protected $candidates;

    protected string $periodName;

    protected string $eventDate;

    protected int $rowNumber = 0;

    public function __construct(Collection $candidates, string $periodName = '', string $eventDate = '')
    {
        $this->candidates = $candidates;
        $this->periodName = $periodName;
        $this->eventDate = $eventDate;
    }

    public function collection(): Enumerable
    {
        return $this->candidates;
    }

    /** Data table starts at row 5 (rows 1-4 are title rows) */
    public function startCell(): string
    {
        return 'A5';
    }

    public function map($candidate): array
    {
        $this->rowNumber++;

        return [
            $candidate->sort_order ?: $this->rowNumber,
            $candidate->full_name,
            $candidate->nim,
            $candidate->gender ?: '-',
            $candidate->religion,
            $candidate->birth_place.', '.$candidate->birth_date->format('d/m/Y'),
            $candidate->admission_path,
            $candidate->father_name,
            $candidate->mother_name,
            $candidate->whatsapp_number ?: '-',
        ];
    }

    public function headings(): array
    {
        return [
            'No.',
            'Nama Lengkap',
            'NIM',
            'Jenis Kelamin',
            'Agama',
            'Tempat, Tanggal Lahir',
            'Jalur Masuk',
            'Nama Ayah',
            'Nama Ibu',
            'Nomor HP',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Row 1: Main title
                $sheet->setCellValue('A1', 'DAFTAR PESERTA SUMPAH PROFESI');
                $sheet->mergeCells('A1:J1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Row 2: Period name
                $sheet->setCellValue('A2', 'Periode: '.$this->periodName);
                $sheet->mergeCells('A2:J2');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Row 3: Event date
                $sheet->setCellValue('A3', 'Tanggal Kegiatan: '.$this->eventDate);
                $sheet->mergeCells('A3:J3');
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Row 4: empty separator
                $sheet->setCellValue('A4', '');

                // Style heading row (row 5)
                $sheet->getStyle('A5:J5')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF4E73DF']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Border around data and preserve leading zeros on phone numbers
                $lastRow = 5 + $this->rowNumber;
                if ($lastRow > 5) {
                    $sheet->getStyle("A5:J{$lastRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['argb' => 'FFD1D5DB'],
                            ],
                        ],
                    ]);

                    $sheet->getStyle("J6:J{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_TEXT);

                    foreach ($this->candidates->values() as $index => $candidate) {
                        $row = 6 + $index;
                        $sheet->setCellValueExplicit(
                            "J{$row}",
                            $candidate->whatsapp_number ?: '-',
                            DataType::TYPE_STRING
                        );
                    }
                }
            },
        ];
    }
}
