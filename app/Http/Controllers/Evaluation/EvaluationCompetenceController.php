<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use App\Models\CourseScore;
use App\Models\EvaluationCompetence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationCompetenceController extends Controller
{
    public function viewReport($cm_id)
    {
        $total_competences = EvaluationCompetence::whereRelation('final_score', 'convocatory_modality_id', $cm_id)
                                                    ->count();

        return response()->json($total_competences, 200);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $convocatory_modality_id = $request->convocatory_modality_id;
            //EvaluationCompetence::whereRelation('final_score', 'convocatory_modality_id', $convocatory_modality_id)->delete();

            $convocatory_modality = ConvocatoryModality::with('convocatory.process')->find($convocatory_modality_id);
            $process = $convocatory_modality->convocatory->process;
            $process_id = $process->id;

            $coursesWithCompetences = DB::table('competence_course as cc')
                            ->select('c.id as competence_id', 'cc.course_id')
                            ->join('competences as c', 'cc.competence_id', '=', 'c.id')
                            ->join('competence_models as cm', 'c.competence_model_id', '=', 'cm.id')
                            ->where('cm.id', $process->competence_model_id)
                            ->get();

            $courseIds = $coursesWithCompetences->pluck('course_id')->toArray();
            $competences = $coursesWithCompetences->pluck('competence_id', 'course_id');
            
            $courseScoreAdmission = CourseScore::select(
                                'fs.id as final_score_id',
                                'course_scores.range_scores',
                                'course_scores.course_id',
                                'course_scores.area_id',
                                'e.correct_score',
                                'e.incorrect_score',
                                'e.blank_score'
                            )
                            ->whereRelation('evaluation_variable.convocatory_modality.convocatory', 'process_id', $process_id)
                            ->join('final_scores as fs', 'course_scores.enrollment_id', '=', 'fs.enrollment_id')
                            ->join('exams as e', 'course_scores.exam_id', '=', 'e.id')
                            ->where('fs.convocatory_modality_id', $convocatory_modality_id)
                            ->whereIn('course_scores.course_id', $courseIds)
                            ->get();
                            
            $courseScoreCepreunu = CourseScore::select(
                                'fs.id as final_score_id',
                                'course_scores.range_scores',
                                'course_scores.course_id',
                                'course_scores.area_id',
                                'e.correct_score',
                                'e.incorrect_score',
                                'e.blank_score'
                            )
                            ->whereRelation('evaluation_variable.convocatory_modality.convocatory', 'process_id', $process_id)
                            ->join('final_scores as fs', 'course_scores.cepreunu_enrollment_id', '=', 'fs.cepreunu_enrollment_id')
                            ->join('exams as e', 'course_scores.exam_id', '=', 'e.id')
                            ->where('fs.convocatory_modality_id', $convocatory_modality_id)
                            ->whereIn('course_scores.course_id', $courseIds)
                            ->get();

            $courseScore = collect($courseScoreAdmission)->concat($courseScoreCepreunu);
            
            $dataCourseScores = $this->getDataScoresCourse($courseScore, $competences);
            
            $dataChunks = array_chunk($dataCourseScores, 1000);
            
            foreach ($dataChunks as $chunk) {
                EvaluationCompetence::insert($chunk);
            }
        
            DB::commit();

            return response()->json(['message' => 'La evaluación por competencias se realizó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Ha ocurrido un error en la evaluación. Por favor, inténtelo de nuevo.'], 500);
        }

    }

    public function getDataScoresCourse($courseScore, $competences)
    {
        $data = [];

        foreach($courseScore as $cs)
        {
            if(!isset($competences[$cs->course_id])) continue;

            $competence_id = $competences[$cs->course_id];
            $final_score_id = $cs->final_score_id;

            $total = 0;

            if(!isset($data[$final_score_id][$competence_id])){
                $data[$final_score_id][$competence_id] = [
                    'final_score_id' => $final_score_id,
                    'competence_id' => $competence_id,
                    'percentage' => 0.0,
                    'total' => 0,
                    'performance_level' => '',
                    'correct_question' => 0,
                    'incorrect_question' => 0,
                    'blank_question' => 0
                ];
            }

            foreach($cs->range_scores as $rs)
            {
                if($rs['score'] == $cs->correct_score) {
                    $data[$final_score_id][$competence_id]['correct_question']++;
                    $data[$final_score_id][$competence_id]['total']++;
                }
                if($rs['score'] == $cs->incorrect_score) {
                    $data[$final_score_id][$competence_id]['incorrect_question']++;
                    $data[$final_score_id][$competence_id]['total']++;
                }
                if($rs['score'] == $cs->blank_score){
                    $data[$final_score_id][$competence_id]['blank_question']++;
                    $data[$final_score_id][$competence_id]['total']++;
                } 
            }

            $total = $data[$final_score_id][$competence_id]['total'];
            $correct_score = $data[$final_score_id][$competence_id]['correct_question'];

            $percentage = round(($correct_score / $total) * 100, 2);

            $performane_level = $this->determineLevel($total, $correct_score);

            $data[$final_score_id][$competence_id]['percentage'] = $percentage;
            $data[$final_score_id][$competence_id]['performance_level'] = $performane_level;
        }

        $dataCompetences = [];

        foreach ($data as $final_score_id => $courses) {
            foreach ($courses as $course_id => $course_data) {
                // Agregar cada curso al nuevo array en el formato deseado
                $dataCompetences[] = $course_data;
            }
        }

        return $dataCompetences;
    }

    public function determineLevel($total, $number){
        $level_size = $total / 5;
        
        $low_limit = $level_size;
        $medium_limit = $level_size * 2;
        $high_limit = $level_size * 3;
        $very_high_limit = $level_size * 4;

        if($number > $very_high_limit) return 'MUY ALTO';
        if($number > $high_limit) return 'ALTO';
        if($number > $medium_limit) return 'MEDIO';
        if($number > $low_limit) return 'BAJO';
        return 'MUY BAJO';
    }

    public function destroy($cm_id)
    {
        DB::beginTransaction();

        try {

            EvaluationCompetence::whereRelation('final_score', 'convocatory_modality_id', $cm_id)->delete();

            DB::commit();
        
            return response()->json(['message' => 'Se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Hubo problemas al eliminar las competencias', 'error' => $e], 500);
        }
    }
}
