<?php

namespace App\Http\Controllers\Historical;

use App\Exports\Applicants\FormatExport;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\FinalScore;
use App\Models\Person;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class EnteringController extends Controller
{
    public function index()
    {
        return view('pages.historical.entering');
    }

    public function search(Request $request)
    {
        $with = [
            'document_type',
            'postulant.enrollments.final_score',
        ];

        $process_id = $request->process_id;
        $convocatory_id = $request->convocatory_id;
        $convocatory_modality_id = $request->convocatory_modality_id;
        $document_number = $request->document_number;
        $fullname = $request->fullname;

        $person = Person::with($with);

        if (!empty($process_id)) {
            $person->whereRelation('postulant.enrollments.convocatory_modality_place.convocatory_modality.convocatory', 'process_id', $process_id);
        }

        if (!empty($convocatory_id)) {
            $person->whereRelation('postulant.enrollments.convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id);
        }
        
        if (!empty($convocatory_modality_id)) {
            $person->whereRelation('postulant.enrollments.convocatory_modality_place', 'convocatory_modality_id', $convocatory_modality_id);
        }
        
        $enrollments = $person->where(function ($query) use ($document_number, $fullname) {
                            $query->where('document_number', 'LIKE', "%{$document_number}%")
                                ->where(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$fullname}%");
                    })
                    ->whereRelation('postulant.enrollments', 'state', Enrollment::INSCRITO)
                    ->whereRelation('postulant.enrollments.final_score', 'state_regulation', FinalScore::INGRESO)
                    ->orderBy('first_surname', 'asc')
                    ->orderBy('second_surname', 'asc')
                    ->orderBy('name', 'asc')
                    ->paginate();

        return response()->json($enrollments, 200);      
    }

    public function exportExcel(Request $request)
    {
        $enrollment = $this->getAllDataEntering($request);
        $dataExport = $this->getAllDataSelectedExport($request->dataExport);
        
        $data = $this->getDataForDownloadExcel($enrollment, $dataExport);

        $resp = (new FormatExport($data, $dataExport))->store('ingresantes.xlsx', 'temp');
        
        if(!$resp) return response()->json(['message' => 'Error al descargar el archivo'], 500); 

        return response()->json(['url' => route('historical.incoming_students.download')]);
    }

    public function getAllDataEntering($request)
    {
        $with = [
            'postulant.person.document_type',
            'postulant.person.country_birth',
            'postulant.person.ubigeo_birth',
            'postulant.person.foreign_language',
            'postulant.person.native_language',
            'postulant.disability',
            'postulant.school.schoolType',
            'postulant.school.ubigeo',
            'postulant.country_school',
            'postulant.ubigeo_address',
            'convocatory_modality_place',
            'convocatory_modality_place.place',
            'convocatory_modality_place.exam_place',
            'convocatory_modality_place.convocatory_modality.convocatory.process',
            'convocatory_modality_place.convocatory_modality.modality',
            'payment_type',
            'other_modality',
            'deposits',
            'requirements',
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

        $enrollment = Enrollment::with($with);

        $enrollment->whereRelation('final_score', 'state_regulation', FinalScore::INGRESO);
        $enrollment->whereRelation('convocatory_modality_place.convocatory_modality.convocatory', 'process_id', $process_id);

        if (!empty($convocatory_id)) {
            $enrollment->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id);
        }
        
        if (!empty($convocatory_modality_id)) {
            $enrollment->whereRelation('convocatory_modality_place', 'convocatory_modality_id', $convocatory_modality_id);
        }
        
        $enrollments = $enrollment->where(function ($query) use ($document_number, $fullname) {
                            $query->whereHas('postulant.person', function ($query) use ($document_number, $fullname) {
                                $query->where('document_number', 'LIKE', "%{$document_number}%")
                                    ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$fullname}%");
                            });
                        })
                        ->where('state', Enrollment::INSCRITO)
                        ->get();

        return $enrollments;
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

    public function getDataForDownloadExcel($enrollment, $dataExport)
    {
        $dataEnrollment = [];

        foreach($enrollment as $e)
        {
            if($e->final_score) $dataEnrollment[] = $this->mergeData($e, $dataExport);
        }

        $data = array_values($dataEnrollment);
        
        return $data;
    }

    public function mergeData($e, $dataExport)
    {
        $postulant = $e->postulant;
        $p = $postulant->person;
        $data = array();

        if(isset($dataExport['enrollment_id'])) $data[] = $e->id;
        if(isset($dataExport['document_type'])) $data[] = $p->document_type->abbreviation;
        if(isset($dataExport['document_number'])) $data[] = $p->document_number;
        if(isset($dataExport['only_one_lastname'])) $data[] = $p->only_one_lastname ? 'SI' : 'NO';
        if(isset($dataExport['first_surname'])) $data[] = $p->first_surname;
        if(isset($dataExport['second_surname'])) $data[] = $p->second_surname;
        if(isset($dataExport['name'])) $data[] = $p->name;
        if(isset($dataExport['cellphone'])) $data[] = $postulant->cellphone;
        if(isset($dataExport['phone'])) $data[] = $postulant->phone;
        if(isset($dataExport['email'])) $data[] = $postulant->email;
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
        if(isset($dataExport['disabling_condition'])) $data[] = $postulant->disabling_condition ? 'SI' : 'NO';
        if(isset($dataExport['disability'])) $data[] = $postulant->disabling_condition ? $postulant->disability->description : '';
        if(isset($dataExport['ubigeo_address'])) $data[] = $postulant->ubigeo_address->code;
        if(isset($dataExport['department_address'])) $data[] = $postulant->ubigeo_address->department;
        if(isset($dataExport['province_address'])) $data[] = $postulant->ubigeo_address->province;
        if(isset($dataExport['district_address'])) $data[] = $postulant->ubigeo_address->district;
        if(isset($dataExport['address'])) $data[] = $postulant->address;
        if(isset($dataExport['graduation'])) $data[] = $postulant->graduation_year;
        if(isset($dataExport['school_country'])) $data[] = $postulant->country_school->name;
        if(isset($dataExport['school_code'])) $data[] = $postulant->country_school->id === 1 ? $postulant->school->code : '';
        if(isset($dataExport['school_name'])) $data[] = $postulant->country_school->id === 1 ? $postulant->school->name : $postulant->school_name;
        if(isset($dataExport['school_type'])) $data[] = $postulant->country_school->id === 1 ? $postulant->school->schoolType->name : $postulant->school_type->name;
        if(isset($dataExport['school_ubigeo_code'])) $data[] = $postulant->country_school->id === 1 ? $postulant->school->ubigeo->code: '';
        if(isset($dataExport['school_department'])) $data[] = $postulant->country_school->id === 1 ? $postulant->school->ubigeo->department: '';
        if(isset($dataExport['school_province'])) $data[] = $postulant->country_school->id === 1 ? $postulant->school->ubigeo->province: '';
        if(isset($dataExport['school_district'])) $data[] = $postulant->country_school->id === 1 ? $postulant->school->ubigeo->district : '';
        if(isset($dataExport['post_unu'])) $data[] = $postulant->post_unu;
        if(isset($dataExport['post_others'])) $data[] = $postulant->post_others;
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
        if(isset($dataExport['studied_university'])) $data[] = $e->studied_university;
        if(isset($dataExport['preparation'])) $data[] = $e->preparation;
        if(isset($dataExport['university'])) $data[] = $e->university;
        if(isset($dataExport['university_type'])) $data[] = $e->university_type;
        if(isset($dataExport['cycle'])) $data[] = $e->cycle;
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
        $filePath = storage_path('app/public/temp/ingresantes.xlsx');
        return response()->download($filePath, 'Postulantes.xlsx')->deleteFileAfterSend(true);
    }

    public function downloadPhotos(Request $request)
    {
        $format = $request->format;

        $with = [
            'document_type'
        ];

        $process_id = $request->process_id;
        $convocatory_id = $request->convocatory_id;
        $convocatory_modality_id = $request->convocatory_modality_id;
        $document_number = $request->document_number;
        $fullname = $request->fullname;

        $person = Person::with($with);

        if (!empty($process_id)) {
            $person->whereRelation('postulant.enrollments.convocatory_modality_place.convocatory_modality.convocatory', 'process_id', $process_id);
        }

        if (!empty($convocatory_id)) {
            $person->whereRelation('postulant.enrollments.convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory_id);
        }
        
        if (!empty($convocatory_modality_id)) {
            $person->whereRelation('postulant.enrollments.convocatory_modality_place', 'convocatory_modality_id', $convocatory_modality_id);
        }
        
        $enrollments = $person->where(function ($query) use ($document_number, $fullname) {
                            $query->where('document_number', 'LIKE', "%{$document_number}%")
                                ->where(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$fullname}%");
                    })
                    ->whereRelation('postulant.enrollments', 'state', Enrollment::INSCRITO)
                    ->whereRelation('postulant.enrollments.final_score', 'state_regulation', FinalScore::INGRESO)
                    ->orderBy('first_surname', 'asc')
                    ->orderBy('second_surname', 'asc')
                    ->orderBy('name', 'asc')
                    ->get();

        $zipFileName = tempnam(sys_get_temp_dir(), 'fotos_ingresantes');
        $zip = new ZipArchive;
        
        if (count($enrollments) && $zip->open($zipFileName, ZipArchive::CREATE) === true) {
            foreach ($enrollments as $e) {
                $photoPath = $e->photo_src;

                if (!Storage::disk('archivos')->exists($photoPath)) {
                    continue; // O manejar el error apropiadamente
                }

                $fileContent = Storage::disk('archivos')->get($photoPath);
        
                // Crear una imagen GD a partir del contenido
                $imageResource = imagecreatefromstring($fileContent);
        
                // Verificar que la imagen se ha creado correctamente
                if (!$imageResource) {
                    continue; // O manejar el error de alguna manera
                }
        
                // Establecer la resolución en 300 DPI
                if (function_exists('imageresolution')) {
                    imageresolution($imageResource, 300, 300);
                }
        
                // Guardar la imagen en un recurso temporal
                $tempImage = tempnam(sys_get_temp_dir(), 'img');
                if (imagejpeg($imageResource, $tempImage)) {
                    // Leer el contenido de la imagen con la nueva resolución
                    $newFileContent = file_get_contents($tempImage);
        
                    // Verificar que se ha leído el contenido correctamente
                    if ($newFileContent !== false) {
                        // Nuevo nombre para la imagen en el ZIP
                        $newNamePhoto = str_replace("[NUM_DOC_IDENT]", $e->document_number, $format);
                        $zip->addFromString($newNamePhoto . '.jpg', $newFileContent);
                    }
        
                    // Eliminar el archivo temporal
                    unlink($tempImage);
                }
        
                // Liberar recursos de la imagen GD
                imagedestroy($imageResource);
            }
        }
        
        $zip->close();

        if (!file_exists($zipFileName) || filesize($zipFileName) === 0) {
            return response()->json(['error' => 'No se pudo generar el archivo ZIP correctamente'], 500);
        }
        
        return response()->download($zipFileName, 'fotos_ingresantes.zip')->deleteFileAfterSend(true);
    }
}

