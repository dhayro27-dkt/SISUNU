<?php

namespace App\Http\Controllers\Historical;

use App\Exports\Applicants\FormatExport;
use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Enrollment;
use App\Models\Person;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicantController extends Controller
{
    public function index()
    {
        return view('pages.historical.applicants');
    }

    public function search(Request $request)
    {
        $with = [
            'document_type',
            'enrollments.final_score',
            'cepreunu_enrollments.final_score',
        ];

        $process_id = $request->process_id;
        $convocatory_id = $request->convocatory_id;
        $convocatory_modality_id = $request->convocatory_modality_id;
        $document_number = $request->document_number;
        $fullname = $request->fullname;

        $person = Person::with($with);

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
        
        $applicants = $person->where(function ($query) use ($document_number, $fullname) {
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

        return response()->json($applicants, 200);      
    }

    public function exportExcel(Request $request)
    {
        $enrollment = $this->getAllDataApplicants($request);
        $cepreunuEnrollment = $this->getAllDataApplicants($request, 1);
        $dataExport = $this->getAllDataSelectedExport($request->dataExport);
        
        $data = $this->getDataForDownloadExcel($enrollment, $cepreunuEnrollment, $dataExport);

        $resp = (new FormatExport($data, $dataExport))->store('postulantes.xlsx', 'temp');
        
        if(!$resp) return response()->json(['message' => 'Error al descargar el archivo'], 500); 

        return response()->json(['url' => route('historical.applicants.download')]);
    }

    public function getAllDataApplicants($request, $cepreunu = 0)
    {
        $with = [
            'person.document_type',
            'person.country_birth',
            'person.disability',
            'person.school.schoolType',
            'person.school.ubigeo',
            'person.country_school',
            'person.ubigeo_birth',
            'person.ubigeo_address',
            'person.foreign_language',
            'person.native_language',
            'convocatory_modality_place',
            'convocatory_modality_place.place',
            'convocatory_modality_place.exam_place',
            'convocatory_modality_place.convocatory_modality.convocatory.process',
            'convocatory_modality_place.convocatory_modality.modality',
            'convocatory_modality_vacancy',
            'convocatory_modality_vacancy.headquarter',
            'convocatory_modality_vacancy.career',
            'convocatory_modality_place',
            'final_score',
        ];

        $process_id = $request->process_id;
        $convocatory_id = $request->convocatory_id;
        $convocatory_modality_id = $request->convocatory_modality_id;
        $document_number = $request->document_number;
        $fullname = $request->fullname;

        if($cepreunu) $enrollment = CepreunuEnrollment::with($with)->whereRelation('convocatory_modality_vacancy.convocatory_modality.modality', 'type', 'cepreunu');
        else $enrollment = Enrollment::with($with + ['payment_type', 'other_modality', 'deposits', 'requirements'])->whereRelation('convocatory_modality_vacancy.convocatory_modality.modality', 'type', 'admission');

        $enrollment->whereRelation('convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id);

        if (!empty($convocatory_id)) {
            $enrollment->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory_id);
        }
        
        if (!empty($convocatory_modality_id)) {
            $enrollment->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $convocatory_modality_id);
        }
        
        $applicants = $enrollment->where(function ($query) use ($document_number, $fullname) {
                            $query->whereHas('person', function ($query) use ($document_number, $fullname) {
                                $query->where('document_number', 'LIKE', "%{$document_number}%")
                                    ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$fullname}%");
                            });
                        })
                        ->where('state', Enrollment::INSCRITO)
                        ->get();

        return $applicants;
    }

    public function getAllDataSelectedExport($dataExport)
    {
        $data = [];
        foreach($dataExport as $i => $de)
        {
            if($de['selected']) $data[$i] = $de;
        }

        return $data;
    }

    public function getDataForDownloadExcel($enrollment, $cepreunuEnrollment, $dataExport)
    {
        $dataEnrollment = [];
        $dataCepreunuEnrollment = [];

        foreach($enrollment as $e)
        {
            if($e->final_score) $dataEnrollment[] = $this->mergeData($e, $dataExport);
        }

        foreach($cepreunuEnrollment as $e)
        {
            if($e->final_score) $dataCepreunuEnrollment[] = $this->mergeData($e, $dataExport, 1);
        }

        $mergedData = array_merge($dataEnrollment, $dataCepreunuEnrollment);
        $data = array_values($mergedData);
        
        return $data;
    }

    public function mergeData($e, $dataExport, $cepreunu = 0)
    {
        $p = $e->person;
        $data = array();

        if(isset($dataExport['enrollment_id'])) $data[] = $cepreunu ? '' : $e->id;
        if(isset($dataExport['document_type'])) $data[] = $p->document_type->abbreviation;
        if(isset($dataExport['document_number'])) $data[] = $p->document_number;
        if(isset($dataExport['only_one_lastname'])) $data[] = $p->only_one_lastname ? 'SI' : 'NO';
        if(isset($dataExport['first_surname'])) $data[] = $p->first_surname;
        if(isset($dataExport['second_surname'])) $data[] = $p->second_surname;
        if(isset($dataExport['name'])) $data[] = $p->name;
        if(isset($dataExport['cellphone'])) $data[] = $p->cellphone;
        if(isset($dataExport['phone'])) $data[] = $p->phone;
        if(isset($dataExport['email'])) $data[] = $p->email;
        if(isset($dataExport['civil_status'])) $data[] = $p->civil_status;
        if(isset($dataExport['married_name'])) $data[] = $p->married_name;
        if(isset($dataExport['gender'])) $data[] = $p->gender;
        if(isset($dataExport['country_birth'])) $data[] = $p->country_birth->name;
        if(isset($dataExport['nationality'])) $data[] = $p->nationality->name;
        if(isset($dataExport['ubigeo_birth'])) $data[] = $p->country_birth->id === 1 ? $p->ubigeo_birth->code : '';
        if(isset($dataExport['department_birth'])) $data[] = $p->country_birth->id === 1 ? $p->ubigeo_birth->department : '';
        if(isset($dataExport['province_birth'])) $data[] = $p->country_birth->id === 1 ? $p->ubigeo_birth->province : '';
        if(isset($dataExport['district_birth'])) $data[] = $p->country_birth->id === 1 ? $p->ubigeo_birth->district : '';
        if(isset($dataExport['birthdate'])) $data[] = Carbon::parse($p->birthdate)->format('d/m/Y');
        if(isset($dataExport['disabling_condition'])) $data[] = $p->disabling_condition ? 'SI' : 'NO';
        if(isset($dataExport['disability'])) $data[] = $p->disabling_condition ? $p->disability->description : '';
        if(isset($dataExport['ubigeo_address'])) $data[] = $p->ubigeo_address->code;
        if(isset($dataExport['department_address'])) $data[] = $p->ubigeo_address->department;
        if(isset($dataExport['province_address'])) $data[] = $p->ubigeo_address->province;
        if(isset($dataExport['district_address'])) $data[] = $p->ubigeo_address->district;
        if(isset($dataExport['address'])) $data[] = $p->address;
        if(isset($dataExport['graduation'])) $data[] = $p->graduation_year;
        if(isset($dataExport['school_country'])) $data[] = $p->country_school->name;
        if(isset($dataExport['school_code'])) $data[] = $p->country_school->id === 1 ? $p->school->code : '';
        if(isset($dataExport['school_name'])) $data[] = $p->country_school->id === 1 ? $p->school->name : $p->school_name;
        if(isset($dataExport['school_type'])) $data[] = $p->country_school->id === 1 ? $p->school->schoolType->name : $p->school_type->name;
        if(isset($dataExport['school_ubigeo_code'])) $data[] = $p->country_school->id === 1 ? $p->school->ubigeo->code: '';
        if(isset($dataExport['school_department'])) $data[] = $p->country_school->id === 1 ? $p->school->ubigeo->department: '';
        if(isset($dataExport['school_province'])) $data[] = $p->country_school->id === 1 ? $p->school->ubigeo->province: '';
        if(isset($dataExport['school_district'])) $data[] = $p->country_school->id === 1 ? $p->school->ubigeo->district : '';
        if(isset($dataExport['post_unu'])) $data[] = $p->post_unu;
        if(isset($dataExport['post_others'])) $data[] = $p->post_others;
        if(isset($dataExport['mother_tongue'])) $data[] = $p->mother_tongue;
        if(isset($dataExport['ethnic_identity'])) $data[] = $p->ethnic_identity;
        if(isset($dataExport['native_language'])) $data[] = $p->native_language ? $p->native_language->description : '';
        if(isset($dataExport['foreign_language'])) $data[] = $p->foreign_language ? $p->foreign_language->description : '';
        if(isset($dataExport['process'])) $data[] = $e->convocatory_modality_vacancy->convocatory_modality->convocatory->process->name;
        if(isset($dataExport['convocatory'])) $data[] = $e->convocatory_modality_vacancy->convocatory_modality->convocatory->name;
        if(isset($dataExport['modality'])) $data[] = $e->convocatory_modality_vacancy->convocatory_modality->modality->name;
        if(isset($dataExport['exam_place'])) $data[] = $e->convocatory_modality_place->exam_place->name;
        if(isset($dataExport['headquarter'])) $data[] = $e->convocatory_modality_vacancy->headquarter->name;
        if(isset($dataExport['career'])) $data[] = $e->convocatory_modality_vacancy->career->name;
        if(isset($dataExport['payment_type'])) $data[] = isset($e->payment_type) ? $e->payment_type->name : '';
        if(isset($dataExport['studied_university'])) $data[] = $cepreunu ? '' : $e->studied_university;
        if(isset($dataExport['preparation'])) $data[] = $cepreunu ? 'CEPREUNU' : $e->preparation;
        if(isset($dataExport['university'])) $data[] = !$cepreunu ? $e->university : '';
        if(isset($dataExport['university_type'])) $data[] = !$cepreunu ? $e->university_type : '';
        if(isset($dataExport['cycle'])) $data[] = !$cepreunu ? $e->cycle : '';
        if(isset($dataExport['admission_date'])) $data[] = Carbon::parse($e->convocatory_modality_vacancy->convocatory_modality->exam_date)->format('d/m/Y');
        if(isset($dataExport['score'])) $data[] = number_format($e->final_score->final_score_value, 4);
        if(isset($dataExport['for_evaluation'])) $data[] = $e->final_score->state_evaluation_value;
        if(isset($dataExport['for_regulation'])) $data[] = $e->final_score->state_regulation_value;
        if(isset($dataExport['registration_date'])) $data[] = $e->created_at->format('d/m/Y H:i:s');
        if(isset($dataExport['order_merit_general'])) $data[] = $e->final_score->order_merit_general;
        if(isset($dataExport['order_merit_career'])) $data[] = $e->final_score->order_merit_career;
        if(isset($dataExport['order_merit_area'])) $data[] = $e->final_score->order_merit_area;
        
        return $data;
    }

    public function downloadExcel()
    {
        $filePath = storage_path('app/public/temp/postulantes.xlsx');
        return response()->download($filePath, 'Postulantes.xlsx')->deleteFileAfterSend(true);
    }
}

