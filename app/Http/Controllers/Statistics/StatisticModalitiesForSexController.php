<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\ConvocatoryModality;
use App\Models\FinalScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticModalitiesForSexController extends Controller
{
    public function index($type, $cm_id)
    {
        $convocatory_modality = $this->getConvocatoryModality($cm_id);
        $totalGenders = $this->getTotalGenders($type, $cm_id, $convocatory_modality);
        $genderForHeadquarterCareers = $this->getGenderForHeadquarterCareers($type, $cm_id, $totalGenders, $convocatory_modality);
        $genders = $genderForHeadquarterCareers['genders'];
        $dataGraphics = $genderForHeadquarterCareers['dataGraphics'];
        return response()->json([
            'convocatory_modality' => $convocatory_modality, 
            'genders' => $genders, 
            'dataGraphics' => $dataGraphics, 
            'totales' => $totalGenders
        ], 200);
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

    public function getTotalGenders($type, $cm_id, $convocatory_modality)
    {
        $totalGenders = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $totalGenders = DB::select("
                    select
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ?
                    group by p.gender;
                ", [$cm_id]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $totalGenders = DB::select("
                    select
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ?
                    group by p.gender;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $totalGenders = DB::select("
                    select
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by p.gender;
                ", [$cm_id, FinalScore::INGRESO]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $totalGenders = DB::select("
                    select
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by p.gender;
                ", [$cm_id, FinalScore::INGRESO]);
            }
        }

        $totalMale = 0.0;
        $totalFemale = 0.0;
        
        foreach($totalGenders as $tg)
        {
            if($tg->gender === 'M') $totalMale = $tg->total;
            if($tg->gender === 'F') $totalFemale += $tg->total;
        }

        $total = $totalMale + $totalFemale;

        $percentageMale = round(($totalMale / $total)*100, 2);
        $percentageFemale = round(($totalFemale / $total)*100, 2);

        return [
            'total' => $total,
            'male_total' => $totalMale,
            'female_total' => $totalFemale,
            'percentage_male_total' => $percentageMale,
            'percentage_female_total' => $percentageFemale,
        ];
    }

    public function getGenderForHeadquarterCareers($type, $cm_id, $totalGenders, $convocatory_modality)
    {
        $dataGenders = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataGenders = DB::select("
                    select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name, 
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ?
                    group by h.id, h.name, c.id, c.name, p.gender
                    order by h.id, c.id;
                ", [$cm_id]);

            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataGenders = DB::select("
                    select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name, 
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ?
                    group by h.id, h.name, c.id, c.name, p.gender
                    order by h.id, c.id;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataGenders = DB::select("
                    select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name, 
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by h.id, h.name, c.id, c.name, p.gender
                    order by h.id, c.id;
                ", [$cm_id, FinalScore::INGRESO]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataGenders = DB::select("
                    select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name, 
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ?
                    group by h.id, h.name, c.id, c.name, p.gender
                    order by h.id, c.id;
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
        $totalMale = isset($totalGenders['male_total']) ? $totalGenders['male_total'] : 0.0;
        $totalFemale = isset($totalGenders['male_total']) ? $totalGenders['female_total'] : 0.0;

        foreach($dataGenders as $g)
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
                    'male' => 0,
                    'female' => 0,
                    'female_percentage' => 0,
                    'male_percentage' => 0,
                    'total' => 0,
                ];
            }

            $data[$g->headquarter_id]['careers'][$g->career_id]['total'] += $g->total;

            if($g->gender === 'M'){
                $data[$g->headquarter_id]['careers'][$g->career_id]['male'] = $g->total;
                $data[$g->headquarter_id]['careers'][$g->career_id]['male_percentage'] = round(($g->total/$totalMale)*100, 2);
            }

            if($g->gender === 'F'){
                $data[$g->headquarter_id]['careers'][$g->career_id]['female'] = $g->total;
                $data[$g->headquarter_id]['careers'][$g->career_id]['female_percentage'] = round(($g->total/$totalFemale)*100, 2);
            }
        }

        $dataGeneral = [];
        $categories = [];
        $dataMale = [];
        $dataFemale = [];
        foreach($data as $i => $d)
        {
            $data[$i]['careers_total'] = count($data[$i]['careers']);
            $data[$i]['careers'] = array_values($data[$i]['careers']);
            
            foreach($data[$i]['careers'] as $c){
                $categories[] = $c['career_code'];
                $dataMale[] = $c['male'];
                $dataFemale[] = $c['female'];
            }
        }

        $dataGeneral = array_values($data);
        $yTitle = $type === 'applicants' ? 'Postulantes' : 'Ingresantes';

        return [
            'dataGraphics' => [
                // 'label' => 'TOTAL DE POSTULANTES POR CARRERA PROFESIONAL SEGÚN SEXO',
                'yTitle' => $yTitle,
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'MASCULINO',
                        'data' => $dataMale
                    ],
                    [
                        'name' => 'FEMENINO',
                        'data' => $dataFemale
                    ]
                ]
            ],
            'genders' => $dataGeneral
        ];
    }
}
