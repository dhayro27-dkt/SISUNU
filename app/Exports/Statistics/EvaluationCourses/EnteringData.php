<?php

namespace App\Exports\Statistics\EvaluationCourses;

use App\Models\Headquarter;
use App\Models\Modality;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class EnteringData implements FromView, WithTitle, ShouldAutoSize
{

    protected $header;
    protected $data;

    public function __construct($header, $data)
    {
        $this->header = $header;
        $this->data = $data;
    }

    public function view(): View
    {
        return view('exports.statistics.evaluation_courses', [
            'header' => $this->header,
            'data' => $this->data,
        ]);
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Formato-convertir-csv';
    }
}
