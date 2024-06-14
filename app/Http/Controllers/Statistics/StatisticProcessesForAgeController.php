<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\FinalScore;
use App\Models\Process;
use Illuminate\Support\Facades\DB;

class StatisticProcessesForAgeController extends Controller
{
    public function index($type, $p_id)
    {
        $process = $this->getProcess($p_id);
        $totalAges = $this->getTotalAges($type, $p_id);
        $ages = $this->getAgesIndex($totalAges);

        $ageForHeadquarterCareers = $this->getAgeForHeadquarterCareers($type, $p_id, $ages, $totalAges);
        $ages = $ageForHeadquarterCareers['ages'];
        $dataGraphics = $ageForHeadquarterCareers['dataGraphics'];
        $total = $ageForHeadquarterCareers['total'];

        return response()->json([
            'process' => $process, 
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

    public function getProcess($p_id)
    {
        $process = Process::find($p_id);
        
        $data = [
            'p_id' => $process->id,
            'p_name' => 'PROCESO DE ADMISIÓN ' . $process->name,
        ];

        return $data;
    }

    public function getTotalAges($type, $p_id)
    {
        $totalAges = [];

        if($type === 'applicants'){
            $totalAges = DB::select("
                select
                    age,
                    sum(total) as total
                from (select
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
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    where con.process_id = ? and m.type = 'admission'
                    group by age
                    union all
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
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    where con.process_id = ? and m.type = 'cepreunu'
                    group by age
                ) as combinated_results
                group by age
                order by age;
            ", [$p_id, $p_id]);
        }else if($type === 'enterings'){
            $totalAges = DB::select("
                select
                    age,
                    sum(total) as total
                from(select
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
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    where con.process_id = ? and fs.state_regulation = ? and m.type = 'admission'
                    group by age
                    union all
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
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    where con.process_id = ? and fs.state_regulation = ? and m.type = 'cepreunu'
                    group by age
                ) as combinated_results
                group by age
                order by age;
            ", [$p_id, FinalScore::INGRESO, $p_id, FinalScore::INGRESO]);
        }

        return $totalAges;
    }

    public function getAgeForHeadquarterCareers($type, $p_id, $ages, $totalAges)
    {
        $dataAges = [];

        if($type === 'applicants'){
            $dataAges = DB::select("
                select
                    headquarter_id,
                    headquarter_name,
                    career_id,
                    career_name,
                    age,
                    sum(total) as total
                from (select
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
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    where con.process_id = ? and m.type = 'admission'
                    group by h.id, h.name, c.id, c.name, age
                    union all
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
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and m.type = 'cepreunu'
                    group by h.id, h.name, c.id, c.name, age
                ) as combinated_results
                group by headquarter_id, headquarter_name, career_id, career_name, age
                order by headquarter_id, headquarter_name, career_id, career_name;
            ", [$p_id, $p_id]);
        }else if($type === 'enterings'){
            $dataAges = DB::select("
                select
                    headquarter_id,
                    headquarter_name,
                    career_id,
                    career_name,
                    age,
                    sum(total) as total
                from (select 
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
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and fs.state_regulation = ? and m.type = 'admission'
                    group by h.id, h.name, c.id, c.name, age
                    union all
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
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and fs.state_regulation = ? and m.type = 'cepreunu'
                    group by h.id, h.name, c.id, c.name, age
                ) as combinated_results
                group by headquarter_id, headquarter_name, career_id, career_name, age
                order by headquarter_id, headquarter_name, career_id, career_name;
            ", [$p_id, FinalScore::INGRESO, $p_id, FinalScore::INGRESO]);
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
