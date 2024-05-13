<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use Illuminate\Http\Request;

class StatisticGeneralController extends Controller
{
    public function applicants($type)
    {
        return view('pages.statistics.applicants', compact('type'));
    }

    public function statisticForSex($type, $cm_id)
    {        
        return view('pages.reports.modalities.sex', compact('type', 'cm_id'));
    }

    public function statisticForAge($type, $cm_id)
    {        
        return view('pages.reports.modalities.age', compact('type', 'cm_id'));
    }

    public function statisticForCountry($type, $cm_id)
    {
        return view('pages.reports.modalities.country', compact('type', 'cm_id'));
    }
}
