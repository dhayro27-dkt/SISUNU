<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\ProcessVacancy;
use Illuminate\Http\Request;

class ConvocatoryModalityVacancyController extends Controller
{

    public function vacanciesByModality(Request $request){
        $process_id = $request->process_id;
        $modality_id = $request->modality_id;
        $convocatory_modality = ConvocatoryModality::with('vacancies')->find($request->cm_id);
        $cmv = $convocatory_modality->vacancies;

        $vacancies = ProcessVacancy::with('headquarter', 'career')->where('process_id', $process_id)->where('modality_id', $modality_id)
                        ->orderBy('headquarter_id')->orderBy('career_id')->get();
        $data = [];

        $headquarter_id = 0;
        $count = 0;

        foreach($vacancies as $v){
            if($v->available) {
                if($headquarter_id == $v->headquarter_id){
                    $data[$headquarter_id]['careers'][$v->career_id] = array(
                        'max' => $v->available,
                        'total' => 0,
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
                        'max' => $v->available,
                        'total' => 0,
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
            $data[$v->headquarter_id]['careers'][$v->career_id]['total'] = $v->total;
        }

        return response()->json($data, 200);
    }

    public function vacanciesByModalityForInscription($cm_id){
        $modality_vacancies = ConvocatoryModalityVacancy::with('headquarter', 'career')
                                                        ->where('convocatory_modality_id', $cm_id)
                                                        ->orderby('headquarter_id')
                                                        ->orderby('career_id')
                                                        ->get();
        $data = [];
        foreach($modality_vacancies as $mv){
            if($mv->available){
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
    	$data = array();
        $bool = false;

        //eliminando todas las vacantes que existian
    	$convocatory_modality->vacancies()->delete();

    	foreach ($vacants as $careers) {
	    	foreach ($careers['careers'] as $c) {
                if($c['total']){
                    $data[] = array(
                        'total' => $c['total'],
                        'available' => $c['total'],
                        'convocatory_modality_id' => $convocatory_modality->id,
                        'headquarter_id' => $c['headquarter_id'],
                        'career_id' => $c['career_id'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    );
                }
                if($c['total']) $bool = true;
	    	}
	    }

        if($bool) $convocatory_modality->vacancies()->insert($data);

    	return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }
}
