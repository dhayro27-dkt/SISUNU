<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Enrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConvocatoryStatisticController extends Controller
{
    public function index()
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();

        return view('pages.cepreunu.statistics', compact('convocatory'));
    }

    public function getVacanciesEnrollments($convocatory_id)
    {
        $applicantsAdmission = Enrollment::select(
                        'convocatory_modality_place_id',
                        'convocatory_modality_vacancy_id',
                        DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                    )
                    ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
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
        $totalApplicants = $totalApplicants->toArray();
        return $totalApplicants;

        $dataTotales = DB::table('enrollments as ce')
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

        $dataVacancy = DB::table('convocatory_modalities as cm')
                        ->select(
                            'cm.id as cm_id',
                            DB::raw('sum(cmv.total) as vacancy_total')
                        )
                        ->join('convocatory_modality_vacancies as cmv', 'cm.id', '=', 'cmv.convocatory_modality_id')
                        ->join('modalities as m', 'cm.modality_id', '=', 'm.id')
                        ->where('cm.convocatory_id', $convocatory_id)
                        ->groupBy('cm.id')
                        ->pluck('vacancy_total', 'cm_id');
                        
        $reformattedData = [];

        foreach($dataTotales as $dt)
        {
            $cmId = $dt->convocatory_modality_id;
            $cmpId = $dt->convocatory_modality_place_id;
            $total = $dt->applicant_count;

            $reformattedData[$cmId] = [
                'vacancy' => $dataVacancy[$cmId],
                'place' => [
                    $cmpId => $total
                ]
            ];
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
                ];
            }
        }

        
        $dataTotalApplicants = $this->getDataForTotalApplicants($totalApplicants, $vacancies);
        
        
        return response()->json([
            'header' => $headerModalities,
            'body' => $dataTotalApplicants,
            'total' => $reformattedData
        ], 200);
    }

    public function getDataForTotalApplicants($totalApplicants, $vacancies)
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
            $result[$headquarterKey]['careers'][$careerKey]['modalities'][] = [
                'convocatory_modality_id' => $item['convocatory_modality_id'],
                'modality_name' => $item['modality_name'],
                'vacancy_total' => $item['vacancy_total'],
                'places' => [
                    [
                        'convocatory_modality_place_id' => $item['convocatory_modality_place_id'],
                        'applicant_count' => $item['applicant_count'],
                    ],
                ],
            ];
        }

        // Convertir las claves numéricas a índices numéricos
        return array_values($result);
    }
}
