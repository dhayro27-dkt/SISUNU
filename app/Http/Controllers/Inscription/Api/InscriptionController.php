<?php

namespace App\Http\Controllers\Inscription\Api;

use App\Http\Controllers\Controller;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityPlace;
use App\Models\Deposit;
use App\Models\DepositEnrollment;
use App\Models\Enrollment;
use App\Models\EnrollmentRequirement;
use App\Models\Modality;
use App\Models\ModalityPaymentType;
use App\Models\PaymentType;
use App\Models\Person;
use App\Models\PersonAlternative;
use App\Models\Petitioner;
use App\Models\SanctionedPerson;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InscriptionController extends Controller
{
    public function opening(){
        $convocatory = Convocatory::with('process')->orderBy('id', 'DESC')->first();

        $dates = DB::select('SELECT min(cmp.start_date) as start_date, max(cmp.end_date) as end_date, max(cmp.end_date_extemporaneous) as end_date_ext, min(cmp.start_time) as start_time, max(cmp.end_time) as end_time
        FROM admission.convocatory_modality_places as cmp
        inner join convocatory_modalities as cm on cmp.convocatory_modality_id = cm.id
        inner join convocatories as c on cm.convocatory_id = c.id
        where c.id = ? and cmp.is_public = 1 and cm.state = 1;', [$convocatory->id])[0];

        $data = $this->getArrayDate($dates);
        $dataConvocatory = [
            'convocatory_id' => $convocatory->id,
            'process_id' => $convocatory->process->id,
            'convocatory_name' => $convocatory->name,
            'process_name' => $convocatory->process->name,
            'process_year' => $convocatory->process->year_study,
        ];

        return response()->json(['date' => $data, 'convocatory' => $dataConvocatory], 200);
    }

    public function getArrayDate($dates){

        $data = [
            'init' => false,
            'finally' => true,
            'date' => []
        ];

        if($dates->start_date){
            $start_date = $dates->start_date;
            $end_date = $dates->end_date > $dates->end_date_ext ? $dates->end_date : $dates->end_date_ext;
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_date." ".$dates->start_time);
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_date." ".$dates->end_time);
            $now = Carbon::now();

            if($startDate->gte($now)){
                $data['finally'] = false;
                $data['date'] = [
                    'year' => $startDate->year,
                    'month' => $startDate->month,
                    'day' => $startDate->day,
                    'hour' => $startDate->hour,
                    'minute' => $startDate->minute,
                    'second' => $startDate->second,
                ];
            }else if($now->gte($endDate)){
                $data['init'] = false;
                $data['finally'] = true;
            }else{
                $data['init'] = true;
                $data['finally'] = false;
            }

        }

        return $data;
    }

    public function getModalities($mode, $type){
        $modes = ['presentially' => 1, 'virtual' => 2];
        $modeId = $modes[$mode];
        $convocatory = Convocatory::orderBy('id', 'DESC')->first();

        $modalities = ConvocatoryModality::with([
                                            'modality' => function($q) use ($type){
                                                $q->where('type', $type);
                                            },
                                            'modality.payment_types' => function($q){
                                                $q->where('state', 1);
                                            },
                                            'modality.requirements' => function($q) use ($modeId){
                                                $q->where('state', 1)
                                                ->where(function($qu) use ($modeId){
                                                    $qu->where('required_registration', $modeId)
                                                    ->orWhere('required_registration', 3);
                                                });
                                            },
                                            'convocatory_modality_places' => function($q) use ($modeId){
                                                $q->where('is_public', 1)
                                                ->where(function($qu) use ($modeId){
                                                    $qu->where('inscription_type', $modeId)
                                                    ->orWhere('inscription_type', 3);
                                                });
                                            },
                                            'convocatory_modality_places.place'
                                        ])
                                        ->where('convocatory_id', $convocatory->id)
                                        ->where('state', 1)
                                        ->orderBy('modality_id')
                                        ->get();

        $data = [];
        // return $modalities;

        foreach($modalities as $m){
            if($m->modality){
                if($m->modality->type == $type && count($m->convocatory_modality_places) && count($m->modality->payment_types)){
                    $data[$m->modality_id] = [
                        'cm_id' => $m->id,
                        'min_graduation' => $m->min_year_graduation,
                        'max_graduation' => $m->max_year_graduation,
                        'cm_id' => $m->id,
                        'm_id' => $m->modality->id,
                        'name' => $m->modality->name,
                        'university_origin' => $m->modality->university_origin,
                        'places' => array(),
                        'requirements' => array(),
                        'payment_types' => array(),
                    ];

                    $bool = true;

                    foreach($m->convocatory_modality_places as $cmp){
                        if($cmp->state_inscription && $cmp->state_time_inscription){
                            $data[$m->modality_id]['places'][] = [
                                'cmp_id' => $cmp->id,
                                'p_id' => $cmp->place_id,
                                'name' => $cmp->place->name
                            ];
                            $bool = false;
                        }
                    }

                    foreach($m->modality->requirements as $req){
                            $data[$m->modality_id]['requirements'][] = [
                                'requirement_id' => $req->pivot->requirement_id,
                                'requirement_name' => $req->name,
                                'modality_id' => $req->pivot->modality_id,
                                'is_required' => $req->pivot->mandatory,
                                'file' => '',
                                'file_name' => '',
                            ];
                    }

                    foreach($m->modality->payment_types as $mpt){
                        if($mpt->pivot->state){
                            $data[$m->modality_id]['payment_types'][] = [
                                'pt_id' => $mpt->id,
                                'name' => $mpt->name,
                                'amount' => $mpt->pivot->amount,
                                'amount_by_registered' => $mpt->pivot->amount_by_registered,
                                'check_out' => $mpt->pivot->check_out
                            ];
                        }
                    }
                    // dd($data);
                    if($bool) unset($data[$m->modality_id]);
                }
            }
        }

        return response()->json($data, 200);
    }

    public function verifyPayments(Request $request){
        $document_type_id = $request->document_type_id;
        $document_number = $request->document_number;
        $payment_type_id = $request->payment_type_id;

        $cmp = ConvocatoryModalityPlace::with('place',
                                            'convocatory_modality',
                                            'convocatory_modality.modality',
                                            'convocatory_modality.convocatory'
                                        )->find($request->cmp_id);

        if($cmp->state_inscription){

            $payment_type = ModalityPaymentType::with('modality')
                                                ->where('modality_id', $cmp->convocatory_modality->modality_id)
                                                ->where('payment_type_id', $payment_type_id)
                                                ->first();

            // Verificando al postulante en base de datos peticionarios
            if($payment_type->check_out){
                $petitioner = Petitioner::where('document_type_id', $document_type_id)
                                        ->where('document_number', $document_number)
                                        ->where('convocatory_modality_id', $cmp->convocatory_modality_id)
                                        ->where('payment_type_id', $payment_type_id)
                                        ->first();

                if(!$petitioner) return response()->json([
                                                        'state' => false,
                                                        'message_header' => '¡Tipo de pago incorrecto!',
                                                        'message_body' => 'Usted ha seleccionado un tipo de pago incorrecto'
                                                    ], 403);
            }

            $person = Person::where('document_type_id', $document_type_id)
                            ->where('document_number', $document_number)
                            ->first();

            $dataPerson = array();

            if($person){
                // Verificando si el postulante ha sido sancionado
                if(!$person->state) return response()->json([
                                                            'state' => false,
                                                            'message_header' => 'Postulante sancionado!',
                                                            'message_body' => 'Usted se encuentra inhabilitado para poder postular'
                                                        ], 403);

                $dataPerson = array(
                    'document_type_id' => $person->document_type_id,
                    'document_number' => $person->document_type_id,
                    'only_one_lastname' => $person->only_one_lastname,
                    'first_surname' => $person->first_surname,
                    'second_surname' => $person->second_surname,
                    'name' => $person->name,
                    'gender' => $person->gender,
                    'country_birth_id' => $person->country_birth_id,
                    'nationality_id' => $person->nationality_id,
                    'ubigeo_birth_id' => $person->ubigeo_birth_id,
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
                );
            }

            // Verificando si el postulante participa en la modalidad de cepreunu
            if($payment_type->modality->type == 'cepreunu'){
                //verificar
                // mensaje de error
                return response()->json([
                    'state' => false,
                    'message_header' => '¡Modalidad Incorrecta!',
                    'message_body' => 'Lo sentimos, usted no pertenece a esta modalidad'
                ], 403);
            }

            $amountRequired = $payment_type->amount;

            if($cmp->state_extemporaneous) $amountRequired += $cmp->amount_extemporaneous;

            $deposits = Deposit::with([
                                    'payment_concept' => function($q){
                                        $q->where('id', '<=', 3);
                                    },
                                ])
                                ->where('document_type_id', $document_type_id)
                                ->where('document_number', $document_number)
                                ->where('state', 1)
                                ->get();
            $amountPostulant = 0;

            foreach($deposits as $d){
                if($d->payment_concept) $amountPostulant += $d->amount_deposited;
            }

            if($amountPostulant >= $amountRequired){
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
            'message_body' => 'Estimado postulante, las inscripciones no están disponibles. Horario de inscripción desde las : ' . $cmp->start_time . 'Hrs hasta las ' . $cmp->end_time . ' Hrs.'
        ], 403);
    }

    public function store(Request $request){

        // return $request->all();
        // dd(date("Ymd").Str::random());
        // dd(storage_path('app'));

        DB::beginTransaction();

        try {
            //Save Person
            $person = Person::create($request->person);
            $alternatives = $request->person_alternatives;

            //Save Person_Alternatives
            $dataAlternatives = array();
            foreach($alternatives as $a){
                if($a['type']) {
                    $dataAlternatives[] = array(
                            'answer' => $a['answer_description'],
                            'alternative_id' => null,
                            'person_id' => $person->id,
                        );
                }else if($a['type_alternative']){
                    foreach($a['alternatives'] as $al){
                        $dataAlternatives[] = array(
                            'answer' => null,
                            'alternative_id' => $al['id'],
                            'person_id' => $person->id,
                        );
                    }
                }else{
                    $dataAlternatives[] = array(
                        'answer' => null,
                        'alternative_id' => $a['answer_id'],
                        'person_id' => $person->id,
                    );
                }
            }
            PersonAlternative::insert($dataAlternatives);

            //Save Enrollment
            $dataEnrollment = $request->enrollment;
            $dataEnrollment['person_id'] = $person->id;
            $enrollment = Enrollment::create($dataEnrollment);

            //Save Enrollment Deposits
            $deposits = $request->deposits;
            foreach($deposits as $d){
                DepositEnrollment::create([
                    'deposit_id' => $d['id'],
                    'enrollment_id' => $enrollment->id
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
                    EnrollmentRequirement::create([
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
