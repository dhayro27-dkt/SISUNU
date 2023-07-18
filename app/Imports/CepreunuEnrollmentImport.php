<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CepreunuEnrollmentImport implements WithMultipleSheets
{

    public function sheets(): array
    {
        return [
            new CepreunuEnrollmentFirstSheetImport()
        ];
    }
}
