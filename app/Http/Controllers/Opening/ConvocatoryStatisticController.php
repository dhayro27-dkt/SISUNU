<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Enrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityVacancy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConvocatoryStatisticController extends Controller
{
    public function index($convocatory_id)
    {
        $convocatory = Convocatory::with('process')->find($convocatory_id);
        return view('pages.opening.convocatories.statistics', compact('convocatory'));
    }

    public function getVacanciesEnrollments($convocatory_id)
    {
        $exludedConvocatoryModalityIds = ConvocatoryModality::whereRelation('modality', 'type', 'cepreunu')
                                                    ->where('convocatory_id', $convocatory_id)
                                                    ->pluck('id')
                                                    ->toArray();
        
        $applicantsAdmission = Enrollment::select(
                        'convocatory_modality_place_id',
                        'convocatory_modality_vacancy_id',
                        DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                    )
                    ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
                    ->whereNotIn('convocatory_modality_id', $exludedConvocatoryModalityIds)
                    ->groupBy('convocatory_modality_place_id', 'convocatory_modality_vacancy_id')
                    ->orderBy('convocatory_modality_place_id')
                    ->orderBy('convocatory_modality_vacancy_id')
                    ->get();

        $applicantsCepreunu = CepreunuEnrollment::select(
                        'convocatory_modality_place_id',
                        'convocatory_modality_vacancy_id',
                        DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                    )
                    ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
                    ->groupBy('convocatory_modality_place_id', 'convocatory_modality_vacancy_id')
                    ->orderBy('convocatory_modality_place_id')
                    ->orderBy('convocatory_modality_vacancy_id')
                    ->get();

        $totalApplicants = $applicantsAdmission->concat($applicantsCepreunu);
        // $totalApplicants = $totalApplicants->toArray();

        $dataTotalesEnrollments = DB::table('enrollments as ce')
                        ->select(
                            'cmp.convocatory_modality_id',
                            'ce.convocatory_modality_place_id',
                            DB::raw('count(ce.convocatory_modality_place_id) as applicant_count')
                        )
                        ->join('convocatory_modality_places as cmp', 'ce.convocatory_modality_place_id', '=', 'cmp.id')
                        ->join('convocatory_modalities as cm', 'cmp.convocatory_modality_id', '=', 'cm.id')
                        ->whereNotIn('ce.convocatory_modality_id', $exludedConvocatoryModalityIds)
                        ->where('cm.convocatory_id', $convocatory_id)
                        ->groupBy('cm.id', 'ce.convocatory_modality_place_id')
                        ->get();

        $dataTotalesCepreunu = DB::table('cepreunu_enrollments as ce')
                        ->select(
                            'cmp.convocatory_modality_id',
                            'ce.convocatory_modality_place_id',
                            DB::raw('count(ce.convocatory_modality_place_id) as applicant_count')
                        )
                        ->join('convocatory_modality_places as cmp', 'ce.convocatory_modality_place_id', '=', 'cmp.id')
                        ->join('convocatory_modalities as cm', 'cmp.convocatory_modality_id', '=', 'cm.id')
                        ->where('cm.convocatory_id', $convocatory_id)
                        ->groupBy('cm.id', 'ce.convocatory_modality_place_id')
                        ->get();

        $dataTotales = $dataTotalesEnrollments->concat($dataTotalesCepreunu);

        $dataVacancy = DB::table('convocatory_modalities as cm')
                        ->select(
                            'cm.id as cm_id',
                            DB::raw('sum(cmv.total) as vacancy_total'),
                            DB::raw('sum(cmv.available) as vacancy_available'),
                            DB::raw('sum(cmv.cover) as vacancy_cover'),
                            DB::raw('sum(cmv.tie) as vacancy_tie'),
                        )
                        ->join('convocatory_modality_vacancies as cmv', 'cm.id', '=', 'cmv.convocatory_modality_id')
                        ->join('modalities as m', 'cm.modality_id', '=', 'm.id')
                        ->where('cm.convocatory_id', $convocatory_id)
                        ->groupBy('cm.id')
                        ->get()
                        ->keyBy('cm_id');

        $dataDropoutsQuittersEnrollments = Enrollment::select(
                            'convocatory_modality_id as cm_id',
                            'convocatory_modality_vacancy_id',
                            DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                        )
                        ->whereHas('final_score', function($q){
                            $q->where('state_regulation', 0)->orWhere('state_regulation', 3)->orWhere('state_regulation', 4);
                        })
                        ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
                        ->whereNotIn('convocatory_modality_id', $exludedConvocatoryModalityIds)
                        ->groupBy('convocatory_modality_vacancy_id', 'cm_id')
                        ->orderBy('convocatory_modality_vacancy_id')
                        ->get();

        $dataDropoutsQuittersCepreunu = CepreunuEnrollment::select(
                            'cmv.convocatory_modality_id as cm_id',
                            'convocatory_modality_vacancy_id',
                            DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                        )
                        ->join('convocatory_modality_vacancies as cmv', 'cepreunu_enrollments.convocatory_modality_vacancy_id', 'cmv.id')
                        ->whereHas('final_score', function($q){
                            $q->where('state_regulation', 0)->orWhere('state_regulation', 3)->orWhere('state_regulation', 4);
                        })
                        ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
                        ->groupBy('convocatory_modality_vacancy_id', 'cm_id')
                        ->orderBy('convocatory_modality_vacancy_id')
                        ->get();

        $dataDropoutsQuitters = $dataDropoutsQuittersEnrollments->concat($dataDropoutsQuittersCepreunu)->keyBy('convocatory_modality_vacancy_id');
        $totalDataDropoutsQuitters = [];
        foreach($dataDropoutsQuitters as $ddq)
        {
            if(!isset($totalDataDropoutsQuitters[$ddq->cm_id])){
                $totalDataDropoutsQuitters[$ddq->cm_id] = 0;
            }

            $totalDataDropoutsQuitters[$ddq->cm_id] += $ddq->applicant_count;
        }
        
        $reformattedData = [];

        foreach($dataTotales as $dt)
        {
            $cmId = $dt->convocatory_modality_id;
            $applicant_count = $dt->applicant_count;
            $total = $dataVacancy[$cmId]->vacancy_total;
            $available = $dataVacancy[$cmId]->vacancy_available;
            $cover = $dataVacancy[$cmId]->vacancy_cover;
            $tie = $dataVacancy[$cmId]->vacancy_tie;

            if(!isset($reformattedData[$cmId]))
            {
                $reformattedData[$cmId] = [
                    'vacancy_total' => $total,
                    'vacancy_available' => $available,
                    'vacancy_cover' => $cover,
                    'vacancy_tie' => $tie,
                    'applicants_total' => 0,
                    'vacancy_dropouts_quitters' => isset($totalDataDropoutsQuitters[$cmId]) ? $totalDataDropoutsQuitters[$cmId] : 0
                ];
            }
            
            $reformattedData[$cmId]['applicants_total'] += $applicant_count;
        }

        foreach($dataVacancy as $dv){
            if(!isset($reformattedData[$dv->cm_id]))
            {
                $reformattedData[$dv->cm_id] = [
                    'vacancy_total' => $dv->vacancy_total,
                    'vacancy_available' => $dv->vacancy_available,
                    'vacancy_cover' => $dv->vacancy_cover,
                    'vacancy_tie' => $dv->vacancy_tie,
                    'applicants_total' => 0,
                    'vacancy_dropouts_quitters' => 0
                ];
            }
        }
        
        $convocatoryModalities = ConvocatoryModality::with(
                                    'modality',
                                    'convocatory_modality_places.place',
                                    'vacancies.headquarter',
                                    'vacancies.career',
                                )
                                ->where('convocatory_id', $convocatory_id)
                                ->get();

        $headerModalities = [];
        $vacancies = [];

        foreach($convocatoryModalities as $cm)
        {
            $places = [];
            foreach($cm->convocatory_modality_places as $cmp) $places[] = $cmp->place->name;

            $headerModalities[] = [
                'convocatory_modality_id' => $cm->id,
                'modality_name' => $cm->modality->name,
                'convocatory_modality_place_id' => $cmp->id,
                'place_name' => implode(', ', $places)
            ];

            foreach($cm->vacancies as $v)
            {
                $vacancies[$v->id] = [
                    'convocatory_modality_vacancy_id' => $v->id,
                    'convocatory_modality_id' => $cm->id,
                    'modality_name' => $cm->modality->name,
                    'headquarter_id' => $v->headquarter->id,
                    'headquarter_name' => $v->headquarter->name,
                    'career_id' => $v->career->id,
                    'career_name' => $v->career->name,
                    'vacancy_total' => $v->total,
                    'vacancy_cover' => $v->cover,
                    'vacancy_tie' => $v->tie,
                    'vacancy_available' => $v->available,
                ];
            }
        }

        
        $dataTotalApplicants = $this->getDataForTotalApplicants($totalApplicants, $vacancies, $dataDropoutsQuitters);
        
        
        return response()->json([
            'header' => $headerModalities,
            'body' => $dataTotalApplicants,
            'total' => $reformattedData
        ], 200);
    }

    public function getDataForTotalApplicants($totalApplicants, $vacancies, $dataDropoutsQuitters)
    {
        $postulants = [];

        foreach($totalApplicants as $ta)
        {
            $v = $vacancies[$ta->convocatory_modality_vacancy_id];
            $postulants[] = [
                'convocatory_modality_place_id' => $ta->convocatory_modality_place_id,
                'convocatory_modality_vacancy_id' => $ta->convocatory_modality_vacancy_id,
                'applicant_count' => $ta->applicant_count,
                'convocatory_modality_id' => $v['convocatory_modality_id'],
                'modality_name' => $v['modality_name'],
                'headquarter_id' => $v['headquarter_id'],
                'headquarter_name' => $v['headquarter_name'],
                'career_id' => $v['career_id'],
                'career_name' => $v['career_name'],
                'vacancy_total' => $v['vacancy_total'],
                'vacancy_cover' => $v['vacancy_cover'],
                'vacancy_tie' => $v['vacancy_tie'],
                'vacancy_available' => $v['vacancy_available'],
                'vacancy_dropouts_quitters' => isset($dataDropoutsQuitters[$ta->convocatory_modality_vacancy_id]) ? $dataDropoutsQuitters[$ta->convocatory_modality_vacancy_id]->applicant_count : 0
            ];
        }
        
        $result = [];
        // Iterar sobre los datos originales
        foreach ($postulants as $item) {
            // Buscar o crear la sede en el resultado
            $headquarterKey = array_search($item['headquarter_id'], array_column($result, 'headquarter_id'));
            if ($headquarterKey === false) {
                $result[] = [
                    'headquarter_id' => $item['headquarter_id'],
                    'headquarter_name' => $item['headquarter_name'],
                    'careers' => [],
                ];
                $headquarterKey = count($result) - 1;
            }

            // Buscar o crear la carrera en la sede
            $careerKey = array_search($item['career_id'], array_column($result[$headquarterKey]['careers'], 'career_id'));
            if ($careerKey === false) {
                $result[$headquarterKey]['careers'][] = [
                    'career_id' => $item['career_id'],
                    'career_name' => $item['career_name'],
                    'modalities' => [],
                ];
                $careerKey = count($result[$headquarterKey]['careers']) - 1;
            }

            // Agregar la modalidad a la carrera

            if(!isset($result[$headquarterKey]['careers'][$careerKey]['modalities'][$item['convocatory_modality_id']])){
                $result[$headquarterKey]['careers'][$careerKey]['modalities'][$item['convocatory_modality_id']] = [
                    'convocatory_modality_id' => $item['convocatory_modality_id'],
                    'cmv_id' => $item['convocatory_modality_vacancy_id'],
                    'modality_name' => $item['modality_name'],
                    'vacancy_total' => $item['vacancy_total'],
                    'vacancy_cover' => $item['vacancy_cover'],
                    'vacancy_tie' => $item['vacancy_tie'],
                    'vacancy_available' => $item['vacancy_available'],
                    'vacancy_dropouts_quitters' => $item['vacancy_dropouts_quitters'],
                    'applicant_count' => 0
                ];
            }

            $result[$headquarterKey]['careers'][$careerKey]['modalities'][$item['convocatory_modality_id']]['applicant_count'] += $item['applicant_count'];
            
        }

        // Convertir las claves numéricas a índices numéricos
        return array_values($result);
    }

    public function getDropoutsQuitters($cm_id, $cmv_id)
    {
        $convocatory_modality = ConvocatoryModality::with('modality', 'convocatory_modality_places.place')->find($cm_id);
        $convocatory_modality_vacancy = ConvocatoryModalityVacancy::with('headquarter', 'career')->find($cmv_id);

        $data = [];
        $dataDropoutsQuitters = [];

        if($convocatory_modality->modality->type == 'admission'){
            $data = Enrollment::with('person.document_type', 'final_score')
                            ->whereHas('final_score', function($q){
                                $q->where('state_regulation', 0)->orWhere('state_regulation', 3)->orWhere('state_regulation', 4);
                            })
                            ->where('convocatory_modality_vacancy_id', $cmv_id)
                            ->get();
        }else if($convocatory_modality->modality->type == 'cepreunu'){
            $data = CepreunuEnrollment::with('person.document_type', 'final_score')
                        ->whereHas('final_score', function($q){
                            $q->where('state_regulation', 0)->orWhere('state_regulation', 3)->orWhere('state_regulation', 4);
                        })
                        ->where('convocatory_modality_vacancy_id', $cmv_id)
                        ->get();
        }

        foreach($data as $d)
        {
            $dataDropoutsQuitters[] = [
                'fsId' => $d->final_score->id,
                'file_url' => route('incoming_students.showPdf', $d->final_score->id),
                'document_type' => $d->person->document_type->abbreviation,
                'document_number' => $d->person->document_number,
                'fullname' => $d->person->first_surname . ' ' . $d->person->second_surname . ', ' . $d->person->name,
                'state_regulation' => $d->final_score->state_regulation,
                'state_regulation_value' => $d->final_score->state_regulation_value
            ];
        }

        $places = $convocatory_modality->convocatory_modality_places->map(function ($item) {
            return $item->place->name;
        });

        $places = $convocatory_modality->convocatory_modality_places->pluck('place.name')->toArray();

        $dataCMV = [
            'modality_name' => $convocatory_modality->modality->name,
            'headquarter_name' => $convocatory_modality_vacancy->headquarter->name,
            'career_name' => $convocatory_modality_vacancy->career->name,
            'places' => implode(', ', $places)
        ];

        return response()->json([
            'dataDropoutsQuitters' => $dataDropoutsQuitters,
            'data_cmv' => $dataCMV,
        ], 200);
    }
}
