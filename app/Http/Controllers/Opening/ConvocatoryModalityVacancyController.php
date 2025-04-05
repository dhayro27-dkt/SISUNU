<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\ProcessVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConvocatoryModalityVacancyController extends Controller
{

    public function vacanciesByModality(Request $request){
        $process_id = $request->process_id;
        $modality_id = $request->modality_id;
        $convocatory_modality = ConvocatoryModality::with('vacancies', 'convocatory')->find($request->cm_id);
        $cmv = $convocatory_modality->vacancies;

        $vacancies = ProcessVacancy::with('headquarter', 'career')
                                    ->where('process_id', $process_id)
                                    ->where('modality_id', $modality_id)
                                    ->orderBy('headquarter_id')
                                    ->orderBy('career_id')
                                    ->get();
        
        $data = [];

        $headquarter_id = 0;
        $count = 0;

        $convocatoryState = $convocatory_modality->convocatory->state;
        $total = 0;

        foreach($vacancies as $v){
            if($v->total) {

                $total = $v->redistributed_total ? $v->redistributed_total : $v->total;

                if($headquarter_id === $v->headquarter_id){
                    $data[$headquarter_id]['careers'][$v->career_id] = array(
                        'id' => null,
                        'max' => $convocatoryState ? $total : $total,
                        'total' => 0,
                        'edit' => false,
                        'process_id' => $v->process_id,
                        'modality_id' => $v->modality_id,
                        'headquarter_id' => $headquarter_id,
                        'headquarter_name' => $v->headquarter->name,
                        'career_id' => $v->career_id,
                        'career_name' => $v->career->name,
                    );
                    $count++;
                    $data[$headquarter_id]['careers_count'] = $count;
                }else{
                    $headquarter_id = $v->headquarter_id;
                    $count = 1;

                    $data[$headquarter_id] = array(
                        'convocatory_modality_id' => $convocatory_modality->id,
                        'headquarter_id' => $headquarter_id,
                        'headquarter_name' => $v->headquarter->name,
                        'careers_count' => $count,
                        'careers' => []
                    );

                    $data[$headquarter_id]['careers'][$v->career_id] = array(
                        'id' => null,
                        'max' => $total,
                        'total' => 0,
                        'edit' => false,
                        'process_id' => $v->process_id,
                        'modality_id' => $v->modality_id,
                        'headquarter_id' => $headquarter_id,
                        'headquarter_name' => $v->headquarter->name,
                        'career_id' => $v->career_id,
                        'career_name' => $v->career->name,
                        'required' => 0,
                    );
                }
            }
        }

        foreach($cmv as $v){
            $data[$v->headquarter_id]['careers'][$v->career_id]['id'] = $v->id;
            $data[$v->headquarter_id]['careers'][$v->career_id]['edit'] = true;
            $data[$v->headquarter_id]['careers'][$v->career_id]['total'] = $v->total;
        }

        return response()->json($data, 200);
    }

    public function vacanciesByModalityForInscription($cm_id){
        $modality_vacancies = ConvocatoryModalityVacancy::with('headquarter', 'career', 'convocatory_modality.modality')
                                                        ->where('convocatory_modality_id', $cm_id)
                                                        ->orderby('headquarter_id')
                                                        ->orderby('career_id')
                                                        ->get();
        $data = [];
        foreach($modality_vacancies as $mv){
            if($mv->convocatory_modality->modality->type === 'cepreunu'){
                if($mv->cover){
                    $data[$mv->headquarter_id]['id'] = $mv->headquarter_id;
                    $data[$mv->headquarter_id]['name'] = $mv->headquarter->name;
                    $data[$mv->headquarter_id]['careers'][] = array(
                        'id' => $mv->id,
                        'career_id' => $mv->career_id,
                        'name' => $mv->career->name
                    );
                }
            }else if($mv->available){
                $data[$mv->headquarter_id]['id'] = $mv->headquarter_id;
                $data[$mv->headquarter_id]['name'] = $mv->headquarter->name;
                $data[$mv->headquarter_id]['careers'][] = array(
                    'id' => $mv->id,
                    'career_id' => $mv->career_id,
                    'name' => $mv->career->name
                );
            }
        }

        return response()->json($data, 200);
    }

    public function store(Request $request, ConvocatoryModality $convocatory_modality){
        $vacants = $request->vacants;

        DB::beginTransaction();

        try {

            foreach ($vacants as $careers) {
                foreach ($careers['careers'] as $c) {
                    if($c['edit']){
                        $cmv = ConvocatoryModalityVacancy::find($c['id']);

                        if($c['total']) {
                            $cmv->update([
                                'total' => $c['total'],
                                'available' => $c['total'],
                            ]);
                        }else $cmv->delete();
                    }else if($c['total']){
                        ConvocatoryModalityVacancy::create([
                            'total' => $c['total'],
                            'available' => $c['total'],
                            'convocatory_modality_id' => $convocatory_modality->id,
                            'headquarter_id' => $c['headquarter_id'],
                            'career_id' => $c['career_id'],
                        ]);
                    }                    
                }
            }

            DB::commit();

    	    return response()->json(['message' => 'Se guardó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Ingrese correctamente las vacantes'], 500);
        }
    }
}
