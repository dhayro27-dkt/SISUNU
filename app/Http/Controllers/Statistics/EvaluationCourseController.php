<?php

namespace App\Http\Controllers\Statistics;

use App\Exports\Statistics\EvaluationCourses\FormatExport;
use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use App\Models\Course;
use App\Models\CourseScore;
use App\Models\Exam;
use App\Models\FinalScore;
use App\Models\ModalityVariableExam;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EvaluationCourseController extends Controller
{
    public function report($convocatory_modality_id)
    {
        $courses = Course::select('id', 'name')->get();
        
        $mve = ModalityVariableExam::with('exam')
                                        ->whereRelation('evaluation_variable', 'convocatory_modality_id', $convocatory_modality_id)
                                        ->first();
        $exam = $mve->exam;

        $courseScore = [];
        if($exam->type === 'admission') {
            $courseScore = CourseScore::select(
                                                'course_scores.id', 
                                                'course_scores.range_scores', 
                                                'fs.enrollment_id',
                                                'exam_id',
                                                'course_id',
                                                'area_id'
                                    )
                                    ->whereRelation('evaluation_variable', 'convocatory_modality_id', $convocatory_modality_id)
                                    ->join('final_scores as fs', 'course_scores.enrollment_id', '=', 'fs.enrollment_id')
                                    ->where('fs.state_regulation', FinalScore::INGRESO)
                                    ->get();
        }else{
            $courseScore = CourseScore::select(
                                                'course_scores.id', 
                                                'course_scores.range_scores', 
                                                'fs.enrollment_id',
                                                'exam_id',
                                                'course_id',
                                                'area_id'
                                    )
                                    ->whereRelation('evaluation_variable', 'convocatory_modality_id', $convocatory_modality_id)
                                    ->join('final_scores as fs', 'course_scores.cepreunu_enrollment_id', '=', 'fs.cepreunu_enrollment_id')
                                    ->where('fs.state_regulation', FinalScore::INGRESO)
                                    ->get();
        }

        $dataScores = $this->getDataScoresCourse($courseScore);

        return response()->json($courseScore);

        // $data = [];
        // return Excel::download(new FormatExport($data), 'ingresantes.xlsx');
    }

    public function getDataScoresCourse($courseScore)
    {
        $data = [];
        foreach($courseScore as $cs)
        {
            if(!isset($data[$cs->enrollment_id])){
                $data[$cs->enrollment_id] = [
                    'id' => $cs->enrollment_id,
                    'courses' => []
                ];
            }

            $data[$cs->enrollment_id]['courses'][$cs->course_id] = [
                
            ];
        }
    }
}
