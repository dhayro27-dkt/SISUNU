<?php

namespace App\Exports\Statistics\EvaluationCourses;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FormatExport implements WithMultipleSheets
{
	use Exportable;

    protected $header;
    protected $data;

    public function __construct($header, $data)
    {
        $this->data = $data;
        $this->header = $header;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets[0] = new EnteringData($this->header, $this->data);

        return $sheets;
    }
}
