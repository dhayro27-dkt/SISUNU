<?php

namespace App\Exports\Statistics\Competences;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class EnteringData implements FromView, WithEvents, WithTitle, ShouldAutoSize, WithColumnFormatting, WithColumnWidths
{
    protected $header;
    protected $sheet_name;
    protected $headquarter_name;
    protected $career_name;
    protected $data;
    protected $showModality;

    public function __construct($header, $sheet_name, $headquarter_name, $career_name, $data, $showModality)
    {
        $this->header = $header;
        $this->sheet_name = $sheet_name;
        $this->headquarter_name = $headquarter_name;
        $this->career_name = $career_name;
        $this->data = $data;
        $this->showModality = $showModality;
    }

    public function view(): View
    {
        return view('exports.statistics.competences', [
            'header' => $this->header,
            'headquarter_name' => $this->headquarter_name,
            'career_name' => $this->career_name,
            'data' => $this->data,
            'showModality' => $this->showModality,
        ]);
    }

    public function columnFormats(): array
    {
        $columnFormats = [];
        $indexPercentage = 3 + $this->showModality;

        foreach ($this->header as $h) {
            $indexPercentage += 3;
            $columnLetter = $this->getColumnLetter($indexPercentage);
            $columnFormats[$columnLetter] = NumberFormat::FORMAT_PERCENTAGE_00;
        }
        return $columnFormats;
    }

    public function columnWidths(): array
    {
        $columnWidths = [];
        $index = 3 + $this->showModality;

        foreach ($this->header as $h) {
            $index += 2;
            $columnLetter = $this->getColumnLetter($index);
            $columnWidths[$columnLetter] = 13;
            $index += 1;
        }

        return $columnWidths;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $index = 3 + $this->showModality;

                foreach ($this->header as $h) {
                    $index += 2;
                    $columnLetter = $this->getColumnLetter($index);
                    $event->sheet->getDelegate()->getStyle($columnLetter)->getAlignment()->setWrapText(true);
                    $event->sheet->autoSize($columnLetter);
                    $index += 1;
                }

                $event->sheet->getDelegate()->getRowDimension(5)->setRowHeight(30);//cambiar el número de fila si cambia
            },
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->sheet_name;
    }

    protected function getColumnLetter($index)
    {
        return Coordinate::stringFromColumnIndex($index);
    }
}
