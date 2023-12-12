<?php

namespace App\Http\Controllers\Cepreunu;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CepreunuStatisticController extends Controller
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

    public function getApplicants($convocatory_id)
    {
        $totalApplicants = CepreunuEnrollment::select(
                        'convocatory_modality_place_id',
                        'convocatory_modality_vacancy_id',
                        DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                    )
                    ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
                    ->groupBy('convocatory_modality_place_id', 'convocatory_modality_vacancy_id')
                    ->orderBy('convocatory_modality_place_id')
                    ->orderBy('convocatory_modality_vacancy_id')
                    ->get();

        $convocatoryModalities = ConvocatoryModality::with(
                                    'modality',
                                    'convocatory_modality_places.place',
                                    'vacancies.headquarter',
                                    'vacancies.career',
                                )
                                ->whereRelation('modality', 'type', 'cepreunu')
                                ->where('convocatory_id', $convocatory_id)
                                ->get();

        $places = [];
        $vacancies = [];

        foreach($convocatoryModalities as $cm)
        {
            foreach($cm->convocatory_modality_places as $cmp)
            {
                $places[] = [
                    'convocatory_modality_place_id' => $cmp->id,
                    'modality_name' => $cm->modality->name,
                    'place_name' => $cmp->place->name
                ];
            }

            foreach($cm->vacancies as $v)
            {
                $vacancies[] = [
                    'convocatory_modality_vacancy_id' => $v->id,
                    'modality_id' => $cm->modality->id,
                    'modality_name' => $cm->modality->name,
                    'headquarter_id' => $v->headquarter->id,
                    'headquarter_name' => $v->headquarter->name,
                    'career_name' => $v->career->name,
                    'vacancy' => $v->total
                ];
            }
        }
        
        return $totalApplicants;
    }
}
