<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use Illuminate\Http\Request;

class StatisticGeneralController extends Controller
{
    public function applicants()
    {
        return view('pages.statistics.applicants');
    }

    public function enterings()
    {
        return view('pages.statistics.enterings');
    }
    
    /**
     * For Sex...
     */
    public function statisticProcessForSex($type, $p_id)
    {        
        return view('pages.reports.processes.sex', compact('type', 'p_id'));
    }

    public function statisticConvocatoryForSex($type, $c_id)
    {        
        return view('pages.reports.convocatories.sex', compact('type', 'c_id'));
    }

    public function statisticForSex($type, $cm_id)
    {        
        return view('pages.reports.modalities.sex', compact('type', 'cm_id'));
    }
    
    /**
     * For Ages
     */
    public function statisticProcessForAge($type, $p_id)
    {
        return view('pages.reports.processes.age', compact('type', 'p_id'));
    }

    public function statisticConvocatoryForAge($type, $c_id)
    {        
        return view('pages.reports.convocatories.age', compact('type', 'c_id'));
    }

    public function statisticForAge($type, $cm_id)
    {        
        return view('pages.reports.modalities.age', compact('type', 'cm_id'));
    }

    /**
     * For Country
     */
    public function statisticProcessForCountry($type, $p_id)
    {
        return view('pages.reports.processes.country', compact('type', 'p_id'));
    }

    public function statisticConvocatoryForCountry($type, $c_id)
    {
        return view('pages.reports.convocatories.country', compact('type', 'c_id'));
    }

    public function statisticForCountry($type, $cm_id)
    {
        return view('pages.reports.modalities.country', compact('type', 'cm_id'));
    }
    
    /**
     * For SchoolTypes
     */
    public function statisticProcessForSchoolType($type, $p_id)
    {
        return view('pages.reports.processes.school_type', compact('type', 'p_id'));
    }

    public function statisticConvocatoryForSchoolType($type, $c_id)
    {
        return view('pages.reports.convocatories.school_type', compact('type', 'c_id'));
    }

    public function statisticForSchoolType($type, $cm_id)
    {
        return view('pages.reports.modalities.school_type', compact('type', 'cm_id'));
    }
}
