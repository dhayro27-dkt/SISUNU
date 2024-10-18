<?php

namespace App\Http\Controllers\Enrollments;

use App\Http\Controllers\Controller;
use App\Http\Requests\PersonRequest;
use App\Http\Resources\EnrollmentResourceCollection;
use App\Http\Resources\PostulantPersonEnrollmentResource;
use App\Http\Resources\PostulantEnrollmentResource;
use App\Models\Collection;
use App\Models\CollectionDetail;
use App\Models\ConvocatoryModalityPlace;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\Deposit;
use App\Models\DepositEnrollment;
use App\Models\Enrollment;
use App\Models\ModalityPaymentType;
use App\Models\Person;
use App\Models\Petitioner;
use App\Models\Postulant;
use App\Models\Process;
use App\Models\Question;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use setasign\Fpdi\Fpdi;

class PostulantEnrollmentController extends Controller
{
    public function index()
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $process = Process::where('start_date', '<=', $date)->where('end_date', '>=', $date)->orderBy('id', 'DESC')->first();
        return view('pages.enrollments.index', compact('process'));
    }

    public function search(Request $request)
    {
        $process_id = $request->process_id;
        $search = $request->data;
        $exam_place_id = $request->exam_place_id;

        $user = Auth::user();
        if($user->hasAnyRole(['superadmin'])){
            $inscriptions = Enrollment::with(
                                            'postulant.person',
                                            'payment_type',
                                            'other_modality',
                                            'convocatory_modality.convocatory.process',
                                            'convocatory_modality.modality',
                                            'convocatory_modality_vacancy',
                                            'convocatory_modality_vacancy.headquarter',
                                            'convocatory_modality_vacancy.career',
                                            'convocatory_modality_vacancy',
                                            'convocatory_modality_place',
                                            'convocatory_modality_place.place',
                                            'convocatory_modality_place.exam_place',
                                            'deposits',
                                            'requirements'
                                        )
                                        // ->whereRelation('convocatory_modality.convocatory.process', 'id', $process_id)
                                        ->whereHas('convocatory_modality_place', function ($query) use ($exam_place_id) {
                                            $query->where('exam_place_id', 'LIKE', "%{$exam_place_id}%");
                                        })
                                        ->where(function ($query) use ($search, $exam_place_id) {
                                            $query->where('id', 'LIKE', "%{$search}%")
                                            ->orWhereHas('postulant.person', function ($query) use ($search) {
                                                $query->where('document_number', 'LIKE', "%{$search}%")
                                                    ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                            });
                                        })
                                        ->where('inscription_type', Enrollment::INPERSON)
                                        ->orderBy('id', 'desc')
                                        ->paginate();
        }else if($user->hasAnyRole(['admin'])){
            $inscriptions = Enrollment::with('postulant.person',
                                            'payment_type',
                                            'other_modality',
                                            'convocatory_modality.convocatory.process',
                                            'convocatory_modality.modality',
                                            'convocatory_modality_vacancy',
                                            'convocatory_modality_vacancy.headquarter',
                                            'convocatory_modality_vacancy.career',
                                            'convocatory_modality_vacancy',
                                            'convocatory_modality_place',
                                            'convocatory_modality_place.place',
                                            'convocatory_modality_place.exam_place',
                                            'deposits',
                                            'requirements'
                                        )
                                        // ->whereRelation('convocatory_modality.convocatory.process', 'id', $process_id)
                                        ->where(function ($query) use ($search) {
                                            $query->where('id', 'LIKE', "%{$search}%")
                                            ->orWhereHas('postulant.person', function ($query) use ($search) {
                                                $query->where('document_number', 'LIKE', "%{$search}%")
                                                    ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                            });
                                        })
                                        ->where('inscription_type', Enrollment::INPERSON)
                                        ->orderBy('id', 'desc')
                                        ->paginate();
        }else{
            $places = $user->places;

            $inscriptions = Enrollment::with('postulant.person',
                                            'payment_type',
                                            'other_modality',
                                            'convocatory_modality.convocatory.process',
                                            'convocatory_modality.modality',
                                            'convocatory_modality_vacancy',
                                            'convocatory_modality_vacancy.headquarter',
                                            'convocatory_modality_vacancy.career',
                                            'convocatory_modality_vacancy',
                                            'convocatory_modality_place',
                                            'convocatory_modality_place.place',
                                            'convocatory_modality_place.exam_place',
                                            'deposits',
                                            'requirements'
                                        )
                                        // ->whereRelation('convocatory_modality.convocatory.process', 'id', $process_id)
                                        ->where(function ($query) use ($search) {
                                            $query->where('id', 'LIKE', "%{$search}%")
                                            ->orWhereHas('postulant.person', function ($query) use ($search) {
                                                $query->where('document_number', 'LIKE', "%{$search}%")
                                                    ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                            });
                                        })
                                        ->whereHas('convocatory_modality_place', function ($query) use ($places) {
                                            $query->whereIn('place_id', $places->pluck('id'));
                                        })
                                        ->where('inscription_type', Enrollment::INPERSON)
                                        ->orderBy('id', 'desc')
                                        ->paginate();
        }

        return new EnrollmentResourceCollection($inscriptions);
    }

    public function getPersonAnswers($person_id, $answer_type)
    {
        $person = Person::with(['questions', 'questions.alternatives'])->findOrFail($person_id);

        $data = [];

        $uniqueQuestions = Question::whereHas('people', function ($query) use ($person_id, $answer_type) {
                            $query->where('person_id', $person_id)
                                ->where('answer_type', $answer_type);
                        })
                        ->with(['people' => function ($query) use ($person_id, $answer_type) {
                            $query->where('person_id', $person_id)
                                ->where('answer_type', $answer_type);
                        }])
                        ->get()
                        ->unique();

        foreach ($uniqueQuestions as $question) {
            $questionData = [
                'question_id' => $question->id,
                'ask' => $question->ask,
                'answers' => []
            ];
    
            foreach ($question->people as $personQuestion) {
                if ($personQuestion->pivot->answer_type === $answer_type) {
                    $answerData = [
                        'alternative_id' => $personQuestion->pivot->alternative_id,
                        'answer_description' => ($personQuestion->pivot->alternative_id !== null) ? $personQuestion->alternatives->find($personQuestion->pivot->alternative_id)->choice : $personQuestion->pivot->answer_description
                    ];
        
                    $questionData['answers'][] = $answerData;
                }
            }
    
            $data[] = $questionData;
        }

        return $data;
    }

    public function getDataInscriptions($process)
    {
        $user = Auth::user();

        if($user->hasAnyRole(['admin', 'superadmin'])){
            $inscriptions = Enrollment::with(
                                                'postulant.person',
                                                'payment_type',
                                                'other_modality',
                                                'convocatory_modality.convocatory.process',
                                                'convocatory_modality.modality',
                                                'convocatory_modality_vacancy',
                                                'convocatory_modality_vacancy.headquarter',
                                                'convocatory_modality_vacancy.career',
                                                'convocatory_modality_vacancy',
                                                'convocatory_modality_place',
                                                'convocatory_modality_place.place',
                                                'convocatory_modality_place.exam_place',
                                                'deposits',
                                                'requirements',
                                                'user'
                                            )
                                            // ->whereRelation('convocatory_modality.convocatory.process', 'id', $process)
                                            ->where('inscription_type', Enrollment::INPERSON)
                                            ->where('state', Enrollment::INSCRITO)
                                            ->orderBy('id', 'desc')
                                            ->paginate();
        }else{
             $places = $user->places;
             $inscriptions = Enrollment::with(
                                                'postulant.person',
                                                'payment_type',
                                                'other_modality',
                                                'convocatory_modality.convocatory.process',
                                                'convocatory_modality.modality',
                                                'convocatory_modality_vacancy',
                                                'convocatory_modality_vacancy.headquarter',
                                                'convocatory_modality_vacancy.career',
                                                'convocatory_modality_vacancy',
                                                'convocatory_modality_place',
                                                'convocatory_modality_place.place',
                                                'convocatory_modality_place.exam_place',
                                                'deposits',
                                                'requirements',
                                                'user'
                                            )
                                            // ->whereRelation('convocatory_modality.convocatory.process', 'id', $process)
                                            ->where('inscription_type', Enrollment::INPERSON)
                                            ->where('state', Enrollment::INSCRITO)
                                            ->whereHas('convocatory_modality_place', function ($query) use ($places) {
                                                $query->whereIn('place_id', $places->pluck('id'));
                                            })
                                            ->orderBy('id', 'desc')
                                            ->paginate();
        }
        
        return new EnrollmentResourceCollection($inscriptions);
    }

    public function confirm(Request $request)
    {
        $enrollment = Enrollment::find($request->id);
        $enrollment->state = Enrollment::INSCRITO;
        $enrollment->user_id = auth()->id();
        $enrollment->save();

        return response()->json(['message' => 'Se confirmó con éxito!'], 200);
    }

    public function renounce(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file_renounce' => 'required|file|mimes:pdf|max:10240' // Tamaño máximo de 1M en kilobytes (1024 KB)
        ],['file_renounce.required' => 'El archivo debe ser un PDF con un tamaño máximo de 10MB']);

        if ($validator->fails()) return response()->json(['message' => 'El archivo debe ser un PDF con un tamaño máximo de 10MB', 'errors' => $validator->errors()], 422);

        $enrollment_id = $request->enrollment_id;
        $pdfFile = $request->file('file_renounce');

        $enrollment = Enrollment::with('convocatory_modality', 'convocatory_modality.convocatory.process')->find($enrollment_id);

        if($enrollment->file){
            $pdfPath1 = Storage::disk('archivos')->path($enrollment->file);
            $pdfPath2 = $pdfFile->getRealPath();
            $pdf = new Fpdi();
            $this->addPages($pdf, $pdfPath2);
            $this->addPages($pdf, $pdfPath1);
            $pdf->Output($pdfPath1, "F");
        }else{
            $path = $enrollment->convocatory_modality->convocatory->process->year_study . "/fichas/";
            $nameFile = $enrollment->code . ".pdf";

            $outputPdfPath = Storage::disk('archivos')->path($path);
            if (!Storage::exists($outputPdfPath)) Storage::makeDirectory($outputPdfPath);

            Storage::disk('archivos')->putFileAs($path, $pdfFile, $nameFile);

            $enrollment->file = $path . $nameFile;
        }

        $enrollment->state = Enrollment::RENUNCIO;
        $enrollment->save();
        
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
        $enrollment = Enrollment::with('convocatory_modality.convocatory.process')->where('id', $id)->first();

        if(!$enrollment->state) abort(404);
        
        $convocatory = [
            'id' => $enrollment->convocatory_modality->convocatory->id,
            'fullname' => $enrollment->convocatory_modality->convocatory->process->name . " - " . $enrollment->convocatory_modality->convocatory->name
        ];
        $convocatory = collect($convocatory);
        $state = $enrollment->convocatory_modality->state[0]['culminated'] ? 1 : 0;
        
        return view('pages.enrollments.edit', compact('id', 'convocatory', 'state'));
    }

    public function viewEnrollment($id)
    {
        $enrollment = Enrollment::with('convocatory_modality.convocatory.process')->where('id', $id)->first();
        $convocatory = [
            'id' => $enrollment->convocatory_modality->convocatory->id,
            'fullname' => $enrollment->convocatory_modality->convocatory->process->name . " - " . $enrollment->convocatory_modality->convocatory->name
        ];
        $convocatory = collect($convocatory);
        return view('pages.enrollments.show', compact('id', 'convocatory'));
    }

    public function show($enrollment_id)
    {
        $enrollment = Enrollment::with([
                        'postulant.person',
                        'postulant.person.ubigeo_birth',
                        'postulant.person.country_birth',
                        'postulant.person.nationality',
                        'postulant.country_school',
                        'postulant.ubigeo_address',
                        'postulant.school.ubigeo',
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
                        'deposits' => function ($query) {
                            $query->whereNull('deleted_at');
                        },
                        'deposits.account',
                        'deposits.account.paymentEntity',
                        'deposits.payment_concept',
                        'requirements'
                    ])
                    ->where('id', $enrollment_id)
                    ->first();

        $data = new PostulantEnrollmentResource($enrollment);
        
        return response()->json($data, 200);
    }

    public function getDataCareer($enrollment_id)
    {
        $enrollment = Enrollment::with(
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

    public function updateCareer(Request $request){

        $request->validate(
            [
                'convocatory_modality_vacancy_id' => 'required',
            ],
            [
                'convocatory_modality_vacancy_id.required' => 'La carrera profesional es obligatoria.',
            ],
        );

        $enrollment = Enrollment::with('postulant.person')->find($request->enrollment_id);

        $person = $enrollment->postulant->person;

        $deposit = Deposit::where('document_type_id', $person->document_type_id)
                            ->where('document_number', $person->document_number)
                            ->where('account_id', $request->account_id)
                            ->where('payment_date', $request->payment_date)
                            ->where('movement_number', $request->movement_number)
                            ->whereNotNull('payment_concept_id')
                            ->first();
        
        $message = '';
        $ok = 1;
        $code = 500;

        if($deposit){
            if($deposit->state == 1){

                DepositEnrollment::create([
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
                    $depositFather = Deposit::create([
                        'document_type_id' => $person->document_type_id,
                        'document_number' => $person->document_number,
                        'movement_number' => $collection->movement_number,
                        'payment_date' => $collection->payment_date,
                        'amount_deposited' => $collection->amount_deposited,
                        //'payment_concept_id' => 12, //cambio de carrera
                        'account_id' => $collection->account_id,
                        'collection_detail_id' => $collection->id,
                        'user_id' => auth()->id(),
                        'state' => 0,
                        // 'user_id' => auth()->id(),
                    ]);

                    $deposit = Deposit::create([
                        'document_type_id' => $person->document_type_id,
                        'document_number' => $person->document_number,
                        'movement_number' => $collection->movement_number,
                        'payment_date' => $collection->payment_date,
                        'amount_deposited' => $collection->amount_deposited,
                        'payment_concept_id' => 12, //cambio de carrera
                        'account_id' => $collection->account_id,
                        //'collection_detail_id' => $collection->id,
                        'user_id' => auth()->id(),
                        'deposit_id' => $depositFather->id,
                        'state' => 0,
                        // 'user_id' => auth()->id(),
                    ]);

                    DepositEnrollment::create([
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
        $enrollment = Enrollment::with(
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
            'exam_code' => $enrollment->exam_code,
            'modality_id' => $enrollment->convocatory_modality->modality->id,
            'university_origin' => $enrollment->convocatory_modality->modality->university_origin,
            'cycle' => $enrollment->cycle,
            'university_type' => $enrollment->university_type,
            'university' => $enrollment->university,
            'convocatory_modality_id' => $enrollment->convocatory_modality_id,
            'payment_type_id' => $enrollment->payment_type_id,
            'convocatory_modality_place_id' => $enrollment->convocatory_modality_place_id,
            'preparation' => $enrollment->preparation,
            'studied_university' => $enrollment->studied_university,
            'description' => $enrollment->description,
            'headquarter_id' => $enrollment->convocatory_modality_vacancy->headquarter_id,
            'convocatory_modality_vacancy_id' => $enrollment->convocatory_modality_vacancy_id,
        ];
        
        return response()->json($data, 200);
    }

    public function updateEnrollment(Request $request){

        $request->validate(
            [
                'exam_code' => 'required|numeric|digits:8', 
                'modality_id' => 'required',
                'payment_type_id' => 'required',
                'convocatory_modality_place_id' => 'required',
                'preparation' => 'required',
                'studied_university' => 'required',
            ],
            [
                'exam_code.required' => 'El código de examen es obligatorio.', 
                'exam_code.numeric' => 'El código de examen debe ser un número.', 
                'exam_code.digits' => 'El código de examen debe tener sólo 8 dígitos.', 
                'modality_id.required' => 'La modalidad es obligatoria.',
                'payment_type_id.required' => 'EL tipo de pago es obligatorio.',
                'convocatory_modality_place_id.required' => 'el lugar de examen es obligatorio.',
                'preparation.required' => 'La preparación es obligatoria.',
                'studied_university.required' => 'Seleccione una opción',
            ],
        );

        $enrollment = Enrollment::with(
                                        'postulant.person',
                                        'convocatory_modality_vacancy',
                                        'deposits',
                                        'deposits.payment_concept'
                                )->find($request->id);

        // dd($enrollment);

        //VERIFICAR SI HAY VACANTE PARA LA MODALIDAD QUE HA CAMBIADO
        if($request->convocatory_modality_id != $enrollment->convocatory_modality_id){
            $vacancy = ConvocatoryModalityVacancy::where('convocatory_modality_id', $request->convocatory_modality_id)
                                                ->where('headquarter_id', $enrollment->convocatory_modality_vacancy->headquarter_id)
                                                ->where('career_id', $enrollment->convocatory_modality_vacancy->career_id)
                                                ->first();
            if($vacancy) $enrollment->convocatory_modality_vacancy_id = $vacancy->id;
            else return response()->json(['message' => 'No existe vacante en esta modalidad'], 500);
        }
        
        //VERIFICANDO EL TIPO DE PAGO QUE HA CAMBIADO
        if($request->payment_type_id != $enrollment->payment_type_id){
                                        
            $payment_type = ModalityPaymentType::with('modality')
                                                ->where('modality_id', $request->modality_id)
                                                ->where('payment_type_id', $request->payment_type_id)
                                                ->first();

            // Verificando al postulante en base de datos peticionarios
            if($payment_type->check_out){
                $petitioner = Petitioner::where('document_type_id', $enrollment->postulant->person->document_type_id)
                                        ->where('document_number', $enrollment->postulant->person->document_number)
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
        $enrollment->exam_code = $request->exam_code;
        $enrollment->convocatory_modality_id = $request->convocatory_modality_id;
        $enrollment->convocatory_modality_place_id = $request->convocatory_modality_place_id;
        $enrollment->preparation = $request->preparation;
        $enrollment->description = $request->description;
        $enrollment->cycle = $request->cycle;
        $enrollment->studied_university = $request->studied_university;
        $enrollment->university_type = $request->university_type;
        $enrollment->university = $request->university;
        $enrollment->save();

        return response()->json(['message' => 'Se actualizó correctamente.'], 200);
    }

    public function getDataPerson($enrollment_id)
    {
        $enrollment = Enrollment::with(
                        'postulant.person',
                        'postulant.person.ubigeo_birth',
                        'postulant.school',
                        'requirements'
                    )
                    ->where('id', $enrollment_id)
                    ->first();
                
        $data = new PostulantPersonEnrollmentResource($enrollment);
        
        return response()->json($data, 200);
    }

    public function updatePerson (PersonRequest $request){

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

            $dataPostulant = [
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
            $postulant = Postulant::find($request->postulant_id);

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
            $postulant->update($dataPostulant);

            $enrollment_id = $request->enrollment_id;
            $enrollment = Enrollment::with(['convocatory_modality', 'convocatory_modality.convocatory'])->find($enrollment_id);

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
            
            // $document_type_id = $request->document_type_id;
            // $document_number = $request->document_number;

            // if($person->document_type_id != $document_type_id || $person->document_number != $document_number)
            // {
            //     $personOther = Person::where('document_type_id', $document_type_id)
            //                             ->where('document_number', $document_number)
            //                             ->where('id', '<>', $person->id)
            //                             ->first();

            //     if($personOther){
            //         $personOther->update($data);
            //         $enrollment->update(['person_id' => $personOther->id]);
            //         $person->delete();
            //     }
            //     else $person->update(['document_type_id' => $document_type_id, 'document_number' => $document_number]);

            //     $deposit_enrollment = DepositEnrollment::where('enrollment_id', $enrollment_id)->get();
            //     foreach($deposit_enrollment as $de){
            //         $d = Deposit::find($de->deposit_id);
            //         if($d->deposit_id) Deposit::find($d->deposit_id)->update(['document_type_id' => $document_type_id, 'document_number' => $document_number]);
            //         $d->update(['document_type_id' => $document_type_id, 'document_number' => $document_number]);
            //     }
            // }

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
        $enrollment = Enrollment::with(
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
        $enrollment = Enrollment::with('postulant.person')->find($enrollment_id);
        
        $postulant = $enrollment->postulant;
        $person = $postulant->person;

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

                DepositEnrollment::create([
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

    public function deleteDeposit(Request $request){
        $validator = Validator::make($request->all(), [
            'reason' => 'required',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 400);

        DB::beginTransaction();

        try {
        
            $de = DepositEnrollment::where('enrollment_id', $request->enrollment_id)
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

            $enrollment = Enrollment::find($request->enrollment_id);
            $enrollment->description = 'Motivo de eliminación: ' . $request->reason;
            $enrollment->state = 0;
            $enrollment->save();

            $deposits = $enrollment->deposits;

            foreach($deposits as $d){
                $deposit_enrollment = DepositEnrollment::where('deposit_id', $d->id)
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
