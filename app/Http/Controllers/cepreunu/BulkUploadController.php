<?php

namespace App\Http\Controllers\cepreunu;

use App\Exports\Cepreunu\Upload\FormatExport;
use App\Http\Controllers\Controller;
use App\Imports\CepreunuEnrollmentImport;
use App\Jobs\ProcessCepreunuEnrollmentImport;
use App\Models\BulkUpload;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BulkUploadController extends Controller
{
    public function index(){
        $date = Carbon::now()->format('Y-m-d');
        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();
        return view('pages.cepreunu.bulk_upload', compact('convocatory'));
    }

    public function getAllData($convocatory_id)
    {
        $bulkUploads = BulkUpload::with('user', 'convocatory.process')->orderBy('id', 'desc')->paginate();

        return response()->json($bulkUploads, 200);
    }

    public function downloadExcel($convocatory_id){
		return Excel::download(new FormatExport($convocatory_id), 'format-cepreunu.xlsx');
    }

    public function store(Request $request){
        ini_set('max_execution_time', 100000);

        $request->validate(
            ['file' => 'required|mimes:xlsx'],
            ['file.required' => 'El :attribute es obligatorio', 'file.mimes' => 'El :attribute debe tener extensión .xlsx'],
            ['file' => 'archivo']
        );
            
        $date = Carbon::now()->format('Y-m-d');
        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();
        $process_id = $convocatory->process_id;

        $url = Storage::disk('archivos')->path($process_id. "/cepreunu");
        if(!file_exists($url)) mkdir($url, 0777, true);

        $url = Storage::disk('archivos')->path($process_id. "/cepreunu/documentos");
        if(!file_exists($url)) mkdir($url, 0777, true);

        $file = $request->file('file');
        $filePath = $file->store($process_id. "/cepreunu/documentos", 'archivos');

        $bulkUpload = BulkUpload::create([
            'file_path' => $filePath,
            'total_data' => '',
            'total_errors' => '',
            'state' => 2,
            'convocatory_id' => $convocatory->id,
            'user_id' => auth()->id(),
        ]);

        ProcessCepreunuEnrollmentImport::dispatch($filePath, $process_id, $convocatory->id, $bulkUpload->id);

        return response()->json(['message' => 'Se subió con éxito el archivo!'], 200);

        // DB::beginTransaction();

        // $errorFileName = 'cepreunu_' . time() . '.xlsx';
        // $errorFilePath = $process_id . '/cepreunu/documentos/' . $errorFileName;
        // $errorStoragePath = Storage::disk('archivos')->path($errorFilePath);

        // $spreadsheet = IOFactory::load($request->file('file')->getPathname());
        // $sheet = $spreadsheet->getActiveSheet();
        // $totalRows = $sheet->getHighestDataRow() - 1;
            
        // $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        // try{
        //     // $import = new CepreunuEnrollmentImport;
        //     // $import->onlySheets('Worksheet 1', 'Worksheet 3');
            
        //     Excel::import(new CepreunuEnrollmentImport, $request->file('file'));
        //     $writer->save($errorStoragePath);

        //     BulkUpload::create([
        //         'file_path' => $errorFilePath,
        //         'total_data' => $totalRows,
        //         'total_errors' => 0,
        //         'state' => 1,
        //         'convocatory_id' => $convocatory->id,
        //         'user_id' => auth()->id(),
        //     ]);

        //     DB::commit();

        //     return response()->json(['message' => 'Se subió con éxito el archivo!'], 200);

        // } catch (ValidationException $e) {

        //     DB::rollback();
        //     $failures = $e->failures();
        //     $errors = [];
        //     foreach($failures as $failure){
        //         $errors[$failure->row()] = 1;
        //     }

        //     $cellWidth = 80;

        //     $sheet->getColumnDimension('AH')->setWidth($cellWidth);
        //     $sheet->setCellValue('AH1', 'ERRORES DE DATOS');
        //     $sheet->getStyle('AH1:AH1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        //     // Agregar errores a cada fila en la columna Z
        //     foreach ($failures as $failure) {
        //         $errorString = $failure->errors()[0];
        //         $currentCellValue = $sheet->getCell('AH' . $failure->row())->getValue();
        //         $newCellValue = $currentCellValue === '' || $currentCellValue === null? $errorString : $currentCellValue . "; " . $errorString;
        //         $sheet->setCellValue('AH' . $failure->row(), $newCellValue);
        //         $sheet->getStyle('AH' . $failure->row())->getAlignment()->setWrapText(true);
        //         $sheet->getStyle('AH' . $failure->row())->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
        //         $sheet->getStyle('AH' . $failure->row())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        //     }

        //     $writer->save($errorStoragePath);

        //     BulkUpload::create([
        //         'file_path' => $errorFilePath,
        //         'total_data' => $totalRows,
        //         'total_errors' => count($errors),
        //         'state' => 0,
        //         'convocatory_id' => $convocatory->id,
        //         'user_id' => auth()->id(),
        //     ]);

        //     return response()->json(['message' => 'Se subió con éxito el archivo!'], 403);
        // }

    }

}
