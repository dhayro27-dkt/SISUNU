<?php

namespace App\Exports\Cepreunu\Upload;;

use App\Models\Disability;
use App\Models\DocumentType;
use App\Models\SchoolType;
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
        $schoolTypes = SchoolType::get();

    	return view('exports.cepreunu.upload.help', [
            'document_types' => $document_types,
            'disabilities' => $disabilities,
            'schoolTypes' => $schoolTypes,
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
        $school_types_count = SchoolType::count();

        return [
            BeforeExport::class  => function(BeforeExport $event) {
                $event->writer->setCreator('Indessoft');
            },
            AfterSheet::class    => function(AfterSheet $event) use ($document_types_count, $disabilities_count, $school_types_count){

                $init = -1;
                $civil_status = 4;
                $gender = 2;
                $cond_disability = 2;

                $to = 0;

                $this->addRowsCell($to, $init, $event);
                $this->addRowsCell($to, $document_types_count, $event);
                $this->addRowsCell($to, $civil_status, $event);
                $this->addRowsCell($to, $gender, $event);
                $this->addRowsCell($to, $school_types_count, $event);
                $this->addRowsCell($to, $cond_disability, $event);

                $to += $disabilities_count;

                $event->sheet->getDelegate()->getStyle('A1'.':B'.$to)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A1:B'.$to)->getAlignment()->setWrapText(true);
            },
        ];
    }

    public function addRowsCell(&$to, $count, $event)
    {
        $to += $count + 2;
        $data = [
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
        ];

        $event->sheet->styleCells('A'.$to.':B'.$to, $data);
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'MAESTRO GENERAL';
    }
}
