<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DifficultyIndexController extends Controller
{
    public function index($code)
    {
        return view('pages.reports.difficulty_indices.index', compact('code'));
    }

    public function getData($code)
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
            if($exam->type == 'simulacrum') $modalities[] = $mve->simulacrum_place->simulacrum->description;
            else $modalities[] = $mve->convocatory_modality_place->convocatory_modality->modality->name;
        }

        $dataModalities = implode(', ', $modalities);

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
            'modalities' => $modalities,
            'modalities_text' => $dataModalities,
            'exam_date' => Carbon::parse($exam->exam_date)->format('d/m/Y'),
        ];

        $courses = [];
        $questions = [];
        $dataAreas = [];
        $difficultyIndices = [];
        $difficultyIndexQuestions = [];

        $rangesDifficultyIndices = [
            ['min' => 0,'max' => 0.24999, 'value' => 'MUY DIFÍCIL', 'color' => '#E74C3C'],
            ['min' => 0.25,'max' => 0.44999, 'value' => 'DIFÍCIL', 'color' => '#F1948A'],
            ['min' => 0.45,'max' => 0.54999, 'value' => 'INTERMEDIO', 'color' => '#FFD700'],
            ['min' => 0.55,'max' => 0.74999, 'value' => 'FÁCIL', 'color' => '#73C6B6'],
            ['min' => 0.75,'max' => 1, 'value' => 'MUY FÁCIL', 'color' => '#138D75'],
        ];

        foreach($exam->difficulty_indices as $di)
        {
            $areaId = $di->area_id;
            $curricularAreaId = $di->course->curricular_area_id;
            $courseId = $di->course_id;

            if(!isset($dataAreas[$areaId])){
                $dataAreas[$areaId] = [
                    'area_id' => $areaId,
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
                    'difficulty_index_exam' => 0,
                    'difficulty_index_exam_value' => 0,
                    'difficulty_index_exam_color' => '',
                    'total_question' => $exam->total_questions
                ];

                $difficultyIndexQuestions[$areaId] = [
                    'labels' => [],
                    'series' => [
                        'name' => 'Índice de dificultad',
                        'data' => [],
                        'dataDifficultyIndex' => []
                    ]
                ];
            }

            $questions[$areaId]['questions'][$di->question_number] = [
                'question_number' => $di->question_number,
                'total_enrollments' => $di->total_enrollments,
                'correct_enrollments' => $di->correct_enrollments,
                'incorrect_enrollments' => $di->total_enrollments - $di->correct_enrollments,
                'difficulty_index_value' => number_format($di->difficulty_index_value, 4),
            ];

            $difficultyIndexQuestions[$areaId]['labels'][] = $di->question_number;
            $difficultyIndexQuestions[$areaId]['series']['data'][] = floatval($di->difficulty_index_value);

            $difficultyIndex = $questions[$areaId]['sum_difficulty_index'];
            $sumDifficultyIndex = floatval(number_format($difficultyIndex + $di->difficulty_index_value, 4));
            $difficultyIndexExam = number_format($sumDifficultyIndex / $exam->total_questions, 4);

            $questions[$areaId]['sum_difficulty_index'] = $sumDifficultyIndex;
            $questions[$areaId]['difficulty_index_exam'] = $difficultyIndexExam;

            $difficulty_index_exam = $this->getDifficultIndexValue($difficultyIndexExam, $rangesDifficultyIndices);
            $questions[$areaId]['difficulty_index_exam_value'] = $difficulty_index_exam['value'];
            $questions[$areaId]['difficulty_index_exam_color'] = $difficulty_index_exam['color'];

            if(!isset($difficultyIndices[$areaId])){
                $difficultyIndices[$areaId] = [
                    ['total' => 0, 'percentage' => 0.00, 'value' => 'MUY DIFÍCIL', 'color' => ''],
                    ['total' => 0, 'percentage' => 0.00, 'value' => 'DIFÍCIL', 'color' => ''],
                    ['total' => 0, 'percentage' => 0.00, 'value' => 'INTERMEDIO', 'color' => ''],
                    ['total' => 0, 'percentage' => 0.00, 'value' => 'FÁCIL', 'color' => ''],
                    ['total' => 0, 'percentage' => 0.00, 'value' => 'MUY FÁCIL', 'color' => ''],
                ];
            }

            $div = $this->getDifficultIndexValue($di->difficulty_index_value, $rangesDifficultyIndices);
            $difficultyIndices[$areaId][$div['index']]['total']++;
            $difficultyIndices[$areaId][$div['index']]['percentage'] = floatval(number_format(($difficultyIndices[$areaId][$div['index']]['total'] / $exam->total_questions) * 100, 2));
            $difficultyIndices[$areaId][$div['index']]['color'] = $div['color'];
            $difficultyIndexQuestions[$areaId]['series']['dataDifficultyIndex'][] = $div['value'];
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

        $dataAreas = array_values($dataAreas);

        usort($dataAreas, function ($a, $b){
            return $a['area_id'] - $b['area_id'];
        });

        $courses = $this->divideArray($courses, 40);

        $difficultyIndexGraphic = [];
        foreach($difficultyIndices as $i => $di)
        {
            foreach($di as $index){
                if(!isset($difficultyIndexGraphic[$i])){
                    $difficultyIndexGraphic[$i] = [
                        'labels' => [],
                        'series' => [],
                        'colors' => []
                    ];
                }

                $difficultyIndexGraphic[$i]['labels'][] = $index['value'];
                $difficultyIndexGraphic[$i]['series'][] = $index['total'];
                $difficultyIndexGraphic[$i]['colors'][] = $index['color'];
            }
        }

        return response()->json([
            'courses' => $courses,
            'questions' => $questions,
            'dataExam' => $dataExam,
            'dataAreas' => $dataAreas,
            'difficultyIndices' => $difficultyIndices,
            'difficultyIndexGraphic' => $difficultyIndexGraphic,
            'difficultyIndexQuestions' => $difficultyIndexQuestions
        ], 200);
    }

    public function getDifficultIndexValue($difficultyIndex, $rangesDifficultyIndices)
    {
        for($i = 0; $i < 5; $i++)
        {
            $min = floatval($rangesDifficultyIndices[$i]['min']);
            $max = floatval($rangesDifficultyIndices[$i]['max']);
            $value = $rangesDifficultyIndices[$i]['value'];
            $color = $rangesDifficultyIndices[$i]['color'];

            if($difficultyIndex >= $min && $difficultyIndex <= $max) return ['index' => $i, 'value' => $value, 'color' => $color];
        }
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
