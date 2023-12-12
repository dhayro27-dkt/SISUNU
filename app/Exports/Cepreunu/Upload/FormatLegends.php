<?php

namespace App\Exports\Cepreunu\Upload;;

use App\Models\Headquarter;
use App\Models\Modality;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeExport;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class FormatLegends implements WithEvents, WithColumnWidths, FromView, WithTitle
{
    public function view(): View
    {
        return view('exports.cepreunu.upload.legends');
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 30,
            'C' => 60,
            'D' => 120,
        ];
    }

    public function registerEvents(): array
    {
        return [
            BeforeExport::class  => function(BeforeExport $event) {
                $event->writer->setCreator('Indessoft');
            },
            AfterSheet::class    => function(AfterSheet $event) {
                $to = $event->sheet->getDelegate()->getHighestRowAndColumn();

                $event->sheet->getDelegate()->getStyle('A1:D1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $event->sheet->getDelegate()->getStyle('A1:A' . $to['row'])->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $event->sheet->getDelegate()->getRowDimension('1')->setRowHeight(30);

                $event->sheet->getStyle('A1:D' . $to['row'])->getAlignment()->setWrapText(true);

                $event->sheet->styleCells(
                    'A1:D' . $to['row'],
                    [
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                        'font' => [
                            'name'  =>  'Arial',
                            'size'  =>  12,
                        ],
                    ]
                );

                $event->sheet->styleCells(
                    'A1:D1',
                    [
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                        'font' => [
                            'name'      =>  'Arial',
                            'size'      =>  12,
                            'bold'      =>  true,
                            'color' => ['argb' => '000'],
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => '8ed192',
                             ]
                        ],
                    ],
                );
            },
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'LEYENDA';
    }
}
