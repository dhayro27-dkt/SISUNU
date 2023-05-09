<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvocatoryModalityPlaceRequest;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityPlace;
use Illuminate\Http\Request;

class ConvocatoryModalityPlaceController extends Controller
{
    public function getAllData($cmId)
    {
        $places = ConvocatoryModalityPlace::with('place', 'exam_place')->where('convocatory_modality_id', $cmId)->get();
        return response()->json($places, 200);
    }

    public function store(ConvocatoryModalityPlaceRequest $request){
        $places = $request->places;
        $data = array();

        foreach($places as $p){
            $data = array(
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'exists_extemporaneous' => $request->exists_extemporaneous ? 1 : 0,
                'start_date_extemporaneous' => $request->start_date_extemporaneous,
                'end_date_extemporaneous' => $request->end_date_extemporaneous,
                'amount_extemporaneous' => $request->amount_extemporaneous,
                'inscription_type' => $request->inscription_type,
                'access_type' => $request->access_type,
                'days' => implode(',', $request->days),
                'convocatory_modality_id' => $request->convocatory_modality_id,
                'place_id' => $p['id'],
                'exam_place_id' => $request->exam_place_id
            );
            
            $cmp = ConvocatoryModalityPlace::create($data);

            if($cmp->access_type == 2){
                $convocatory_modality = ConvocatoryModality::with('modality')->find($request->convocatory_modality_id);
                $modality = $convocatory_modality->modality;
                $cmp->inscription_url = '/inscription/private/' . $modality->type . '/step-one/' . $cmp->id . '/' . $modality->slug;
                $cmp->save();
            }else{
                $cmp->inscription_url = '';
                $cmp->save();
            }
        }

        // $cm =ConvocatoryModalityPlace::insert($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function update(ConvocatoryModalityPlaceRequest $request, ConvocatoryModalityPlace $convocatory_modality_place){
        $data = array(
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'exists_extemporaneous' => $request->exists_extemporaneous ? 1 : 0,
            'start_date_extemporaneous' => $request->start_date_extemporaneous,
            'end_date_extemporaneous' => $request->end_date_extemporaneous,
            'amount_extemporaneous' => $request->amount_extemporaneous,
            'inscription_type' => $request->inscription_type,
            'access_type' => $request->access_type,
            'days' => implode(',', $request->days),
            'exam_place_id' => $request->exam_place_id,
        );

        $convocatory_modality_place->update($data);

        if($convocatory_modality_place->access_type == 2){
            $convocatory_modality = ConvocatoryModality::with('modality')->find($request->convocatory_modality_id);
            $modality = $convocatory_modality->modality;
            $convocatory_modality_place->inscription_url = '/inscription/private/' . $modality->type . '/step-one/' . $convocatory_modality_place->id . '/' . $modality->slug;
            $convocatory_modality_place->save();
        }else{
            $convocatory_modality_place->inscription_url = '';
            $convocatory_modality_place->save();
        }

        // $cm =ConvocatoryModalityPlace::create($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy(ConvocatoryModalityPlace $convocatory_modality_place)
    {
        $convocatory_modality_place->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
