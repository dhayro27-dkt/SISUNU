<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExcludeApplicantResourceCollection;
use App\Http\Resources\ExcludeApplicantSimulacrumResourceCollection;
use App\Models\CepreunuEnrollment;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\SimulacrumEnrollment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExamExcludeApplicantController extends Controller
{
    public function getAllData($exam_id)
    {

        $exam = Exam::find($exam_id);
        $exam_type = $exam->type;

        if($exam_type === 'admission')
        {
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                                ->modality_variable_exams()
                                ->pluck('convocatory_modality_place_id')
                                ->toArray();

            $enrollments = Enrollment::with('postulant.person.document_type', 'convocatory_modality_vacancy.convocatory_modality.convocatory', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->where('state', Enrollment::INSCRITO)
                                    ->where('state_evaluation', Enrollment::WITHDRAWN)
                                    ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                    ->paginate(5);

            return new ExcludeApplicantResourceCollection($enrollments);
        }else if($exam_type === 'cepreunu')
        {
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('convocatory_modality_place_id')
                            ->toArray();

            $enrollments = CepreunuEnrollment::with('student.person.document_type', 'convocatory_modality_vacancy.convocatory_modality.convocatory', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->where('state', CepreunuEnrollment::INSCRITO)
                                    ->where('state_evaluation', CepreunuEnrollment::WITHDRAWN)
                                    ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                    ->paginate(5);

            return new ExcludeApplicantResourceCollection($enrollments);
        }else if($exam_type === 'simulacrum')
        {
            $simulacrumPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('simulacrum_place_id')
                            ->toArray();

            $enrollments = SimulacrumEnrollment::with('participant.person.document_type')
                                    ->where('state', SimulacrumEnrollment::INSCRITO)
                                    ->where('state_evaluation', SimulacrumEnrollment::WITHDRAWN)
                                    ->whereIn('simulacrum_place_id', $simulacrumPlaceIds)
                                    ->paginate(5);

            return new ExcludeApplicantSimulacrumResourceCollection($enrollments);
        }
    }

    public function store(Request $request)
    {
        $exam_id = $request->exam_id;
        $exam_code = $request->exam_code;
        $withdrawal_reason = $request->withdrawal_reason;

        $exam = Exam::find($exam_id);

        if($exam->type === 'admission')
        {
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                                ->modality_variable_exams()
                                ->pluck('convocatory_modality_place_id')
                                ->toArray();
                
            $enrollment = Enrollment::where('state', Enrollment::INSCRITO)
                                    ->where('state_evaluation', Enrollment::ELIGIBLE)
                                    ->where('exam_code', $exam_code)
                                    ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                    ->first();
            $state_evaluation = Enrollment::WITHDRAWN;

        }else if($exam->type === 'cepreunu')
        {
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                                ->modality_variable_exams()
                                ->pluck('convocatory_modality_place_id')
                                ->toArray();
                
            $enrollment = CepreunuEnrollment::where('state', CepreunuEnrollment::INSCRITO)
                                    ->where('state_evaluation', CepreunuEnrollment::ELIGIBLE)
                                    ->where('exam_code', $exam_code)
                                    ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                    ->first();
            $state_evaluation = CepreunuEnrollment::WITHDRAWN;

        }else if($exam->type === 'simulacrum')
        {
            $simulacrumPlaceIds = Exam::findOrFail($exam_id)
                                ->modality_variable_exams()
                                ->pluck('simulacrum_place_id')
                                ->toArray();
                
            $enrollment = SimulacrumEnrollment::where('state', SimulacrumEnrollment::INSCRITO)
                                    ->where('state_evaluation', SimulacrumEnrollment::ELIGIBLE)
                                    ->where('exam_code', $exam_code)
                                    ->whereIn('simulacrum_place_id', $simulacrumPlaceIds)
                                    ->first();
            $state_evaluation = SimulacrumEnrollment::WITHDRAWN;

        }

        if($enrollment){
            
            $enrollment->update([
                'state_evaluation' => $state_evaluation,
                'withdrawal_reason' => $withdrawal_reason,
                'withdrawal_datetime' => Carbon::now()
            ]);
            return response()->json(['message' => 'Se excluyó con éxito!'], 200);
        }
        
        return response()->json(['message' => 'Este código de examen no existe en este examen'], 500);
    }

    public function destroy(Exam $exam, $enrollment_id)
    {
        if($exam->type === 'admission')
        {
            Enrollment::find($enrollment_id)->update([
                'state_evaluation' => Enrollment::ELIGIBLE,
                'withdrawal_reason' => null,
                'withdrawal_datetime' => null
            ]);
        }else if($exam->type === 'cepreunu')
        {
            CepreunuEnrollment::find($enrollment_id)->update([
                'state_evaluation' => CepreunuEnrollment::ELIGIBLE,
                'withdrawal_reason' => null,
                'withdrawal_datetime' => null
            ]);
        }else if($exam->type === 'simulacrum')
        {
            SimulacrumEnrollment::find($enrollment_id)->update([
                'state_evaluation' => SimulacrumEnrollment::ELIGIBLE,
                'withdrawal_reason' => null,
                'withdrawal_datetime' => null
            ]);
        }

        return response()->json(['message' => 'Se eliminó con éxito!']);
    }
}
