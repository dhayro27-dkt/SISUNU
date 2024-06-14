<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\ConvocatoryModality;
use App\Models\FinalScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticModalitiesForCountryController extends Controller
{
    public function index($type, $cm_id)
    {
        $convocatory_modality = $this->getConvocatoryModality($cm_id);
        $totalCountries = $this->getTotalCountries($type, $cm_id, $convocatory_modality);
        $countries = $this->getCountriesIndex($totalCountries);

        $ageForHeadquarterCareers = $this->getCountryForHeadquarterCareers($type, $cm_id, $countries, $totalCountries, $convocatory_modality);
        $countries = $ageForHeadquarterCareers['countries'];
        $dataGraphics = $ageForHeadquarterCareers['dataGraphics'];
        $total = $ageForHeadquarterCareers['total'];

        return response()->json([
            'convocatory_modality' => $convocatory_modality,
            'countries' => $countries,
            'dataGraphics' => $dataGraphics,
            'totales' => $totalCountries,
            'total' => $total
        ], 200);
    }

    public function getCountriesIndex($totalCountries)
    {
        $countries = $totalCountries;
        foreach($countries as $i => $t){
            $countries[$i]['total'] = 0;
            foreach($t['departments'] as $j => $d) $countries[$i]['departments'][$j]['total'] = 0;
        }
        return $countries;
    }

    public function getConvocatoryModality($cm_id)
    {
        $cm = ConvocatoryModality::with('convocatory.process', 'modality', 'exam_places')->find($cm_id);

        $places = [];
        foreach($cm->exam_places as $ep) $places[] = $ep->name;

        $exam_places = implode(", ", $places);
        
        $data = [
            'cm_id' => $cm->id,
            'pc_name' => 'PROCESO DE ADMISIÓN ' . $cm->convocatory->process->name . ' ' . $cm->convocatory->name,
            'modality_name' => 'MODALIDAD DE ADMISIÓN ' . $cm->modality->name,
            'modality_type' => $cm->modality->type,
            'exam_places' => $exam_places,
        ];

        return $data;
    }

    public function getTotalCountries($type, $cm_id, $convocatory_modality)
    {
        $totalCountriesOne = [];
        $totalCountriesTwo = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $totalCountriesOne = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ?
                    group by p.country_school_id, c.name, department_code, u.department
                    order by department_code;
                ", [$cm_id]);

                $totalCountriesTwo = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and p.country_school_id != 1
                    group by p.country_school_id, c.name
                    order by p.country_school_id;
                ", [$cm_id]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $totalCountriesOne = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ?
                    group by p.country_school_id, c.name, department_code, u.department
                    order by department_code;
                ", [$cm_id]);

                $totalCountriesTwo = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and p.country_school_id != 1
                    group by p.country_school_id, c.name
                    order by p.country_school_id;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $totalCountriesOne = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by p.country_school_id, c.name, department_code, u.department
                    order by department_code;
                ", [$cm_id, FinalScore::INGRESO]);

                $totalCountriesTwo = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ? and p.country_school_id != 1
                    group by p.country_school_id, c.name
                    order by p.country_school_id;
                ", [$cm_id, FinalScore::INGRESO]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $totalCountriesOne = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by p.country_school_id, c.name, department_code, u.department
                    order by department_code;
                ", [$cm_id, FinalScore::INGRESO]);

                $totalCountriesTwo = DB::select("
                    select
                        p.country_school_id as country_id,
                        c.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c on p.country_school_id = c.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ? and p.country_school_id != 1
                    group by p.country_school_id, c.name
                    order by p.country_school_id;
                ", [$cm_id, FinalScore::INGRESO]);
            }
        }

        $totalCountries = collect($totalCountriesOne)->concat($totalCountriesTwo);

        $data = [];

        foreach($totalCountries as $d){
            if(!isset($data[$d->country_id])){
                $data[$d->country_id] = [
                    'country_id' => $d->country_id,
                    'country_name' => $d->country_name,
                    'total' => 0,
                    'departments_total' => 0,
                    'departments' => []
                ];
            }

            if($d->department_code){

                $code = intval($d->department_code);

                $data[$d->country_id]['departments'][$code] = [
                    'code' => $code,
                    'department_code' => $d->department_code,
                    'department_name' => $d->department_name,
                    'total' => $d->total
                ];
            }

            $data[$d->country_id]['total'] += $d->total;

            $departments_total = count($data[$d->country_id]['departments']);
            if(!$departments_total) $departments_total = 1;

            $data[$d->country_id]['departments_total'] = $departments_total;
        }

        return $data;
    }

    public function getCountryForHeadquarterCareers($type, $cm_id, $countries, $totalCountries, $convocatory_modality)
    {
        $dataCountries = [];
        $dataCountriesOne = [];
        $dataCountriesTwo = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataCountriesOne = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ?
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    order by h.id, c.id;
                ", [$cm_id]);

                $dataCountriesTwo = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and p.country_school_id != 1
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                    order by h.id, c.id;
                ", [$cm_id]);

            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataCountriesOne = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ?
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    order by h.id, c.id;
                ", [$cm_id]);

                $dataCountriesTwo = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and p.country_school_id != 1
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                    order by h.id, c.id;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataCountriesOne = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    order by h.id, c.id;
                ", [$cm_id, FinalScore::INGRESO]);

                $dataCountriesTwo = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ? and p.country_school_id != 1
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                    order by h.id, c.id;
                ", [$cm_id, FinalScore::INGRESO]);

            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataCountriesOne = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        LEFT(u.code, 2) as department_code,
                        u.department as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join schools as s on p.school_id = s.id
                    inner join ubigeos as u on s.ubigeo_id = u.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    order by h.id, c.id;
                ", [$cm_id, FinalScore::INGRESO]);

                $dataCountriesTwo = DB::select("
                    select
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        p.country_school_id as country_id,
                        c2.name as country_name,
                        '' as department_code,
                        '' as department_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join countries as c2 on p.country_school_id = c2.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ? and p.country_school_id != 1
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                    order by h.id, c.id;
                ", [$cm_id, FinalScore::INGRESO]);
            }
        }

        $dataCountries = collect($dataCountriesOne)->concat($dataCountriesTwo);

        $dataHeadquarterCareers = CareerHeadquarter::where('state', 1)->get();
        $hc = [];
        foreach($dataHeadquarterCareers as $dhc)
        {
            $code = $dhc->headquarter_id.$dhc->career_id;
            $hc[$code] = $dhc->code;
        }

        $data = [];

        foreach($dataCountries as $g)
        {
            if(!isset($data[$g->headquarter_id])){
                $data[$g->headquarter_id] = [
                    'headquarter_id' => $g->headquarter_id,
                    'headquarter_name' => $g->headquarter_name,
                    'careers_total' => 0,
                    'careers' => []
                ];
            }

            if(!isset($data[$g->headquarter_id]['careers'][$g->career_id])){
                $code = $g->headquarter_id.$g->career_id;

                $data[$g->headquarter_id]['careers'][$g->career_id] = [
                    'career_id' => $g->career_id,
                    'career_code' => $hc[$code],
                    'career_name' => $g->career_name,
                    'total' => 0,
                    'countries' => $countries
                ];
            }

            $data[$g->headquarter_id]['careers'][$g->career_id]['countries'][$g->country_id]['total'] += $g->total;
            $data[$g->headquarter_id]['careers'][$g->career_id]['total'] += $g->total;

            if($g->department_code){
                $code = intval($g->department_code);
                $data[$g->headquarter_id]['careers'][$g->career_id]['countries'][$g->country_id]['departments'][$code]['total'] = $g->total;
            }
        }

        $dataGeneral = [];

        foreach($data as $i => $d)
        {
            $data[$i]['careers_total'] = count($data[$i]['careers']);
            $data[$i]['careers'] = array_values($data[$i]['careers']);
        }
        $dataGeneral = array_values($data);

        $yTitle = $type === 'applicants' ? 'N° Postulantes' : 'N° Ingresantes';
        $categories = [];
        $dataSeries = [];
        
        $total = 0;
        
        foreach($totalCountries as $t){
            $total += $t['total'];
        }

        return [
            'dataGraphics' => [
                'xTitle' => 'Edades',
                'yTitle' => $yTitle,
                'categories' => $categories,
                'series' => [
                    [
                        'name' => $yTitle,
                        'data' => $dataSeries
                    ]
                ]
            ],
            'countries' => $dataGeneral,
            'total' => $total
        ];
    }
}
