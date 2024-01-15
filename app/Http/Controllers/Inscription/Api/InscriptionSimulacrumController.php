<?php

namespace App\Http\Controllers\Inscription\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Service\PersonController;
use App\Models\AlternativePerson;
use App\Models\Deposit;
use App\Models\DepositSimulacrumEnrollment;
use App\Models\Person;
use App\Models\PersonAlternative;
use App\Models\SanctionedPerson;
use App\Models\Simulacrum;
use App\Models\SimulacrumEnrollment;
use App\Models\SimulacrumPlace;
use App\Models\SimulacrumEnrollmentRequirement;
use App\Services\DniService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InscriptionSimulacrumController extends Controller
{
    public function getExamPlaceSimulacrum(Request $request)
    {
        $mode = $request->mode;
        $convocatory_id = $request->convocatory_id;

        $modes = ['presentially' => 1, 'virtual' => 2];
        $modeId = $modes[$mode];

        $places = SimulacrumPlace::with([
                                            'exam_place',
                                            'simulacrum',
                                            'simulacrum.requirements' => function($q) use ($modeId){
                                                $q->where(function($qu) use ($modeId){
                                                    $qu->where('required_registration', $modeId)
                                                    ->orWhere('required_registration', 3);
                                                });
                                            },
                                    ])
                                    ->whereRelation('simulacrum', 'convocatory_id', $convocatory_id)
                                    ->get();
        $data = [];

        foreach($places as $p){

            $requirements = [];
            foreach($p->simulacrum->requirements as $r){
                $requirements[] = [
                    'requirement_id' => $r->id,
                    'requirement_name' => $r->name,
                    'is_required' => $r->pivot->mandatory,
                    'file' => '',
                    'file_name' => '',
                ];
            }

            $data[] = [
                'sp_id' => $p->id,
                'sp_name' => $p->exam_place->name,
                'sp_simulacrum_id' => $p->simulacrum->id,
                'amount' => $p->simulacrum->amount,
                'requirements' => $requirements
            ];
        }

        return response()->json($data, 200);
    }

    public function verifyPayments(Request $request){
        
        $document_type_id = $request->document_type_id;
        $document_number = $request->document_number;
        $simulacrum_id = $request->sp_simulacrum_id;

        $now = Carbon::now()->format('Y-m-d');

        $sanctioned_person = SanctionedPerson::where(function ($query) use ($now) {
                                                $query->where(function ($q) use ($now){
                                                    $q->where('start_date', '<=', $now)
                                                        ->whereNull('end_date');
                                                })
                                                ->orWhere(function ($q) use ($now){
                                                    $q->where('start_date', '<=', $now)
                                                        ->where('end_date', '>=', $now);
                                                });
                                            })
                                            ->where('document_type_id', $document_type_id)
                                            ->where('document_number', $document_number)
                                            ->first();

        if($sanctioned_person)
        {
            if($sanctioned_person->end_date) $message = ' para realizar postulaciones, y esta restricción estará vigente hasta el ' . Carbon::parse($sanctioned_person->end_date)->format('d/m/Y');
            else $message = ' INDEFINIDAMENTE!';

            return response()->json([
                'state' => false,
                'message_header' => 'Postulante sancionado!',
                'message_body' => 'Usted se encuentra inhabilitado' . $message
            ], 403);
        }

        $sp = SimulacrumPlace::with(
                                'simulacrum',
                                'exam_place',
                            )->find($request->sp_id);

        if($sp->state_inscription == 1){

            $simulacrum = Simulacrum::find($simulacrum_id);

            $amountRequired = $simulacrum->amount;

            $deposits = Deposit::whereRelation('payment_concept', 'type', 2)
                                ->where('document_type_id', $document_type_id)
                                ->where('document_number', $document_number)
                                ->where('state', 1)
                                ->get();
            
            $amountPostulant = 0;

            foreach($deposits as $d) $amountPostulant += $d->amount_deposited;

            $person = Person::with(
                                'country_birth',
                                'nationality',
                                'ubigeo_birth',
                                'simulacrum_enrollments',
                                'simulacrum_enrollments.simulacrum_place',
                                'simulacrum_enrollments.simulacrum_place.simulacrum'
                            )
                            ->where('document_type_id', $document_type_id)
                            ->where('document_number', $document_number)
                            ->first();

            $dataPerson = array(
                    'person_id' => '',
                    'document_type_id' => '',
                    'document_number' => '',
                    'only_one_lastname' => false,
                    'first_surname' => '',
                    'second_surname' => '',
                    'name' => '',
                    'gender' => '',
                    'country_birth_id' => '',
                    'country_birth_name' => '',
                    'nationality_id' => '',
                    'nationality_name' => '',
                    'ubigeo_birth_id' => '',
                    'ubigeo_birth_code' => '',
                    'birthplace' => '',
                    'birthdate' => '',
                    'disabled' => '',
                    'graduation_year' => '',
                    'country_school_id' => '',
                    'school_id' => '',
                    'school_name' => '',
                    'post_unu' => '',
                    'post_others' => '',
                    'mother_tongue' => '',
                    'native_language_id' => '',
                    'foreign_language_id' => '',
                    'validated' => ''
                );

            if($person){
                $enrollments = $person->simulacrum_enrollments;
                foreach($enrollments as $enrollment){
                    if($enrollment->simulacrum_place->simulacrum->convocatory_id == $sp->simulacrum->convocatory_id) return response()->json([
                        'state' => false,
                        'message_header' => 'Participante inscrito!',
                        'message_body' => 'Usted ya se encuentra inscrito en el simulacro de admisión.'
                    ], 403);
                }

                $ubigeo_birthplace = $person->country_birth_id == 1 ? " | " . $person->ubigeo_birth->department . " | " . $person->ubigeo_birth->province . " | " . $person->ubigeo_birth->district : "";

                $dataPerson = array(
                    'person_id' => $person->id,
                    'document_type_id' => $person->document_type_id,
                    'document_number' => $person->document_type_id,
                    'only_one_lastname' => $person->only_one_lastname,
                    'first_surname' => $person->first_surname,
                    'second_surname' => $person->second_surname,
                    'name' => $person->name,
                    'gender' => $person->gender,
                    'country_birth_id' => $person->country_birth_id,
                    'country_birth_name' => $person->country_birth->name,
                    'nationality_id' => $person->nationality_id,
                    'nationality_name' => $person->nationality->name,
                    'ubigeo_birth_id' => $person->ubigeo_birth_id,
                    'ubigeo_birth_code' => $person->ubigeo_birth_id ? $person->ubigeo_birth->code : null,
                    'birthplace' => $person->country_birth->name . " | " . $person->nationality->name . $ubigeo_birthplace,
                    'birthdate' => $person->birthdate,
                    'disabled' => $person->disabled,
                    'graduation_year' => $person->graduation_year,
                    'country_school_id' => $person->country_school_id,
                    'school_id' => $person->school_id,
                    'school_name' => $person->school_name,
                    'post_unu' => $person->post_unu,
                    'post_others' => $person->post_others,
                    'mother_tongue' => $person->mother_tongue,
                    'native_language_id' => $person->native_language_id,
                    'foreign_language_id' => $person->foreign_language_id,
                    'validated' => $person->validated
                );
            }

            if($amountPostulant >= $amountRequired){
                if(!$person){
                    $dniService = new DniService;
                    $person = new PersonController($dniService);
                    $resp = $person->getAllDataReniec($document_number);

                    if($resp['exists']) {
                        $data = $resp['data'];
                        
                        $dataPerson['first_surname'] = $data->apellidoPaterno;
                        $dataPerson['second_surname'] = $data->apellidoMaterno;
                        $dataPerson['name'] = $data->nombres;
                    }
                }
                
                return response()->json([
                    'state' => true,
                    'person' => $dataPerson,
                    'deposits' => $deposits
                ]);
            }

            return response()->json([
                'state' => false,
                'message_header' => '¡Monto incorrecto!',
                'message_body' => 'Le falta S/ ' . number_format($amountRequired - $amountPostulant, 2) . ' para completar el monto requerido (S/ ' . number_format($amountRequired, 2) . ")."
            ], 403);

        }

        return response()->json([
            'state' => false,
            'message_header' => 'Inscripciones no disponible!',
            'message_body' => 'Estimado participante, las inscripciones no están disponibles.'
        ], 403);
    }

    public function store(Request $request){

        DB::beginTransaction();
        
        try {
            $person_id = $request->person_id;
            if($person_id){
                $person = Person::find($person_id);
                $person->document_type_id = $request->person['document_type_id'];
                $person->document_number = $request->person['document_number'];
                $person->only_one_lastname = $request->person['only_one_lastname'];
                $person->first_surname = $request->person['first_surname'];
                $person->second_surname = $request->person['second_surname'];
                $person->name = $request->person['name'];
                $person->civil_status = $request->person['civil_status'];
                $person->married_name = $request->person['married_name'];
                $person->gender = $request->person['gender'];
                $person->country_birth_id = $request->person['country_birth_id'];
                $person->nationality_id = $request->person['nationality_id'];
                $person->ubigeo_birth_id = $request->person['ubigeo_birth_id'];
                $person->birthdate = $request->person['birthdate'];
                $person->disabling_condition = $request->person['disabling_condition'];
                $person->disability_id = $request->person['disability_id'];
                $person->cellphone = $request->person['cellphone'];
                $person->phone = $request->person['phone'];
                $person->email = $request->person['email'];
                $person->ubigeo_address_id = $request->person['ubigeo_address_id'];
                $person->address = $request->person['address'];
                $person->graduation_year = $request->person['graduation_year'];
                $person->country_school_id = $request->person['country_school_id'];
                $person->school_type_id = $request->person['school_type_id'];
                $person->school_id = $request->person['school_id'];
                $person->school_name = $request->person['school_name'];
                $person->post_unu = $request->person['post_unu'];
                $person->post_others = $request->person['post_others'];
                $person->mother_tongue = $request->person['mother_tongue'];
                $person->ethnic_identity = $request->person['ethnic_identity'];
                $person->native_language_id = $request->person['native_language_id'];
                $person->foreign_language_id = $request->person['foreign_language_id'];
                $person->save();
            }else {
                $person = Person::create($request->person);
            }

            $questions = $request->person_alternatives;
            $now_date = Carbon::now();

            //Save Person_Alternatives
            $dataAnswers = array();
            foreach($questions as $q){
                if($q['active']){
                    if($q['type']) {
                        $dataAnswers[] = array(
                            'answer_description' => $q['answer_description'],
                            'answer_type' => 'simulacrum',
                            'question_id' => $q['id'],
                            'alternative_id' => null,
                            'person_id' => $person->id,
                            'created_at' => $now_date,
                            'updated_at' => $now_date,
                        );
                    }else if($q['type_alternative']){
                        foreach($q['alternatives'] as $a){
                            $dataAnswers[] = array(
                                'answer_description' => null,
                                'answer_type' => 'simulacrum',
                                'question_id' => $q['id'],
                                'alternative_id' => $a['id'],
                                'person_id' => $person->id,
                                'created_at' => $now_date,
                                'updated_at' => $now_date,
                            );
                        }
                    }else{
                        $dataAnswers[] = array(
                            'answer_description' => null,
                            'answer_type' => 'simulacrum',
                            'question_id' => $q['id'],
                            'alternative_id' => $q['answer_id'],
                            'person_id' => $person->id,
                            'created_at' => $now_date,
                            'updated_at' => $now_date,
                        );
                    }
                }
            }
            
            AlternativePerson::where('person_id', $person->id)
            ->where('answer_type', 'simulacrum')
            ->delete();

            AlternativePerson::insert($dataAnswers);
            
            //Save Enrollment
            $dataEnrollment = $request->enrollment;
            $dataEnrollment['person_id'] = $person->id;
            $dataEnrollment['exam_code'] = str_pad(substr($person->document_number, -8), 8, "0", STR_PAD_LEFT);
            $enrollment = SimulacrumEnrollment::create($dataEnrollment);

            //Save Enrollment Deposits
            $deposits = $request->deposits;
            foreach($deposits as $d){
                DepositSimulacrumEnrollment::create([
                    'deposit_id' => $d['id'],
                    'simulacrum_enrollment_id' => $enrollment->id
                ]);

                $dep = Deposit::find($d['id']);
                $dep->state = 0;
                $dep->save();
            }

            //Save Enrollment Requirement
            $requirements = $request->requirements;
            foreach($requirements as $r){
                if($r['file']){
                    $filename = $this->getFileName($r['file']);
                    SimulacrumEnrollmentRequirement::create([
                        'file' => $filename,
                        'checked' => 0,
                        'enrollment_id' => $enrollment->id,
                        'requirement_id' => $r['requirement_id'],
                    ]);
                }
            }

            DB::commit();

            return response()->json(['state' => true], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    function getFileName($file){
        $now = date("Ymd");
        $exploded = explode(',', $file);
        $decoded = base64_decode($exploded[1]);
        $extension = "pdf";

        $filename = $now.Str::random().'.'.$extension;
        $path = storage_path('app').'/documents/inscriptions/'.$filename;

        file_put_contents($path, $decoded);

        return '/documents/inscriptions/'.$filename;
    }
}
