<?php

namespace App\Http\Controllers\Historical;

use App\Exports\Applicants\FormatExport;
use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\ConvocatoryModality;
use App\Models\Enrollment;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ApplicantController extends Controller
{
    public function index()
    {
        return view('pages.historical.index');
    }

    public function search(Request $request)
    {
        $data = [
            'document_type',
            // 'country_birth',
            // 'disability',
            // 'school.schoolType',
            // 'school.ubigeo',
            // 'country_school',
            // 'ubigeo_birth',
            // 'ubigeo_address',
            // 'foreign_language',
            // 'native_language',
            // 'enrollments.payment_type',
            // 'enrollments.other_modality',
            // 'enrollments.deposits',
            // 'enrollments.requirements',
            // 'enrollments.convocatory_modality_place',
            // 'enrollments.convocatory_modality_place.place',
            // 'enrollments.convocatory_modality_place.exam_place',
            // 'enrollments.convocatory_modality_place.convocatory_modality.convocatory.process',
            // 'enrollments.convocatory_modality_place.convocatory_modality.modality',
            // 'enrollments.convocatory_modality_vacancy',
            // 'enrollments.convocatory_modality_vacancy.headquarter',
            // 'enrollments.convocatory_modality_vacancy.career',
            // 'enrollments.convocatory_modality_place',
            'enrollments.final_score',
            // 'cepreunu_enrollments.convocatory_modality_place.place',
            // 'cepreunu_enrollments.convocatory_modality_place.exam_place',
            // 'cepreunu_enrollments.convocatory_modality_place.convocatory_modality.convocatory.process',
            // 'cepreunu_enrollments.convocatory_modality_place.convocatory_modality.modality',
            // 'cepreunu_enrollments.convocatory_modality_vacancy',
            // 'cepreunu_enrollments.convocatory_modality_vacancy.headquarter',
            // 'cepreunu_enrollments.convocatory_modality_vacancy.career',
            'cepreunu_enrollments.final_score',
        ];

        $process_id = $request->process_id;
        $convocatory_id = $request->convocatory_id;
        $convocatory_modality_id = $request->convocatory_modality_id;
        $document_number = $request->document_number;
        $fullname = $request->fullname;

        $person = Person::with($data);

        if (!empty($process_id)) {
            $person->where(function ($query) use ($process_id) {
                $query->whereRelation('enrollments.convocatory_modality_place.convocatory_modality.convocatory', 'process_id', $process_id);
                $query->orWhereRelation('cepreunu_enrollments.convocatory_modality_place.convocatory_modality.convocatory', 'process_id', $process_id);
            });
        }

        if (!empty($convocatory_id)) {
            $person->where(function ($query) use ($convocatory_id) {
                $query->whereRelation('enrollments.convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id);
                $query->orWhereRelation('cepreunu_enrollments.convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id);
            });
        }
        
        if (!empty($convocatory_modality_id)) {
            $person->where(function ($query) use ($convocatory_modality_id) {
                $query->whereRelation('enrollments.convocatory_modality_place', 'convocatory_modality_id', $convocatory_modality_id);
                $query->orWhereRelation('cepreunu_enrollments.convocatory_modality_place', 'convocatory_modality_id', $convocatory_modality_id);
            });
        }
        
        $data1 = $person->where(function ($query) use ($document_number, $fullname) {
                                $query->where('document_number', 'LIKE', "%{$document_number}%")
                                    ->where(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$fullname}%");
                        })
                        ->where(function ($query) {
                            $query->whereRelation('enrollments', 'state', Enrollment::INSCRITO);
                            $query->orWhereRelation('cepreunu_enrollments', 'state', CepreunuEnrollment::INSCRITO);
                        })
                        ->orderBy('first_surname', 'asc')
                        ->orderBy('second_surname', 'asc')
                        ->orderBy('name', 'asc')
                        ->paginate();

        return $data1;
    }

    public function exportExcel(Request $request)
    {
        $data = array(
            'process_id' => $request->process_id,
            'convocatory_id' => $request->convocatory_id,
            'convocatory_modality_id' => $request->convocatory_modality_id,
            'document_number' => $request->document_number,
            'fullname' => $request->fullname,
            'attributes' => $request->attributes
        );

        $resp = (new FormatExport($data))->store('postulantes.xlsx', 'temp');
        
        if(!$resp) return response()->json(['message' => 'Error al descargar el archivo'], 500);

        return response()->json(['url' => route('historical.applicants.download')]);
    }

    public function downloadExcel()
    {
        $filePath = storage_path('app/public/temp/postulantes.xlsx');
        return response()->download($filePath, 'Postulantes.xlsx')->deleteFileAfterSend(true);
    }
}

