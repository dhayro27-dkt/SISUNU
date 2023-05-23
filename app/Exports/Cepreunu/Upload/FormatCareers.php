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

class FormatCareers implements WithEvents, WithColumnWidths, FromView, WithTitle
{
    public $convocatory_id = null;

    public function __construct($convocatory_id)
    {
        $this->convocatory_id = $convocatory_id;
    }

    public function view(): View
    {
        $convocatory = Convocatory::find($this->convocatory_id);
        $modalities = ConvocatoryModality::with(
                                            'convocatory',
                                            'modality',
                                            'convocatory_modality_places',
                                            'convocatory_modality_places.place',
                                            'vacancies',
                                            'vacancies.headquarter',
                                            'vacancies.career',
                                        )->withCount('convocatory_modality_places', 'vacancies')
                                        ->whereHas('convocatory', function (Builder $query) use ($convocatory) {
                                            $query->where('id', $convocatory->id);
                                        })
                                        ->whereHas('modality', function (Builder $query) use ($convocatory) {
                                            $query->where('type', 'cepreunu');
                                        })
                                        // ->whereHas([
                                        //     'convocatory', function (Builder $query) use ($convocatory) {
                                        //         $query->where('id', $convocatory->id);
                                        //     },'modality', function (Builder $query) {
                                        //         $query->where('type', 'cepreunu');
                                        //     },
                                        // ])
                                        ->get()
                                        ->toArray();

        $data = array();

        foreach($modalities as $m){
            $places = $m['convocatory_modality_places'];
            $vacancies = $m['vacancies'];
            if($m['vacancies_count'] > $m['convocatory_modality_places_count']) $data[] = $this->getallData($m['modality'], $vacancies, $places, $m['vacancies_count']);
            else $data[] = $this->getallData($m, $places, $vacancies, $m['convocatory_modality_places_count']);
        }
        // dd($data);

        return view('exports.cepreunu.upload.careers', [
            'modalities' => $data,
            'convocatory' => $convocatory
        ]);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 20,
            'C' => 10,
            'D' => 30,
            'E' => 10,
            'F' => 100,
        ];
    }

    public function registerEvents(): array
    {
        return [
            BeforeExport::class  => function(BeforeExport $event) {
                $event->writer->setCreator('Ing. Jose Polo');
            },
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A1:F3')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $event->sheet->getDelegate()->getRowDimension('1')->setRowHeight(30);
                $event->sheet->getDelegate()->getRowDimension('2')->setRowHeight(17);
                $event->sheet->getDelegate()->getRowDimension('3')->setRowHeight(17);

                // $cellRange = 'A4:W1'; // All headers
                // $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
                $to = $event->sheet->getDelegate()->getHighestRowAndColumn();

                $event->sheet->getDelegate()->getStyle('A4:E'.$to['row'],)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $event->sheet->getStyle('A4:'.$to['column'].$to['row'])->getAlignment()->setWrapText(true);

                $event->sheet->styleCells(
                    'A2:F3',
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

                $event->sheet->styleCells(
                    'A1:F1',
                    [
                        'font' => [
                            'name'      =>  'Arial',
                            'size'      =>  12,
                            'bold'      =>  true,
                            'color' => ['argb' => '000'],
                        ],
                    ],
                );

                $event->sheet->styleCells(
                    'A4:'.$to['column'].$to['row'],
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
            },
        ];
    }

    public function getAllData($modality, $higher, $less, $count){
        $data = array();
        foreach($higher as $i => $h){
            dd($i);
            $data[$i] = array(
                'count' => $i == 0 ? $count : false,
                'modality_code' => $i == 0 ? $modality['id']: '',
                'modality_name' => $i == 0 ? $modality['name']: '',
                'place_code' => array_key_exists($i, $less) ? $less[$i]['id']: '',
                'place_name' => array_key_exists($i, $less) ? $less[$i]['place']['name'] : '',
                'career_code' => $h['id'],
                'career_name' => $h['headquarter']['name'] . " - " . $h['career']['name'],
            );
        }

        return $data;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'CARRERAS_PROFESIONALES';
    }
}
