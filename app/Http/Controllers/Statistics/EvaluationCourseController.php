<?php

namespace App\Http\Controllers\Statistics;

use App\Exports\Statistics\EvaluationCourses\FormatExport;
use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use App\Models\Course;
use App\Models\CourseScore;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\FinalScore;
use App\Models\ModalityVariableExam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $dataCourseScores = $this->getDataScoresCourse($courseScore, $exam);

        $data = $this->getEnrollments($dataCourseScores, $convocatory_modality_id);

        return Excel::download(new FormatExport($courses, $data), 'ingresantes.xlsx');
    }

    public function getDataScoresCourse($courseScore, $exam)
    {
        $data = [];
        foreach($courseScore as $cs)
        {

            $data[$cs->enrollment_id][$cs->course_id] = [
                'correct_score' => 0,
                'incorrect_score' => 0,
                'blank_score' => 0
            ];

            foreach($cs->range_scores as $rs)
            {
                if($rs['score'] == $exam->correct_score) $data[$cs->enrollment_id][$cs->course_id]['correct_score']++;
                if($rs['score'] == $exam->incorrect_score) $data[$cs->enrollment_id][$cs->course_id]['incorrect_score']++;
                if($rs['score'] == $exam->blank_score) $data[$cs->enrollment_id][$cs->course_id]['blank_score']++;
            }
        }

        return $data;
    }

    public function getEnrollments($dataCourseScores, $convocatory_modality_id)
    {
        $enrollments = DB::select("
            SELECT 
                e.id,
                dt.abbreviation as document_type, 
                p.document_number,
                p.first_surname,
                p.second_surname,
                p.name,
                m.name AS modality_name,
                h.name AS headquarter_name,
                c.name AS career_name
            FROM final_scores AS fs
            INNER JOIN enrollments AS e ON fs.enrollment_id = e.id
            INNER JOIN convocatory_modality_vacancies AS cmv ON e.convocatory_modality_vacancy_id = cmv.id
            INNER JOIN convocatory_modalities AS cm ON cmv.convocatory_modality_id = cm.id 
            INNER JOIN modalities AS m ON cm.modality_id = m.id
            INNER JOIN headquarters AS h ON cmv.headquarter_id = h.id
            INNER JOIN careers AS c ON cmv.career_id = c.id
            INNER JOIN people AS p ON e.person_id = p.id
            INNER JOIN document_types AS dt ON p.document_type_id = dt.id
            WHERE cmv.convocatory_modality_id = ? and fs.state_regulation = ?
            ORDER BY h.id, c.id;
        ", [$convocatory_modality_id, FinalScore::INGRESO]);


        $data = [];
        foreach($enrollments as $e)
        {
            $data[] = [
                'id' => $e->id,
                'document_type' => $e->document_type,
                'document_number' => $e->document_number,
                'first_surname' => $e->first_surname,
                'second_surname' => $e->second_surname,
                'name' => $e->name,
                'modality_name' => $e->modality_name,
                'headquarter_name' => $e->headquarter_name,
                'career_name' => $e->career_name,
                'courses' => $dataCourseScores[$e->id]
            ];
        }

        return $data;
    }
}
