<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExcludeApplicantResourceCollection;
use App\Models\Enrollment;
use App\Models\Exam;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExamExcludeApplicantController extends Controller
{
    public function getAllData($exam_id)
    {
        $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('convocatory_modality_place_id')
                            ->toArray();
            
        $enrollments = Enrollment::with('person.document_type')
                                ->where('state', 1)
                                ->where('state_evaluation', Enrollment::WITHDRAWN)
                                ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                ->paginate(5);

        return new ExcludeApplicantResourceCollection($enrollments);
    }

    public function store(Request $request)
    {
        $exam_id = $request->exam_id;
        $exam_code = $request->exam_code;
        $withdrawal_reason = $request->withdrawal_reason;

        $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('convocatory_modality_place_id')
                            ->toArray();
            
        $enrollment = Enrollment::with('person', 'convocatory_modality', 'convocatory_modality_vacancy')
                                ->where('state', 1)
                                ->where('state_evaluation', Enrollment::ACTIVE)
                                ->where('exam_code', $exam_code)
                                ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                                ->first();

        if($enrollment){
            $enrollment->update([
                'state_evaluation' => Enrollment::WITHDRAWN,
                'withdrawal_reason' => $withdrawal_reason,
                'withdrawal_datetime' => Carbon::now()
            ]);
            return response()->json(['message' => 'Se excluyó con éxito!'], 200);
        }
        
        return response()->json(['message' => 'Este código de examen no existe en este examen'], 500);
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->update([
            'state_evaluation' => Enrollment::ACTIVE,
            'withdrawal_reason' => null,
            'withdrawal_datetime' => null
        ]);

        return response()->json(['message' => 'Se eliminó con éxito!']);
    }
}
