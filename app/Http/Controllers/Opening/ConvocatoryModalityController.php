<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvocatoryModalityRequest;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\Modality;
use Illuminate\Http\Request;

class ConvocatoryModalityController extends Controller
{
    public function index($id)
    {
        $convocatory = Convocatory::with('process')->find($id);
        return view('pages.opening.convocatory_modalities.index', compact('convocatory'));
    }

    public function getAllData($id)
    {
        $modalities = ConvocatoryModality::with('modality', 'places', 'evaluation_formula')->where('convocatory_id', $id)->get();
        // return $modalities;
        // $data = ConvocatoryModalityResource::collection($modalities);
        return response()->json($modalities, 200);
    }

    public function getDataVariables($id)
    {
        $modality = ConvocatoryModality::with('evaluation_formula')->find($id);
        $formula = $modality->evaluation_formula->formula;
        
        preg_match_all('/\b([a-zA-Z_][a-zA-Z0-9_]*)\b/', $formula, $matches);
        $variables = $matches[1];

        $tie_variable = $modality->evaluation_formula->tie_variable;

        if($tie_variable && !in_array($tie_variable, $variables)) $variables[] = $tie_variable;

        return response()->json($variables, 200);
    }

    public function getModality($convocatory_id)
    {
        $modalities = ConvocatoryModality::with([
            'modality',
            'modality.payment_types',
            'modality.requirements',
            'convocatory_modality_places',
            'convocatory_modality_places.place'
        ])
        ->where('convocatory_id', $convocatory_id)
        ->orderBy('modality_id')
        ->get();

        $data = $this->getModalitiesPaymentTypesAndPlaces($modalities);

        return response()->json($data, 200);
    }

    public function getModalityForAutomaticRegistration($convocatory_id)
    {
        $modalities = ConvocatoryModality::with([
            'modality',
            'modality.payment_types',
            'modality.requirements',
            'convocatory_modality_places',
            'convocatory_modality_places.place'
        ])
        ->whereHas('modality', function($q){
            $q->where('automatic_registration', 0)
                ->where('is_reserve', 0)
                ->where('type', Modality::ADMISION);
        })
        ->where('convocatory_id', $convocatory_id)
        ->orderBy('modality_id')
        ->get();

        $data = $this->getModalitiesPaymentTypesAndPlaces($modalities);

        return response()->json($data, 200);
    }

    public function getModalityCepreunu($convocatory_id)
    {
        $modalities = ConvocatoryModality::with([
            'modality',
            'modality.payment_types',
            'modality.requirements',
            'convocatory_modality_places',
            'convocatory_modality_places.place'
        ])
        ->whereHas('modality', function($q){
            $q->where('type', Modality::CEPREUNU);
        })
        ->where('convocatory_id', $convocatory_id)
        ->orderBy('modality_id')
        ->get();

        $data = $this->getModalitiesPaymentTypesAndPlaces($modalities);

        return response()->json($data, 200);
    }

    public function getModalitiesPaymentTypesAndPlaces($modalities)
    {
        $data = array();
        $places = array();
        $mod_id = 0;

        foreach($modalities as $i => $m){
            if($i == 0) $mod_id = $m->modality_id;

            if($mod_id != $m->modality_id) $places = array();

            if($m->modality){
                if(count($m->convocatory_modality_places) && count($m->modality->payment_types)){

                    $bool = true;

                    foreach($m->convocatory_modality_places as $cmp){
                        $places[] = [
                            'cmp_id' => $cmp->id,
                            'p_exam_id' => $cmp->exam_place_id,
                            'p_exam_name' => $cmp->exam_place->name,
                            'p_id' => $cmp->place_id,
                            'p_name' => $cmp->place->name,
                            'cm_id' => $m->id,
                            'min_graduation' => $m->min_year_graduation,
                            'max_graduation' => $m->max_year_graduation,
                        ];
                        $bool = false;
                    }

                    $requirements = array();

                    foreach($m->modality->requirements as $req){
                            $requirements[] = [
                                'requirement_id' => $req->pivot->requirement_id,
                                'requirement_name' => $req->name,
                                'modality_id' => $req->pivot->modality_id,
                                'is_required' => $req->pivot->mandatory,
                                'file' => '',
                                'file_name' => '',
                            ];
                    }

                    $payment_types = array();

                    foreach($m->modality->payment_types as $mpt){
                        $payment_types[] = [
                            'pt_id' => $mpt->id,
                            'name' => $mpt->name,
                            'amount' => $mpt->pivot->amount,
                            'amount_by_registered' => $mpt->pivot->amount_by_registered,
                            'check_out' => $mpt->pivot->check_out
                        ];
                    }


                    $data[$m->modality_id] = [
                        'm_id' => $m->modality->id,
                        'name' => $m->modality->name,
                        'university_origin' => $m->modality->university_origin,
                        'places' => $places,
                        'requirements' => $requirements,
                        'payment_types' => $payment_types,
                    ];
                    
                    // dd($data);
                    if($bool) unset($data[$m->modality_id]);
                }
            }
        }

        return $data;
    }

    public function getAllDataEnable($id)
    {
        $modalities = ConvocatoryModality::with('modality', 'evaluation_formula')->where('convocatory_id', $id)->get();
        $data = array();
        // return $modalities;
        foreach($modalities as $m){
            if($m->state[1]['value'] == true){
                $places = $m->places->pluck('name');
                $data[] = array(
                    'convocatory_modality_id' => $m->id,
                    'modality_name' => $m->modality->name,
                    'places' => implode(', ',$places)
                );
            }
        }

        return response()->json($data, 200);
    }

    public function getAllDataEnableForConvocatory(Request $request)
    {
        $convocatory_modalities = ConvocatoryModality::with('modality')->where('convocatory_id', $request->convocatory_id)->get();
        $data = array();

        foreach($convocatory_modalities as $m){
            $places = $m->places->pluck('name')->toArray();
            $places_name = implode(',', $places);
            $data[] = array(
                'id' => $m->id,
                'modality_name' => $m->modality->name ." (" . $places_name . ")",
            );
        }
        return response()->json($data, 200);
    }

    public function getPlacesForExams($convocatory_id)
    {
        $convocatory_modalities = ConvocatoryModality::with('modality', 'convocatory_modality_places', 'convocatory_modality_places.exam_place')
                                ->where('convocatory_id', $convocatory_id)
                                ->get();

        $data = $convocatory_modalities->filter(function ($cm){
            return $cm->state[1]['value'] === true;
        });

        return $data;
    }

    public function store(ConvocatoryModalityRequest $request)
    {
        $cm =ConvocatoryModality::create($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function update(ConvocatoryModalityRequest $request, ConvocatoryModality $convocatory_modality)
    {
        $convocatory_modality->update($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy(ConvocatoryModality $convocatory_modality)
    {
        $convocatory_modality->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
