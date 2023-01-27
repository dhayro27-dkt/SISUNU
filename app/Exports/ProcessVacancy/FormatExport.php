<?php

namespace App\Exports\ProcessVacancy;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FormatExport implements WithMultipleSheets
{

	use Exportable;

    public function sheets(): array
    {
        $sheets = [];

        $sheets[0] = new FormatLegend();
        $sheets[1] = new FormatData();

        return $sheets;
    }
}
