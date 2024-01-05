<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;

class DifficultyIndexController extends Controller
{
    public function reportByArea($code)
    {
        $exam = Exam::with([
                            'modality_variable_exams.convocatory_modality_place.convocatory_modality.modality',
                            'exam_place',
                            'convocatory.process',
                            'difficulty_indices' => function($q){
                                $q->orderBy('question_number');
                            },
                            'difficulty_indices.area',
                            'difficulty_indices.course.curricular_area',
                        ])
                        ->where('code', $code)
                        ->first();

        $modalities = [];

        foreach($exam->modality_variable_exams as $mve)
        {
            $modalities[] = $mve->convocatory_modality_place->convocatory_modality->modality->name;
        }

        $dataExam = (Object)[
            'description' => $exam->description,
            'convocatory' => $exam->convocatory->name,
            'process' => $exam->convocatory->process->name,
            'correct_score' => $exam->correct_score,
            'incorrect_score' => $exam->incorrect_score,
            'blank_score' => $exam->blank_score,
            'academic_aptitude' => $exam->academic_aptitude,
            'type' => $exam->type,
            'exam_type' => $exam->exam_type,
            'exam_place' => $exam->exam_place->name,
            'modalities' => $modalities
        ];

        $courses = [];
        $questions = [];
        $dataAreas = [];

        foreach($exam->difficulty_indices as $di)
        {
            $areaId = $di->area_id;
            $curricularAreaId = $di->course->curricular_area_id;
            $courseId = $di->course_id;

            if(!isset($dataAreas[$areaId])){
                $dataAreas[$areaId] = [
                    'name' => $di->area->name,
                    'denomination' => $di->area->denomination
                ];
            }

            if(!isset($courses[$areaId][$curricularAreaId])){
                $courses[$areaId][$curricularAreaId] = [
                    'curricular_area_id' => $curricularAreaId,
                    'curricular_area_nombre' => $di->course->curricular_area->name,
                    'curricular_area_abbreviation' => $di->course->curricular_area->abbreviation,
                    'total_questions' => 0,
                    'courses' => [],
                ];
            }

            if(!isset($courses[$areaId][$curricularAreaId]['courses'][$courseId])){
                $courses[$areaId][$curricularAreaId]['courses'][$courseId] = [
                    'course_id' => $courseId,
                    'course_name' => $di->course->name,
                    'course_abbreviation' => $di->course->abbreviation,
                    'init' => $di->question_number,
                    'end' => $di->question_number,
                    'total_questions' => 0,
                    'questions' => []
                ];
            }

            $courses[$areaId][$curricularAreaId]['courses'][$courseId]['questions'][] = [
                'question_number' => $di->question_number,
                'total_enrollments' => $di->total_enrollments,
                'correct_enrollments' => $di->correct_enrollments,
                'difficulty_index_value' => $di->difficulty_index_value
            ];

            $courses[$areaId][$curricularAreaId]['total_questions']++;
            $courses[$areaId][$curricularAreaId]['courses'][$courseId]['total_questions']++;
            $courses[$areaId][$curricularAreaId]['courses'][$courseId]['end'] = $di->question_number;

            if(!isset($questions[$areaId]))
            {
                $questions[$areaId] = [
                    'questions' => [],
                    'sum_difficulty_index' => 0,
                    'difficult_index_exam' => 0,
                    'total_question' => $exam->total_questions
                ];
            }

            $questions[$areaId]['questions'][$di->question_number] = [
                'question_number' => $di->question_number,
                'total_enrollments' => $di->total_enrollments,
                'correct_enrollments' => $di->correct_enrollments,
                'incorrect_enrollments' => $di->total_enrollments - $di->correct_enrollments,
                'difficulty_index_value' => $di->difficulty_index_value
            ];

            $difficultyIndex = $questions[$areaId]['sum_difficulty_index'];
            $sumDifficultyIndex = floatval(number_format($difficultyIndex + $di->difficulty_index_value, 4));
            $difficultyIndexExam = floatval(number_format($sumDifficultyIndex / $exam->total_questions, 4));

            $questions[$areaId]['sum_difficulty_index'] = $sumDifficultyIndex;
            $questions[$areaId]['difficult_index_exam'] = $difficultyIndexExam;

        }

        foreach ($courses as &$areas) {
            foreach ($areas as &$curricularAreas) {
                $curricularAreas['courses'] = array_values($curricularAreas['courses']);
            }
            
            usort($areas, function ($a, $b) {
                return $a['courses'][0]['end'] - $b['courses'][0]['end'];
            });
        
            foreach ($areas as &$curricularAreas) {
                usort($curricularAreas['courses'], function ($a, $b) {
                    return $a['end'] - $b['end'];
                });
            }
        }

        $courses = $this->divideArray($courses, 40);
        // return $dataAreas;
        return view('pages.difficulty_indices.index', compact('courses', 'questions', 'dataExam', 'dataAreas'));
    }

    function divideArray($data, $maxTotalQuestions)
    {
        $result = [];
        $currentKey = null;

        foreach ($data as $key => $curricularAreas) {
            $currentKey = $key; // Mantener el área_id del primer índice
            $currentArray = [];
            $currentSum = 0;

            foreach ($curricularAreas as $curricularArea) {
                // Verificar si la suma actual más la siguiente curricular_area es menor o igual a $maxTotalQuestions
                if (($currentSum + $curricularArea['total_questions']) <= $maxTotalQuestions) {
                    // Agregar la curricular_area al resultado actual
                    $currentArray[] = $curricularArea;
                    // Actualizar la suma actual
                    $currentSum += $curricularArea['total_questions'];
                } else {
                    // Agregar el conjunto actual al resultado
                    $result[$currentKey][] = $currentArray;
                    $currentArray = [$curricularArea];
                    $currentSum = $curricularArea['total_questions'];
                }
            }

            // Agregar el último conjunto al resultado
            if (!empty($currentArray)) {
                $result[$currentKey][] = $currentArray;
            }
        }

        return $result;
    }
}
