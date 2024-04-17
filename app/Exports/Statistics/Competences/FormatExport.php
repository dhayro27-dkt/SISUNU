<?php

namespace App\Exports\Statistics\Competences;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FormatExport implements WithMultipleSheets
{
	use Exportable;

    protected $header;
    protected $data;
    protected $showModality;

    public function __construct($header, $data, $showModality = 1)
    {
        $this->header = $header;
        $this->data = $data;
        $this->showModality = $showModality;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach($this->data as $i => $h){
            foreach($h['careers'] as $j => $c)
            {
                $sheet_name = $h['headquarter_abbreviation'] . ' - ' . $c['career_abbreviature'];
                $headquarter_name = $h['headquarter_name'];
                $career_name = $c['career_name'];

                $enrollments = array_values($c['enrollments']);
                $sheets[] = new EnteringData($this->header, $sheet_name, $headquarter_name, $career_name, $enrollments, $this->showModality);
            }
        }

        return $sheets;
    }
}
