<?php

namespace App\Http\Controllers\Enrollments;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResourceCollection;
use App\Http\Resources\PostulantEnrollmentResource;
use App\Models\Enrollment;
use App\Models\Process;
use Illuminate\Http\Request;

class PostulantEnrollmentController extends Controller
{
    public function index()
    {
        $process = Process::orderBy('id', 'DESC')->first();
        return view('pages.enrollments.index', compact('process'));
    }

    public function getDataInscriptions($process)
    {
        $inscriptions = Enrollment::with('person',
                                         'payment_type',
                                         'other_modality',
                                         'convocatory_modality.convocatory',
                                         'convocatory_modality.modality',
                                         'convocatory_modality_vacancy',
                                         'convocatory_modality_vacancy.headquarter',
                                         'convocatory_modality_vacancy.career',
                                         'convocatory_modality_vacancy',
                                         'convocatory_modality_place',
                                         'convocatory_modality_place.place',
                                         'convocatory_modality_place.exam_place',
                                         'deposits',
                                         'requirements'
                                        )
                                        ->whereRelation('convocatory_modality.convocatory.process', 'id', $process)
                                        ->paginate();
        return new EnrollmentResourceCollection($inscriptions);
    }

    public function edit($id)
    {
        $enrollment = Enrollment::with('convocatory_modality.convocatory', 'convocatory_modality.convocatory.process')->where('id', $id)->first();
        $convocatory = [
            'id' => $enrollment->convocatory_modality->convocatory->id,
            'fullname' => $enrollment->convocatory_modality->convocatory->process->name . " - " . $enrollment->convocatory_modality->convocatory->name
        ];
        $convocatory = collect($convocatory);
        return view('pages.enrollments.edit', compact('id', 'convocatory'));
    }

    public function show($enrollment)
    {
        $enrollments = Enrollment::with(
                        'person',
                        'person.ubigeo_birth',
                        'person.school',
                        'payment_type',
                        'other_modality',
                        'convocatory_modality.convocatory',
                        'convocatory_modality.modality',
                        'convocatory_modality_vacancy',
                        'convocatory_modality_vacancy.headquarter',
                        'convocatory_modality_vacancy.career',
                        'convocatory_modality_vacancy',
                        'convocatory_modality_place',
                        'convocatory_modality_place.place',
                        'convocatory_modality_place.exam_place',
                        'deposits',
                        'deposits.account',
                        'deposits.account.paymentEntity',
                        'deposits.payment_concept',
                        'requirements'
                    )
                    ->where('id', $enrollment)
                    ->first();
                
        $data = new PostulantEnrollmentResource($enrollments);
        
        return response()->json(['data' => $data, 'deposits' => $enrollments->deposits], 200);
    }
}
