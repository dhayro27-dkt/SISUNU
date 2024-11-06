<?php

namespace App\Http\Controllers\Entering;

use App\Http\Controllers\Controller;
use App\Models\FinalScore;
use App\Models\Modality;
use App\Models\Process;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InmediatelyBellowController extends Controller
{
    public function index(Process $process)
    {
        return view('pages.inmediately_bellow.index', compact('process'));
    }

    public function getAllData($process_id)
    {
        $notEnrollments = FinalScore::with(
                                'enrollment.postulant.person.document_type', 
                                'enrollment.convocatory_modality_vacancy.career',
                                'enrollment.convocatory_modality_vacancy.headquarter',
                                'enrollment.convocatory_modality.convocatory',
                                'enrollment.convocatory_modality.modality',
                                'inmediately_bellows.enrollment.postulant.person.document_type', 
                                'inmediately_bellows.enrollment.convocatory_modality_vacancy.career',
                                'inmediately_bellows.enrollment.convocatory_modality_vacancy.headquarter',
                                'inmediately_bellows.enrollment.convocatory_modality.convocatory',
                                'inmediately_bellows.enrollment.convocatory_modality.modality'
                            )
                            ->whereRelation('convocatory_modality.convocatory', 'process_id', $process_id)
                            ->where('state_regulation', FinalScore::NOMATRICULADO)
                            ->get();

        $data = [];
        foreach($notEnrollments as $ne)
        {
            $inmediately_bellows = [];
            foreach($ne->inmediately_bellows as $ib)
            {

                $final_score_id = $ib->id;
                $person = $ib->enrollment->postulant->person;
                $document_type = $person->document_type->abbreviation . ' ' . $person->document_number;
                $fullname = $person->first_surname . ' ' . $person->second_surname . ', ' . $person->name;
                $modality = $ib->enrollment->convocatory_modality->modality->abbreviature;
                $convocatory = $ib->enrollment->convocatory_modality->convocatory->name;
                $score = $ib->final_score_value;
                $reason = $ib->reason;
                $vacancy = $ib->enrollment->convocatory_modality_vacancy;
                $career_id = $vacancy->career_id;
                $career = $this->getInitialsFromText($vacancy->headquarter->name) . ' ' . $vacancy->career->abbreviature;

                $inmediately_bellows[] = [
                    'final_score_id' => $final_score_id,
                    'document_type' => $document_type,
                    'fullname' => $fullname,
                    'final_score' => $score,
                    'reason' => $reason,
                    'career_id' => $career_id,
                    'career' => $career,
                    'modality' => $modality,
                    'convocatory' => $convocatory,
                ];
            }

            $inmediately_bellows = $this->orderDataForCareerModalityFullname($inmediately_bellows);

            $Pfinal_score_id = $ne->id;
            $Pperson = $ne->enrollment->postulant->person;
            $Pdocument_type = $Pperson->document_type->abbreviation . ' ' . $Pperson->document_number;
            $Pfullname = $Pperson->first_surname . ' ' . $Pperson->second_surname . ', ' . $Pperson->name;
            $Pmodality = $ne->enrollment->convocatory_modality->modality->abbreviature;
            $Pconvocatory = $ne->enrollment->convocatory_modality->convocatory->name;
            $Pscore = $ne->final_score_value;
            $Preason = $ne->reason;
            $Pvacancy = $ne->enrollment->convocatory_modality_vacancy;
            $Pcareer = $this->getInitialsFromText($Pvacancy->headquarter->name) . ' ' . $Pvacancy->career->abbreviature;
            $career_id = $Pvacancy->career_id;

            $data[] = [
                'final_score_id' => $Pfinal_score_id,
                'document_type' => $Pdocument_type,
                'fullname' => $Pfullname,
                'final_score' => $Pscore,
                'reason' => $Preason,
                'career_id' => $career_id,
                'career' => $Pcareer,
                'modality' => $Pmodality,
                'convocatory' => $Pconvocatory,
                'inmediately_bellows' => $inmediately_bellows,
                'total_ib' => count($inmediately_bellows)
            ];
        }

        $data = $this->orderDataForCareerModalityFullname($data);

        return response()->json($data, 200);
    }

    public function orderDataForCareerModalityFullname($data) {
        usort($data, function ($a, $b) {

            if ($a['career_id'] != $b['career_id']) {
                return $a['career_id'] <=> $b['career_id'];
            }
            
            return strcmp($a['fullname'], $b['fullname']);

        });
        
        return $data;
    }

    public function getNotEnrollments(Request $request)
    {
        $process_id = $request->process_id;
        $data = [];

        $document_type_id = $request->document_type_id;
        $document_number = $request->document_number;

        $finalScore = FinalScore::with(
                                    'enrollment.postulant.person', 
                                    'enrollment.convocatory_modality_vacancy.career',
                                    'enrollment.convocatory_modality_vacancy.headquarter',
                                    'enrollment.convocatory_modality_vacancy.convocatory_modality.modality'
                                )
                                ->whereRelation('convocatory_modality.convocatory', 'process_id', $process_id)
                                ->whereRelation('convocatory_modality.modality', 'is_reserve', Modality::IS_NOT_RESERVE)
                                ->whereHas('enrollment.postulant.person', function($q) use ($document_type_id, $document_number){
                                    $q->where('document_type_id', $document_type_id)
                                        ->where('document_number', $document_number);
                                })
                                ->where('state_regulation', FinalScore::INGRESO)
                                ->get();

        if(!count($finalScore)) return response()->json(['message' => 'No existe registro de ingresante'], 404);
        if(count($finalScore) > 1) return response()->json(['message' => 'Existe mas de un ingreso de este postulante!'], 409);

        $finalScore = $finalScore[0];
        $person = $finalScore->enrollment->postulant->person;
        $vacancy = $finalScore->enrollment->convocatory_modality_vacancy;
        $modality = $finalScore->enrollment->convocatory_modality_vacancy->convocatory_modality->modality;

        $data = [
            'final_score_id' => $finalScore->id,
            'fullname' => $person->first_surname . ' ' . $person->second_surname . ', ' . $person->name,
            'modality' => $modality->name,
            'career' => $vacancy->headquarter->name . ' ' . $vacancy->career->name,
            'headquarter_id' => $vacancy->headquarter_id,
            'career_id' => $vacancy->career_id,
        ];
        
        return response()->json($data, 200);
    }

    public function getNewIncomingStudent(Request $request)
    {
        $data = [];

        $convocatory_modality_id = $request->new_convocatory_modality_id;
        $document_type_id = $request->new_document_type_id;
        $document_number = $request->new_document_number;
        $headquarter_id = $request->headquarter_id;
        $career_id = $request->career_id;

        $finalScore = FinalScore::with(
                                    'enrollment.postulant.person.document_type',
                                    'enrollment.convocatory_modality_vacancy.career',
                                    'enrollment.convocatory_modality_vacancy.headquarter',
                                    'enrollment.convocatory_modality_vacancy.convocatory_modality.modality'
                                )
                                ->whereRelation('enrollment', 'convocatory_modality_id', $convocatory_modality_id)
                                ->whereRelation('convocatory_modality.modality', 'is_reserve', Modality::IS_NOT_RESERVE)
                                ->whereHas('enrollment.convocatory_modality_vacancy', function($q) use ($headquarter_id, $career_id){
                                    $q->where('headquarter_id', $headquarter_id)
                                        ->where('career_id', $career_id);
                                })
                                ->whereHas('enrollment.postulant.person', function($q) use ($document_type_id, $document_number){
                                    $q->where('document_type_id', $document_type_id)
                                        ->where('document_number', $document_number);
                                })
                                ->where('convocatory_modality_id', $convocatory_modality_id)
                                ->where('state_evaluation', FinalScore::NOINGRESO)
                                ->get();

        if(!count($finalScore)) return response()->json(['message' => 'No existe registro de postulante'], 404);
        if(count($finalScore) > 1) return response()->json(['message' => 'Existe mas de un ingreso de este postulante!'], 409);

        $finalScore = $finalScore[0];
        $person = $finalScore->enrollment->postulant->person;
        $vacancy = $finalScore->enrollment->convocatory_modality_vacancy;
        $modality = $finalScore->enrollment->convocatory_modality_vacancy->convocatory_modality->modality;

        $data = [
            'document_type' => $person->document_type->abbreviation . ' N° ' . $person->document_number,
            'final_score_id' => $finalScore->id,
            'fullname' => $person->first_surname . ' ' . $person->second_surname . ', ' . $person->name,
            'modality' => $modality->name,
            'career' => $vacancy->headquarter->name . ' ' . $vacancy->career->name,
            'score' => $finalScore->final_score_value
        ];
        
        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $process_id = $request->process_id;
            $final_score_id = $request->final_score_id;
            $inmediately_bellows = $request->inmediately_bellows;

            $notEnrollment = FinalScore::find($final_score_id);
            $notEnrollment->state_regulation = FinalScore::NOMATRICULADO;
            $notEnrollment->reason = $request->reason;
            $notEnrollment->save();

            $maxNumberConstancy = FinalScore::whereRelation('convocatory_modality.convocatory', 'process_id', $process_id)
                                            ->max('number_constancy');

            foreach($inmediately_bellows as $ib)
            {
                $maxNumberConstancy += 1;

                $nib = FinalScore::find($ib['final_score_id']);
                $nib->state_regulation = FinalScore::INGRESO;
                $nib->reason = 'INGRESÓ POR LA NO MATRICULA DEL INGRESANTE DE CODIGO DE FICHA N° ' . $notEnrollment->enrollment_id;
                $nib->not_enrollment_id = $final_score_id;
                $nib->number_constancy = $maxNumberConstancy;
                $nib->academic_semester = $notEnrollment->academic_semester;
                $nib->save();
            }
            
            DB::commit();

            return response()->json(['message' => 'Se registró con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::info($e);
            return response()->json(['message' => 'Hubo un error al momento del registro!'], 500);
        }
    }

    public function destroy(Request $request)
    {
        DB::beginTransaction();

        try {
            $finalScore = FinalScore::with('inmediately_bellows')->find($request->final_score_id);

            foreach($finalScore->inmediately_bellows as $ib){
                $ib->state_regulation = FinalScore::NOINGRESO;
                $ib->reason = 'SE RESTABLECIÓ SU ESTADO';
                $ib->not_enrollment_id = null;
                $ib->save();
            }

            $finalScore->state_regulation = FinalScore::INGRESO;
            $finalScore->reason = 'SE RESTABLECIÓ SU ESTADO';
            $finalScore->save();

            DB::commit();

            return response()->json(['message' => 'Se restauró con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::info($e);
            return response()->json(['message' => 'Hubo un error al momento de restaurar!'], 500);
        }
    }

    function getInitialsFromText($text) {
        $words = explode(' ', $text);
        $initials = '';
    
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
    
        return $initials;
    }
}
