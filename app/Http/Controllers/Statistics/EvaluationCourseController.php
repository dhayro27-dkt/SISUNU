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
use App\Models\Process;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class EvaluationCourseController extends Controller
{
    public function report($process_id)
    {
        $courses = Course::select('id', 'name')->get();
        $process = Process::find($process_id);
        
        $courseScoreAdmission = CourseScore::select(
                            'course_scores.id',
                            'course_scores.range_scores',
                            'course_scores.course_id',
                            'course_scores.area_id',
                            'fs.enrollment_id',
                            'e.correct_score',
                            'e.incorrect_score',
                            'e.blank_score'
                        )
                        ->whereRelation('evaluation_variable.convocatory_modality.convocatory', 'process_id', $process_id)
                        ->join('final_scores as fs', 'course_scores.enrollment_id', '=', 'fs.enrollment_id')
                        ->join('exams as e', 'course_scores.exam_id', '=', 'e.id')
                        ->where('fs.state_regulation', FinalScore::INGRESO)
                        ->get();

        $courseScoreCepreunu = CourseScore::select(
                            'course_scores.id',
                            'course_scores.range_scores',
                            'course_scores.course_id',
                            'course_scores.area_id',
                            'fs.enrollment_id',
                            'e.correct_score',
                            'e.incorrect_score',
                            'e.blank_score'
                        )
                        ->whereRelation('evaluation_variable.convocatory_modality.convocatory', 'process_id', $process_id)
                        ->join('final_scores as fs', 'course_scores.cepreunu_enrollment_id', '=', 'fs.cepreunu_enrollment_id')
                        ->join('exams as e', 'course_scores.exam_id', '=', 'e.id')
                        ->where('fs.state_regulation', FinalScore::INGRESO)
                        ->get();

        $courseScore = collect($courseScoreAdmission)->concat($courseScoreCepreunu);

        $dataCourseScores = $this->getDataScoresCourse($courseScore);

        $data = $this->getEnrollments($dataCourseScores, $process_id);

        return Excel::download(new FormatExport($courses, $data), 'proceso-' . $process->name . '-ingresantes-puntajes-por-cursos.xlsx');
    }

    public function getDataScoresCourse($courseScore)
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
                if($rs['score'] == $cs->correct_score) $data[$cs->enrollment_id][$cs->course_id]['correct_score']++;
                if($rs['score'] == $cs->incorrect_score) $data[$cs->enrollment_id][$cs->course_id]['incorrect_score']++;
                if($rs['score'] == $cs->blank_score) $data[$cs->enrollment_id][$cs->course_id]['blank_score']++;
            }
        }

        return $data;
    }

    public function getEnrollments($dataCourseScores, $process_id)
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
            INNER JOIN convocatories AS co ON cm.convocatory_id = co.id
            INNER JOIN modalities AS m ON cm.modality_id = m.id
            INNER JOIN headquarters AS h ON cmv.headquarter_id = h.id
            INNER JOIN careers AS c ON cmv.career_id = c.id
            INNER JOIN people AS p ON e.person_id = p.id
            INNER JOIN document_types AS dt ON p.document_type_id = dt.id
            WHERE co.process_id = ? and fs.state_regulation = ?
            ORDER BY h.id, c.id;
        ", [$process_id, FinalScore::INGRESO]);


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
