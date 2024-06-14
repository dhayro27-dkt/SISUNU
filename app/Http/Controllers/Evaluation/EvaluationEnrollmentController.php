<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Resources\EvaluationEnrollmentResourceCollection;
use App\Models\Exam;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationEnrollmentController extends Controller
{
    public function enrollments(Exam $exam)
    {
        if($exam->type === 'admission'){
            $results = Score::with('enrollment.postulant.person.document_type',
                                    'enrollment.convocatory_modality_vacancy.convocatory_modality.modality',
                                    'enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                    'enrollment.convocatory_modality_vacancy.career',
                                    'enrollment.convocatory_modality_vacancy.headquarter'
                            )
                            ->where('exam_id', $exam->id)
                            ->paginate();

        }else if($exam->type === 'cepreunu'){
            $results = Score::with('cepreunu_enrollment.student.person.document_type',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.modality',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.career',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.headquarter'
                            )->where('exam_id', $exam->id)
                            ->paginate();

        }else if($exam->type === 'simulacrum'){

            $results = Score::with('simulacrum_enrollment.participant.person.document_type',
                                    'simulacrum_enrollment.career',
                            )->where('exam_id', $exam->id)
                            ->paginate();

        }
                            
        return new EvaluationEnrollmentResourceCollection($results);
    }

    public function search(Exam $exam, Request $request)
    {
        $search = $request->search;

        if($exam->type === 'admission'){
            $results = Score::with('enrollment.postulant.person.document_type',
                                    'enrollment.convocatory_modality_vacancy.convocatory_modality.modality',
                                    'enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                    'enrollment.convocatory_modality_vacancy.career',
                                    'enrollment.convocatory_modality_vacancy.headquarter'
                            )
                            ->where('exam_id', $exam->id)
                            ->where(function ($query) use ($search) {
                                $query->whereHas('enrollment.postulant.person', function ($query) use ($search) {
                                    $query->where('document_number', 'LIKE', "%{$search}%")
                                        ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                });
                            })
                            ->paginate();

        }else if($exam->type === 'cepreunu'){
            $results = Score::with('cepreunu_enrollment.student.person.document_type',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.modality',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.career',
                                    'cepreunu_enrollment.convocatory_modality_vacancy.headquarter'
                            )
                            ->where('exam_id', $exam->id)
                            ->where(function ($query) use ($search) {
                                $query->whereHas('cepreunu_enrollment.student.person', function ($query) use ($search) {
                                    $query->where('document_number', 'LIKE', "%{$search}%")
                                        ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                });
                            })
                            ->paginate();

        }else if($exam->type === 'simulacrum'){
            $results = Score::with('simulacrum_enrollment.participant.person.document_type',
                                    'simulacrum_enrollment.career',
                                    'simulacrum_enrollment.simulacrum_place.simulacrum.convocatory'
                            )
                            ->where('exam_id', $exam->id)
                            ->where(function ($query) use ($search) {
                                $query->whereHas('simulacrum_enrollment.participant.person', function ($query) use ($search) {
                                    $query->where('document_number', 'LIKE', "%{$search}%")
                                        ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                });
                            })
                            ->paginate();
        }

        return new EvaluationEnrollmentResourceCollection($results);
    }
}
