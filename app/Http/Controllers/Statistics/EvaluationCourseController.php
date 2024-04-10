<?php

namespace App\Http\Controllers\Statistics;

use App\Exports\Statistics\EvaluationCourses\FormatExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EvaluationCourseController extends Controller
{
    public function report($cmId)
    {
        

        // $data = [];
        // return Excel::download(new FormatExport($data), 'ingresantes.xlsx');
    }
}
