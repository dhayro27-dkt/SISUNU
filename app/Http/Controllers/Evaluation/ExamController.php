<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\Exam;
use App\Models\ModalityVariableExam;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

    public function getAllData()
    {
        $exams = Exam::with(['convocatory.process', 'exam_place'])->orderBy('id', 'desc')->paginate();
        return response()->json($exams, 200);
    }

    public function getExamPlaces($type)
    {
        $date = Carbon::now()->format('Y-m-d');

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
        }
    }

    public function store(Request $request)
    {
        $date = Carbon::now()->format('Y-m-d');

        $convocatory = Convocatory::where('start_date', '<=', $date)
                                    ->where('end_date', '>=', $date)
                                    ->orderBy('id', 'DESC')
                                    ->first();

        $exam = Exam::create([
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
            'type' => $request->type,
        ]);

        foreach($request->cm_places as $cmp){
            $mve = ModalityVariableExam::create([
                'convocatory_modality_place_id' => $cmp['cmp_id'],
                'evaluation_variable_id' => $cmp['variable_id'],
                'exam_id' => $exam->id
            ]);
        }

        return response()->json(['message' => 'Se guardó con éxito!', 'data' => $exam], 200);
    }

}
