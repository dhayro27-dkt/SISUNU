<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\FinalScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticConvocatoriesForSexController extends Controller
{
    public function index($type, $c_id)
    {
        $convocatory = $this->getConvocatory($c_id);
        $totalGenders = $this->getTotalGenders($type, $c_id);
        $genderForHeadquarterCareers = $this->getGenderForHeadquarterCareers($type, $c_id, $totalGenders);
        $genders = $genderForHeadquarterCareers['genders'];
        $dataGraphics = $genderForHeadquarterCareers['dataGraphics'];
        return response()->json([
            'convocatory' => $convocatory, 
            'genders' => $genders, 
            'dataGraphics' => $dataGraphics, 
            'totales' => $totalGenders
        ], 200);
    }

    public function getConvocatory($c_id)
    {
        $convocatory = Convocatory::with('process')->find($c_id);
        
        $data = [
            'c_id' => $convocatory->id,
            'pc_name' => 'PROCESO DE ADMISIÓN ' . $convocatory->process->name . ' ' . $convocatory->name,
        ];

        return $data;
    }

    public function getTotalGenders($type, $c_id)
    {
        $totalGenders = [];

        if($type === 'applicants'){
            $totalGenders = DB::select("
                    select
                        gender,
                        sum(total) as total
                    from (
                        select
                            p.gender,
                            count(*) as total
                        from final_scores as fs
                        inner join enrollments as e on fs.enrollment_id = e.id
                        inner join postulants as post on e.postulant_id = post.id
                        inner join people as p on post.person_id = p.id
                        inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                        inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                        inner join modalities as m on cm.modality_id = m.id
                        where cm.convocatory_id = ? and m.type = 'admission'
                        group by p.gender
                        union all
                        select
                            p.gender,
                            count(*) as total
                        from final_scores as fs
                        inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                        inner join students as post on e.student_id = post.id
                        inner join people as p on post.person_id = p.id
                        inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                        inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                        inner join modalities as m on cm.modality_id = m.id
                        where cm.convocatory_id = ? and m.type = 'cepreunu'
                        group by p.gender
                    ) as combinated_results
                    group by gender;
            ", [$c_id, $c_id]);
                
        }else if($type === 'enterings'){
            $totalGenders = DB::select("
                select
                    gender,
                    sum(total) as total
                from (
                    select
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as post on e.postulant_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    where cm.convocatory_id = ? and fs.state_regulation = ? and m.type = 'admission'
                    group by p.gender
                    union all
                    select
                        p.gender,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as post on e.student_id = post.id
                    inner join people as p on post.person_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    where cm.convocatory_id = ? and fs.state_regulation = ? and m.type = 'cepreunu'
                    group by p.gender
                ) as combinated_results
                group by gender;
            ", [$c_id, FinalScore::INGRESO, $c_id, FinalScore::INGRESO]);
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

    public function getGenderForHeadquarterCareers($type, $c_id, $totalGenders)
    {
        $dataGenders = [];

        if($type === 'applicants'){
            $dataGenders = DB::select("
                select
                    headquarter_id, 
                    headquarter_name, 
                    career_id,
                    career_name, 
                    gender,
                    sum(total) as total
                from (select 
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cm.convocatory_id = ? and m.type = 'admission'
                    group by h.id, h.name, c.id, c.name, p.gender
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where cm.convocatory_id = ? and m.type = 'cepreunu'
                    group by h.id, h.name, c.id, c.name, p.gender
                ) as combinated_results
                group by headquarter_id, headquarter_name, career_id, career_name, gender
                order by headquarter_id, career_id;
            ", [$c_id, $c_id]);
        }else if($type === 'enterings'){
                $dataGenders = DB::select("
                        select 
                            headquarter_id, 
                            headquarter_name, 
                            career_id,
                            career_name, 
                            gender,
                            sum(total) as total
                        from (select 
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
                            inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                            inner join modalities as m on cm.modality_id = m.id
                            inner join headquarters as h on cmv.headquarter_id = h.id
                            inner join careers as c on cmv.career_id = c.id
                            where cm.convocatory_id = ? and fs.state_regulation = ? and m.type = 'admission'
                            group by h.id, h.name, c.id, c.name, p.gender
                            union all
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
                            inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                            inner join modalities as m on cm.modality_id = m.id
                            inner join headquarters as h on cmv.headquarter_id = h.id
                            inner join careers as c on cmv.career_id = c.id
                            where cm.convocatory_id = ? and fs.state_regulation = ? and m.type = 'cepreunu'
                            group by h.id, h.name, c.id, c.name, p.gender
                        ) as combineted_results
                        group by headquarter_id, headquarter_name, career_id, career_name, gender
                        order by headquarter_id, career_id;
                ", [$c_id, FinalScore::INGRESO, $c_id, FinalScore::INGRESO]);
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
