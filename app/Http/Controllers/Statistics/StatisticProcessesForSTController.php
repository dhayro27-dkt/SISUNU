<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\FinalScore;
use App\Models\Process;
use Illuminate\Support\Facades\DB;

class StatisticProcessesForSTController extends Controller
{
    public function index($type, $c_id)
    {
        $process = $this->getProcess($c_id);
        $totalSchoolTypes = $this->getTotalSchoolTypes($type, $c_id);
        $school_types = $this->getSchoolTypeIndex($totalSchoolTypes);

        $ageForHeadquarterCareers = $this->getAgeForHeadquarterCareers($type, $c_id, $school_types, $totalSchoolTypes);
        $schoolTypes = $ageForHeadquarterCareers['school_types'];
        $dataGraphics = $ageForHeadquarterCareers['dataGraphics'];
        $total = $ageForHeadquarterCareers['total'];

        return response()->json([
            'process' => $process, 
            'schoolTypes' => $schoolTypes,
            'dataGraphics' => $dataGraphics, 
            'totales' => $totalSchoolTypes,
            'total' => $total
        ], 200);
    }

    public function getSchoolTypeIndex($totalSchoolTypes)
    {
        $schoolTypes = [];
        foreach($totalSchoolTypes as $st){
            $schoolTypes[$st->school_type_id] = 0;
        }
        return $schoolTypes;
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

    public function getTotalSchoolTypes($type, $c_id)
    {
        $totalSchoolTypes = [];

        if($type === 'applicants'){
            $totalSchoolTypes = DB::select("
                select
                    school_type_id,
                    school_type_name,
                    sum(total) as total
                from (
                    select
                        s.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join school_types as st on s.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id = 1 and m.type = 'admission'
                    group by s.school_type_id, st.name
                    union all
                    select
                        p.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join school_types as st on p.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id != 1 and m.type = 'admission'
                    group by p.school_type_id, st.name
                    union all
                    select 
                        s.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join school_types as st on s.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id = 1 and m.type = 'cepreunu'
                    group by s.school_type_id, st.name
                    union all
                    select
                        p.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join school_types as st on p.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id != 1 and m.type = 'cepreunu'
                    group by p.school_type_id, st.name
                ) as combined_results
                group by school_type_id, school_type_name;
            ", [$c_id, $c_id, $c_id, $c_id]);
        }else if($type === 'enterings'){
            $totalSchoolTypes = DB::select("
                select
                    school_type_id,
                    school_type_name,
                    sum(total) as total
                from (
                    select 
                        s.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join school_types as st on s.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id = 1 and fs.state_regulation = ? and m.type = 'admission'
                    group by s.school_type_id, st.name
                    union all
                    select
                        p.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join school_types as st on p.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id != 1 and fs.state_regulation = ? and m.type = 'admission'
                    group by p.school_type_id, st.name
                    union all
                    select 
                        s.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join schools as s on p.school_id = s.id
                    inner join school_types as st on s.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id = 1 and fs.state_regulation = ? and m.type = 'cepreunu'
                    group by s.school_type_id, st.name
                    union all
                    select
                        p.school_type_id,
                        st.name as school_type_name,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    inner join school_types as st on p.school_type_id = st.id
                    where con.process_id = ? and p.country_school_id != 1 and fs.state_regulation = ? and m.type = 'cepreunu'
                    group by p.school_type_id, st.name
                ) as combined_results
                group by school_type_id, school_type_name;
            ", [$c_id, FinalScore::INGRESO, $c_id, FinalScore::INGRESO, $c_id, FinalScore::INGRESO, $c_id, FinalScore::INGRESO]);
        }

        $total = 0;
        foreach($totalSchoolTypes as $tst)
        {
            $total += intval($tst->total);
        }

        $data = [];
        foreach($totalSchoolTypes as $tst)
        {
            $t = $tst->total;
            $porcentage = round(($t / $total) * 100, 2) . '%';

            $data[] = (object)[
                'school_type_id' => $tst->school_type_id,
                'school_type_name' => $tst->school_type_name,
                'total' => $tst->total,
                'porcentage' => $porcentage,
            ];
        }

        return $data;
    }

    public function getAgeForHeadquarterCareers($type, $c_id, $schoolTypes, $totalSchoolTypes)
    {
        $dataSchoolTypes = [];

        if($type === 'applicants'){
            $dataSchoolTypes = DB::select("
                select 
                    headquarter_id, 
                    headquarter_name, 
                    career_id,
                    career_name,
                    school_type_id,
                    sum(total) as total
                from (select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END as school_type_id,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where con.process_id = ? and m.type = 'admission'
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
                    union all
                    select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END as school_type_id,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where con.process_id = ? and m.type = 'cepreunu'
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
                ) as combinated_results
                group by headquarter_id, headquarter_name, career_id, career_name, school_type_id
                order by headquarter_id, career_id;
            ", [$c_id, $c_id]);
        }else if($type === 'enterings'){
            $dataSchoolTypes = DB::select("
                select 
                    headquarter_id, 
                    headquarter_name, 
                    career_id,
                    career_name,
                    school_type_id,
                    sum(total) as total
                from (select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END as school_type_id,
                        count(*) as total
                    from final_scores as fs
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where con.process_id = ? and fs.state_regulation = ? and m.type = 'admission'
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
                    union all
                    select 
                        h.id as headquarter_id, 
                        h.name as headquarter_name, 
                        c.id as career_id,
                        c.name as career_name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END as school_type_id,
                        count(*) as total
                    from final_scores as fs
                    inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                    inner join students as p on e.student_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where con.process_id = ? and fs.state_regulation = ? and m.type = 'cepreunu' 
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
                ) as combinated_results
                group by headquarter_id, headquarter_name, career_id, career_name, school_type_id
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

        $totalSchoolTypesForIndex = [];

        $categories = [];
        $dataSeries = [];
        $total = 0;
        foreach($totalSchoolTypes as $t){
            $categories[] = $t->school_type_name;
            $dataSeries[] = $t->total;
            $total += $t->total;

            $totalSchoolTypesForIndex[$t->school_type_id] = $t->total;
        }

        $data = [];
        foreach($dataSchoolTypes as $g)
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
                    'numbers' => $schoolTypes,
                    'porcentages' => $schoolTypes,
                ];
            }

            $data[$g->headquarter_id]['careers'][$g->career_id]['total'] += $g->total;
            $data[$g->headquarter_id]['careers'][$g->career_id]['numbers'][$g->school_type_id] = $g->total;
            $data[$g->headquarter_id]['careers'][$g->career_id]['porcentages'][$g->school_type_id] = round(($g->total / $totalSchoolTypesForIndex[$g->school_type_id])*100, 2) . '%';
        }
        
        $dataGeneral = [];

        foreach($data as $i => $d)
        {
            // foreach($data[$i]['careers'] as $j => $c){
            //     foreach($data[$i]['careers'][$j]['porcentages'] as $k => $p){
            //         $totalGeneral = $data[$i]['careers'][$j]['total'];
            //         $totalST = $data[$i]['careers'][$j]['numbers'][$k];
            //         $data[$i]['careers'][$j]['porcentages'][$k] = round(($totalST/$totalGeneral) * 100, 2) . '%';
            //     }
            // }

            $data[$i]['careers_total'] = count($data[$i]['careers']);
            $data[$i]['careers'] = array_values($data[$i]['careers']);
        }
        $dataGeneral = array_values($data);

        $yTitle = $type === 'applicants' ? 'N° Postulantes' : 'N° Ingresantes';

        return [
            'dataGraphics' => [
                'xTitle' => 'Tipos de colegio',
                'yTitle' => $yTitle,
                'categories' => $categories,
                'series' => [
                    [
                        'name' => $yTitle,
                        'data' => $dataSeries
                    ]
                ]
            ],
            'school_types' => $dataGeneral,
            'total' => $total
        ];
    }
}
