<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\ConvocatoryModality;
use App\Models\FinalScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticModalitiesForAgeController extends Controller
{
    public function index($type, $cm_id)
    {
        $convocatory_modality = $this->getConvocatoryModality($cm_id);
        $totalAges = $this->getTotalAges($type, $cm_id, $convocatory_modality);
        $ages = $this->getAgesIndex($totalAges);

        $ageForHeadquarterCareers = $this->getAgeForHeadquarterCareers($type, $cm_id, $ages, $totalAges, $convocatory_modality);
        $ages = $ageForHeadquarterCareers['ages'];
        $dataGraphics = $ageForHeadquarterCareers['dataGraphics'];
        $total = $ageForHeadquarterCareers['total'];

        return response()->json([
            'convocatory_modality' => $convocatory_modality, 
            'ages' => $ages,
            'dataGraphics' => $dataGraphics, 
            'totales' => $totalAges,
            'total' => $total
        ], 200);
    }

    public function getAgesIndex($totalAges)
    {
        $ages = [];
        foreach($totalAges as $t){
            $ages[$t->age] = 0;
        }
        return $ages;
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

    public function getTotalAges($type, $cm_id, $convocatory_modality)
    {
        $totalAges = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $totalAges = DB::select("
                    select
                        YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                        IF(
                            DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                            1, 
                            0
                        ) AS age,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    where cmv.convocatory_modality_id = ?
                    group by age
                    order by age;
                ", [$cm_id]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $totalAges = DB::select("
                    select
                        YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                        IF(
                            DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                            1, 
                            0
                        ) AS age,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    where cmv.convocatory_modality_id = ?
                    group by age
                    order by age;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $totalAges = DB::select("
                    select
                        YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                        IF(
                            DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                            1, 
                            0
                        ) AS age,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by age
                    order by age;
                ", [$cm_id, FinalScore::INGRESO]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $totalAges = DB::select("
                        select
                            YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                            IF(
                                DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                                1, 
                                0
                            ) AS age,
                            count(*) as total
                        from final_scores as fs
                        inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                        inner join students as post on e.student_id = post.id
                        inner join people as p on post.person_id = p.id
                        inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                        inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                        where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                        group by age
                        order by age;
                ", [$cm_id, FinalScore::INGRESO]);
            }
        }

        return $totalAges;
    }

    public function getAgeForHeadquarterCareers($type, $cm_id, $ages, $totalAges, $convocatory_modality)
    {
        $dataAges = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataAges = DB::select("
                    select 
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                        IF(
                            DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                            1, 
                            0
                        ) AS age,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join document_types as dt on p.document_type_id = dt.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ?
                    group by cm.id, h.id, h.name, c.id, c.name, age
                    order by cm.id, h.id, h.name, c.id, c.name;
                ", [$cm_id]);

            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataAges = DB::select("
                    select 
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                        IF(
                            DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                            1, 
                            0
                        ) AS age,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join document_types as dt on p.document_type_id = dt.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ?
                    group by cm.id, h.id, h.name, c.id, c.name, age
                    order by cm.id, h.id, h.name, c.id, c.name;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataAges = DB::select("
                    select 
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                        IF(
                            DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                            1, 
                            0
                        ) AS age,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join document_types as dt on p.document_type_id = dt.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by cm.id, h.id, h.name, c.id, c.name, age
                    order by cm.id, h.id, h.name, c.id, c.name;
                ", [$cm_id, FinalScore::INGRESO]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataAges = DB::select("
                    select 
                        h.id as headquarter_id,
                        h.name as headquarter_name,
                        c.id as career_id,
                        c.name as career_name,
                        YEAR(cm.exam_date) - YEAR(p.birthdate) - 
                        IF(
                            DATE_FORMAT(cm.exam_date, '%m%d') < DATE_FORMAT(p.birthdate, '%m%d'), 
                            1, 
                            0
                        ) AS age,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join document_types as dt on p.document_type_id = dt.id 
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by cm.id, h.id, h.name, c.id, c.name, age
                    order by cm.id, h.id, h.name, c.id, c.name;
                ", [$cm_id, FinalScore::INGRESO]);
            }
        }

        $dataHeadquarterCareers = CareerHeadquarter::where('state', 1)->get();
        $hc = [];
        foreach($dataHeadquarterCareers as $dhc)
        {
            $code = $dhc->headquarter_id.$dhc->career_id;
            $hc[$code] = $dhc->code;
        }

        $data = [];

        foreach($dataAges as $g)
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
                    'ages' => $ages
                ];
            }

            $data[$g->headquarter_id]['careers'][$g->career_id]['total'] += $g->total;
            $data[$g->headquarter_id]['careers'][$g->career_id]['ages'][$g->age] = $g->total;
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
        foreach($totalAges as $t){
            $categories[] = $t->age;
            $dataSeries[] = $t->total;
            $total += $t->total;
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
            'ages' => $dataGeneral,
            'total' => $total
        ];
    }
}
