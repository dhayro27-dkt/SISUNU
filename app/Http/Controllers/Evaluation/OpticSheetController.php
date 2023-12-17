<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpticSheetRequest;
use App\Models\AnswerSheet;
use App\Models\Area;
use App\Models\CepreunuEnrollment;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\IdentificationSheet;
use App\Models\KeySheet;
use App\Models\OpticSheet;
use App\Models\SimulacrumEnrollment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OpticSheetController extends Controller
{

    public function getAllData($exam_id)
    {
        $optic_sheets = OpticSheet::with(['identification_sheets', 'answer_sheets', 'key_sheets.area'])
                                    ->where('exam_id', $exam_id)->get();

        $exam = Exam::find($exam_id);
        
        if($exam->type === 'admission')
        {
            // Obteniendo los enrollments
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('convocatory_modality_place_id')
                            ->toArray();
            $enrollments = Enrollment::whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)->get();
            
        }else if($exam->type === 'cepreunu')
        {
            // Obteniendo los enrollments
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('convocatory_modality_place_id')
                            ->toArray();

            $enrollments = CepreunuEnrollment::whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)->get();
            
        }else if($exam->type === 'simulacrum')
        {
            // Obteniendo los enrollments
            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('simulacrum_place_id')
                            ->toArray();

            $enrollments = SimulacrumEnrollment::whereIn('simulacrum_place_id', $convocatoryModalityPlaceIds)->get();
            
        }

        $data_answer_sheets = AnswerSheet::where('exam_id', $exam_id)->get();
        $data_identification_sheets = IdentificationSheet::where('exam_id', $exam_id)->get();

        $optic_sheets = $optic_sheets->map(function ($optic_sheet) use($data_identification_sheets, $data_answer_sheets, $enrollments){

            $duplicateIdentification = collect();
            $duplicateExamCode = collect();
            $identification_sheets = $optic_sheet->identification_sheets;
            $answer_sheets = $optic_sheet->answer_sheets;

            if($optic_sheet->type === 'identification'){
                //Obteniendo fichas no identificadas desde las Hojas de Identificación
                $data_identifications = collect($data_answer_sheets)->pluck('identification')->toArray();
                //guardando...
                $optic_sheet->unidentifiedAnswerOrIdentificationSheets = $this->convertToArray($identification_sheets->filter(function ($identification_sheet) use ($data_identifications) {
                    return !in_array($identification_sheet->identification, $data_identifications);
                }));

                //Verificamos fichas no identificadas según el exam_code
                $data_exam_codes = collect($enrollments)->pluck('exam_code')->toArray();
                //guardando...
                $optic_sheet->unidentifiedExamCodeSheets = $this->convertToArray($identification_sheets->filter(function ($identification_sheet) use ($data_exam_codes) {
                    return !in_array($identification_sheet->exam_code, $data_exam_codes);
                }));

                //Obteniendo fichas de identificacion duplicadas por identification
                $data_identification = collect($identification_sheets)->groupBy('identification');
                $duplicateIdentification = $data_identification->filter(function ($di) {
                    return $di->count() > 1;
                });

                //Obteniendo fichas de identificación duplicadas por exam_code
                $data_exam_code = collect($identification_sheets)->groupBy('exam_code');
                $duplicateExamCode = $data_exam_code->filter(function ($dec) {
                    return $dec->count() > 1;
                });
            }else if($optic_sheet->type === 'answer'){
                //Obteniendo fichas no identificadas desde las Hojas de Respuestas
                $data_answers = collect($data_identification_sheets)->pluck('identification')->toArray();
                //guardando...
                $optic_sheet->unidentifiedAnswerOrIdentificationSheets = $this->convertToArray($answer_sheets->filter(function ($answer_sheet) use ($data_answers) {
                    return !in_array($answer_sheet->identification, $data_answers);
                }));
                
                //obteniendo fichas de indentificacion duplicados
                $data_identification = collect($answer_sheets)->groupBy('identification');
                $duplicateIdentification = $data_identification->filter(function ($di) {
                    return $di->count() > 1;
                });
            }else if($optic_sheet->type === 'key'){
                $data_identification = collect($optic_sheet->key_sheets)->groupBy('identification');
                $duplicateIdentification = $data_identification->filter(function ($di) {
                    return $di->count() > 1;
                });
            }

            $optic_sheet->duplicateIdentificationSheets = $duplicateIdentification->flatten();
            $optic_sheet->duplicateExamCodeSheets = $duplicateExamCode->flatten();

            return $optic_sheet;
        });
        
        return response()->json($optic_sheets, 200);
    }

    public function convertToArray($data){
        $arrayOfArrays = [];

        foreach ($data as $sheet) {
            $arrayOfArrays[] = $sheet;
        }

        return $arrayOfArrays;
    }

    public function getFile(OpticSheet $opticSheet){
        $url = $opticSheet->path_file;
        $date = Carbon::parse($opticSheet->exam->exam_date)->format('d-m-Y');
        $exam_place =$opticSheet->exam->exam_place->name;
        
        $name = $opticSheet->description_type . ' - ' . $exam_place .'-'.$date.'.dat';

        return Storage::disk('archivos')->download($url, $name);
    }

    public function store(OpticSheetRequest $request)
    {
        ini_set('max_execution_time', 1000);

        if($request->type === 'identification')
        {
            if($request->hasFile('file')){

                DB::beginTransaction();

                try {
                    $exam_id = $request->exam_id;

                    $file = $request->file('file');
                    $imagePath = $file->getRealPath();

                    $handle = fopen( $imagePath , 'r+');

                    $startString = 40;
                    $tamIdentification = 6;
                    $tamndoc = 8;

                    $data = array(); 
                    $now = Carbon::now();

                    while($dataIdentificacion = fgets($handle)){
                        $identificacion = substr($dataIdentificacion, $startString , $tamIdentification);
                        if($identificacion != "" && $identificacion != " "){
                            $exam_code = substr($dataIdentificacion, $startString + $tamIdentification, $tamndoc);
                            $data[] = array(
                                'data' => $dataIdentificacion,
                                'identification' => $identificacion,
                                'exam_code' => $exam_code,
                                'exam_id' => $exam_id,
                                'user_id' => auth()->id(),
                                'optic_sheet_id' => null,
                                'created_at' => $now,
                                'updated_at' => $now
                            );
                        }
                    }

                    fclose($handle);

                    $optic_sheet = OpticSheet::create([
                        'type' => $request->type,
                        'total' => count($data),
                        'path_file' => $file->store('fichas_opticas', 'archivos'),
                        'exam_id' => $exam_id,
                    ]);

                    foreach ($data as &$record) {
                        $record['optic_sheet_id'] = $optic_sheet->id;
                    }


                    $dataChunks = array_chunk($data, 500);

                    foreach ($dataChunks as $chunk) {
                        IdentificationSheet::insert($chunk);
                    }

                    DB::commit();
                    
                    return response()->json(['message' => 'Se guardó con éxito!']);
                    
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $e;
                }
            }
        }else if($request->type === 'answer')
        {
            if($request->hasFile('file')){

                DB::beginTransaction();

                try {
                    $exam_id = $request->exam_id;

                    $file = $request->file('file');
                    $imagePath = $file->getRealPath();

                    $handle = fopen( $imagePath , 'r+');

                    $startString = 40;
                    $tamIdentification = 6;
                    $tamAnswer = 100;

                    $data = array(); 
                    $now = Carbon::now();

                    while($dataRespuesta = fgets($handle)){
                        $identificacion = substr($dataRespuesta, $startString , $tamIdentification);
                        if($identificacion != "" && $identificacion != " "){
                            $respuesta = substr($dataRespuesta, $startString + $tamIdentification + 1, $tamAnswer);
        
                            $data[] = array(
                                'data' => $dataRespuesta,
                                'identification' => $identificacion,
                                'answer' => $respuesta,
                                'exam_id' => $exam_id,
                                'user_id' => auth()->id(),
                                'optic_sheet_id' => null,
                                'created_at' => $now,
                                'updated_at' => $now
                            );
        
                        }
                    }

                    fclose($handle);

                    $optic_sheet = OpticSheet::create([
                        'type' => $request->type,
                        'total' => count($data),
                        'path_file' => $file->store('fichas_opticas', 'archivos'),
                        'exam_id' => $exam_id,
                    ]);

                    foreach ($data as &$record) {
                        $record['optic_sheet_id'] = $optic_sheet->id;
                    }


                    $dataChunks = array_chunk($data, 500);

                    foreach ($dataChunks as $chunk) {
                        AnswerSheet::insert($chunk);
                    }

                    DB::commit();
                    
                    return response()->json(['message' => 'Se guardó con éxito!']);
                    
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $e;
                }
            }
        }else if($request->type === 'key')
        {
            if($request->hasFile('file')){

                DB::beginTransaction();

                try {
                    $exam_id = $request->exam_id;

                    $file = $request->file('file');
                    $imagePath = $file->getRealPath();

                    $handle = fopen( $imagePath , 'r+');

                    $startString = 40;
                    $startExamType = 46;
                    $tamIdentification = 6;
                    $tamExamType = 1;
                    $tamKey = 100;

                    $data = array(); 
                    $now = Carbon::now();

                    $areas = Area::pluck('id', 'exam_type');

                    while($dataKey = fgets($handle)){

                        $identificacion = substr($dataKey, $startString , $tamIdentification);
                        $exam_type = substr($dataKey, $startExamType, $tamExamType);

                        if($identificacion != "" && $identificacion != " "){
                            $area_id = 0;

                            if (isset($areas[$exam_type])) {
                                $area_id = $areas[$exam_type];
                            }else{
                                return response()->json(['message' => 'El tipo de prueba es incorrecto'], 500);
                            }

                            if($area_id != 0){
                                $clave = substr($dataKey, $startString  + $tamIdentification + $tamExamType, $tamKey);
                                $data[] = array(
                                    'data' => $dataKey,
                                    'identification' => $identificacion,
                                    'answer' => $clave,
                                    'area_id' => $area_id,
                                    'exam_id' => $exam_id,
                                    'user_id' => auth()->id(),
                                    'optic_sheet_id' => null,
                                    'created_at' => $now,
                                    'updated_at' => $now
                                );
                            }
                        }
                    }

                    fclose($handle);

                    $optic_sheet = OpticSheet::create([
                        'type' => $request->type,
                        'total' => count($data),
                        'path_file' => $file->store('fichas_opticas', 'archivos'),
                        'exam_id' => $exam_id,
                    ]);

                    foreach ($data as &$record) {
                        $record['optic_sheet_id'] = $optic_sheet->id;
                    }


                    $dataChunks = array_chunk($data, 500);

                    foreach ($dataChunks as $chunk) {
                        KeySheet::insert($chunk);
                    }

                    DB::commit();
                    
                    return response()->json(['message' => 'Se guardó con éxito!']);
                    
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $e;
                }
            }
        }
    }

    public function destroy(OpticSheet $opticSheet)
    {
        $opticSheet->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}