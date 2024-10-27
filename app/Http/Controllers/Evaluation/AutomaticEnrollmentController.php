<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\Enrollment;
use App\Models\FinalScore;
use App\Models\PaymentType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

class AutomaticEnrollmentController extends Controller
{

    public function index($cm_id){
        $enrollments = Enrollment::whereRelation('enrollment', 'convocatory_modality_id', $cm_id)
                                    ->get();

        return count($enrollments);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $cmId = $request->cm_id;
            $new_cmId = $request->convocatory_modality_id;;//$request->new_convocatory_modality_id;
            $new_cmpId = $request->convocatory_modality_place_id;
            $payment_type = PaymentType::EXONERACION;//$request->payment_type;
            $user_id = auth()->user()->id;

            $enrollments = Enrollment::with('convocatory_modality_vacancy')
                                        ->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cmId)
                                        ->whereRelation('final_score', 'state_regulation', FinalScore::NOINGRESO)
                                        ->get();

            $convocatory_modality_vacancies = ConvocatoryModalityVacancy::where('convocatory_modality_id', $new_cmId)->get();

            $now = Carbon::now();

            $convocatoryModalityVacancies = [];
            foreach($convocatory_modality_vacancies as $cmv)
            {
                if($cmv->available) $convocatoryModalityVacancies[$cmv->headquarter_id][$cmv->career_id] = $cmv->id;
            }
            
            foreach($enrollments as $e){
                $headquarter_id = $e->convocatory_modality_vacancy->headquarter_id;
                $career_id = $e->convocatory_modality_vacancy->career_id;

                $new_convocatory_modality_vacancy_id = $convocatoryModalityVacancies[$headquarter_id][$career_id];

                $data[] = [
                    'code' => Uuid::uuid4()->toString(),
                    'exam_code' => $e->exam_code,
                    'convocatory_modality_id' => $new_cmId,
                    'convocatory_modality_place_id' => $new_cmpId,
                    'convocatory_modality_vacancy_id' => $new_convocatory_modality_vacancy_id,
                    'payment_type_id' => $payment_type, //EXONERACIÓN
                    'preparation' => $e->preparation,
                    'university' => $e->university,
                    'university_type' => $e->university_type,
                    'cycle' => $e->cycle,
                    'studied_university' => $e->studied_university,
                    'inscription_type' => $e->inscription_type,
                    'postulant_id' => $e->postulant_id,
                    'enrollment_id' => $e->id,
                    'user_id' => $user_id,
                    'state' => Enrollment::INSCRITO,
                    'created_at' => $now,
                    'updated_at' => $now
                ];
            }

            $dataChunks = array_chunk($data, 500);

            foreach ($dataChunks as $chunk) {
                Enrollment::insert($chunk);
            }
        
            DB::commit();

            return response()->json(['message' => 'La inscripción automática se realizó con éxito!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::info($e);
            return response()->json(['message' => 'Hubo un error en la inscripción automática, por favor revise bien las carreras profesionales!', 'error' => $e], 500);
        }
    }


}
