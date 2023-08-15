<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimulacrumRequest;
use App\Models\Convocatory;
use App\Models\Simulacrum;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SimulacrumController extends Controller
{
    public function getAllData($id)
    {
        $modalities = Simulacrum::with('places')->where('convocatory_id', $id)->get();
        return response()->json($modalities, 200);
    }

    public function getDataVariables($id)
    {
        $modality = Simulacrum::with('evaluation_formula')->find($id);
        $formula = $modality->evaluation_formula->formula;
        
        preg_match_all('/\b([a-zA-Z_][a-zA-Z0-9_]*)\b/', $formula, $matches);
        $variables = $matches[1];

        $tie_variable = $modality->evaluation_formula->tie_variable;

        if($tie_variable && !in_array($tie_variable, $variables)) $variables[] = $tie_variable;

        return response()->json($variables, 200);
    }

    public function getSimulacrum($convocatory_id)
    {
        $currentDate = Carbon::now();

        $simulacrums = Simulacrum::with('simulacrum_places.place')
        ->where('convocatory_id', $convocatory_id)
        ->orderBy('id')
        ->get();

        $data = $this->getSimulacrumPlaces($simulacrums);

        return response()->json($data, 200);
    }

    public function getSimulacrumPlaces($simulacrums)
    {
        $data = array();
        $places = array();
        $mod_id = 0;

        foreach($simulacrums as $i => $m){
            if($i == 0) $mod_id = $m->modality_id;

            if($mod_id != $m->modality_id) $places = array();

            if($m->modality){
                if(count($m->convocatory_modality_places) && count($m->modality->payment_types)){

                    $bool = true;

                    foreach($m->convocatory_modality_places as $cmp){
                        $places[] = [
                            'cmp_id' => $cmp->id,
                            'p_id' => $cmp->place_id,
                            'name' => $cmp->place->name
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
                        'cm_id' => $m->id,
                        'min_graduation' => $m->min_year_graduation,
                        'max_graduation' => $m->max_year_graduation,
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
        $simulacrums = Simulacrum::where('convocatory_id', $id)->get();
        $data = array();
        foreach($simulacrums as $s){
            if($s->state[1]['value'] == true){
                $places = $s->places->pluck('name');
                $data[] = array(
                    'id' => $s->id,
                    'description' => $s->modality->name,
                    'places' => implode(', ',$places)
                );
            }
        }
        return response()->json($data, 200);
    }

    public function store(SimulacrumRequest $request)
    {
        $cm =Simulacrum::create($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function update(SimulacrumRequest $request, Simulacrum $simulacrum)
    {
        $simulacrum->update($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy(Simulacrum $simulacrum)
    {
        $simulacrum->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
