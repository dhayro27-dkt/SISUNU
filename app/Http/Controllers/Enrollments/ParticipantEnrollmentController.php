<?php

namespace App\Http\Controllers\Enrollments;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParticipantRequest;
use App\Http\Resources\ParticipantEnrollmentResource;
use App\Http\Resources\ParticipantPersonEnrollmentResource;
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
use setasign\Fpdi\Fpdi;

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

    public function renounce(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'file_renounce' => 'required|file|mimes:pdf|max:10240' // Tamaño máximo de 1M en kilobytes (1024 KB)
        // ],['file_renounce.required' => 'El archivo debe ser un PDF con un tamaño máximo de 10MB']);

        // if ($validator->fails()) return response()->json(['message' => 'El archivo debe ser un PDF con un tamaño máximo de 10MB', 'errors' => $validator->errors()], 422);

        // $enrollment_id = $request->enrollment_id;
        // $pdfFile = $request->file('file_renounce');

        // $enrollment = SimulacrumEnrollment::with('simulacrum_place.simulacrum.convocatory.process')->find($enrollment_id);

        // if($enrollment->file){
        //     $pdfPath1 = Storage::disk('archivos')->path($enrollment->file);
        //     $pdfPath2 = $pdfFile->getRealPath();
        //     $pdf = new Fpdi();
        //     $this->addPages($pdf, $pdfPath2);
        //     $this->addPages($pdf, $pdfPath1);
        //     $pdf->Output($pdfPath1, "F");
        // }else{
        //     $path = $enrollment->simulacrum_place->simulacrum->convocatory->process->year_study . "/fichas/";
        //     $nameFile = $enrollment->code . ".pdf";

        //     $outputPdfPath = Storage::disk('archivos')->path($path);
        //     if (!Storage::exists($outputPdfPath)) Storage::makeDirectory($outputPdfPath);

        //     Storage::disk('archivos')->putFileAs($path, $pdfFile, $nameFile);

        //     $enrollment->file = $path . $nameFile;
        // }

        // $enrollment->state = SimulacrumEnrollment::RENUNCIO;
        // $enrollment->save();

        $validator = Validator::make($request->all(), [
            'reason' => 'required',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 400);

        DB::beginTransaction();

        try {

            $enrollment_id = $request->enrollment_id;
            $enrollment = SimulacrumEnrollment::find($enrollment_id);
            $enrollment->description = 'Motivo de la renuncia: ' . $request->reason;
            $enrollment->state = SimulacrumEnrollment::RENUNCIO;
            $enrollment->save();

            DB::commit();

            return response()->json(["ok" => true, "message" => "la renuncia se realizó con éxito"], 200);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ], 500);
        }
        
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function addPages(&$pdf, $sourceFile, $startPage = 1, $endPage = null) {
        $pageCount = $pdf->setSourceFile($sourceFile);
        $endPage = $endPage ?? $pageCount;
        for ($pageNumber = $startPage; $pageNumber <= $endPage; $pageNumber++) {
            $tpl = $pdf->importPage($pageNumber);
            $pdf->AddPage();
            $pdf->useTemplate($tpl, ['adjustPageSize' => true]);
        }
    }

    public function edit($id)
    {
        $enrollment = SimulacrumEnrollment::with(
                                                'simulacrum_place.simulacrum.convocatory', 
                                                'simulacrum_place.simulacrum.convocatory.process'
                                            )->where('id', $id)
                                            ->first();

        if(!$enrollment->state) abort(404);
        
        $convocatory = [
            'id' => $enrollment->simulacrum_place->simulacrum->convocatory->id,
            'fullname' => $enrollment->simulacrum_place->simulacrum->convocatory->process->name . " - " . $enrollment->simulacrum_place->simulacrum->convocatory->name,
            'process_id' => $enrollment->simulacrum_place->simulacrum->convocatory->process_id,
            'state' => $enrollment->simulacrum_place->simulacrum->convocatory->state,
        ];
        $convocatory = collect($convocatory);
        return view('pages.simulacrum_enrollments.edit', compact('id', 'convocatory'));
    }

    public function viewEnrollment($id)
    {
        $enrollment = SimulacrumEnrollment::with('simulacrum_place.simulacrum.convocatory.process')->where('id', $id)->first();
        $convocatory = [
            'id' => $enrollment->simulacrum_place->simulacrum->convocatory->id,
            'fullname' => $enrollment->simulacrum_place->simulacrum->convocatory->process->name . " - " . $enrollment->simulacrum_place->simulacrum->convocatory->name
        ];
        $convocatory = collect($convocatory);
        return view('pages.simulacrum_enrollments.show', compact('id', 'convocatory'));
    }

    public function show($enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with([
                            'participant.person',
                            'participant.person.ubigeo_birth',
                            'participant.person.country_birth',
                            'participant.person.nationality',
                            'participant.country_school',
                            'participant.ubigeo_address',
                            'participant.school.ubigeo',
                            'simulacrum_place.exam_place',
                            'deposits' => function ($query) {
                                $query->whereNull('deleted_at');
                            },
                            'deposits.account',
                            'deposits.account.paymentEntity',
                            'deposits.payment_concept',
                        ])
                        ->where('id', $enrollment_id)
                        ->first();

        $data = new ParticipantEnrollmentResource($enrollment);
        
        return response()->json($data, 200);
    }

    public function getDataCareer($enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with('career')
                    ->where('id', $enrollment_id)
                    ->first();

        $data = [
            'id' => $enrollment->id,
            'career_id' => $enrollment->career_id
        ];
        
        return response()->json($data, 200);
    }

    public function updateCareer(Request $request)
    {

        $enrollment = SimulacrumEnrollment::find($request->enrollment_id);
        $enrollment->update(['career_id' => $request->career_id]);
        
        return response()->json(['message' => "Se actualizó correctamente"], 200);
    }

    public function getDataEnrollment($enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with('simulacrum_place')->where('id', $enrollment_id)->first();

        $data = [
            'id' => $enrollment->id,
            'exam_code' => $enrollment->exam_code,
            'career_id' => $enrollment->career_id,
            'simulacrum_id' => $enrollment->simulacrum_place->simulacrum_id,
            'simulacrum_place_id' => $enrollment->simulacrum_place_id,
        ];
        
        return response()->json($data, 200);
    }

    public function updateEnrollment(Request $request)
    {
        $request->validate(
            [
                'exam_code' => 'required|numeric|digits:8', 
                'simulacrum_place_id' => 'required',
            ],
            [
                'exam_code.required' => 'El código de examen es obligatorio.', 
                'exam_code.numeric' => 'El código de examen debe ser un número.', 
                'exam_code.digits' => 'El código de examen debe tener sólo 8 dígitos.', 
                'simulacrum_place_id.required' => 'El lugar de examen es obligatorio.',
            ],
        );

        $enrollment = SimulacrumEnrollment::find($request->id);
        $enrollment->simulacrum_place_id = $request->simulacrum_place_id;
        $enrollment->exam_code = $request->exam_code;
        $enrollment->save();

        return response()->json(['message' => 'Se actualizó correctamente.'], 200);
    }

    public function getDataPerson($simulacrum_enrollment_id)
    {
        $enrollment = SimulacrumEnrollment::with(
                        'participant.person',
                        'participant.person.ubigeo_birth',
                        'participant.school',
                        'requirements'
                    )
                    ->where('id', $simulacrum_enrollment_id)
                    ->first();
                
        $data = new ParticipantPersonEnrollmentResource($enrollment);
        
        return response()->json($data, 200);
    }


    public function updatePerson (ParticipantRequest $request){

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

            $enrollment = SimulacrumEnrollment::with(['simulacrum_place.simulacrum.convocatory.process'])->find($request->enrollment_id);

            if($request->photo_file){
                $year_study = $enrollment->simulacrum_place->simulacrum->convocatory->process->year_study;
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
                            ->where('payment_concept_id', $request->payment_concept_id)
                            ->where('account_id', $request->account_id)
                            ->where('payment_date', $request->payment_date)
                            ->where('movement_number', $request->movement_number)
                            ->where('state', '!=', Deposit::STATELESS)
                            ->first();

        $message = '';
        $ok = 1;

        if($deposit){
            if($deposit->state == Deposit::AVAILABLE){

                DepositSimulacrumEnrollment::create([
                    'deposit_id' => $deposit->id,
                    'simulacrum_enrollment_id' => $enrollment->id,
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
        
            $de = DepositSimulacrumEnrollment::where('simulacrum_enrollment_id', $request->enrollment_id)
                                    ->where('deposit_id', $request->deposit_id)
                                    ->first();
            $de->reason = $request->reason;
            $de->save();

            $deposit = Deposit::find($request->deposit_id);
            $deposit->state = 1;
            $deposit->save();

            $de->delete();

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
                                                        ->where('simulacrum_enrollment_id', $enrollment->id)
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
