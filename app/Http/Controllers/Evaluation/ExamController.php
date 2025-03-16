<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamRequest;
use App\Jobs\InsertCourseScoresJob;
use App\Jobs\InsertDifficultyIndicesJob;
use App\Models\Area;
use App\Models\AreaCourse;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\CourseScore;
use App\Models\DifficultyIndex;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamAreaCourse;
use App\Models\IdentificationSheet;
use App\Models\Job;
use App\Models\KeySheet;
use App\Models\ModalityVariableExam;
use App\Models\Score;
use App\Models\Simulacrum;
use App\Models\SimulacrumEnrollment;
use App\Models\WrongQuestion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;

class ExamController extends Controller
{
    /**
     * $type = admission || simulacrum
     */
    public function index()
    {
        return view('pages.evaluations.exams.index');
    }

    public function manage($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place'])->find($exam_id);
        return view('pages.evaluations.exams.manage', compact('exam'));
    }

    public function getDataScoreExam($exam_id)
    {
        $exam = Exam::find($exam_id);

        $data = [
            'correct_score' => $exam->correct_score, 
            'incorrect_score' => $exam->incorrect_score, 
            'blank_score' => $exam->blank_score
        ];

        return response()->json($data, 200);
    }

    public function getAllData()
    {
        $exams = Exam::with([
                            'convocatory.process', 
                            'exam_place', 
                            'modality_variable_exams.convocatory_modality_place.convocatory_modality.modality',
                            'modality_variable_exams.simulacrum_place.simulacrum',
                        ])
                        ->orderBy('exam_date', 'desc')
                        ->paginate();
                        
        return response()->json($exams, 200);
    }

    public function getAreasEnabled($exam_id)
    {
        $exam = Exam::find($exam_id);

        if($exam->type === 'simulacrum'){
            $areas = DB::table('areas')
            ->select('id', 'name', 'exam_type')
            ->get();
        }else{
            $areas = DB::table('modality_variable_exams as mve')
            ->join('evaluation_variables as ev', 'mve.evaluation_variable_id', '=', 'ev.id')
            ->join('convocatory_modalities as cm', 'ev.convocatory_modality_id', '=', 'cm.id')
            ->join('convocatory_modality_vacancies as cmv', 'cm.id', '=', 'cmv.convocatory_modality_id')
            ->join('careers as c', 'cmv.career_id', '=', 'c.id')
            ->join('areas as a', 'c.area_id', '=', 'a.id')
            ->where('mve.exam_id', '=', $exam_id)
            ->groupBy('a.id', 'a.name', 'a.exam_type')
            ->select('a.id', 'a.name', 'a.exam_type')
            ->get();
        }

        return response()->json($areas, 200);
    }

    public function getStructure($exam_id)
    {
        $structure = [];
        $totalAreas = [];
        $data = ExamAreaCourse::with('area', 'course')
                                ->where('exam_id', $exam_id)
                                ->orderBy('area_id')
                                ->orderByRaw("CAST(SUBSTRING_INDEX(range_questions, '-', 1) AS UNSIGNED), CAST(SUBSTRING_INDEX(range_questions, '-', -1) AS UNSIGNED)")
                                ->get();
        
        $show = false;
        if(count($data)) $show = true;

        foreach($data as $d){
            if(!isset($structure[$d->course_id])){
                $structure[$d->course_id] = [
                    'id' => $d->course_id,
                    'name' => $d->course->name,
                    'areas' => []
                ];
            }

            if(!isset($totalAreas[$d->area_id])){
                $totalAreas[$d->area_id] = 0;
            }

            $structure[$d->course_id]['areas'][$d->area_id] = [
                'id' => $d->area_id,
                'name' => $d->area->name,
                'range_questions' => $d->range_questions,
                'range' => $d->total
            ];

            $totalAreas[$d->area_id] += $d->total;
        }

        $structure = array_values($structure);

        return response()->json(['structure' => $structure, 'totalStructure' => $totalAreas, 'show' => $show], 200);
    }

    public function storeStructure(Request $request)
    {
        DB::beginTransaction();

        try {
            $data = [];

            foreach($request->courses as $c)
            {
                foreach($c['areas'] as $a)
                {
                    if($a['total']){
                        $data[] = [
                            'exam_id' => $c['exam_id'],
                            'area_id' => $a['id'],
                            'course_id' => $c['id'],
                            'range_questions' => $a['range'],
                        ];
                    }
                }
            }

            ExamAreaCourse::insert($data);

            DB::commit();

            return response()->json(['message' => 'Se guardó con éxito!']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en el guardado: ' . $e->getMessage());
            return response()->json(['message' => 'Ha ocurrido un error al momento de guardar. Por favor, inténtelo de nuevo.'], 500);
        }
    }

    public function deleteStructure($exam_id)
    {
        ExamAreaCourse::where('exam_id', $exam_id)->delete();

        return response()->json(['message' => 'Se eliminó con éxito!']);
    }

    public function getExamPlaces($type)
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');

        $convocatory = Convocatory::where('start_date', '<=', $date)
                                    ->where('end_date', '>=', $date)
                                    ->orderBy('id', 'DESC')
                                    ->first();
        
        $result = [];
                                    
        if($type === 'admission' || $type === 'cepreunu'){
            $convocatory_modalities = ConvocatoryModality::with([
                                                            'modality',
                                                            'evaluation_variables' => function ($q){
                                                                $q->where('examen', true);
                                                            },
                                                            'convocatory_modality_places.exam_place'
                                                        ])
                                                        ->whereRelation('modality', 'type', $type)
                                                        ->whereRelation('evaluation_variables', 'examen', true)
                                                        ->where('convocatory_id', $convocatory->id)
                                                        ->get();
            // return $convocatory_modalities;
            $num_max_variable = 0;
            foreach($convocatory_modalities as $cm)
            {
                if($cm->state[1]['value'])
                {
                    if($num_max_variable < count($cm->evaluation_variables)) $num_max_variable = count($cm->evaluation_variables);

                    $variables = [];

                    foreach($cm->evaluation_variables as $ev){
                        $variables[] = [
                            'v_id' => $ev->id,
                            'variable' => $ev->variable,
                            'selected' => false
                        ];
                    }

                    foreach($cm->convocatory_modality_places as $cmp){

                        $placeId = $cmp->exam_place->id;
                        $placeName = $cmp->exam_place->name;

                        $modality = [
                            'cmp_id' => $cmp->id,
                            'modality_name' => $cm->modality->name,
                            'variables' => $variables
                        ];

                        if (!isset($result[$placeId])) {
                            $result[$placeId] = [
                                'ep_id' => $placeId,
                                'exam_place_name' => $placeName,
                                'modalities' => []
                            ];
                        }

                        $result[$placeId]['modalities'][] = $modality;

                    }
                }
            }

            $result = array_values($result);

            return response()->json(['data' => $result, 'max_variables' => $num_max_variable], 200);
        }else if($type = 'simulacrum'){
            $simulacrums = Simulacrum::with([
                                                'evaluation_variables' => function ($q){
                                                    $q->where('examen', true);
                                                },
                                                'simulacrum_places.exam_place'
                                            ])
                                            ->whereRelation('evaluation_variables', 'examen', true)
                                            ->where('convocatory_id', $convocatory->id)
                                            ->get();
            // return $simulacrums;
            $num_max_variable = 0;
            foreach($simulacrums as $s)
            {
                if($s->state[1]['value'])
                {
                    if($num_max_variable < count($s->evaluation_variables)) $num_max_variable = count($s->evaluation_variables);

                    $variables = [];

                    foreach($s->evaluation_variables as $ev){
                        $variables[] = [
                            'v_id' => $ev->id,
                            'variable' => $ev->variable,
                            'selected' => false
                        ];
                    }

                    foreach($s->simulacrum_places as $sp)
                    {
                        $placeId = $sp->exam_place->id;
                        $placeName = $sp->exam_place->name;

                        $simulacrum = [
                            'cmp_id' => $sp->id, //sp->id
                            'modality_name' => $s->description, //simulacrum_name
                            'variables' => $variables
                        ];

                        if (!isset($result[$placeId])) {
                            $result[$placeId] = [
                                'ep_id' => $placeId,
                                'exam_place_name' => $placeName,
                                'modalities' => [] //simulacrums
                            ];
                        }

                        $result[$placeId]['modalities'][] = $simulacrum;

                    }
                }
            }

            $result = array_values($result);

            return response()->json(['data' => $result, 'max_variables' => $num_max_variable], 200);
        }
    }

    public function store(ExamRequest $request)
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');

        $convocatory = Convocatory::where('start_date', '<=', $date)
                                    ->where('end_date', '>=', $date)
                                    ->orderBy('id', 'DESC')
                                    ->first();
        $type = $request->type;

        $exam = Exam::create([
            'description' => $request->description,
            'convocatory_id' => $convocatory->id,
            'exam_place_id' => $request->exam_place_id,
            'exact_location' => $request->exact_location,
            'exam_date' => $request->exam_date,
            'exam_start_time' => $request->exam_start_time,
            'exam_end_time' => $request->exam_end_time,
            'entry_start_time' => $request->entry_start_time,
            'entry_end_time' => $request->entry_end_time,
            'correct_score' => $request->correct_score,
            'incorrect_score' => $request->incorrect_score,
            'blank_score' => $request->blank_score,
            'total_questions' => $request->total_questions,
            'academic_aptitude' => $request->academic_aptitude,
            'type' => $type,
        ]);

        foreach($request->cm_places as $cmp){
            if($type === 'admission' || $type === 'cepreunu'){
                $mve = ModalityVariableExam::create([
                    'convocatory_modality_place_id' => $cmp['cmp_id'],
                    'evaluation_variable_id' => $cmp['variable_id'],
                    'exam_id' => $exam->id
                ]);
            }else if($type === 'simulacrum'){
                $mve = ModalityVariableExam::create([
                    'simulacrum_place_id' => $cmp['cmp_id'],
                    'evaluation_variable_id' => $cmp['variable_id'],
                    'exam_id' => $exam->id
                ]);
            }
        }

        return response()->json(['message' => 'Se guardó con éxito!', 'data' => $exam], 200);
    }

    public function update(ExamRequest $request, $exam_id)
    {
        $type = $request->type;

        $exam = Exam::find($exam_id);
        
        $exam->update([
            'description' => $request->description,
            'exact_location' => $request->exact_location,
            'exam_date' => $request->exam_date,
            'exam_start_time' => $request->exam_start_time,
            'exam_end_time' => $request->exam_end_time,
            'entry_start_time' => $request->entry_start_time,
            'entry_end_time' => $request->entry_end_time,
            'correct_score' => $request->correct_score,
            'incorrect_score' => $request->incorrect_score,
            'blank_score' => $request->blank_score,
            'total_questions' => $request->total_questions,
            'academic_aptitude' => $request->academic_aptitude,
            'type' => $type,
        ]);

        return response()->json(['message' => 'Se guardó con éxito!', 'data' => $exam], 200);
    }

    public function show($exam_id)
    {
        $exam = Exam::find($exam_id);

        if($exam->type === 'admission')
        {

            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                                ->modality_variable_exams()
                                ->pluck('convocatory_modality_place_id')
                                ->toArray();

            $enrollments_count = Enrollment::where('state', Enrollment::INSCRITO)
                                            ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                            ->where('state_evaluation', '!=', Enrollment::NOELIGIBLE)
                                            ->count();

            $enrollments_withdrawn = Enrollment::where('state', Enrollment::INSCRITO)
                                                        ->where('state_evaluation', Enrollment::WITHDRAWN)
                                                        ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                                        ->get();
        }else if($exam->type === 'cepreunu')
        {

            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('convocatory_modality_place_id')
                            ->toArray();

            $enrollments_count = CepreunuEnrollment::where('state', CepreunuEnrollment::INSCRITO)
                                            ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                            ->count();

            $enrollments_withdrawn = CepreunuEnrollment::where('state', CepreunuEnrollment::INSCRITO)
                                                        ->where('state_evaluation', CepreunuEnrollment::WITHDRAWN)
                                                        ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                                        ->get();
        }else if($exam->type === 'simulacrum')
        {
            $simulacrumPlaceIds = Exam::findOrFail($exam_id)
                                                ->modality_variable_exams()
                                                ->pluck('simulacrum_place_id')
                                                ->toArray();

            $enrollments_count = SimulacrumEnrollment::where('state', SimulacrumEnrollment::INSCRITO)
                                            ->whereIn('simulacrum_place_id', $simulacrumPlaceIds)
                                            ->count();

            $enrollments_withdrawn = SimulacrumEnrollment::where('state', SimulacrumEnrollment::INSCRITO)
                                                        ->where('state_evaluation', SimulacrumEnrollment::WITHDRAWN)
                                                        ->whereIn('simulacrum_place_id', $simulacrumPlaceIds)
                                                        ->get();
        }
        
        $exam = Exam::withCount('identification_sheets', 'answer_sheets', 'attendances')->find($exam_id);

        $unidentifiedExamCodeSheets = $this->unidentifiedExamCodeSheets($exam);
        $enrollmentsWithdrawnTotal = $this->enrollmentsWithdrawnTotal($unidentifiedExamCodeSheets, $enrollments_withdrawn);

        $unidentifiedExamCodeSheetsTotal = count($unidentifiedExamCodeSheets);

        $evaluation_count = Score::where('exam_id', $exam_id)->count();

        $color_state = 'danger';

        if($exam->identification_sheets_count === $evaluation_count) $color_state = 'success';
        else {
            $total = $exam->identification_sheets_count - $unidentifiedExamCodeSheetsTotal - $enrollmentsWithdrawnTotal;
            if($total === $evaluation_count) $color_state = 'warning';
        }

        $data = array(
            'enrollments_count' => $enrollments_count, // total de postulantes
            'identification_sheets_count' => $exam->identification_sheets_count, // total de fichas de indentificación
            'answer_sheets_count' => $exam->answer_sheets_count, //total de fichas de respuestas
            'attendances_count' => $exam->attendances_count, //total de asistentes
            'unidentified_exam_code_sheets_count' => $unidentifiedExamCodeSheetsTotal, //total de fichas no evaluadas
            'enrollments_withdrawn_count' => count($enrollments_withdrawn), //total retirados del examen
            'evaluation_total' => $evaluation_count,
            'color_state_evaluation' => $color_state,
            'exam_code' => $exam->code
        );
        
        return response()->json(['data' => $data], 200);
    }

    public function destroy($exam_id)
    {
        $exam = Exam::find($exam_id);
        
        DB::beginTransaction();
        try {

            ModalityVariableExam::where('exam_id', $exam->id)->delete();
            $exam->delete();

            DB::commit();

            return response()->json(['message' => 'Se eliminó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->__toString()], 500);
        }
    }


    public function evaluation(Request $request)
    {
        ini_set('max_execution_time', 10000);

        DB::beginTransaction();

        $exam_id = $request->exam_id;

        if(Job::count()) return response()->json(['message' => 'Ejecuta los jobs pendientes antes de realizar la evaluación del examen'], 500);
        if(!ExamAreaCourse::where('exam_id', $exam_id)->count()) return response()->json(['message' => 'Define la estructura del examen'], 500);

        try {
            $dataScores = $this->getDataEvaluation($exam_id);

            $evaluation = $dataScores['scores'];
            $dataChunks = array_chunk($evaluation, 1000);
            foreach ($dataChunks as $chunk) {
                Score::insert($chunk);
            }

            $dataCourseScores = $dataScores['courseScores'];
            
            $dataCourses = array_chunk($dataCourseScores, 500);
            foreach ($dataCourses as $dc) {
                Queue::push(new InsertCourseScoresJob($dc));
            }

            $data_difficulty_indices = $dataScores['difficulty_indices'];
            $difficultyIndices = array_merge(...$data_difficulty_indices);
            Queue::push(new InsertDifficultyIndicesJob($difficultyIndices));

            DB::commit();

            return response()->json(['message' => 'Se evaluó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en la evaluación: ' . $e->getMessage());
            return response()->json(['message' => 'Ha ocurrido un error en la evaluación. Por favor, inténtelo de nuevo.'], 500);
        }
    }

    public function destroyEvaluation($exam_id)
    {
        Score::where('exam_id', $exam_id)->delete();
        CourseScore::where('exam_id', $exam_id)->delete();
        DifficultyIndex::where('exam_id', $exam_id)->delete();
        
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }

    public function unidentifiedExamCodeSheets($exam)
    {
        $exam_id = $exam->id;

        if($exam->type === 'admission')
        {
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                                                ->modality_variable_exams()
                                                ->pluck('convocatory_modality_place_id')
                                                ->toArray();

            $enrollments = Enrollment::whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                        ->whereRelation('scores', 'exam_id', $exam_id)
                                        ->where('state', Enrollment::INSCRITO)
                                        ->where('state_evaluation', Enrollment::ELIGIBLE)
                                        ->get();
        }else if($exam->type === 'cepreunu')
        {
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                                                ->modality_variable_exams()
                                                ->pluck('convocatory_modality_place_id')
                                                ->toArray();

            $enrollments = CepreunuEnrollment::whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                        ->whereRelation('scores', 'exam_id', $exam_id)
                                        ->where('state', CepreunuEnrollment::INSCRITO)
                                        ->where('state_evaluation', CepreunuEnrollment::ELIGIBLE)
                                        ->get();
        }else if($exam->type === 'simulacrum')
        {
            $simulacrumPlaceIds = Exam::findOrFail($exam_id)
                                                ->modality_variable_exams()
                                                ->pluck('simulacrum_place_id')
                                                ->toArray();

            $enrollments = SimulacrumEnrollment::whereIn('simulacrum_place_id', $simulacrumPlaceIds)
                                        ->whereRelation('scores', 'exam_id', $exam_id)
                                        ->where('state', SimulacrumEnrollment::INSCRITO)
                                        ->where('state_evaluation', SimulacrumEnrollment::ELIGIBLE)
                                        ->get();
        }
                                    
        $identification_sheets = IdentificationSheet::where('exam_id', $exam_id)->get();
        //Verificamos fichas no identificadas según el exam_code
        $data_exam_codes = collect($enrollments)->pluck('exam_code')->toArray();
        $unidentifiedExamCodeSheets = $identification_sheets->filter(function ($identification_sheet) use ($data_exam_codes) {
            return !in_array($identification_sheet->exam_code, $data_exam_codes);
        });

        return $unidentifiedExamCodeSheets;
    }

    public function enrollmentsWithdrawnTotal($exam_code_sheets, $withdrawns)
    {
        $data_exam_codes = collect($exam_code_sheets)->pluck('exam_code')->toArray();
        $withdrawns_data = $withdrawns->filter(function ($wd) use ($data_exam_codes) {
            return !in_array($wd->exam_code, $data_exam_codes);
        });

        return count($withdrawns_data);
    }

    public function getDataEvaluation($exam_id)
    {
        $exam = Exam::find($exam_id);
        $enrollments = $this->getEnrollmentsOfExam($exam);
        $key_sheets = KeySheet::where('exam_id', $exam_id)->get()->keyBy('area_id');
        $wrongQuestions = WrongQuestion::where('exam_id', $exam_id)->get();
        $areaCourses = $this->getCoursesForArea($exam_id);
        
        $scores = [];
        $dateTime = Carbon::now();
        $courseScores = [];
        $difficulty_indices = [];
        
        foreach($enrollments as $e)
        {
            $correct_score_total = 0;
            $incorrect_score_total = 0;
            $blank_score_total = 0;

            $key_sheet = $key_sheets[$e->area_id];
            $score_value = 0;
            $academic_aptitude = 0;

            $answerEnrollment = array_fill(0, $exam->total_questions, 0);

            for($i = 0; $i < $exam->total_questions; $i++) {
                $wrongQuestion = collect($wrongQuestions)->where('area_id', $e->area_id)->where('question_number', ($i + 1))->first();
                
                if($wrongQuestion){
                    if($exam->correct_score == $wrongQuestion->question_score)
                    {
                        $answerEnrollment[$i] = [
                            'answer' => $e->answer[$i],
                            'key' => $key_sheet->answer[$i],
                            'score' => $exam->correct_score
                        ];
                        $correct_score_total++;
                    }
                    else if($exam->incorrect_score == $wrongQuestion->question_score)
                    {
                        $answerEnrollment[$i] = [
                            'answer' => $e->answer[$i],
                            'key' => $key_sheet->answer[$i],
                            'score' => $exam->incorrect_score
                        ];
                        $incorrect_score_total++;
                    }
                    else if($exam->blank_score == $wrongQuestion->question_score)
                    {
                        $answerEnrollment[$i] = [
                            'answer' => $e->answer[$i],
                            'key' => $key_sheet->answer[$i],
                            'score' => $exam->blank_score
                        ];
                        $blank_score_total++;
                    }
                }else{
                    if($e->answer[$i] === $key_sheet->answer[$i])
                    {
                        $answerEnrollment[$i] = [
                            'answer' => $e->answer[$i],
                            'key' => $key_sheet->answer[$i],
                            'score' => $exam->correct_score
                        ];
                        $correct_score_total++;
                    }
                    else if($e->answer[$i] === " ")
                    {
                        $answerEnrollment[$i] = [
                            'answer' => $e->answer[$i],
                            'key' => $key_sheet->answer[$i],
                            'score' => $exam->blank_score
                        ];
                        $blank_score_total++;
                    }else{
                        $answerEnrollment[$i] = [
                            'answer' => $e->answer[$i],
                            'key' => $key_sheet->answer[$i],
                            'score' => $exam->incorrect_score
                        ];
                        $incorrect_score_total++;
                    }
                }

                if($i == ($exam->academic_aptitude - 1)){
                    $academic_aptitude = $correct_score_total*$exam->correct_score + $incorrect_score_total*$exam->incorrect_score + $blank_score_total*$exam->blank_score;
                }
            }
            
            $score_value = $correct_score_total*$exam->correct_score + $incorrect_score_total*$exam->incorrect_score + $blank_score_total*$exam->blank_score;
            $score_value = floatval(number_format($score_value, 4));
            $academic_aptitude = floatval(number_format($academic_aptitude, 4));

            if($exam->type === 'admission'){
                $scores[] = [
                    'correct_score_total' => $this->encryptScore($correct_score_total),
                    'incorrect_score_total' => $this->encryptScore($incorrect_score_total),
                    'blank_score_total' => $this->encryptScore($blank_score_total),
                    'academic_aptitude_value' => $this->encryptScore($academic_aptitude),
                    'score_value' => $this->encryptScore($score_value),
                    'enrollment_id' => $e->enrollment_id,
                    'evaluation_variable_id' => $e->evaluation_variable_id,
                    'exam_id' => $exam_id,
                    'created_at' => $dateTime,
                    'updated_at' => $dateTime,
                ];
            }else if($exam->type === 'cepreunu'){
                $scores[] = [
                    'correct_score_total' => $this->encryptScore($correct_score_total),
                    'incorrect_score_total' => $this->encryptScore($incorrect_score_total),
                    'blank_score_total' => $this->encryptScore($blank_score_total),
                    'academic_aptitude_value' => $this->encryptScore($academic_aptitude),
                    'score_value' => $this->encryptScore($score_value),
                    'cepreunu_enrollment_id' => $e->enrollment_id,
                    'evaluation_variable_id' => $e->evaluation_variable_id,
                    'exam_id' => $exam_id,
                    'created_at' => $dateTime,
                    'updated_at' => $dateTime,
                ];
            }else if($exam->type === 'simulacrum'){
                $scores[] = [
                    'correct_score_total' => $this->encryptScore($correct_score_total),
                    'incorrect_score_total' => $this->encryptScore($incorrect_score_total),
                    'blank_score_total' => $this->encryptScore($blank_score_total),
                    'academic_aptitude_value' => $this->encryptScore($academic_aptitude),
                    'score_value' => $this->encryptScore($score_value),
                    'simulacrum_enrollment_id' => $e->enrollment_id,
                    'evaluation_variable_id' => $e->evaluation_variable_id,
                    'exam_id' => $exam_id,
                    'created_at' => $dateTime,
                    'updated_at' => $dateTime,
                ];
            }

            $this->getScoreForCourses($exam, $areaCourses, $e, $answerEnrollment, $courseScores, $dateTime, $difficulty_indices);

        }
        
        return [
            'courseScores' => $courseScores,
            'scores' => $scores,
            'difficulty_indices' => $difficulty_indices
        ];
    }

    public function getCoursesForArea($exam_id)
    {
        $areasCourses = ExamAreaCourse::where('exam_id', $exam_id)
                                    ->orderByRaw("CAST(SUBSTRING_INDEX(range_questions, '-', 1) AS UNSIGNED), CAST(SUBSTRING_INDEX(range_questions, '-', -1) AS UNSIGNED)")
                                    ->get()->groupBy('area_id')->map(function ($areaCourses) {
                                        return $areaCourses->map(function ($areaCourse) {
                                            list($init, $end) = $areaCourse->range;

                                            return [
                                                'course_id' => $areaCourse->course_id,
                                                'range_questions' => $areaCourse->range_questions,
                                                'init' => intval($init),
                                                'end' => intval($end),
                                            ];
                                        })->all();
                                    });

        return $areasCourses;
    }

    public function getScoreForCourses($exam, $areaCourses, $e, $answerEnrollment, &$courseScores, $dateTime, &$difficulty_indices)
    {
        $courses = $areaCourses[$e->area_id];

        if(!isset($difficulty_indices[$e->area_id])) $difficulty_indices[$e->area_id] = array_fill(0, $exam->total_questions, 0);
        
        foreach($courses as $c)
        {
            $init = $c['init'] - 1;
            $end = $c['end'];
            $totalQuestions = $end - $init;

            $answerEnrollmentRange = array_fill($init, $totalQuestions, 0);
            $correct_score_total = 0;
            $incorrect_score_total = 0;
            $blank_score_total = 0;
            
            for($i = $init; $i < $end; $i++)
            {
                if(!isset($difficulty_indices[$e->area_id][$i]['question_number'])){
                    $difficulty_indices[$e->area_id][$i] = [
                        'question_number' => $i + 1,
                        'total_enrollments' => 0,
                        'correct_enrollments' => 0,
                        'difficulty_index_value' => 0,
                        'area_id' => $e->area_id,
                        'course_id' => $c['course_id'],
                        'exam_id' => $exam->id,
                        'created_at' => $dateTime,
                        'updated_at' => $dateTime
                    ];
                }

                $score = $answerEnrollment[$i]['score'];

                if($score == $exam->correct_score){
                    $difficulty_indices[$e->area_id][$i]['correct_enrollments']++;
                    $correct_score_total++;
                }elseif($score == $exam->incorrect_score) $incorrect_score_total++;
                elseif($score == $exam->blank_score) $blank_score_total++;

                $difficulty_indices[$e->area_id][$i]['total_enrollments']++;

                $di = $difficulty_indices[$e->area_id][$i];
                $difficulty_indices[$e->area_id][$i]['difficulty_index_value'] = floatval(number_format($di['correct_enrollments']/$di['total_enrollments'], 4));

                $answerEnrollmentRange[$i] = $answerEnrollment[$i];
            }

            $score_value = $correct_score_total*$exam->correct_score + $incorrect_score_total*$exam->incorrect_score + $blank_score_total*$exam->blank_score;
            $score_value = floatval(number_format($score_value, 4));

            $courseScores[] = [
                'score_value' => $score_value,
                'correct_score_total' => $correct_score_total,
                'incorrect_score_total' => $incorrect_score_total,
                'blank_score_total' => $blank_score_total,
                'range_scores' => json_encode($answerEnrollmentRange),
                'exam_id' => $exam->id,
                'area_id' => $e->area_id,
                'course_id' => $c['course_id'],
                'enrollment_id' => $exam->type === 'admission' ? $e->enrollment_id : null,
                'cepreunu_enrollment_id' => $exam->type === 'cepreunu' ? $e->enrollment_id : null,
                'simulacrum_enrollment_id' => $exam->type === 'simulacrum' ? $e->enrollment_id : null,
                'evaluation_variable_id' => $e->evaluation_variable_id,
                'created_at' => $dateTime,
                'updated_at' => $dateTime,
            ];
        }
    }

    public function getEnrollmentsOfExam($exam)
    {
        $exam_id = $exam->id;

        if($exam->type === 'admission')
        {

            $convocatoryModalityPlaceIds = Exam::find($exam_id)
                                ->modality_variable_exams()
                                ->pluck('convocatory_modality_place_id')
                                ->toArray();

            $enrollments = Enrollment::select('id', 'exam_code', 'convocatory_modality_place_id', 'convocatory_modality_vacancy_id')
                                        ->with('convocatory_modality_vacancy.career')
                                        ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                        ->where('state', Enrollment::INSCRITO)
                                        ->where('state_evaluation', Enrollment::ELIGIBLE)
                                        ->get();
                                        
            $dataEvaluationVariable = $this->getEvaluationVariableByExam($exam_id);

        }else if($exam->type === 'cepreunu')
        {

            $convocatoryModalityPlaceIds = Exam::find($exam_id)
                                                ->modality_variable_exams()
                                                ->pluck('convocatory_modality_place_id')
                                                ->toArray();

            $enrollments = CepreunuEnrollment::select('id', 'exam_code', 'convocatory_modality_place_id', 'convocatory_modality_vacancy_id')
                                        ->with('convocatory_modality_vacancy.career')
                                        ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                        ->where('state', CepreunuEnrollment::INSCRITO)
                                        ->where('state_evaluation', CepreunuEnrollment::ELIGIBLE)
                                        ->get();

            $dataEvaluationVariable = $this->getEvaluationVariableByExam($exam_id);

        }else if($exam->type === 'simulacrum'){

            $simulacrumPlaceIds = Exam::find($exam_id)
                                                ->modality_variable_exams()
                                                ->pluck('simulacrum_place_id')
                                                ->toArray();

            $enrollments = SimulacrumEnrollment::select('id', 'exam_code', 'simulacrum_place_id', 'career_id')
                                        ->with('career')
                                        ->whereIn('simulacrum_place_id', $simulacrumPlaceIds)
                                        ->where('state', SimulacrumEnrollment::INSCRITO)
                                        ->where('state_evaluation', SimulacrumEnrollment::ELIGIBLE)
                                        ->get();

            $dataEvaluationVariable = $this->getEvaluationSimulacrumVariableByExam($exam_id);
        }
        
        $identification_sheets = IdentificationSheet::with([
                                        'answer_sheets' => function ($q) use ($exam_id){
                                            $q->where('exam_id', $exam_id);
                                        }
                                    ])
                                    ->whereHas('answer_sheets', function ($q) use ($exam_id) {
                                        $q->where('exam_id', $exam_id);
                                    })
                                    ->where('exam_id', $exam_id)
                                    ->get()
                                    ->keyBy('exam_code');

        $data = array();

        foreach($enrollments as $e){
            if(isset($identification_sheets[$e->exam_code]))
            {
                $identification_sheet = $identification_sheets[$e->exam_code];

                if($exam->type === 'simulacrum') {
                    $p_id = $e->simulacrum_place_id;
                    $area_id = $e->career->area_id;
                }else {
                    $p_id = $e->convocatory_modality_place_id;
                    $area_id = $e->convocatory_modality_vacancy->career->area_id;
                }

                if(isset($identification_sheet->answer_sheets[0]))
                {
                    $data[] = (Object)[
                        'enrollment_id' => $e->id,
                        'exam_code' => $e->exam_code,
                        'answer' => $identification_sheet->answer_sheets[0]->answer,
                        'area_id' => $area_id,
                        'evaluation_variable_id' => $dataEvaluationVariable[$p_id],
                    ];
                }
            }
        }

        return $data;
    }

    public function getEvaluationVariableByExam($exam_id)
    {
        $convocatoryModalityPlaces = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('evaluation_variable_id', 'convocatory_modality_place_id')
                            ->toArray();

        return $convocatoryModalityPlaces;
    }

    public function getEvaluationSimulacrumVariableByExam($exam_id)
    {
        $convocatorySimulacrumPlaces = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('evaluation_variable_id', 'simulacrum_place_id')
                            ->toArray();

        return $convocatorySimulacrumPlaces;
    }

    public function encryptScore($value)
    {
        return encrypt($value);
    }
}
