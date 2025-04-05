<?php

namespace App\Http\Controllers\Statistics;

use App\Exports\Statistics\Competences\FormatExport;
use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use App\Models\FinalScore;
use App\Models\Process;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class StatisticCompetenceController extends Controller
{
    public function reportForModality($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('modality', 'convocatory.process.competence_model.competences')->find($cm_id);
        $exam_date = Carbon::parse($convocatory_modality->exam_date)->format('d-m-Y');
        $modality = $convocatory_modality->modality;
        $process = $convocatory_modality->convocatory->process;
        $competences = $process->competence_model->competences;

        if($convocatory_modality->modality->type === 'admission'){
            $dataGeneral = DB::table('evaluation_competences as ec')
                            ->select(
                                'fs.id as final_score_id', 'dt.abbreviation as document_type', 'p.document_number', 'p.first_surname', 'p.second_surname', 'p.name', 
                                'h.id as headquarter_id', 'h.name as headquarter_name', 'c.id as career_id', 'c.name as career_name', 'c.abbreviature as career_abbreviature', 
                                'm.id as modality_id', 'm.name as modality_name', 'ec.competence_id', 'ec.total', 'ec.correct_question', 'ec.incorrect_question', 'ec.percentage', 
                                'ec.blank_question', 'ec.performance_level'
                            )
                            ->join('final_scores as fs', 'ec.final_score_id', '=', 'fs.id')
                            ->join('enrollments as e', 'fs.enrollment_id', '=', 'e.id')
                            ->join('postulants as post', 'e.postulant_id', '=', 'post.id')
                            ->join('people as p', 'post.person_id', '=', 'p.id')
                            ->join('document_types as dt', 'p.document_type_id', '=', 'dt.id')
                            ->join('convocatory_modality_vacancies as cmv', 'e.convocatory_modality_vacancy_id', '=', 'cmv.id')
                            ->join('convocatory_modalities as cm', 'cmv.convocatory_modality_id', '=', 'cm.id')
                            ->join('modalities as m', 'cm.modality_id', '=', 'm.id')
                            ->join('headquarters as h', 'cmv.headquarter_id', '=', 'h.id')
                            ->join('careers as c', 'cmv.career_id', '=', 'c.id')
                            ->where('fs.convocatory_modality_id', $cm_id)
                            ->orderBy('h.id')
                            ->orderBy('c.id')
                            ->orderBy('p.first_surname')
                            ->orderBy('p.second_surname')
                            ->orderBy('p.name')
                            ->orderBy('ec.id')
                            ->get();
        }else{
            $dataGeneral = DB::table('evaluation_competences as ec')
                            ->select(
                                'fs.id as final_score_id', 'dt.abbreviation as document_type', 'p.document_number', 'p.first_surname', 'p.second_surname', 'p.name', 
                                'h.id as headquarter_id', 'h.name as headquarter_name', 'c.id as career_id', 'c.name as career_name', 'c.abbreviature as career_abbreviature', 
                                'm.id as modality_id', 'm.name as modality_name', 'ec.competence_id', 'ec.total', 'ec.correct_question', 'ec.incorrect_question', 'ec.percentage', 
                                'ec.blank_question', 'ec.performance_level'
                            )
                            ->join('final_scores as fs', 'ec.final_score_id', '=', 'fs.id')
                            ->join('cepreunu_enrollments as e', 'fs.cepreunu_enrollment_id', '=', 'e.id')
                            ->join('students as post', 'e.student_id', '=', 'post.id')
                            ->join('people as p', 'post.person_id', '=', 'p.id')
                            ->join('document_types as dt', 'p.document_type_id', '=', 'dt.id')
                            ->join('convocatory_modality_vacancies as cmv', 'e.convocatory_modality_vacancy_id', '=', 'cmv.id')
                            ->join('convocatory_modalities as cm', 'cmv.convocatory_modality_id', '=', 'cm.id')
                            ->join('modalities as m', 'cm.modality_id', '=', 'm.id')
                            ->join('headquarters as h', 'cmv.headquarter_id', '=', 'h.id')
                            ->join('careers as c', 'cmv.career_id', '=', 'c.id')
                            ->where('fs.convocatory_modality_id', $cm_id)
                            ->orderBy('h.id')
                            ->orderBy('c.id')
                            ->orderBy('p.first_surname')
                            ->orderBy('p.second_surname')
                            ->orderBy('p.name')
                            ->orderBy('ec.id')
                            ->get();
        }

        $data = $this->getElementsForCompetence($dataGeneral);
        $modality_name = Str::slug($modality->name);
        $export_name = "modalidad-" . $modality_name . "-competencias-" . $exam_date . ".xlsx";

        return Excel::download(new FormatExport($competences, $data, 0), $export_name);
    }

    public function enteringForProcess($process_id)
    {
        $process = Process::with('competence_model.competences')->find($process_id);
        $competences = $process->competence_model->competences;

        $dataGeneral = DB::table('evaluation_competences as ec')
                        ->select(
                            'fs.id as final_score_id', 'dt.abbreviation as document_type', 'p.document_number', 'p.first_surname', 'p.second_surname', 'p.name', 
                            'h.id as headquarter_id', 'h.name as headquarter_name', 'c.id as career_id', 'c.name as career_name', 'c.abbreviature as career_abbreviature', 
                            'm.id as modality_id', 'm.name as modality_name', 'ec.competence_id', 'ec.total', 'ec.correct_question', 'ec.incorrect_question', 'ec.percentage', 
                            'ec.blank_question', 'ec.performance_level'
                        )
                        ->join('final_scores as fs', 'ec.final_score_id', '=', 'fs.id')
                        ->join('enrollments as e', 'fs.enrollment_id', '=', 'e.id')
                        ->join('postulants as post', 'e.postulant_id', '=', 'post.id')
                        ->join('people as p', 'post.person_id', '=', 'p.id')
                        ->join('document_types as dt', 'p.document_type_id', '=', 'dt.id')
                        ->join('convocatory_modality_vacancies as cmv', 'e.convocatory_modality_vacancy_id', '=', 'cmv.id')
                        ->join('convocatory_modalities as cm', 'cmv.convocatory_modality_id', '=', 'cm.id')
                        ->join('convocatories as conv', 'cm.convocatory_id', '=', 'conv.id')
                        ->join('modalities as m', 'cm.modality_id', '=', 'm.id')
                        ->join('headquarters as h', 'cmv.headquarter_id', '=', 'h.id')
                        ->join('careers as c', 'cmv.career_id', '=', 'c.id')
                        ->where('conv.process_id', $process_id)
                        ->where('fs.state_regulation', FinalScore::INGRESO)
                        ->orderBy('h.id')
                        ->orderBy('c.id')
                        ->orderBy('p.first_surname')
                        ->orderBy('p.second_surname')
                        ->orderBy('p.name')
                        ->orderBy('ec.id')
                        ->get();

        if(!count($dataGeneral)) return response()->json(["message" => "No se encontró registro de competencias", 'error' => 404]);

        $data = $this->getElementsForCompetence($dataGeneral);
        $process_name = Str::slug($process->name);
        $export_name = "proceso-" . $process_name . "-competencias.xlsx";

        return Excel::download(new FormatExport($competences, $data), $export_name);
    }

    public function getElementsForCompetence($dataGeneral)
    {
        $data = [];

        foreach($dataGeneral as $dg)
        {
            if(!isset($data[$dg->headquarter_id])){
                $data[$dg->headquarter_id] = [
                    'headquarter_id' => $dg->headquarter_id,
                    'headquarter_name' => $dg->headquarter_name,
                    'headquarter_abbreviation' => $this->getInitialsFromText($dg->headquarter_name),
                    'careers' => []
                ];
            }

            if(!isset($data[$dg->headquarter_id]['careers'][$dg->career_id])){
                $data[$dg->headquarter_id]['careers'][$dg->career_id] = [
                    'career_id' => $dg->career_id,
                    'career_name' => $dg->career_name,
                    'career_abbreviature' => $dg->career_abbreviature,
                    'enrollments' => []
                ];
            }

            if(!isset($data[$dg->headquarter_id]['careers'][$dg->career_id]['enrollments'][$dg->final_score_id])){
                $data[$dg->headquarter_id]['careers'][$dg->career_id]['enrollments'][$dg->final_score_id] = [
                    'final_score_id' => $dg->final_score_id,
                    'document_type' => $dg->document_type,
                    'document_number' => $dg->document_number,
                    'fullname' => $dg->first_surname . ' ' . $dg->second_surname . ', ' . $dg->name,
                    'modality_name' => $dg->modality_name,
                    'competences' => []
                ];
            }

            $data[$dg->headquarter_id]['careers'][$dg->career_id]['enrollments'][$dg->final_score_id]['competences'][$dg->competence_id] = [
                'competence_id' => $dg->competence_id,
                'total' => $dg->total,
                'correct_question' => $dg->correct_question,
                'incorrect_question' => $dg->incorrect_question,
                'blank_question' => $dg->blank_question,
                'performance_level' => $dg->performance_level,
                'percentage' => $dg->percentage/100,
            ];
        }

        return $data;
    }

    function getInitialsFromText($text) {
        $words = explode(' ', $text);
        $initials = '';
    
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
    
        return $initials;
    }
}
