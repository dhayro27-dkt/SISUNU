<?php

namespace App\Http\Controllers\Cepreunu;

use App\Http\Controllers\Controller;
use App\Http\Requests\PersonRequest;
use App\Http\Resources\ApplicantEnrollmentResource;
use App\Http\Resources\ApplicantPersonEnrollmentResource;
use App\Http\Resources\CepreunuApplicantResourceCollection;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\Modality;
use App\Models\Person;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

class ApplicantController extends Controller
{
    public function index()
    {
        return view('pages.cepreunu.applicants');
    }

    public function getConvocatories()
    {
        $convocatories = Convocatory::with('process')
                                    ->whereRelation('convocatory_modalities.modality', 'type', Modality::CEPREUNU)
                                    ->orderBy('id', 'desc')
                                    ->get();

        return response()->json(['convocatories' => $convocatories], 200);
    }

    public function getEnrollments($convocatory_id)
    {
        $enrollments = CepreunuEnrollment::with(
                                        'student.person',
                                        'convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'convocatory_modality_vacancy.convocatory_modality.modality',
                                        'convocatory_modality_vacancy.headquarter',
                                        'convocatory_modality_vacancy.career',
                                        'convocatory_modality_place.exam_place',
                                    )
                                    ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory_id)
                                    ->orderBy('id', 'desc')
                                    ->paginate();

        return new CepreunuApplicantResourceCollection($enrollments);
    }

    public function search(Request $request)
    {
        $convocatory_id = $request->convocatory_id;
        $search = $request->search;
        
        $enrollments = CepreunuEnrollment::with(
                                        'student.person',
                                        'convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'convocatory_modality_vacancy.convocatory_modality.modality',
                                        'convocatory_modality_vacancy.headquarter',
                                        'convocatory_modality_vacancy.career',
                                        'convocatory_modality_place.exam_place',
                                    )
                                    ->orWhereHas('student.person', function ($query) use ($search) {
                                        $query->where('document_number', 'LIKE', "%{$search}%")
                                            ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                    })
                                    ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory_id)
                                    ->orderBy('id', 'desc')
                                    ->paginate();

        return new CepreunuApplicantResourceCollection($enrollments);
    }

    public function viewEnrollment($cepreunu_enrollment_id)
    {
        $enrollment = CepreunuEnrollment::with('convocatory_modality_place.convocatory_modality.convocatory.process')->where('id', $cepreunu_enrollment_id)->first();
        $convocatory = [
            'id' => $enrollment->convocatory_modality_place->convocatory_modality->convocatory->id,
            'fullname' => $enrollment->convocatory_modality_place->convocatory_modality->convocatory->process->name . " - " . $enrollment->convocatory_modality_place->convocatory_modality->convocatory->name
        ];
        $convocatory = collect($convocatory);
        return view('pages.cepreunu.show', compact('cepreunu_enrollment_id', 'convocatory'));
    }

    public function show($cepreunu_enrollment_id)
    {
        $enrollment = CepreunuEnrollment::with([
                        'student.person',
                        'student.person.ubigeo_birth',
                        'student.person.country_birth',
                        'student.person.nationality',
                        'student.country_school',
                        'student.ubigeo_address',
                        'student.school.ubigeo',
                        'student.school.schoolType',
                        'student.school_type',
                        'convocatory_modality_vacancy',
                        'convocatory_modality_vacancy.headquarter',
                        'convocatory_modality_vacancy.career',
                        'convocatory_modality_vacancy.convocatory_modality.convocatory',
                        'convocatory_modality_vacancy.convocatory_modality.modality',
                        'convocatory_modality_place.place',
                        'convocatory_modality_place.exam_place'
                    ])
                    ->where('id', $cepreunu_enrollment_id)
                    ->first();

        $data = new ApplicantEnrollmentResource($enrollment);
        
        return response()->json($data, 200);
    }

    public function edit($cepreunu_enrollment_id)
    {
        $enrollment = CepreunuEnrollment::with('convocatory_modality_vacancy.convocatory_modality.convocatory.process')
                                        ->where('id', $cepreunu_enrollment_id)
                                        ->first();

        if(!$enrollment->state) abort(404);
        if($enrollment->convocatory_modality_vacancy->convocatory_modality->convocatory->cepreunu_state != 1) abort(404);

        $convocatory_modality = $enrollment->convocatory_modality_vacancy->convocatory_modality;
        
        $convocatory = [
            'id' => $convocatory_modality->convocatory->id,
            'fullname' => $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name
        ];

        $convocatory = collect($convocatory);
        $state = $convocatory_modality->state[0]['culminated'] ? 1 : 0;//verificar si la modalidad está disponible
        
        return view('pages.cepreunu.edit', compact('cepreunu_enrollment_id', 'convocatory', 'state'));
    }

    public function getDataPerson($enrollment_id)
    {
        $enrollment = CepreunuEnrollment::with(
                        'student.person',
                        'student.person.ubigeo_birth',
                        'student.school',
                    )
                    ->where('id', $enrollment_id)
                    ->first();
                
        $data = new ApplicantPersonEnrollmentResource($enrollment);
        
        return response()->json($data, 200);
    }

    public function updatePerson(PersonRequest $request){

        DB::beginTransaction();
        
        try {

            $data = [
                'only_one_lastname' => $request->second_surname ? 0 : 1,
                'first_surname' => $request->first_surname,//falta
                'second_surname' => $request->second_surname,
                'name' => $request->name,
                'civil_status' => $request->civil_status,
                'married_name' => $request->married_name,//falta
                'gender' => $request->gender,
                'country_birth_id' => $request->country_birth_id,
                'nationality_id' => $request->nationality_id,
                'ubigeo_birth_id' => $request->ubigeo_birth_id,
                'birthdate' => $request->birthdate,
                'mother_tongue' => $request->mother_tongue,
                'ethnic_identity' => $request->ethnic_identity ? $request->ethnic_identity :null,
                'native_language_id' => $request->native_language_id ? $request->native_language_id :null,
                'foreign_language_id' => $request->foreign_language_id ? $request->foreign_language_id :null,
            ];

            $dataStudent = [
                'disabling_condition' => $request->disabling_condition,
                'disability_id' => $request->disability_id,
                'cellphone' => $request->cellphone,
                'phone' => $request->phone,
                'email' => $request->email,
                'ubigeo_address_id' => $request->ubigeo_address_id,
                'address' => $request->address,
                'graduation_year' => $request->graduation_year,
                'country_school_id' => $request->country_school_id,
                'school_id' => $request->school_id,
                'school_type_id' => $request->school_type_id,
                'school_name' => $request->school_name,
                'post_unu' => $request->post_unu,
                'post_others' => $request->post_others,
            ];

            $person = Person::find($request->person_id);
            $student = Student::find($request->student_id);

            if($person->validated == 1){
                $keysToDelete = [
                                'only_one_lastname',
                                'first_surname',
                                'name',
                                'gender',
                                'country_birth_id',
                                'ubigeo_birth_id',
                                'birthdate',
                                'mother_tongue'
                            ];

                $data = Arr::except($data, $keysToDelete);
            }

            $person->update($data);
            $student->update($dataStudent);

            $enrollment_id = $request->enrollment_id;
            $enrollment = CepreunuEnrollment::with('convocatory_modality_vacancy.convocatory_modality.convocatory')->find($enrollment_id);

            if($request->photo_file){
                $year_study = $enrollment->convocatory_modality_vacancy->convocatory_modality->convocatory->process->year_study;
                $name = md5($person->document_number);
                $image = $request->file('photo_file');

                $url = Storage::disk('archivos')->path($year_study. "/fotos");
                if(!file_exists($url)) mkdir($url, 0777, true);
                
                $photo_src = $year_study . "/fotos/" . $name . ".jpg";
                $route = Storage::disk('archivos')->path($photo_src);

                Image::make($image)->resize(240, 288)->encode('jpg', 75)->save($route);

                $person->photo_src = $photo_src;
                $person->save();
            }

            DB::commit();

            return response()->json(["message" => "Se actualizó con éxito"], 200);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ], 500);
        }
    }

    public function getDataEnrollment($enrollment_id)
    {
        $enrollment = CepreunuEnrollment::with(
                        'convocatory_modality_vacancy.convocatory_modality.modality',
                    )
                    ->where('id', $enrollment_id)
                    ->first();

        $data = [
            'id' => $enrollment->id,
            'exam_code' => $enrollment->exam_code,
            'modality_id' => $enrollment->convocatory_modality_vacancy->convocatory_modality->modality->id,
            'convocatory_modality_id' => $enrollment->convocatory_modality_vacancy->convocatory_modality_id,
            'convocatory_modality_place_id' => $enrollment->convocatory_modality_place_id,
            'headquarter_id' => $enrollment->convocatory_modality_vacancy->headquarter_id,
            'convocatory_modality_vacancy_id' => $enrollment->convocatory_modality_vacancy_id,
        ];
        
        return response()->json($data, 200);
    }

    public function updateEnrollment(Request $request)
    {
        $request->validate(
            [
                'exam_code' => 'required|numeric|digits:8', 
                'modality_id' => 'required',
                'convocatory_modality_place_id' => 'required',
            ],
            [
                'exam_code.required' => 'El código de examen es obligatorio.', 
                'exam_code.numeric' => 'El código de examen debe ser un número.', 
                'exam_code.digits' => 'El código de examen debe tener sólo 8 dígitos.', 
                'modality_id.required' => 'La modalidad es obligatoria.',
                'convocatory_modality_place_id.required' => 'el lugar de examen es obligatorio.',
            ],
        );

        $enrollment = CepreunuEnrollment::with('convocatory_modality_vacancy')->find($request->id);

        //VERIFICAR SI HAY VACANTE PARA LA MODALIDAD QUE HA CAMBIADO
        if($request->convocatory_modality_id != $enrollment->convocatory_modality_id){
            $vacancy = ConvocatoryModalityVacancy::where('convocatory_modality_id', $request->convocatory_modality_id)
                                                ->where('headquarter_id', $enrollment->convocatory_modality_vacancy->headquarter_id)
                                                ->where('career_id', $enrollment->convocatory_modality_vacancy->career_id)
                                                ->first();
            if($vacancy) $enrollment->convocatory_modality_vacancy_id = $vacancy->id;
            else return response()->json(['message' => 'No existe vacante en esta modalidad'], 500);
        }

        $enrollment->exam_code = $request->exam_code;
        $enrollment->convocatory_modality_place_id = $request->convocatory_modality_place_id;
        $enrollment->save();

        return response()->json(['message' => 'Se actualizó correctamente.'], 200);
    }

    public function getDataCareer($cepreunu_enrollment_id)
    {
        $enrollment = CepreunuEnrollment::with('convocatory_modality_vacancy')
                                        ->where('id', $cepreunu_enrollment_id)
                                        ->first();

        $data = [
            'id' => $enrollment->id,
            'convocatory_modality_id' => $enrollment->convocatory_modality_vacancy->convocatory_modality_id,
            'convocatory_modality_vacancy_id' => $enrollment->convocatory_modality_vacancy_id,
            'headquarter_id' => $enrollment->convocatory_modality_vacancy->headquarter_id
        ];
        
        return response()->json($data, 200);
    }

    public function updateCareer(Request $request){

        $request->validate(
            ['convocatory_modality_vacancy_id' => 'required'],
            ['convocatory_modality_vacancy_id.required' => 'La carrera profesional es obligatoria.'],
        );

        $enrollment = CepreunuEnrollment::find($request->enrollment_id);
        $enrollment->update(['convocatory_modality_vacancy_id' => $request->convocatory_modality_vacancy_id]);
        
        $message = "Se actualizó correctamente";
        $code = 200;

        return response()->json(['message' => $message], $code);
    }

    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 400);

        DB::beginTransaction();

        try {

            $enrollment = CepreunuEnrollment::with('convocatory_modality_vacancy.convocatory_modality.convocatory.process')
                                            ->find($request->enrollment_id);

            if($enrollment->convocatory_modality_vacancy->convocatory_modality->convocatory->cepreunu_state != 1){
                DB::rollBack();
                return response()->json(['error' => 'Usted se encuentra fuera de cronograma'], 500);
            }

            $enrollment->description = 'Motivo de eliminación: ' . $request->reason;
            $enrollment->state = 0;
            $enrollment->save();
            

            $enrollment->delete();

            DB::commit();

            return response()->json(["ok" => true, "message" => "Se eliminó con éxito"], 200);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ], 500);
        }
    }
}
