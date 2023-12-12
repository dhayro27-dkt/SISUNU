<?php

namespace App\Http\Controllers\Cepreunu;

use App\Exports\Cepreunu\Upload\FormatExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessCepreunuEnrollmentImport;
use App\Models\BulkUpload;
use App\Models\Convocatory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class BulkUploadController extends Controller
{
    public function index(){
        $date = Carbon::now()->format('Y-m-d H:i:s');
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

    public function getFile(BulkUpload $bulkUpload){
        $url = $bulkUpload->file_path;
        return Storage::disk('archivos')->download($url);
    }

    public function store(Request $request){
        ini_set('max_execution_time', 100000);

        $request->validate(
            ['file' => 'required|mimes:xlsx'],
            ['file.required' => 'El :attribute es obligatorio', 'file.mimes' => 'El :attribute debe tener extensión .xlsx'],
            ['file' => 'archivo']
        );
            
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();
        $year_study = $convocatory->process->year_study;

        $url = Storage::disk('archivos')->path($year_study. "/cepreunu");
        if(!file_exists($url)) mkdir($url, 0777, true);

        $url = Storage::disk('archivos')->path($year_study. "/cepreunu/documentos");
        if(!file_exists($url)) mkdir($url, 0777, true);

        $file = $request->file('file');
        $filePath = $file->store($year_study. "/cepreunu/documentos", 'archivos');

        $bulkUpload = BulkUpload::create([
            'file_path' => $filePath,
            'total_data' => '',
            'total_errors' => '',
            'state' => 2,
            'convocatory_id' => $convocatory->id,
            'user_id' => auth()->id(),
        ]);

        ProcessCepreunuEnrollmentImport::dispatch($filePath, $year_study, $convocatory->id, $bulkUpload->id);

        return response()->json(['message' => 'Se subió con éxito el archivo!'], 200);

    }

}
