<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvaluationFileRequest;
use App\Jobs\InsertCourseScoresJob;
use App\Jobs\InsertDifficultyIndicesJob;
use App\Models\AreaCourse;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\CourseScore;
use App\Models\Enrollment;
use App\Models\EvaluationFile;
use App\Models\EvaluationFileModality;
use App\Models\EvaluationVariable;
use App\Models\Exam;
use App\Models\IdentificationSheet;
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

class EvaluationFileController extends Controller
{
    /**
     * $type = admission || simulacrum
     */
    public function index()
    {
        return view('pages.evaluations.files.index');
    }

    public function manage($evaluation_file_id)
    {
        $evaluation_file = EvaluationFile::with([
                                            'convocatory.process',
                                            'evaluation_file_modalities.convocatory_modality.modality'
                                        ])
                                        ->find($evaluation_file_id);

        return view('pages.evaluations.files.manage', compact('evaluation_file'));
    }

    public function getAllData()
    {
        $evaluation_files = EvaluationFile::with([
                            'convocatory.process',
                            'evaluation_file_modalities.convocatory_modality.modality',
                        ])
                        ->orderBy('end_date', 'desc')
                        ->paginate();

        return response()->json($evaluation_files, 200);
    }

    public function getDataModalities(){
        $date = Carbon::now()->format('Y-m-d H:i:s');
        
        $convocatory_id = null;
        $convocatory = Convocatory::where('start_date', '<=', $date)
                                    ->where('end_date', '>=', $date)
                                    ->orderBy('id', 'DESC')
                                    ->first();

        if($convocatory) $convocatory_id = $convocatory->id; 

        $convocatory_modalities = ConvocatoryModality::with('modality')
                                    ->whereRelation('evaluation_variables', 'examen', 0)
                                    ->where('convocatory_id', $convocatory_id)
                                    ->get();

        $data = [];
        foreach($convocatory_modalities as $cm){
            if($cm->state[1]['value']) $data[] = [
                'cm_id' => $cm->id,
                'modality_name' => $cm->modality->name,
                'selected' => false,
            ];
        }

        return response()->json($data, 200);
    }

    public function store(EvaluationFileRequest $request)
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');

        $modalities = $request->modalities;

        $convocatory = Convocatory::where('start_date', '<=', $date)
                                    ->where('end_date', '>=', $date)
                                    ->orderBy('id', 'DESC')
                                    ->first();

        DB::beginTransaction();

        try {
            $file = EvaluationFile::create([
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'convocatory_id' => $convocatory->id
            ]);

            foreach($modalities as $cm){
                EvaluationFileModality::create([
                    'evaluation_file_id' => $file->id,
                    'convocatory_modality_id' => $cm['cm_id']
                ]);
            }

            DB::commit();

            return response()->json(['message' => 'Se guardó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->__toString()], 500);
        }
    }

    public function update(EvaluationFileRequest $request, EvaluationFile $evaluation_file)
    {
        $evaluation_file->update([
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy($exam_id)
    {
        
        DB::beginTransaction();
        try {
            


            DB::commit();

            return response()->json(['message' => 'Se eliminó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->__toString()], 500);
        }
    }

    public function getEnrollments($convocatory_modality_id, $evaluation_file_id)
    {
        $enrollments = $this->getDataEnrollments($convocatory_modality_id);

        $reports = [];
        $ef = EvaluationFile::find($evaluation_file_id);

        if($ef->evaluated)
        {
            $reports = [
                [
                    'name' => 'POR CARRERA PROFESIONAL',
                    'url' => route('reports.evaluation_file.by_career', [$convocatory_modality_id, $evaluation_file_id]),
                ],
            ];
        }

        return response()->json([
            'enrollments' => $enrollments['data'],
            'variables' => $enrollments['variables'],
            'reports' => $reports,
        ]);
    }

    public function getDataEnrollments($convocatory_modality_id, $boolExam = false)
    {
        $variables = $this->getDataVariables($convocatory_modality_id, $boolExam);

        $enrollments = Enrollment::with(
            'person.document_type',
            'convocatory_modality_vacancy.career',
            'convocatory_modality_vacancy.headquarter',
            'final_score',
            'scores'
        )
        ->whereRelation('convocatory_modality_place', 'convocatory_modality_id', $convocatory_modality_id)
        ->where('state', Enrollment::INSCRITO)
        ->get();
        
        $data = [];
        $headquarters = [];

        foreach($enrollments as $e){
            
            $scoresEnrollment = $e->scores;
            
            $variablesEnrollment = collect($variables)->map(function ($objetoA) use ($scoresEnrollment) {
                $objetoB = collect($scoresEnrollment)->firstWhere('evaluation_variable_id', $objetoA['id']);
                
                if ($objetoB) {
                    $objetoA['score_value'] = $objetoB['score_value'];
                }
            
                return $objetoA;
            })->toArray();

            $headquarter = $e->convocatory_modality_vacancy->headquarter;
            $headquarter_initials = $this->getInitialsFromText($headquarter->name);
            $career_name = $e->convocatory_modality_vacancy->career->name;

            if(!isset($headquarters[$headquarter->id])){
                $headquarters[$headquarter->id] = [
                    'initials' => $headquarter_initials,
                    'description' => $headquarter->name
                ];
            }

            $final_score_value = $e->final_score ? $e->final_score->final_score_value : null;
            $final_score_state_value = $e->final_score ? $e->final_score->state_evaluation_value : null;
            
            $data[] = (Object)[
                'id' => $e->id,
                'exam_code' => $e->exam_code,
                'fullname' => $e->person->second_surname . ' ' . $e->person->first_surname . ', ' . $e->person->name,
                'headquarter_initials' => $headquarter_initials,
                'headquarter_name' => $headquarter->name,
                'career_name' => $career_name,
                'scores' => $variablesEnrollment,
                'final_score_value' => $final_score_value,
                'final_score_state' => $final_score_state_value,
                'state_evaluation' => $e->state_evaluation,
                'state_evaluation_value' => $e->state_evaluation_value,
                'withdrawal_reason' => $e->withdrawal_reason,
                'error' => null
            ];
        }

        usort($data, function($a, $b) {
            return strcmp($a->fullname, $b->fullname);
        });

        $headquarters = array_values($headquarters);

        return [
            'data' => $data,
            'headquarters' => $headquarters,
            'variables' => $variables
        ];
    }

    public function getDataVariables($convocatory_modality_id, $boolExam)
    {
        $variables = EvaluationVariable::where('convocatory_modality_id', $convocatory_modality_id);

        if($boolExam) $variables = $variables->get();
        else  $variables = $variables->where('examen', 0)->get();

        $data = [];
        foreach($variables as $v)
        {
            $data[] = [
                'id' => $v->id,
                'variable' => $v->variable,
                'description' => $v->description,
                'date' => $v->date,
                'score_value' => 0,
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

    public function evaluation(Request $request)
    {
        ini_set('max_execution_time', 10000);

        DB::beginTransaction();

        try {
            
            $evaluation_file_id = $request->evaluation_file_id;
            $evaluation_files = $request->evaluation_files;
            
            $dataEvaluation = $this->getDataEvaluation($evaluation_files, $evaluation_file_id);
            $dataScores = $dataEvaluation['scores'];
            $dataEnrollments = $dataEvaluation['enrollments'];
            
            $dataChunks = array_chunk($dataScores, 1000);
            foreach ($dataChunks as $chunk) {
                Score::insert($chunk);
            }

            foreach ($dataEnrollments as $e) {
                Enrollment::find($e['id'])->update([
                                                    'state_evaluation' => $e['state_evaluation'], 
                                                    'withdrawal_reason' => $e['withdrawal_reason']
                                                ]);
            }

            EvaluationFile::find($evaluation_file_id)->update(['evaluated' => EvaluationFile::EVALUATED]);

            DB::commit();

            return response()->json(['message' => 'Se evaluó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en la evaluación: ' . $e->getMessage());
            return response()->json(['message' => 'Ha ocurrido un error en la evaluación. Por favor, inténtelo de nuevo.'], 500);
        }
    }

    public function getDataEvaluation($evaluation_files, $evaluation_file_id)
    {
        $data = [];
        $dateTime = Carbon::now();
        $enrollments = [];

        foreach($evaluation_files as $ef){
            if($ef['state_evaluation'] == Enrollment::ELIGIBLE){
                foreach($ef['scores'] as $s){

                    $score_value = floatval($s['score_value']);

                    $data[] = [
                        'enrollment_id' => $ef['id'],
                        'score_value' => $this->encryptScore($score_value),
                        'evaluation_variable_id' => $s['id'],
                        'evaluation_file_id' => $evaluation_file_id,
                        'created_at' => $dateTime,
                        'updated_at' => $dateTime,
                    ];
                }
            }else if($ef['state_evaluation'] == Enrollment::NOELIGIBLE){
                $enrollments[] = [
                    'id' => $ef['id'],
                    'state_evaluation' => $ef['state_evaluation'],
                    'withdrawal_reason' => $ef['withdrawal_reason']
                ];
            }
        }

        return [
            'scores' => $data,
            'enrollments' => $enrollments,
        ];
    }

    public function destroyEvaluation($exam_id)
    {
        Score::where('exam_id', $exam_id)->delete();
        CourseScore::where('exam_id', $exam_id)->delete();
        
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }

    public function encryptScore($value)
    {
        return encrypt($value);
    }
}
