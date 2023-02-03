<?php

namespace App\Exports\Cepreunu\Upload;;

use App\Models\Disability;
use App\Models\DocumentType;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeExport;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class FormatHelp implements WithEvents, WithColumnWidths, FromView, WithTitle
{
    public function view(): View
    {
        $document_types = DocumentType::get();
        $disabilities = Disability::get();

    	return view('exports.cepreunu.upload.help', [
            'document_types' => $document_types,
            'disabilities' => $disabilities
        ]);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 80,
        ];
    }

    public function registerEvents(): array
    {
        $document_types_count = DocumentType::count();
        $disabilities_count = Disability::count();

        return [
            BeforeExport::class  => function(BeforeExport $event) {
                $event->writer->setCreator('Ing. Jose Polo');
            },
            AfterSheet::class    => function(AfterSheet $event) use ($document_types_count, $disabilities_count){

                $civil_status = 4;
                $gender = 2;
                $cond_disability = 2;

                $from = 1;
                $to = 1;

                $event->sheet->styleCells(
                    'A'.$from.':B'.$to,
                    [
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

                $event->sheet->getDelegate()->getStyle('A'.$from.':B'.$to)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $from += 1;
                $to += $document_types_count;

                $to += 2;
                $from = $to;

                $event->sheet->styleCells('A'.$from.':B'.$to, [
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

                $from += 1;
                $to += $civil_status;

                $to += 2;
                $from = $to;

                $event->sheet->styleCells('A'.$from.':B'.$to, [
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

                $from += 1;
                $to += $gender;

                $to += 2;
                $from = $to;

                $event->sheet->styleCells('A'.$from.':B'.$to, [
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

                $from += 1;
                $to += $cond_disability;

                $to += 2;
                $from = $to;

                $event->sheet->styleCells('A'.$from.':B'.$to, [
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

                $from += 1;
                $to += $disabilities_count;

                $event->sheet->getDelegate()->getStyle('A1'.':B'.$to)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A1:B'.$to)->getAlignment()->setWrapText(true);
            },
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'MAESTRO GENERAL';
    }
}
