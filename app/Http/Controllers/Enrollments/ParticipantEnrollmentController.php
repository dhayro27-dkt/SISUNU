<?php

namespace App\Http\Controllers\Enrollments;

use App\Http\Controllers\Controller;
use App\Http\Resources\ParticipantEnrollmentResource;
use App\Http\Resources\PostulantEnrollmentResource;
use App\Http\Resources\SimulacrumEnrollmentResourceCollection;
use App\Models\Collection;
use App\Models\CollectionDetail;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityPlace;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\Deposit;
use App\Models\DepositSimulacrumEnrollment;
use App\Models\ModalityPaymentType;
use App\Models\Participant;
use App\Models\Person;
use App\Models\Petitioner;
use App\Models\Process;
use App\Models\SimulacrumEnrollment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Ramsey\Uuid\Uuid;

class ParticipantEnrollmentController extends Controller
{
    public function index()
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $process = Process::where('start_date', '<=', $date)->where('end_date', '>=', $date)->orderBy('id', 'DESC')->first();
        return view('pages.simulacrum_enrollments.index', compact('process'));
    }

    public function search(Request $request)
    {
        $process_id = $request->process_id;
        $search = $request->data;

        $user = Auth::user();

        if($user->hasAnyRole(['admin', 'superadmin'])){
            $inscriptions = SimulacrumEnrollment::with(
                                            'participant.person',
                                            'career',
                                            'simulacrum_place',
                                            'simulacrum_place.exam_place',
                                            'simulacrum_place.simulacrum',
                                            'simulacrum_place.simulacrum.convocatory',
                                            'simulacrum_place.simulacrum.convocatory.process',
                                            'deposits',
                                            'requirements'
                                        )
                                        // ->whereRelation('simulacrum_place.simulacrum.convocatory', 'process_id', $process_id)
                                        ->where(function ($query) use ($search) {
                                            $query->where('id', 'LIKE', "%{$search}%")
                                            ->orWhereHas('participant.person', function ($query) use ($search) {
                                                $query->where('document_number', 'LIKE', "%{$search}%")
                                                    ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                            });
                                        })
                                        ->orderBy('id', 'desc')
                                        ->paginate();
        }else{
            $places = $user->places;

            $inscriptions = SimulacrumEnrollment::with(
                                                    'participant.person',
                                                    'career',
                                                    'simulacrum_place',
                                                    'simulacrum_place.exam_place',
                                                    'simulacrum_place.simulacrum',
                                                    'simulacrum_place.simulacrum.convocatory',
                                                    'simulacrum_place.simulacrum.convocatory.process',
                                                    'deposits',
                                                    'requirements'
                                        )
                                        // ->whereRelation('simulacrum_place.simulacrum.convocatory', 'process_id', $process_id)
                                        ->where(function ($query) use ($search) {
                                            $query->where('id', 'LIKE', "%{$search}%")
                                            ->orWhereHas('participant.person', function ($query) use ($search) {
                                                $query->where('document_number', 'LIKE', "%{$search}%")
                                                    ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                            });
                                        })
                                        ->whereHas('simulacrum_place', function ($query) use ($places) {
                                            $query->whereIn('exam_place_id', $places->pluck('id'));
                                        })
                                        ->orderBy('id', 'desc')
                                        ->paginate();
        }

        return new SimulacrumEnrollmentResourceCollection($inscriptions);
    }

    public function getDataInscriptions($process)
    {
        $user = Auth::user();

        if($user->hasAnyRole(['admin', 'superadmin'])){
            
            $inscriptions = SimulacrumEnrollment::with('participant.person',
                                            'career',
                                            'simulacrum_place',
                                            'simulacrum_place.exam_place',
                                            'simulacrum_place.simulacrum',
                                            'simulacrum_place.simulacrum.convocatory',
                                            'simulacrum_place.simulacrum.convocatory.process',
                                            'deposits',
                                            'requirements'
                                            )
                                            // ->whereRelation('simulacrum_place.simulacrum.convocatory', 'process_id', $process)
                                            ->orderBy('id', 'desc')
                                            ->paginate();
        }else{
             $places = $user->places;
             $inscriptions = SimulacrumEnrollment::with('participant.person',
                                            'career',
                                            'simulacrum_place',
                                            'simulacrum_place.exam_place',
                                            'simulacrum_place.simulacrum',
                                            'simulacrum_place.simulacrum.convocatory',
                                            'simulacrum_place.simulacrum.convocatory.process',
                                            'deposits',
                                            'requirements'
                                            )
                                            // ->whereRelation('simulacrum_place.simulacrum.convocatory', 'process_id', $process)
                                            ->whereHas('simulacrum_place', function ($query) use ($places) {
                                                $query->whereIn('exam_place_id', $places->pluck('id'));
                                            })
                                            ->orderBy('id', 'desc')
                                            ->paginate();
        }
            return new SimulacrumEnrollmentResourceCollection($inscriptions);
    }

    public function edit($id)
    {
        $enrollment = SimulacrumEnrollment::with(
                                                'simulacrum_place.simulacrum.convocatory', 
                                                'simulacrum_place.simulacrum.convocatory.process'
                                            )->where('id', $id)
                                            ->first();
        $convocatory = [
            'id' => $enrollment->simulacrum_place->simulacrum->convocatory->id,
            'fullname' => $enrollment->simulacrum_place->simulacrum->convocatory->process->name . " - " . $enrollment->simulacrum_place->simulacrum->convocatory->name
        ];
        $convocatory = collect($convocatory);
        return view('pages.simulacrum_enrollments.edit', compact('id', 'convocatory'));
    }

    public function viewEnrollment($id)
    {
        $enrollment = SimulacrumEnrollment::with('convocatory_modality.convocatory', 'convocatory_modality.convocatory.process')->where('id', $id)->first();
        $convocatory = [
            'id' => $enrollment->convocatory_modality->convocatory->id,
            'fullname' => $enrollment->convocatory_modality->convocatory->process->name . " - " . $enrollment->convocatory_modality->convocatory->name
        ];
        $convocatory = collect($convocatory);
        return view('pages.enrollments.show', compact('id', 'convocatory'));
    }

    public function show($enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with(
                        'participant.person',
                        'participant.person.ubigeo_birth',
                        'participant.person.country_birth',
                        'participant.person.nationality',
                        'participant.person.ubigeo_address',
                        'participant.person.school',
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
                    ->where('id', $enrollment_id)
                    ->first();

        $data = new PostulantEnrollmentResource($enrollment);
        
        return response()->json(['data' => $data, 'deposits' => $enrollment->deposits], 200);
    }

    public function getDataCareer($enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with(
                        'convocatory_modality_vacancy',
                    )
                    ->where('id', $enrollment_id)
                    ->first();

        $data = [
            'id' => $enrollment->id,
            'convocatory_modality_id' => $enrollment->convocatory_modality_id,
            'convocatory_modality_vacancy_id' => $enrollment->convocatory_modality_vacancy_id,
            'headquarter_id' => $enrollment->convocatory_modality_vacancy->headquarter_id
        ];
        
        return response()->json($data, 200);
    }

    public function updateCareer(Request $request)
    {

        $enrollment = SimulacrumEnrollment::with('participant.person')->find($request->enrollment_id);

        $person = $enrollment->participant->person;

        $deposit = Deposit::where('document_type_id', $person->document_type_id)
                            ->where('document_number', $person->document_number)
                            ->where('account_id', $request->account_id)
                            ->where('payment_date', $request->payment_date)
                            ->where('movement_number', $request->movement_number)
                            ->first();
        
        $message = '';
        $ok = 1;
        $code = 500;

        if($deposit){
            if($deposit->state == 1){

                DepositSimulacrumEnrollment::create([
                    'deposit_id' => $deposit->id,
                    'enrollment_id' => $enrollment->id,
                ]);
                
                $deposit->user_id = auth()->id();
                $deposit->state = 0;
                $deposit->save();

                $message = "Se agregó con éxito.";
                    
            }else {
                $message = "Este deposito ya fue utilizado.";
                $ok = 0;
            }
        }else{
            $collection = CollectionDetail::where('office_id', Collection::OFFICE_DA)
                                            ->where('account_id', $request->account_id)
                                            ->where('payment_date', $request->payment_date)
                                            ->where('movement_number', $request->movement_number)
                                            ->where('state', '<>', 4)
                                            ->first();
            if($collection){
                if($collection->state == 1){
                    $deposit = Deposit::create([
                        'document_type_id' => $person->document_type_id,
                        'document_number' => $person->document_number,
                        'movement_number' => $collection->movement_number,
                        'payment_date' => $collection->payment_date,
                        'amount_deposited' => $collection->amount_deposited,
                        'payment_concept_id' => 12, //cambio de carrera
                        'account_id' => $collection->account_id,
                        'collection_detail_id' => $collection->id,
                        'user_id' => auth()->id(),
                        'state' => 0,
                        // 'user_id' => auth()->id(),
                    ]);

                    DepositSimulacrumEnrollment::create([
                        'deposit_id' => $deposit->id,
                        'enrollment_id' => $enrollment->id,
                    ]);
    
                    $message = "Se agregó con éxito.";
                    
                } else{
                    $message = "Este deposito ya fue utilizado.";
                    $ok = 0;
                }
            }else {
                $message = "El deposito no existe.";
                $ok = 0;
            }
        }

        if($ok){            
            $enrollment->update(['convocatory_modality_vacancy_id' => $request->convocatory_modality_vacancy_id]);
            $message = "Se actualizó correctamente";
            $code = 200;
        }

        return response()->json(['message' => $message], $code);
    }

    public function getDataEnrollment($enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with(
                        'payment_type',
                        'other_modality',
                        'convocatory_modality',
                        'convocatory_modality.modality',
                        'convocatory_modality_vacancy',
                    )
                    ->where('id', $enrollment_id)
                    ->first();

        $data = [
            'id' => $enrollment->id,
            'university_origin' => $enrollment->convocatory_modality->modality->university_origin,
            'cycle' => $enrollment->cycle,
            'university_type' => $enrollment->university_type,
            'university' => $enrollment->university,
            'convocatory_modality_id' => $enrollment->convocatory_modality_id,
            'payment_type_id' => $enrollment->payment_type_id,
            'convocatory_modality_place_id' => $enrollment->convocatory_modality_place_id,
            'preparation' => $enrollment->preparation,
            'description' => $enrollment->description,
            'headquarter_id' => $enrollment->convocatory_modality_vacancy->headquarter_id,
            'convocatory_modality_vacancy_id' => $enrollment->convocatory_modality_vacancy_id,
        ];
        
        return response()->json($data, 200);
    }

    public function updateEnrollment(Request $request)
    {
        $enrollment = SimulacrumEnrollment::with(
                                        'participant.person',
                                        'convocatory_modality_vacancy',
                                        'deposits',
                                        'deposits.payment_concept'
                                )->find($request->id);

        // return $enrollment;
        $vacancy = [];
        if($request->convocatory_modality_id != $enrollment->convocatory_modality_id){
            $vacancy = ConvocatoryModalityVacancy::where('convocatory_modality_id', $request->convocatory_modality_id)
                                                ->where('headquarter_id', $enrollment->convocatory_modality_vacancy->headquarter_id)
                                                ->where('career_id', $enrollment->convocatory_modality_vacancy->career_id)
                                                ->first();
            if($vacancy){
                //actualizando la modalidad sin cambiar la carrera profesional
                $enrollment->convocatory_modality_vacancy_id = $vacancy->id;
            }else{
                return response()->json(['message' => 'No existe vacante en esta modalidad'], 500);
            }
        }

        if($request->payment_type_id != $enrollment->payment_type_id){

            $convocatory_modality = ConvocatoryModality::find($request->convocatory_modality_id);
                                        
            $payment_type = ModalityPaymentType::with('modality')
                                                ->where('modality_id', $convocatory_modality->modality_id)
                                                ->where('payment_type_id', $request->payment_type_id)
                                                ->first();

            // Verificando al postulante en base de datos peticionarios
            if($payment_type->check_out){
                $petitioner = Petitioner::where('document_type_id', $enrollment->participant->person->document_type_id)
                                        ->where('document_number', $enrollment->participant->person->document_number)
                                        ->where('convocatory_modality_id', $request->convocatory_modality_id)
                                        ->where('payment_type_id', $request->payment_type_id)
                                        ->first();

                if(!$petitioner) return response()->json(['message' => 'Seleccionaste un tipo de pago incorrecto'], 500);
            }

            
            $cmp = ConvocatoryModalityPlace::find($request->convocatory_modality_place_id);
            $deposits = $enrollment->deposits;

            $amountRequired = $payment_type->amount;

            $amountPostulant = 0;
            $requireExtemporaneo = 1;

            foreach($deposits as $d){
                if($d->payment_date < $cmp->start_date_extemporaneous && $requireExtemporaneo) $requireExtemporaneo = 0;
                if($d->payment_concept->type == 1) $amountPostulant += $d->amount_deposited;
            }

            if($cmp->state_extemporaneous && $requireExtemporaneo) $amountRequired += $cmp->amount_extemporaneous;

            if($amountRequired <= $amountPostulant){
                //cambiando el tipo de pago
                $enrollment->payment_type_id = $request->payment_type_id;
            }else{
                return response()->json(['message' => 'Falta S/ ' . number_format($amountRequired - $amountPostulant, 2) . ' para completar el monto requerido (S/ ' . number_format($amountRequired, 2) . ")."], 500);
            }
        }

        // $enrollment->code = Uuid::uuid4()->toString();
        $enrollment->convocatory_modality_place_id = $request->convocatory_modality_place_id;
        $enrollment->preparation = $request->preparation;
        $enrollment->description = $request->description;
        $enrollment->cycle = $request->cycle;
        $enrollment->university_type = $request->university_type;
        $enrollment->university = $request->university;
        $enrollment->save();

        return response()->json(['message' => 'Se actualizó correctamente.'], 200);
    }

    public function getDataPerson($simulacrum_enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with(
                        'participant.person',
                        'participant.person.ubigeo_birth',
                        'participant.person.school',
                        'requirements'
                    )
                    ->where('id', $simulacrum_enrollment_id)
                    ->first();
                
        $data = new ParticipantEnrollmentResource($enrollment);
        
        return response()->json($data, 200);
    }


    public function updatePerson (Request $request){

        DB::beginTransaction();

        try {

            $data = [
                'document_type_id' => $request->document_type_id,
                'document_number' => $request->document_number,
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

            $dataParticipant = [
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
            $participant = Participant::find($request->participant_id);

            if($person->validated == 1){
                $keysToDelete = [
                                'document_type_id',
                                'document_number',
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
            $participant->update($dataParticipant);

            $enrollment = SimulacrumEnrollment::with(['convocatory_modality.convocatory.process'])->find($request->enrollment_id);

            if($request->photo_file){
                $year_study = $enrollment->convocatory_modality->convocatory->process->year_study;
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

    public function getDataDeposits($enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with(
                        [
                            'deposits' => function ($query) {
                                $query->whereNull('deleted_at');
                            },
                            'deposits.account',
                            'deposits.account.paymentEntity',
                            'deposits.payment_concept',
                        ]
                    )
                    ->where('id', $enrollment_id)
                    ->first();
        
        return response()->json($enrollment->deposits, 200);
    }

    public function storeDeposit(Request $request, $enrollment_id)
    {

        $enrollment = SimulacrumEnrollment::with('participant.person')->find($enrollment_id);
        
        $person = $enrollment->participant->person;

        $deposit = Deposit::where('document_type_id', $person->document_type_id)
                            ->where('document_number', $person->document_number)
                            ->where('account_id', $request->account_id)
                            ->where('payment_date', $request->payment_date)
                            ->where('movement_number', $request->movement_number)
                            ->first();

        $message = '';
        $ok = 1;

        if($deposit){
            if($deposit->state == 1){

                DepositSimulacrumEnrollment::create([
                    'deposit_id' => $deposit->id,
                    'enrollment_id' => $enrollment->id,
                ]);
                
                $deposit->state = 0;
                $deposit->save();

                $message = "Se agregó con éxito.";
                    
            }else {
                $message = "Este deposito ya fue utilizado.";
                $ok = 0;
            }
        }else {
            $message = "El deposito no existe.";
            $ok = 0;
        }

        return response()->json(['message' => $message, 'ok' => $ok], 200);
    }

    public function deleteDeposit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 400);

        DB::beginTransaction();

        try {
        
            $de = DepositSimulacrumEnrollment::where('enrollment_id', $request->enrollment_id)
                                    ->where('deposit_id', $request->deposit_id)
                                    ->first();
            $de->reason = $request->reason;
            $de->save();

            $deposit = Deposit::find($request->deposit_id);
            $deposit->state = 1;
            $deposit->save();

            $de->delete();

            DB::commit();

            $enrollment = SimulacrumEnrollment::find($request->enrollment_id);

            return response()->json(["ok" => true, "message" => "Se eliminó con éxito"], 200);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 400);

        DB::beginTransaction();

        try {

            $enrollment = SimulacrumEnrollment::find($request->enrollment_id);
            $enrollment->description = 'Motivo de eliminación: ' . $request->reason;
            $enrollment->save();

            $deposits = $enrollment->deposits;

            foreach($deposits as $d){
                $deposit_enrollment = DepositSimulacrumEnrollment::where('deposit_id', $d->id)
                                                        ->where('enrollment_id', $enrollment->id)
                                                        ->first();
                $deposit_enrollment->reason = $request->reason;
                $deposit_enrollment->save();

                $deposit = Deposit::find($d->id);
                $deposit->state = 1;
                $deposit->save();
                
                $deposit_enrollment->delete();
            }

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
