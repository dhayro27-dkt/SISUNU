<?php

namespace App\Http\Controllers\Inscription\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Service\PersonController;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityPlace;
use App\Models\Deposit;
use App\Models\DepositEnrollment;
use App\Models\Enrollment;
use App\Models\EnrollmentRequirement;
use App\Models\ModalityPaymentType;
use App\Models\Person;
use App\Models\AlternativePerson;
use App\Models\CepreunuEnrollment;
use App\Models\FinalScore;
use App\Models\Petitioner;
use App\Models\Postulant;
use App\Models\SanctionedPerson;
use App\Models\Simulacrum;
use App\Services\DniService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InscriptionController extends Controller
{
    public function getAllModeInscription(Request $request){
        $mode = $request->mode;

        $date = Carbon::now()->format('Y-m-d H:i:s');

        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();
                        
        $modes = ['presentially' => 1, 'virtual' => 2, 'private' => 3];
        $modeId = $modes[$mode];

        $boolAdmission = true;
        $boolCepreunu = true;
        $modeInscription = ["admission" => false, "cepreunu" => false, "simulacrum" => false];

        $convocatory_modality = ConvocatoryModality::with([
                                                            'modality',
                                                            'convocatory_modality_places' => function($q) use ($modeId){
                                                                $q->where(function($qu) use ($modeId){
                                                                    $qu->where('inscription_type', $modeId)
                                                                    ->orWhere('inscription_type', 3);
                                                                });
                                                            },
                                                    ])
                                                    ->whereHas('convocatory_modality_places', function ($q) use ($modeId) {
                                                        $q->where('inscription_type', $modeId)
                                                            ->orWhere('inscription_type', 3);
                                                    })
                                                    ->where('convocatory_id', $convocatory->id)
                                                    ->get();

        foreach($convocatory_modality as $cm){
            if($cm->state[0]['value'] && $cm->modality->type == 'admission' && $boolAdmission){
                $modeInscription['admission'] = true;
                $boolAdmission = false;
            }
            if($cm->state[0]['value'] && $cm->modality->type == 'cepreunu' && $boolCepreunu){
                $modeInscription['cepreunu'] = true;
                $boolCepreunu = false;
            }
        }

        $simulacrums = Simulacrum::whereHas('simulacrum_places', function ($q) use ($modeId) {
                                        $q->where('inscription_type', $modeId)
                                            ->orWhere('inscription_type', 3);
                                    })
                                    ->where('convocatory_id', $convocatory->id)
                                    ->get();
        foreach($simulacrums as $s){
            if($s->state[0]['value']) {
                $modeInscription['simulacrum'] = true;
                break;
            };
        }
        return response()->json($modeInscription, 200);
    }

    public function opening(Request $request){

        $mode = $request->code;
        $date = Carbon::now()->format('Y-m-d H:i:s');

        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();
                        
        $currentDate = Carbon::now();
        $modes = ['presentially' => 1, 'virtual' => 2, 'private' => 3];

        if($mode == 'private'){
            $cmp_id = $request->cmp_id;
            $m_slug = $request->m_slug;
            
            $dates = DB::select('SELECT min(concat(cmp.start_date, " ", cmp.start_time)) as start_datetime, max(concat(cmp.end_date, " ", cmp.end_time)) as end_datetime, 
                                min(concat(cmp.start_date_extemporaneous, " ", cmp.start_time)) as start_datetime_ext, max(concat(cmp.end_date_extemporaneous, " ", cmp.end_time)) as end_datetime_ext, 
                                min(cmp.start_time) as start_time, max(cmp.end_time) as end_time,
                                GROUP_CONCAT(DISTINCT days ORDER BY days SEPARATOR ",") AS week_days
                                FROM admission.convocatory_modality_places as cmp
                                inner join convocatory_modalities as cm on cmp.convocatory_modality_id = cm.id
                                inner join convocatories as c on cm.convocatory_id = c.id
                                where c.id = ? and access_type = ? and cmp.id = ? having end_datetime >= ? or end_datetime_ext >= ?',
                                [$convocatory->id, 2, $cmp_id, $currentDate, $currentDate]);
        }else{
            $dates = DB::select('SELECT min(concat(cmp.start_date, " ", cmp.start_time)) as start_datetime, max(concat(cmp.end_date, " ", cmp.end_time)) as end_datetime, 
                                min(concat(cmp.start_date_extemporaneous, " ", cmp.start_time)) as start_datetime_ext, max(concat(cmp.end_date_extemporaneous, " ", cmp.end_time)) as end_datetime_ext, 
                                min(cmp.start_time) as start_time, max(cmp.end_time) as end_time,
                                GROUP_CONCAT(DISTINCT days ORDER BY days SEPARATOR ",") AS week_days
                                FROM admission.convocatory_modality_places as cmp
                                inner join convocatory_modalities as cm on cmp.convocatory_modality_id = cm.id
                                inner join convocatories as c on cm.convocatory_id = c.id
                                where c.id = ? and access_type = ? and (inscription_type = ? or inscription_type = 3)
                                having end_datetime >= ? or end_datetime_ext >= ?',
                                [$convocatory->id, 1, $modes[$mode], $currentDate, $currentDate]);
        }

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
            'finally' => false,
            'inactive' => false,
            'days' => "",
            'start_time' => null,
            'end_time' => null,
            'date' => [],
        ];

        if(!isset($dates[0])){
            $data['finally'] = true;
            return $data;
        }

        $dates = $dates[0];

        if($dates->start_datetime){
            $start_datetime = $dates->start_datetime;
            $end_datetime = $dates->end_datetime > $dates->end_datetime_ext ? $dates->end_datetime : $dates->end_datetime_ext;

            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_datetime);
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_datetime);
            $now = Carbon::now();

            if($startDate->isFuture()){ //aún no inicia las inscripciones
                // $data['finally'] = false;
                $data['date'] = [
                    'year' => $startDate->year,
                    'month' => $startDate->month,
                    'day' => $startDate->day,
                    'hour' => $startDate->hour,
                    'minute' => $startDate->minute,
                    'second' => $startDate->second,
                ];
            }else if($now->gte($endDate)){ //la fecha actual es mayor o igual que la fecha de finalizacion
                // $data['init'] = false;
                $data['finally'] = true;
            }else{
                $data['init'] = true;
                // $data['finally'] = false;

                $weekdays = explode(',', $dates->week_days);
                $weekdays = array_unique($weekdays);

                $now_day = $now->format('l');

                $start_time = Carbon::parse($dates->start_time);
                $end_time = Carbon::parse($dates->end_time);

                if(!in_array($now_day, $weekdays) || !$now->isBetween($start_time, $end_time)) {
                    $data['inactive'] = true;
                    $data['start_time'] = $start_time->format('h:i a');
                    $data['end_time'] = $end_time->format('h:i a');
                    
                    usort($weekdays, function($a, $b) {
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        $a_index = array_search($a, $days);
                        $b_index = array_search($b, $days);
                        return $a_index - $b_index;
                    });

                    $day_on_spanish = array(
                        "Monday" => "Lunes",
                        "Tuesday" => "Martes",
                        "Wednesday" => "Miércoles",
                        "Thursday" => "Jueves",
                        "Friday" => "Viernes",
                        "Saturday" => "Sábado",
                        "Sunday" => "Domingo"
                    );

                    $day_on_spanish_array = array();
                    foreach ($weekdays as $dia) {
                        if (isset($day_on_spanish[$dia])) {
                            $day_on_spanish_array[] = $day_on_spanish[$dia];
                        }
                    }
                    // return $day_on_spanish_array;

                    // Verificamos si los días en el array están en orden consecutivo
                    $days = $this->formatDays($day_on_spanish_array);

                    // $last_element = array_pop($day_on_spanish_array);
                    
                    $data['days'] = $days;
                }
            }

        }

        return $data;
    }

    function formatDays(array $days): string
    {
        $daysCount = count($days);
        
        switch ($daysCount) {
            case 0:
                return '';
            case 1:
                return $days[0];
            case 2:
                return implode(' y ', $days);
            default:
                $daysOrder = [
                    'Lunes' => 1,
                    'Martes' => 2,
                    'Miércoles' => 3,
                    'Jueves' => 4,
                    'Viernes' => 5,
                    'Sábado' => 6,
                    'Domingo' => 7
                ];
                uasort($days, function($a, $b) use ($daysOrder) {
                    return $daysOrder[$a] - $daysOrder[$b];
                });
                $firstDay = reset($days);
                $lastDay = end($days);
                $isConsecutive = true;
                $currentDay = $firstDay;
                $nextDayNumber = $daysOrder[$firstDay] + 1;
                while ($currentDay !== $lastDay && $nextDayNumber <= 7) {
                    $nextDay = array_search($nextDayNumber, $daysOrder);
                    if (!in_array($nextDay, $days)) {
                        $isConsecutive = false;
                        break;
                    }
                    $currentDay = $nextDay;
                    $nextDayNumber++;
                }
                if ($isConsecutive) {
                    return ' de ' . $firstDay . ' a ' . $lastDay;
                } else {
                    $daysList = implode(', ', $days);
                    $lastCommaPosition = strrpos($daysList, ',');
                    $daysList = substr_replace($daysList, ' y', $lastCommaPosition, 1);
                    return $daysList;
                }
        }
    }

    public function getModalities(Request $request){
        $mode = $request->mode;
        $type = $request->type;

        $modes = ['presentially' => 1, 'virtual' => 2, 'private' => 1];
        $modeId = $modes[$mode];

        $date = Carbon::now()->format('Y-m-d H:i:s');

        $convocatory = Convocatory::where('start_date', '<=', $date)
                                    ->where('end_date', '>=', $date)
                                    ->orderBy('id', 'DESC')
                                    ->first();

        if($mode == "private"){
            $cmp = $request->cmp;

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
                'convocatory_modality_places' => function($q) use ($cmp){
                    $q->where('id', $cmp);
                },
                'convocatory_modality_places.place'
            ])
            ->whereHas('convocatory_modality_places', function($q) use ($cmp){
                $q->where('id', $cmp);
            })
            ->where('convocatory_id', $convocatory->id)
            ->orderBy('modality_id')
            ->get();
        }else{
            $currentDate = Carbon::now();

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
                                            'convocatory_modality_places' =>function($q) use ($currentDate, $modeId){
                                                $q->where(function($qu) use ($modeId){
                                                    $qu->where('inscription_type', $modeId)
                                                    ->orWhere('inscription_type', 3);
                                                })
                                                ->where(function($qu) use ($currentDate){
                                                    $qu->where(DB::raw('concat(end_date, " ", end_time)'), '>=', $currentDate)
                                                    ->orWhere(DB::raw('concat(end_date_extemporaneous, " ", end_time)'), '>=', $currentDate);
                                                });
                                            },
                                            'convocatory_modality_places.place'
                                        ])
                                        ->whereHas('convocatory_modality_places', function($q) use ($currentDate, $modeId){
                                            $q->where(function($qu) use ($modeId){
                                                $qu->where('inscription_type', $modeId)
                                                ->orWhere('inscription_type', 3);
                                            })
                                            ->where(function($qu) use ($currentDate){
                                                $qu->where(DB::raw('concat(end_date, " ", end_time)'), '>=', $currentDate)
                                                ->orWhere(DB::raw('concat(end_date_extemporaneous, " ", end_time)'), '>=', $currentDate);
                                            });
                                        })
                                        ->where('convocatory_id', $convocatory->id)
                                        ->orderBy('modality_id')
                                        ->get();
        }

        $data = $this->getModalitiesPaymentTypesAndPlaces($modalities, $type);

        return response()->json($data, 200);
    }

    public function getModalitiesPaymentTypesAndPlaces($modalities, $type)
    {
        $data = array();
        $places = array();
        $mod_id = 0;

        foreach($modalities as $i => $m){
            if($i == 0) $mod_id = $m->modality_id;

            if($mod_id != $m->modality_id) {
                $places = array();
                $mod_id = $m->modality_id;
            }

            if($m->modality){
                if($m->modality->type == $type && count($m->convocatory_modality_places) && count($m->modality->payment_types)){

                    $bool = true;

                    foreach($m->convocatory_modality_places as $cmp){
                        if($cmp->state_inscription && $cmp->state_time_inscription){
                            $places[] = [
                                'cmp_id' => $cmp->id,
                                'cm_id' => $m->id,
                                'p_id' => $cmp->exam_place_id,
                                'name' => $cmp->exam_place->name
                            ];
                            $bool = false;
                        }
                    }

                    $requirements = array();

                    foreach($m->modality->requirements as $req){
                            $requirements[] = [
                                'requirement_id' => $req->pivot->requirement_id,
                                'requirement_name' => $req->name,
                                'modality_id' => $req->pivot->modality_id,
                                'is_required' => $req->pivot->mandatory,
                                'file' => '',
                                'file_name' => '',
                            ];
                    }

                    $payment_types = array();

                    foreach($m->modality->payment_types as $mpt){
                        if($mpt->pivot->state){
                            $payment_types[] = [
                                'pt_id' => $mpt->id,
                                'name' => $mpt->name,
                                'amount' => $mpt->pivot->amount,
                                'amount_by_registered' => $mpt->pivot->amount_by_registered,
                                'check_out' => $mpt->pivot->check_out
                            ];
                        }
                    }


                    $data[$m->modality_id] = [
                        'cm_id' => $m->id,
                        'min_graduation' => $m->min_year_graduation,
                        'max_graduation' => $m->max_year_graduation,
                        'm_id' => $m->modality->id,
                        'name' => $m->modality->name,
                        'is_reserve' => $m->modality->is_reserve,
                        'university_origin' => $m->modality->university_origin,
                        'places' => $places,
                        'requirements' => $requirements,
                        'payment_types' => $payment_types,
                    ];
                    
                    // dd($data);
                    if($bool) unset($data[$m->modality_id]);
                }
            }
        }

        return $data;
    }

    public function verifyPayments(Request $request){
        $document_type_id = $request->document_type_id;
        $document_number = $request->document_number;
        $payment_type_id = $request->payment_type_id;
        $modality_id = $request->modality_id;
        $cmp_id = $request->cmp_id;
        $cepreunuEnrollment = null;

        $now = Carbon::now();
        $date = $now->format('Y-m-d H:i:s');

        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();

        $payment_type = ModalityPaymentType::with('modality')
                                            ->where('modality_id', $modality_id)
                                            ->where('payment_type_id', $payment_type_id)
                                            ->first();

        $convocatory_id = $convocatory->convocatory_id;
        $amountRequired = $payment_type->amount;

        if($convocatory_id){
            $enrollment_person = Enrollment::whereRelation("convocatory_modality_vacancy.convocatory_modality", 'convocatory_id', $convocatory_id)
                                            ->whereHas('postulant.person', function ($query) use ($document_type_id, $document_number) {
                                                $query->where('document_type_id', $document_type_id)
                                                    ->where('document_number', $document_number);
                                            })
                                            ->first();

            if($enrollment_person) $amountRequired = $payment_type->amount_by_registered;
        }

        // ===================== VERIFICANDO SI EL POSTULANTE HA SIDO SANCIONADO ===================
        $nowDate = $now->format('Y-m-d');
        $sanctioned_person = SanctionedPerson::where(function ($query) use ($nowDate) {
                                                $query->where(function ($q) use ($nowDate){
                                                    $q->where('start_date', '<=', $nowDate)
                                                        ->whereNull('end_date');
                                                })
                                                ->orWhere(function ($q) use ($nowDate){
                                                    $q->where('start_date', '<=', $nowDate)
                                                        ->where('end_date', '>=', $nowDate);
                                                });
                                            })
                                            ->where('document_type_id', $document_type_id)
                                            ->where('document_number', $document_number)
                                            ->first();

        if($sanctioned_person){
            if($sanctioned_person->end_date) $message = ' para realizar postulaciones, y esta restricción estará vigente hasta el ' . Carbon::parse($sanctioned_person->end_date)->format('d/m/Y');
            else $message = ' INDEFINIDAMENTE!';

            return response()->json([
                'state' => false,
                'message_header' => 'Postulante sancionado!',
                'message_body' => 'Usted se encuentra inhabilitado' . $message
            ], 403);
        }
        // ===================================== FIN SANCIONADOS ===================================

        // ============================ VERIFICANDO SI HA INGRESADO POR CEPREUNU ===========================
        $cepreunuEnrollment = CepreunuEnrollment::with('convocatory_modality_vacancy.convocatory_modality')
                                                ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory->id)
                                                ->whereHas('final_score', function($q){
                                                    $q->where('state_evaluation', FinalScore::INGRESO)
                                                    ->where('state_regulation', FinalScore::POSIBLEABANDONO);
                                                })
                                                ->whereHas('student.person', function($q) use ($document_type_id, $document_number){
                                                    $q->where('document_type_id', $document_type_id)
                                                    ->where('document_number', $document_number);
                                                })
                                                ->first();

        $messageCepreunu = 'Lo sentimos, usted no pertenece a esta modalidad debido a que ocupó una vacante en el CEPREUNU';

        if($payment_type->modality->type === 'cepreunu')
        {
            if($cepreunuEnrollment) $cmp_id = $cepreunuEnrollment->convocatory_modality_place_id;
            else return response()->json([
                                        'state' => false,
                                        'message_header' => '¡Modalidad Incorrecta!',
                                        'message_body' => $messageCepreunu
                                    ], 403);
        }
        else if($payment_type->modality->type === 'admission')
        {
            if($cepreunuEnrollment) return response()->json([
                                                        'state' => false,
                                                        'message_header' => '¡Modalidad Incorrecta!',
                                                        'message_body' => $messageCepreunu
                                                    ], 403);
        }

        // ========================== FIN DE VERIFICACIÓN SI HA INGRESADO POR CEPREUNU ==========================

        $cmp = ConvocatoryModalityPlace::with('place',
                                            'convocatory_modality',
                                            'convocatory_modality.modality',
                                            'convocatory_modality.convocatory'
                                        )->find($cmp_id);

        if($cmp->state_inscription !== 1){
            return response()->json([
                'state' => false,
                'message_header' => 'Inscripciones no disponible!',
                'message_body' => 'Estimado postulante, las inscripciones no están disponibles. Horario de inscripción desde las : ' . $cmp->start_time . 'Hrs hasta las ' . $cmp->end_time . ' Hrs.'
            ], 403);
        }

        // ========================== VERIFICANDO AL POSTULANTE EN DB PETICIONARIOS ==========================
        if($payment_type->check_out){
            $petitioner = Petitioner::where('document_type_id', $document_type_id)
                                    ->where('document_number', $document_number)
                                    ->where('convocatory_modality_id', $cmp->convocatory_modality_id)
                                    ->where('payment_type_id', $payment_type->payment_type_id)
                                    ->first();

            if(!$petitioner) return response()->json([
                                                    'state' => false,
                                                    'message_header' => '¡Tipo de pago incorrecto!',
                                                    'message_body' => 'Usted ha seleccionado un tipo de pago incorrecto'
                                                ], 403);
        }
        // ========================= FIN DE VERIFICACIÓN DE DATOS EN PETICIONARIOS ==============================

        $deposits = Deposit::whereRelation('payment_concept', 'type', 1)
                            ->where('document_type_id', $document_type_id)
                            ->where('document_number', $document_number)
                            ->where('state', 1)
                            ->get();
        $amountPostulant = 0;
        $requireExtemporaneo = 1;

        foreach($deposits as $d)
        {
            if($d->payment_date < $cmp->start_date_extemporaneous && $requireExtemporaneo) $requireExtemporaneo = 0;
            $amountPostulant += $d->amount_deposited;
        }

        if($cmp->state_extemporaneous && $requireExtemporaneo) $amountRequired += $cmp->amount_extemporaneous;

        $person = Person::with('postulant.enrollments', 'postulant.enrollments.convocatory_modality')
                        ->where('document_type_id', $document_type_id)
                        ->where('document_number', $document_number)
                        ->first();

        $dataPerson = $this->getDataPerson($person);

        // ================================ VERIFICANDO SI YA TIENE UNA INSCRIPCIÓN EN LA CONVOCATORIA =======================
        if($person && $person->postulant){
            $enrollments = $person->postulant->enrollments;
            foreach($enrollments as $enrollment){
                if($enrollment->convocatory_modality->convocatory_id == $cmp->convocatory_modality->convocatory_id && ($enrollment->state == Enrollment::INSCRITO || $enrollment->state == Enrollment::PREINSCRITO))
                {
                    $newEnrollment = Enrollment::with('convocatory_modality')->where('enrollment_id', $enrollment->id)->first();
                    if($enrollment->convocatory_modality->state[1]['culminated'] && $newEnrollment && $newEnrollment->state === Enrollment::RENUNCIO) continue;

                    return response()->json([
                        'state' => false,
                        'message_header' => 'Postulante ' . ($enrollment->state == Enrollment::INSCRITO ? 'Inscrito!' : 'Pre-Inscrito!'),
                        'message_body' => 'Usted ya se encuentra ' . ($enrollment->state == Enrollment::INSCRITO ? 'inscrito' : 'pre-inscrito') . ' en esta convocatoria.'
                    ], 403);
                }
            }
        }
        // ============================ FIN DE VERIFICANDO SI YA TIENE UNA INSCRIPCIÓN EN LA CONVOCATORIA ======================

        // ========================= VERIFICANDO SI HA REALIZADO EL PAGO COMPLETO ========================
        if($amountPostulant < $amountRequired){
            return response()->json([
                'state' => false,
                'message_header' => '¡Monto incorrecto!',
                'message_body' => 'Le falta S/ ' . number_format($amountRequired - $amountPostulant, 2) . ' para completar el monto requerido (S/ ' . number_format($amountRequired, 2) . ")."
            ], 403);
        }
        // ======================= FIN VERIFICANDO SI HA REALIZADO EL PAGO COMPLETO ========================

        if(!$person){
            $dniService = new DniService;
            $person = new PersonController($dniService);
            $resp = $person->getAllDataReniec($document_number);

            if($resp['exists'])
            {
                $data = $resp['data'];
                $dataPerson['first_surname'] = $data->apellidoPaterno;
                $dataPerson['second_surname'] = $data->apellidoMaterno;
                $dataPerson['name'] = $data->nombres;
            }
        }

        return response()->json([
            'state' => true,
            'person' => $dataPerson,
            'deposits' => $deposits,
            'cepreunu' => $cepreunuEnrollment,
        ]);

        
    }

    public function store(Request $request){

        DB::beginTransaction();

        try {

            $person_id = $request->person_id;
            $postulant_id = $request->postulant_id;
            $dataPostulant = $request->postulant;

            if($person_id){
                $person = Person::find($person_id);
                $dataPerson = $this->getDataPersonUpdate($request->person, $person->validated);
                $person->update($dataPerson);

                if($postulant_id){
                    $postulant = Postulant::find($postulant_id);
                    $postulant->update($dataPostulant);
                }else{
                    $postulant = Postulant::create($dataPostulant);
                }
            }else{
                $person = Person::create($request->person);
                $dataPostulant['person_id'] = $person->id;
                $postulant = Postulant::create($dataPostulant);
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
                            'answer_type' => 'admission',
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
                                'answer_type' => 'admission',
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
                            'answer_type' => 'admission',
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
            ->where('answer_type', 'admission')
            ->delete();

            AlternativePerson::insert($dataAnswers);

            //Save Enrollment
            $dataEnrollment = $request->enrollment;
            $dataEnrollment['postulant_id'] = $postulant->id;
            $dataEnrollment['exam_code'] = str_pad(substr($person->document_number, -8), 8, "0", STR_PAD_LEFT);
            $enrollment = Enrollment::create($dataEnrollment);

            $convocatory_modality = ConvocatoryModality::with('modality')->find($dataEnrollment['convocatory_modality_id']);
            if($convocatory_modality->modality->type === 'cepreunu'){
                $document_type_id = $person->document_type_id;
                $document_number = $person->document_number;

                $finalScore = FinalScore::where('convocatory_modality_id', $convocatory_modality->id)
                                        ->whereHas('cepreunu_enrollment.student.person', function($q) use ($document_type_id, $document_number){
                                            $q->where('document_type_id', $document_type_id)
                                            ->where('document_number', $document_number);
                                        })
                                        ->first();

                $finalScore->enrollment_id = $enrollment->id;
                $finalScore->state_regulation = FinalScore::INGRESO;
                $finalScore->save();
            }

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

    public function getDataPersonUpdate($person, $validated)
    {
        $data = [];
        if(!$validated){
            $data = [
                'only_one_lastname' => $person['only_one_lastname'],
                'first_surname' => $person['first_surname'],
                'second_surname' => $person['second_surname'],
                'name' => $person['name'],
                'gender' => $person['gender'],
                'country_birth_id' => $person['country_birth_id'],
                'nationality_id' => $person['nationality_id'],
                'ubigeo_birth_id' => $person['ubigeo_birth_id'],
                'birthdate' => $person['birthdate'],
                'mother_tongue' => $person['mother_tongue'],
                'ethnic_identity' => $person['ethnic_identity'],
                'native_language_id' => $person['native_language_id'],
            ];
        }

        $data = $data + [
            'civil_status' => $person['civil_status'],
            'married_name' => $person['married_name'],
            'foreign_language_id' => $person['foreign_language_id'],
        ];
        
        return $data;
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

    public function getDataPerson($person)
    {
        $ubigeo_birthplace = '';
        $ubigeo_birth_code = '';
        $birthplace = '';
        $postulant = null;

        if($person) {
            $ubigeo_birth_code = $person->ubigeo_birth_id ? $person->ubigeo_birth->code : null;
            $ubigeo_birthplace = $person->country_birth_id == 1 ? " | " . $person->ubigeo_birth->department . " | " . $person->ubigeo_birth->province . " | " . $person->ubigeo_birth->district : "";
            $birthplace = $person->country_birth->name . " | " . $person->nationality->name . $ubigeo_birthplace;
            $postulant = $person->postulant;
        }

        return [
            'person_id' => $person ? $person->id : '',
            'postulant_id' => $postulant ? $postulant->id : '',
            'participant_id' => null,
            'document_type_id' => $person ? $person->document_type_id : '',
            'document_number' => $person ? $person->document_number : '',
            'only_one_lastname' => $person ? $person->only_one_lastname : '',
            'first_surname' => $person ? $person->first_surname : '',
            'second_surname' => $person ? $person->second_surname : '',
            'name' => $person ? $person->name : '',
            'civil_status' => $person ? $person->civil_status : '',
            'married_name' => $person ? $person->married_name : '',
            'gender' => $person ? $person->gender : '',
            'country_birth_id' => $person ? $person->country_birth_id : '',
            'country_birth_name' => $person ? $person->country_birth->name : '',
            'nationality_id' => $person ? $person->nationality_id : '',
            'nationality_name' => $person ? $person->nationality->name : '',
            'ubigeo_birth_id' => $person ? $person->ubigeo_birth_id : '',
            'ubigeo_birth_code' => $ubigeo_birth_code,
            'birthplace' => $birthplace,
            'birthdate' => $person ? $person->birthdate : '',
            'disabled' => $person ? $person->disabled : '',
            'graduation_year' => $postulant ? $postulant->graduation_year : '',
            'country_school_id' => $postulant ? $postulant->country_school_id : '',
            'school_id' => $postulant ? $postulant->school_id : '',
            'school_name' => $postulant ? $postulant->school_name : '',
            'post_unu' => $postulant ? $postulant->post_unu : '',
            'post_others' => $postulant ? $postulant->post_others : '',
            'mother_tongue' => $person ? $person->mother_tongue : '',
            'native_language_id' => $person ? $person->native_language_id : '',
            'foreign_language_id' => $person ? $person->foreign_language_id : '',
            'validated' => $person ? $person->validate : ''
        ];
    }
}
