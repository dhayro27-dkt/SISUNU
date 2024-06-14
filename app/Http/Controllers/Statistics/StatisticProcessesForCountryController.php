<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\FinalScore;
use App\Models\Process;
use Illuminate\Support\Facades\DB;

class StatisticProcessesForCountryController extends Controller
{
    public function index($type, $cm_id)
    {
        $process = $this->getProcess($cm_id);
        $totalCountries = $this->getTotalCountries($type, $cm_id);
        $countries = $this->getCountriesIndex($totalCountries);

        $ageForHeadquarterCareers = $this->getCountryForHeadquarterCareers($type, $cm_id, $countries, $totalCountries);
        $countries = $ageForHeadquarterCareers['countries'];
        $dataGraphics = $ageForHeadquarterCareers['dataGraphics'];
        $total = $ageForHeadquarterCareers['total'];

        return response()->json([
            'process' => $process,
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

    public function getProcess($p_id)
    {
        $process = Process::find($p_id);
        
        $data = [
            'p_id' => $process->id,
            'p_name' => 'PROCESO DE ADMISIÓN ' . $process->name,
        ];

        return $data;
    }

    public function getTotalCountries($type, $p_id)
    {
        $totalCountries = [];

        if($type === 'applicants'){
            $totalCountries = DB::select("
                select
                    country_id,
                    country_name,
                    department_code,
                    department_name,
                    sum(total) as total
                from (select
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'admission' and p.country_school_id = 1
                    group by p.country_school_id, c.name, department_code, u.department
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'admission' and p.country_school_id != 1
                    group by p.country_school_id, c.name
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'cepreunu' and p.country_school_id = 1
                    group by p.country_school_id, c.name, department_code, u.department
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'cepreunu' and p.country_school_id != 1
                    group by p.country_school_id, c.name
                ) as combinated_results
                group by country_id, country_name, department_code, department_name
                order by country_id, department_code
            ", [$p_id, $p_id, $p_id, $p_id]);
        }else if($type === 'enterings'){
            $totalCountries = DB::select("
                select
                    country_id,
                    country_name,
                    department_code,
                    department_name,
                    sum(total) as total
                from (select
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'admission' and p.country_school_id = 1 and fs.state_regulation = ?
                    group by p.country_school_id, c.name, department_code, u.department
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'admission' and p.country_school_id != 1 and fs.state_regulation = ?
                    group by p.country_school_id, c.name
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'cepreunu' and p.country_school_id = 1 and fs.state_regulation = ?
                    group by p.country_school_id, c.name, department_code, u.department
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    where con.process_id = ? and m.type = 'cepreunu' and p.country_school_id != 1 and fs.state_regulation = ?
                    group by p.country_school_id, c.name
                ) as combinated_results
                group by country_id, country_name, department_code, department_name
                order by country_id, department_code
            ", [$p_id, FinalScore::INGRESO, $p_id, FinalScore::INGRESO, $p_id, FinalScore::INGRESO, $p_id, FinalScore::INGRESO]);
        }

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

    public function getCountryForHeadquarterCareers($type, $cm_id, $countries, $totalCountries)
    {
        $dataCountries = [];

        if($type === 'applicants'){
            $dataCountries = DB::select("
                select
                    headquarter_id,
                    headquarter_name,
                    career_id,
                    career_name,
                    country_id,
                    country_name,
                    department_code,
                    department_name,
                    sum(total) as total
                from (select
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and p.country_school_id = 1 and m.type = 'admission'
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and m.type = 'admission' and p.country_school_id != 1
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and p.country_school_id = 1 and m.type = 'cepreunu'
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and m.type = 'cepreunu' and p.country_school_id != 1
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                ) as combinated_results
                group by headquarter_id, headquarter_name, career_id, career_name, country_id, country_name, department_code, department_name
                order by headquarter_id, career_id;
            ", [$cm_id, $cm_id, $cm_id, $cm_id]);
        }else if($type === 'enterings'){
            $dataCountries = DB::select("
                select
                    headquarter_id,
                    headquarter_name,
                    career_id,
                    career_name,
                    country_id,
                    country_name,
                    department_code,
                    department_name,
                    sum(total) as total
                from (select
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and p.country_school_id = 1 and m.type = 'admission' and fs.state_regulation = ?
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and p.country_school_id != 1 and m.type = 'admission' and fs.state_regulation = ?
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and p.country_school_id = 1 and m.type = 'cepreunu' and fs.state_regulation = ?
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name, department_code, u.department 
                    union all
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
                    inner join convocatory_modalities as cm on cmv.convocatory_modality_id = cm.id
                    inner join modalities as m on cm.modality_id = m.id
                    inner join convocatories as con on cm.convocatory_id = con.id
                    inner join headquarters as h on cmv.headquarter_id = h.id
                    inner join careers as c on cmv.career_id = c.id
                    where con.process_id = ? and m.type = 'cepreunu' and fs.state_regulation = ? and p.country_school_id != 1
                    group by h.id, h.name, c.id, c.name, p.country_school_id, c2.name
                ) as combinated_results
                group by headquarter_id, headquarter_name, career_id, career_name, country_id, country_name, department_code, department_name
                order by headquarter_id, career_id;
            ", [$cm_id, FinalScore::INGRESO, $cm_id, FinalScore::INGRESO, $cm_id, FinalScore::INGRESO, $cm_id, FinalScore::INGRESO]);
        }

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
