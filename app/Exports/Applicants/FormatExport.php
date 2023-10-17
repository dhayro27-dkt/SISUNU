<?php

namespace App\Exports\Applicants;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FormatExport implements WithMultipleSheets
{

	use Exportable;

    protected $data;
    protected $dataHeader;

    public function __construct($data, $dataExport)
    {
        $this->data = $data;
        $this->dataHeader = $dataExport;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets[0] = new FormatData($this->data, $this->dataHeader);

        return $sheets;
    }
}
