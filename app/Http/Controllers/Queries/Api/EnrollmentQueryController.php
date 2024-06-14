<?php

namespace App\Http\Controllers\Queries\Api;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\Enrollment;
use App\Models\ModalityEnrollmentMessage;
use App\Models\Person;
use App\Models\SimulacrumEnrollment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnrollmentQueryController extends Controller
{
    public function verifyEnrollments(Request $request)
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');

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

            $person = Person::where('document_type_id', $request->document_type_id)
                            ->where('document_number', $request->document_number)
                            ->first();
                            
            $surnames = $person->only_one_lastname ? $person->first_surname : $person->first_surname . " " . $person->second_surname;
            $name = $person->name;
            $document_type = $person->document_type->name;

            $person = [
                'fullname' => $surnames . " " . $name,
                'document_type_id' => $request->document_type_id,
                'document_type' => $document_type,
                'document_number' => $request->document_number,
                'photo' => '/api/photos/' . $person->id . '/show'
            ];

            $enrollments = [
                'admission' => $admission,
                'cepreunu' => $cepreunu,
                'simulacrum' => $simulacrum,
                'person' => $person
            ];

            return response()->json(['state' => true, 'enrollments' => $enrollments], 200);
        }

        return response()->json(['state' => false, 'enrollments' => []], 200);
    }

    public function verifyEnrollmentAdmission($request, $convocatory){
        $enrollment = Enrollment::with([
                                                'postulant.person.document_type', 
                                                'convocatory_modality.modality', 
                                                'convocatory_modality_place.exam_place',
                                                'convocatory_modality_vacancy.career',
                                                'convocatory_modality_vacancy.headquarter',
                                            ])
                                            ->whereHas('postulant.person', function ($query) use ($request) {
                                                $query->where('document_type_id', $request->document_type_id)
                                                    ->where('document_number', $request->document_number);
                                            })
                                            ->whereRelation('convocatory_modality', 'convocatory_id', $convocatory->id)
                                            ->first();
        
        if(!$enrollment) return null;

        $enrollment_message = ModalityEnrollmentMessage::where('modality_id', $enrollment->convocatory_modality->modality_id)->where('type', 'successful')->first();
        $presentation = $this->replaceData($enrollment, $enrollment_message->presentation);
        $closing  = $this->replaceData($enrollment, $enrollment_message->closing);
        
        return [
            'presentation' => $presentation,
            'closing' => $closing,
            'enrollment_form' => $enrollment_message->enrollment_form,
            'path_enrollment_form' => '/api/enrollments/forms/' . $enrollment->code,
            'prospect' => $enrollment_message->prospect,
            'path_prospect' => '/api/enrollments/' . $enrollment->convocatory_modality->convocatory_id . '/pdf/prospect',
            'percentage' => '100%'
        ];
    }

    public function replaceData($enrollment, $text)
    {
        $person = $enrollment->postulant->person;
        $cmv = $enrollment->convocatory_modality_vacancy;
        $cmp = $enrollment->convocatory_modality_place;
        $cm = $enrollment->convocatory_modality;

        $last_name = ucwords(strtolower($person->only_one_lastname ? $person->first_surname :  $person->first_surname . " " . $person->second_surname));
        $name = ucwords(strtolower($person->name));
        $career = ucwords(strtolower($cmv->career->name));
        $headquarter = ucwords(strtolower($cmv->headquarter->name));
        $modality = ucwords(strtolower($cm->modality->name));
        $place = ucwords(strtolower($cmp->exam_place->name));
        $exam_date = Carbon::createFromFormat('Y-m-d', $cm->exam_date)->format('d/m/Y');

        $replacements = [
            '[APELLIDOS]' => $last_name,
            '[NOMBRES]' => $name,
            '[MODALIDAD]' => $modality,
            '[CARRERA_PROFESIONAL]' => $career,
            '[SEDE_FILIAL]' => $headquarter,
            '[LUGAR_EXAMEN]' => $place,
            '[FECHA_EXAMEN]' => $exam_date
        ];

        return Str::replace(array_keys($replacements), array_values($replacements), $text);
    }

    public function verifyEnrollmentSimulacrum($request, $convocatory){
        $enrollmentSimulacrum = SimulacrumEnrollment::whereHas('participant.person', function ($query) use ($request) {
                                                        $query->where('document_type_id', $request->document_type_id)
                                                            ->where('document_number', $request->document_number);
                                                    })
                                                    ->whereRelation('simulacrum_place.simulacrum', 'convocatory_id', $convocatory->id)
                                                    ->first();

        if($enrollmentSimulacrum) return true;

        return false;
    }

    public function verifyEnrollmentCepreunu($request, $convocatory){
        $enrollmentCepreunu = CepreunuEnrollment::whereHas('student.person', function ($query) use ($request) {
                                                    $query->where('document_type_id', $request->document_type_id)
                                                        ->where('document_number', $request->document_number);
                                                })
                                                ->whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory->id)
                                                ->first();

        if($enrollmentCepreunu) return true;

        return false;
    }
}
