<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\ConvocatoryModality;
use App\Models\FinalScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticModalitiesForSTController extends Controller
{
    public function index($type, $cm_id)
    {
        $convocatory_modality = $this->getConvocatoryModality($cm_id);
        $totalSchoolTypes = $this->getTotalSchoolTypes($type, $cm_id, $convocatory_modality);
        $school_types = $this->getSchoolTypeIndex($totalSchoolTypes);

        $ageForHeadquarterCareers = $this->getAgeForHeadquarterCareers($type, $cm_id, $school_types, $totalSchoolTypes, $convocatory_modality);
        $schoolTypes = $ageForHeadquarterCareers['school_types'];
        $dataGraphics = $ageForHeadquarterCareers['dataGraphics'];
        $total = $ageForHeadquarterCareers['total'];

        return response()->json([
            'convocatory_modality' => $convocatory_modality, 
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

    public function getTotalSchoolTypes($type, $cm_id, $convocatory_modality)
    {
        $totalSchoolTypes = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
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
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join schools as s on p.school_id = s.id
                        inner join school_types as st on s.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id = 1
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
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join school_types as st on p.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id != 1
                        group by p.school_type_id, st.name
                    ) as combined_results
                    group by school_type_id, school_type_name;
                ", [$cm_id, $cm_id]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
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
                        inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                        inner join students as p on e.student_id = p.id
                        inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join schools as s on p.school_id = s.id
                        inner join school_types as st on s.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id = 1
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
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join school_types as st on p.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id != 1
                        group by p.school_type_id, st.name
                    ) as combined_results
                    group by school_type_id, school_type_name;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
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
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join schools as s on p.school_id = s.id
                        inner join school_types as st on s.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id = 1 and fs.state_regulation = ?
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
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join school_types as st on p.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id != 1 and fs.state_regulation = ?
                        group by p.school_type_id, st.name
                    ) as combined_results
                    group by school_type_id, school_type_name;
                ", [$cm_id, FinalScore::INGRESO, $cm_id, FinalScore::INGRESO]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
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
                        inner join cepreunu_enrollments as e on fs.cepreunu_enrollment_id = e.id
                        inner join students as p on e.student_id = p.id
                        inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join schools as s on p.school_id = s.id
                        inner join school_types as st on s.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id = 1 and fs.state_regulation = ?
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
                        inner join headquarters as h on cmv.headquarter_id = h.id
                        inner join careers as c on cmv.career_id = c.id
                        inner join school_types as st on p.school_type_id = st.id
                        where cmv.convocatory_modality_id = ? and p.country_school_id != 1 and fs.state_regulation = ?
                        group by p.school_type_id, st.name
                    ) as combined_results
                    group by school_type_id, school_type_name;
                ", [$cm_id, FinalScore::INGRESO, $cm_id, FinalScore::INGRESO]);
            }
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

    public function getAgeForHeadquarterCareers($type, $cm_id, $schoolTypes, $totalSchoolTypes, $convocatory_modality)
    {
        $dataSchoolTypes = [];

        if($type === 'applicants'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataSchoolTypes = DB::select("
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
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where cmv.convocatory_modality_id = ? 
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
                    order by h.id, c.id;
                ", [$cm_id]);

            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataSchoolTypes = DB::select("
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
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where cmv.convocatory_modality_id = 113 
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
                    order by h.id, c.id;
                ", [$cm_id]);
            }
        }else if($type === 'enterings'){
            if($convocatory_modality['modality_type'] === 'admission'){
                $dataSchoolTypes = DB::select("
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
                    inner join enrollments as e on fs.enrollment_id = e.id
                    inner join postulants as p on e.postulant_id = p.id
                    inner join convocatory_modality_vacancies as cmv on e.convocatory_modality_vacancy_id = cmv.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ? 
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
                    order by h.id, c.id;
                ", [$cm_id, FinalScore::INGRESO]);
            }else if($convocatory_modality['modality_type'] === 'cepreunu'){
                $dataSchoolTypes = DB::select("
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
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    left join schools as s on p.school_id = s.id
                    where cmv.convocatory_modality_id = ? and fs.state_regulation = ? 
                    group by h.id, h.name, c.id, c.name,
                        CASE 
                            WHEN p.country_school_id = 1 THEN s.school_type_id
                            ELSE p.school_type_id 
                        END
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
