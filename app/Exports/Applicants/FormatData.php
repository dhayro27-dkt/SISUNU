<?php

namespace App\Exports\Applicants;

use App\Models\Headquarter;
use App\Models\Modality;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class FormatData implements FromView, WithTitle
{

    protected $data;
    protected $dataHeader;

    public function __construct($data, $dataExport)
    {
        $this->data = $data;
        $this->dataHeader = $dataExport;
    }

    public function view(): View
    {
        return view('exports.applicants.data', [
            'dataHeader' => $this->dataHeader,
            'data' => $this->data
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
