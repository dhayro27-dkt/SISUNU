<?php

namespace App\Imports;

use App\Models\School;
use App\Models\Ubigeo;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CepreunuEnrollmentImport implements WithMultipleSheets
{

    public function sheets(): array
    {
        $schools = School::pluck('id', 'code');
        $ubigeos = Ubigeo::where('type', 'reniec')->pluck('id', 'code');

        return [
            new CepreunuEnrollmentFirstSheetImport($schools, $ubigeos)
        ];
    }
}
