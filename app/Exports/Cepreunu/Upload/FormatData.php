<?php

namespace App\Exports\Cepreunu\Upload;

use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeExport;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class FormatData implements WithEvents, WithColumnWidths, FromView, WithTitle
{
    public $data = null;
    public $name_title = null;
    public $widthCode = null;
    public $boolSchool = null;

    public function __construct($data, $name_title, $widthCode = 10, $boolSchool = 0)
    {
        $this->data = $data;
        $this->name_title = $name_title;
        $this->widthCode = $widthCode;
        $this->boolSchool = $boolSchool;
    }

    public function view(): View
    {
        return view('exports.cepreunu.upload.data', [
            'data' => $this->data,
            'boolSchool' => $this->boolSchool,
        ]);
    }

    public function columnWidths(): array
    {
        return [
            'A' => $this->widthCode,
            'B' => 80,
        ];
    }

    public function registerEvents(): array
    {
        return [
            BeforeExport::class  => function(BeforeExport $event) {
                $event->writer->setCreator('Indessoft');
            },
            AfterSheet::class    => function(AfterSheet $event) {

                $event->sheet->getDelegate()->getRowDimension('1')->setRowHeight(17);

                $to = $event->sheet->getDelegate()->getHighestRowAndColumn();

                $event->sheet->getDelegate()->getStyle('A1:A'.$to['row'],)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $event->sheet->getStyle('A1:'.$to['column'].$to['row'])->getAlignment()->setWrapText(true);

                $event->sheet->styleCells(
                    'A1:B1',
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
            },
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->name_title;
    }
}
