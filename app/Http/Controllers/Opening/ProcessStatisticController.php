<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\FinalScore;
use App\Models\Process;
use App\Models\ProcessVacancy;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProcessStatisticController extends Controller
{
    public function index($process_id)
    {
        $process = Process::find($process_id);
        return view('pages.opening.processes.statistics', compact('process'));
    }

    public function getVacanciesEnrollments($process_id)
    {
        $now = Carbon::now()->format('Y-m-d');

        $headerModalities = $this->getHeaderModalities($process_id);
        $enrollmentsForSex = $this->getTotalEnrollmentForSex($process_id, $now);
        $enteringForSex = $this->getTotalEnteringForSex($process_id, $now);

        $body = [];
        $total = [];
        $totalCareers = [];
        $totalGeneral = [];
        
        foreach($headerModalities as $hm)
        {
            if(!isset($body[$hm->headquarter_id])){
                $body[$hm->headquarter_id] = [
                    'headquarter_id' => $hm->headquarter_id,
                    'headquarter_name' => $hm->headquarter_name,
                    'careers' => []
                ];
            }

            if(!isset($body[$hm->headquarter_id]['careers'][$hm->career_id])){
                $body[$hm->headquarter_id]['careers'][$hm->career_id] = [
                    'career_id' => $hm->career_id,
                    'career_name' => $hm->career_name,
                    'modalities' => []
                ];
            }

            $male = isset($enrollmentsForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['M']) ? $enrollmentsForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['M'] : 0;
            $female = isset($enrollmentsForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['F']) ? $enrollmentsForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['F'] : 0;

            $eMale = isset($enteringForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['M']) ? $enteringForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['M'] : 0;
            $eFemale = isset($enteringForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['F']) ? $enteringForSex[$hm->modality_id][$hm->headquarter_id][$hm->career_id]['F'] : 0;

            $body[$hm->headquarter_id]['careers'][$hm->career_id]['modalities'][$hm->modality_id] = [
                'modality_id' => $hm->modality_id,
                'modality_name' => $hm->modality_name,
                'vacancy_total' => $hm->vacancy_total,
                'postulant_total' => $male + $female,
                'postulant_female' => $female,
                'postulant_male' => $male,
                'entering_total' => $eMale + $eFemale,
                'entering_female' => $eFemale,
                'entering_male' => $eMale,
            ];

            if(!isset($header[$hm->modality_id])){
                $header[$hm->modality_id] = [
                    'modality_id' => $hm->modality_id,
                    'modality_name' => $hm->modality_name
                ];
            }

            if(!isset($total[$hm->modality_id])){
                $total[$hm->modality_id] = [
                    'vacancy_total' => 0,
                    'postulant_total' => 0,
                    'postulant_female' => 0,
                    'postulant_male' => 0,
                    'entering_total' => 0,
                    'entering_female' => 0,
                    'entering_male' => 0
                ];
            }

            $total[$hm->modality_id]['vacancy_total'] += $hm->vacancy_total;
            $total[$hm->modality_id]['postulant_total'] += $male + $female;
            $total[$hm->modality_id]['postulant_female'] += $female;
            $total[$hm->modality_id]['postulant_male'] += $male;
            $total[$hm->modality_id]['entering_total'] += $eMale + $eFemale;
            $total[$hm->modality_id]['entering_female'] += $eFemale;
            $total[$hm->modality_id]['entering_male'] += $eMale;

            if(!isset($totalCareers[$hm->headquarter_id][$hm->career_id])){
                $totalCareers[$hm->headquarter_id][$hm->career_id] = [
                    'postulant_total' => 0,
                    'postulant_female' => 0,
                    'postulant_male' => 0,
                    'vacancy_total' => 0,
                    'entering_total' => 0,
                    'entering_female' => 0,
                    'entering_male' => 0
                ];
            }

            $totalCareers[$hm->headquarter_id][$hm->career_id]['postulant_total'] += $male + $female;
            $totalCareers[$hm->headquarter_id][$hm->career_id]['postulant_female'] += $female;
            $totalCareers[$hm->headquarter_id][$hm->career_id]['postulant_male'] += $male;
            $totalCareers[$hm->headquarter_id][$hm->career_id]['vacancy_total'] += $hm->vacancy_total;
            $totalCareers[$hm->headquarter_id][$hm->career_id]['entering_total'] += $eMale + $eFemale;
            $totalCareers[$hm->headquarter_id][$hm->career_id]['entering_female'] += $eFemale;
            $totalCareers[$hm->headquarter_id][$hm->career_id]['entering_male'] += $eMale;

            if(!isset($totalGeneral['total'])) $totalGeneral['total'] = 0;
            if(!isset($totalGeneral['M'])) $totalGeneral['M'] = 0;
            if(!isset($totalGeneral['F'])) $totalGeneral['F'] = 0;
            if(!isset($totalGeneral['tvacancy'])) $totalGeneral['tvacancy'] = 0;
            if(!isset($totalGeneral['etotal'])) $totalGeneral['etotal'] = 0;
            if(!isset($totalGeneral['eM'])) $totalGeneral['eM'] = 0;
            if(!isset($totalGeneral['eF'])) $totalGeneral['eF'] = 0;

            $totalGeneral['total'] += $male + $female;
            $totalGeneral['M'] += $male;
            $totalGeneral['F'] += $female;
            $totalGeneral['tvacancy'] += $hm->vacancy_total;
            $totalGeneral['etotal'] += $eMale + $eFemale;
            $totalGeneral['eM'] += $eMale;
            $totalGeneral['eF'] += $eFemale;
        }

        $header = array_values($header);
        $body = array_values($body);

        $newBody = [];
        foreach ($body as $item) {
            $item['careers'] = array_values($item['careers']); // Reasigna los índices de las carreras
            $newBody[] = $item;
        }

        return response()->json(['header' => $header, 'body' => $newBody, 'total' => $total, 'totalCareers' => $totalCareers, 'totalGeneral' => $totalGeneral]);
    }

    public function getHeaderModalities($process_id)
    {
        $sql = "
            select m.id as modality_id, m.name as modality_name, h.id as headquarter_id, h.name as headquarter_name,
                c.id as career_id, c.name as career_name, pv.total as vacancy_total
            from process_vacancies pv
            inner join modalities m on pv.modality_id = m.id
            inner join headquarters h on pv.headquarter_id = h.id
            inner join careers c on pv.career_id = c.id
            where pv.process_id = ?
            order by h.id, c.id, m.id;
        ";

        $redistributed_total = ProcessVacancy::where('process_id', $process_id)->sum('redistributed_total');

        if($redistributed_total > 0) $sql = str_replace('pv.total', 'pv.redistributed_total', $sql);

        $vacancyGeneral = DB::select($sql, [$process_id]);

        return $vacancyGeneral;
    }

    public function getTotalVacanciesForModality($process_id, $now)
    {
        $vacancies = DB::select("
                        select m.id as modality_id, cmv.headquarter_id, cmv.career_id, 
                            sum(cmv.total) as vacancy_total,
                            sum(cmv.available) as vacancy_available,
                            sum(cmv.cover) as vacancy_cover,
                            sum(cmv.tie) as vacancy_tie
                        from convocatory_modality_vacancies as cmv
                        inner join convocatory_modalities cm on cmv.convocatory_modality_id = cm.id 
                        inner join convocatories c on cm.convocatory_id = c.id 
                        inner join modalities m on cm.modality_id = m.id
                        where c.process_id = ? and cm.exam_date <= ?
                        group by m.id, cmv.headquarter_id, cmv.career_id;
                    ", [$process_id, $now]);

        $vacanciesData = [];

        foreach ($vacancies as $v) {
            $modality_id = $v->modality_id;
            $headquarter_id = $v->headquarter_id;
            $career_id = $v->career_id;

            $vacanciesData[$modality_id][$headquarter_id][$career_id] = [
                'vacancy_total' => intval($v->vacancy_total),
                'vacancy_available' => intval($v->vacancy_available),
                'vacancy_cover' => intval($v->vacancy_cover),
                'vacancy_tie' => intval($v->vacancy_tie),
            ];
        }

        return $vacanciesData;
    }

    public function getTotalEnrollmentForSex($process_id, $now)
    {
        $enrollmentsAdmission = DB::select("
                select m.id as modality_id, cmv.headquarter_id, cmv.career_id, p.gender, count(e.id) as total
                from enrollments as e
                inner join convocatory_modality_vacancies cmv on e.convocatory_modality_vacancy_id = cmv.id
                inner join convocatory_modalities cm on cmv.convocatory_modality_id = cm.id
                inner join modalities as m on cm.modality_id = m.id
                inner join convocatories c on cm.convocatory_id = c.id
                inner join postulants as post on e.postulant_id = post.id
                inner join people p on post.person_id = p.id
                inner join final_scores fs on e.id = fs.enrollment_id
                where c.process_id = ? and cm.exam_date <= ? and m.type = 'admission' and e.state = 1
                group by m.id, cmv.headquarter_id, cmv.career_id, p.gender;
            ", [$process_id, $now]);

        $enrollmentsCepreunu = DB::select("
                select m.id as modality_id, cmv.headquarter_id, cmv.career_id, p.gender, count(e.id) as total
                from cepreunu_enrollments as e
                inner join convocatory_modality_vacancies cmv on e.convocatory_modality_vacancy_id = cmv.id
                inner join convocatory_modalities cm on cmv.convocatory_modality_id = cm.id
                inner join modalities as m on cm.modality_id = m.id
                inner join convocatories c on cm.convocatory_id = c.id
                inner join students as post on e.student_id = post.id
                inner join people p on post.person_id = p.id
                inner join final_scores fs on e.id = fs.cepreunu_enrollment_id
                where c.process_id = ? and cm.exam_date <= ? and m.type = 'cepreunu' and e.state = 1
                group by m.id, cmv.headquarter_id, cmv.career_id, p.gender;
            ", [$process_id, $now]);

        $ea = collect($enrollmentsAdmission);
        $ec = collect($enrollmentsCepreunu);
        $enrollments = $ea->concat($ec);

        $enrollmentsData = [];
        foreach ($enrollments as $e) {
            $modality_id = $e->modality_id;
            $headquarter_id = $e->headquarter_id;
            $career_id = $e->career_id;
            $gender = $e->gender;

            $enrollmentsData[$modality_id][$headquarter_id][$career_id][$gender] = $e->total;
        }

        return $enrollmentsData;
    }

    public function getTotalEnteringForSex($process_id, $now)
    {
        $entering = DB::select("
                        select m.id as modality_id, cmv.headquarter_id, cmv.career_id, p.gender, count(e.id) as total
                        from enrollments as e
                        inner join convocatory_modality_vacancies cmv on e.convocatory_modality_vacancy_id = cmv.id
                        inner join convocatory_modalities cm on cmv.convocatory_modality_id = cm.id
                        inner join modalities as m on cm.modality_id = m.id
                        inner join convocatories c on cm.convocatory_id = c.id
                        inner join postulants as post on e.postulant_id = post.id
                        inner join people p on post.person_id = p.id
                        inner join final_scores fs on e.id = fs.enrollment_id 
                        where c.process_id = ? and cm.exam_date <= ? and e.state = ? and fs.state_regulation = ?
                        group by m.id, cmv.headquarter_id, cmv.career_id, p.gender;
                    ", [$process_id, $now, Enrollment::INSCRITO, FinalScore::INGRESO]);

        $enteringData = [];

        foreach ($entering as $e) {
            $modality_id = $e->modality_id;
            $headquarter_id = $e->headquarter_id;
            $career_id = $e->career_id;
            $gender = $e->gender;

            $enteringData[$modality_id][$headquarter_id][$career_id][$gender] = $e->total;
        }

        return $enteringData;
    }

    public function getDropoutsQuitters($cm_id, $cmv_id)
    {
        return response()->json([], 200);
    }
}
