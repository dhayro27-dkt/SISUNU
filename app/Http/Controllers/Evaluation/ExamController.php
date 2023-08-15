<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * $type = admission || simulacrum
     */
    public function index($type)
    {
        return view('pages.evaluations.exams.index', compact('type'));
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
                if(!$cm->state[1]['value']) //falta quitar el signo !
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

    
}
