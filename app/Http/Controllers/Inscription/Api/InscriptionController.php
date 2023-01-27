<?php

namespace App\Http\Controllers\Inscription\Api;

use App\Http\Controllers\Controller;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityPlace;
use App\Models\Deposit;
use App\Models\Modality;
use App\Models\ModalityPaymentType;
use App\Models\PaymentType;
use App\Models\Person;
use App\Models\Petitioner;
use App\Models\SanctionedPerson;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscriptionController extends Controller
{
    public function opening(){
        $convocatory = Convocatory::with('process')->orderBy('id', 'DESC')->first();

        $dates = DB::select('SELECT min(cmp.start_date) as start_date, max(cmp.end_date) as end_date, max(cmp.end_date_extemporaneous) as end_date_ext, min(cmp.start_time) as start_time, max(cmp.end_time) as end_time
        FROM admission.convocatory_modality_places as cmp
        inner join convocatory_modalities as cm on cmp.convocatory_modality_id = cm.id
        inner join convocatories as c on cm.convocatory_id = c.id
        where c.id = ? and cmp.is_public = 1;', [$convocatory->id])[0];

        $data = $this->getArrayDate($dates);
        $dataConvocatory = [
            'convocatory_id' => $convocatory->id,
            'process_id' => $convocatory->process->id,
            'convocatory_name' => $convocatory->name,
            'process_name' => $convocatory->process->name,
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
                                        ->orderBy('modality_id')
                                        ->get();

        $data = [];

        // dd($mode, $type);

        foreach($modalities as $m){
            if($m->modality->type == $type && count($m->convocatory_modality_places) && count($m->modality->payment_types)){
                $data[$m->modality_id] = [
                    'cm_id' => $m->id,
                    'm_id' => $m->modality->id,
                    'name' => $m->modality->name,
                    'places' => array(),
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

        return response()->json($data, 200);
    }

    public function verifyPayments(Request $request){
// dd($request->all());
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

            // Verificando si el postulante ha sido sancionado
            if($person){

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
                    'country_birth_id' => $person->country_birth->id,
                    'nationality_id' => $person->nationality->id,
                    'ubigeo_birth_id' => $person->ubigeo_birth->id,
                    'birthdate' => $person->birthdate,
                    'disabled' => $person->disabled,
                    'graduation_year' => $person->graduation_year,
                    'country_school_id' => $person->country_school->id,
                    'school_id' => $person->school->id,
                    'school_name' => $person->school_name,
                    'post_unu' => $person->post_unu,
                    'post_others' => $person->post_others,
                    'mother_tongue' => $person->mother_tongue,
                    'native_language_id' => $person->native_language->id,
                    'foreign_language_id' => $person->foreign_language->id,
                );
            }

            // Verificando si el postulante participa en la modalidad de cepreunu
            if($payment_type->modality->type == 'cepreunu'){
                //verificar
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
}
