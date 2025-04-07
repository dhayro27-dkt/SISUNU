<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Enrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\FinalScore;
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
        $date = Carbon::now()->format('Y-m-d');

        $exludedConvocatoryModalityIds = ConvocatoryModality::whereRelation('modality', 'type', 'cepreunu')
                                                    ->where('convocatory_id', $convocatory_id)
                                                    ->pluck('id')
                                                    ->toArray();
        
        //Postulantes Admision - Cepreunu
        $applicantsAdmission = Enrollment::select(
                        'convocatory_modality_vacancy_id',
                        'cm.id as convocatory_modality_id',
                        DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                    )
                    ->join('convocatory_modality_vacancies as cmv', 'enrollments.convocatory_modality_vacancy_id', '=', 'cmv.id')
                    ->join('convocatory_modalities as cm', 'cmv.convocatory_modality_id', '=', 'cm.id')
                    ->join('final_scores as fs', 'enrollments.id', '=', 'fs.enrollment_id')
                    ->whereNotIn('cmv.convocatory_modality_id', $exludedConvocatoryModalityIds)
                    ->where('cm.convocatory_id', $convocatory_id)
                    ->where('cm.exam_date', '<', $date)
                    ->groupBy('convocatory_modality_vacancy_id', 'cm.id')
                    ->orderBy('convocatory_modality_vacancy_id')
                    ->get();

        $applicantsCepreunu = CepreunuEnrollment::select(
                        'convocatory_modality_vacancy_id',
                        'cmv.convocatory_modality_id',
                        DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                    )
                    ->join('convocatory_modality_vacancies as cmv', 'cepreunu_enrollments.convocatory_modality_vacancy_id', '=', 'cmv.id')
                    ->join('convocatory_modalities as cm', 'cmv.convocatory_modality_id', '=', 'cm.id')
                    ->join('final_scores as fs', 'cepreunu_enrollments.id', '=', 'fs.cepreunu_enrollment_id')
                    ->where('cm.convocatory_id', $convocatory_id)
                    ->where('cm.exam_date', '<', $date)
                    ->groupBy('convocatory_modality_vacancy_id', 'cmv.convocatory_modality_id')
                    ->orderBy('convocatory_modality_vacancy_id')
                    ->get();

        $totalApplicants = $applicantsAdmission->concat($applicantsCepreunu)->keyBy('convocatory_modality_vacancy_id');

        $totalApplicantsForCM = [];
        foreach($totalApplicants as $ta)
        {
            if(!isset($totalApplicantsForCM[$ta->convocatory_modality_id])){
                $totalApplicantsForCM[$ta->convocatory_modality_id] = 0;
            }
            
            $totalApplicantsForCM[$ta->convocatory_modality_id] += $ta->applicant_count;
        }
        
        //Anulados - Abandonos - Renunciantes por cmv_id
        $dataDropoutsQuittersEnrollments = Enrollment::select(
                            'convocatory_modality_id as cm_id',
                            'convocatory_modality_vacancy_id',
                            DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                        )
                        ->whereHas('final_score', function($q){
                            $q->where('state_regulation', FinalScore::POSIBLEABANDONO)
                            ->orWhere('state_regulation', FinalScore::RENUNCIO)
                            ->orWhere('state_regulation', FinalScore::ABANDONO)
                            ->orWhere('state_regulation', FinalScore::ANULADO);
                        })
                        ->join('convocatory_modalities as cm', 'enrollments.convocatory_modality_id', '=', 'cm.id')
                        ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
                        ->whereNotIn('convocatory_modality_id', $exludedConvocatoryModalityIds)
                        ->where('cm.exam_date', '<', $date)
                        ->groupBy('convocatory_modality_vacancy_id', 'cm_id')
                        ->orderBy('convocatory_modality_vacancy_id')
                        ->get();

        $dataDropoutsQuittersCepreunu = CepreunuEnrollment::select(
                            'cmv.convocatory_modality_id as cm_id',
                            'convocatory_modality_vacancy_id',
                            DB::raw('count(convocatory_modality_vacancy_id) as applicant_count')
                        )
                        ->join('convocatory_modality_vacancies as cmv', 'cepreunu_enrollments.convocatory_modality_vacancy_id', '=', 'cmv.id')
                        ->join('convocatory_modalities as cm', 'cmv.convocatory_modality_id', '=', 'cm.id')
                        ->whereHas('final_score', function($q){
                            $q->where('state_regulation', FinalScore::POSIBLEABANDONO)
                            ->orWhere('state_regulation', FinalScore::RENUNCIO)
                            ->orWhere('state_regulation', FinalScore::ABANDONO)
                            ->orWhere('state_regulation', FinalScore::ANULADO);
                        })
                        ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id)
                        ->where('cm.exam_date', '<', $date)
                        ->groupBy('convocatory_modality_vacancy_id', 'cm_id')
                        ->orderBy('convocatory_modality_vacancy_id')
                        ->get();

        $dataDropoutsQuitters = $dataDropoutsQuittersEnrollments->concat($dataDropoutsQuittersCepreunu)
                                ->keyBy('convocatory_modality_vacancy_id');
        
        //Total de vacantes por modalidad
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
                        ->where('cm.exam_date', '<', $date)
                        ->groupBy('cm.id')
                        ->get()
                        ->keyBy('cm_id');
        
        //Total de abandonos, renuncias o retiros por ConvocatoryModality
        $totalDataDropoutsQuitters = [];
        foreach($dataDropoutsQuitters as $ddq)
        {
            if(!isset($totalDataDropoutsQuitters[$ddq->cm_id])){
                $totalDataDropoutsQuitters[$ddq->cm_id] = 0;
            }

            $totalDataDropoutsQuitters[$ddq->cm_id] += $ddq->applicant_count;
        }

        //Convocatory Modalities
        $convocatoryModalities = ConvocatoryModality::with(
                                    'modality',
                                    'convocatory_modality_places.place',
                                    'vacancies',
                                    'vacancies.headquarter',
                                    'vacancies.career',
                                )
                                ->where('convocatory_id', $convocatory_id)
                                ->where('exam_date', '<', $date)
                                ->get();

        $headerModalities = [];
        $totales = [];

        foreach($convocatoryModalities as $cm)
        {
            $places = [];
            foreach($cm->convocatory_modality_places as $cmp) $places[] = $cmp->place->name;

            $vacancies = [];
            foreach($cm->vacancies as $cmv)
            {
                $vacancies[$cmv->headquarter_id][$cmv->career_id] = [
                    'convocatory_modality_id' => $cm->id,
                    'cmv_id' => $cmv->id,
                    'modality_name' => $cm->modality->name,
                    'vacancy_total' => $cmv->total,
                    'vacancy_cover' => $cmv->cover,
                    'vacancy_tie' => $cmv->tie,
                    'vacancy_available' => $cmv->available,
                    'vacancy_dropouts_quitters' => isset($dataDropoutsQuitters[$cmv->id]) ? $dataDropoutsQuitters[$cmv->id]->applicant_count : 0,
                    'applicant_count' => isset($totalApplicants[$cmv->id]) ? $totalApplicants[$cmv->id]->applicant_count : 0
                ];
            }

            $headerModalities[] = [
                'convocatory_modality_id' => $cm->id,
                'modality_name' => $cm->modality->name,
                'convocatory_modality_place_id' => $cmp->id,
                'place_name' => implode(', ', $places),
                'vacancies' => $vacancies
            ];


            $totales[$cm->id] = [
                'vacancy_total' => isset($dataVacancy[$cm->id]) ? $dataVacancy[$cm->id]->vacancy_total : 0,
                'vacancy_available' => isset($dataVacancy[$cm->id]) ? $dataVacancy[$cm->id]->vacancy_available : 0,
                'vacancy_cover' => isset($dataVacancy[$cm->id]) ? $dataVacancy[$cm->id]->vacancy_cover : 0,
                'vacancy_tie' => isset($dataVacancy[$cm->id]) ? $dataVacancy[$cm->id]->vacancy_tie : 0,
                'applicants_total' => isset($totalApplicantsForCM[$cm->id]) ? $totalApplicantsForCM[$cm->id] : 0,
                'vacancy_dropouts_quitters' => isset($totalDataDropoutsQuitters[$cm->id]) ? $totalDataDropoutsQuitters[$cm->id] : 0
            ];
        }
        
        $headquarterCareers = DB::table('convocatory_modality_vacancies as cmv')
                                        ->select(
                                            'h.id as headquarter_id',
                                            'h.name as headquarter_name',
                                            'c.id as career_id',
                                            'c.name as career_name'
                                        )
                                        ->join('convocatory_modalities as cm', 'cmv.convocatory_modality_id', '=', 'cm.id')
                                        ->join('headquarters as h', 'cmv.headquarter_id', '=', 'h.id')
                                        ->join('careers as c', 'cmv.career_id', '=', 'c.id')
                                        ->where('cm.convocatory_id', $convocatory_id)
                                        ->where('cm.exam_date', '<', $date)
                                        ->groupBy('headquarter_id', 'headquarter_name', 'career_id', 'career_name')
                                        ->orderBy('headquarter_id')
                                        ->orderBy('career_id')
                                        ->get();

        $dataHeadquarterCareers = array();

        foreach($headquarterCareers as $hc)
        {
            if(!isset($dataHeadquarterCareers[$hc->headquarter_id])){
                $dataHeadquarterCareers[$hc->headquarter_id] = [
                    'headquarter_id' => $hc->headquarter_id,
                    'headquarter_name' => $hc->headquarter_name,
                    'careers' => []
                ];
            }

            $modalities = [];
            foreach($headerModalities as $hm)
            {
                if(isset($hm['vacancies'][$hc->headquarter_id][$hc->career_id])) {
                    $modalities[$hm['convocatory_modality_id']] = $hm['vacancies'][$hc->headquarter_id][$hc->career_id];
                }
            }

            $dataHeadquarterCareers[$hc->headquarter_id]['careers'][] = [
                'career_id' => $hc->career_id,
                'career_name' => $hc->career_name,
                'modalities' => $modalities
            ];
        }
        
        return response()->json([
            'header' => $headerModalities,
            'body' => array_values($dataHeadquarterCareers),
            'total' => $totales
        ], 200);
    }

    public function getDropoutsQuitters($cm_id, $cmv_id)
    {
        $convocatory_modality = ConvocatoryModality::with('modality', 'convocatory_modality_places.place')->find($cm_id);
        $convocatory_modality_vacancy = ConvocatoryModalityVacancy::with('headquarter', 'career')->find($cmv_id);

        $data = [];
        $dataDropoutsQuitters = [];

        if($convocatory_modality->modality->type == 'admission'){
            $data = Enrollment::with('postulant.person.document_type', 'final_score')
                            ->whereHas('final_score', function($q){
                                $q->where('state_regulation', 0)->orWhere('state_regulation', 3)->orWhere('state_regulation', 4);
                            })
                            ->where('convocatory_modality_vacancy_id', $cmv_id)
                            ->get();
        }else if($convocatory_modality->modality->type == 'cepreunu'){
            $data = CepreunuEnrollment::with('student.person.document_type', 'final_score')
                        ->whereHas('final_score', function($q){
                            $q->where('state_regulation', 0)->orWhere('state_regulation', 3)->orWhere('state_regulation', 4);
                        })
                        ->where('convocatory_modality_vacancy_id', $cmv_id)
                        ->get();
        }

        foreach($data as $d)
        {
            if($convocatory_modality->modality->type == 'admission'){
                $person = $d->postulant->person;
            }else if($convocatory_modality->modality->type == 'cepreunu'){
                $person = $d->student->person;
            }

            $dataDropoutsQuitters[] = [
                'fsId' => $d->final_score->id,
                'file_url' => route('incoming_students.showPdf', $d->final_score->id),
                'document_type' => $person->document_type->abbreviation,
                'document_number' => $person->document_number,
                'fullname' => $person->first_surname . ' ' . $person->second_surname . ', ' . $person->name,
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
