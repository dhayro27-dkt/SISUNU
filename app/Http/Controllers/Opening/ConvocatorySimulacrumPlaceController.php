<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvocatorySimulacrumPlaceRequest;
use App\Models\SimulacrumPlace;
use Illuminate\Http\Request;

class ConvocatorySimulacrumPlaceController extends Controller
{
    public function getAllData($id)
    {
        $places = SimulacrumPlace::with('place', 'exam_place')->where('simulacrum_id', $id)->get();
        return response()->json($places, 200);
    }

    public function store(ConvocatorySimulacrumPlaceRequest $request){
        $places = $request->places;
        $data = array();

        foreach($places as $p){
            $data = array(
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'inscription_type' => $request->inscription_type,
                'days' => implode(',', $request->days),
                'simulacrum_id' => $request->simulacrum_id,
                'place_id' => $p['id'],
                'exam_place_id' => $request->exam_place_id
            );
            
            $sp = SimulacrumPlace::create($data);
        }
        
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function update(ConvocatorySimulacrumPlaceRequest $request, SimulacrumPlace $simulacrum_place){
        $data = array(
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'inscription_type' => $request->inscription_type,
            'days' => implode(',', $request->days),
            'exam_place_id' => $request->exam_place_id,
        );

        $simulacrum_place->update($data);

        // $cm =SimulacrumPlace::create($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy(SimulacrumPlace $simulacrum_place)
    {
        $simulacrum_place->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
