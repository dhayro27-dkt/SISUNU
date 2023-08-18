<?php

namespace App\Http\Controllers\Queries\Api;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\Enrollment;
use App\Models\SimulacrumEnrollment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EnrollmentQueryController extends Controller
{
    public function verifyEnrollments(Request $request)
    {
        $date = Carbon::now()->format('Y-m-d');

        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();

        if(!$convocatory) return response()->json(['state' => false], 200);

        $admission = $this->verifyEnrollmentAdmission($request, $convocatory);
        $cepreunu = $this->verifyEnrollmentCepreunu($request, $convocatory);
        $simulacrum = $this->verifyEnrollmentSimulacrum($request, $convocatory);

        if($admission || $cepreunu || $simulacrum) {
            $enrollments = [
                'admission' => $admission,
                'cepreunu' => $cepreunu,
                'simulacrum' => $simulacrum
            ];

            return response()->json(['state' => true, 'enrollments' => $enrollments], 200);
        }

        return response()->json(['state' => false, 'enrollments' => []], 200);
    }

    public function verifyEnrollmentAdmission($request, $convocatory){
        $enrollmentAdmission = Enrollment::whereHas('person', function ($query) use ($request) {
                                                $query->where('document_type_id', $request->document_type_id)
                                                    ->where('document_number', $request->document_number);
                                            })
                                            ->whereRelation('convocatory_modality', 'convocatory_id', $convocatory->id)
                                            ->first();

        if($enrollmentAdmission) return true;

        return false;
    }

    public function verifyEnrollmentSimulacrum($request, $convocatory){
        $enrollmentSimulacrum = SimulacrumEnrollment::whereHas('person', function ($query) use ($request) {
                                                        $query->where('document_type_id', $request->document_type_id)
                                                            ->where('document_number', $request->document_number);
                                                    })
                                                    ->whereRelation('simulacrum_place.simulacrum', 'convocatory_id', $convocatory->id)
                                                    ->first();

        if($enrollmentSimulacrum) return true;

        return false;
    }

    public function verifyEnrollmentCepreunu($request, $convocatory){
        $enrollmentCepreunu = CepreunuEnrollment::whereHas('person', function ($query) use ($request) {
                                                    $query->where('document_type_id', $request->document_type_id)
                                                        ->where('document_number', $request->document_number);
                                                })
                                                ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory->id)
                                                ->first();

        if($enrollmentCepreunu) return true;

        return false;
    }
}
