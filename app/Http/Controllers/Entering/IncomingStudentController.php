<?php

namespace App\Http\Controllers\Entering;

use App\Http\Controllers\Controller;
use App\Http\Requests\IncomingStudentRequest;
use App\Http\Resources\IncomingStudentResourceCollection;
use App\Models\Enrollment;
use App\Models\FinalScore;
use App\Models\Process;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IncomingStudentController extends Controller
{
    public function index()
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $process = Process::where('start_date', '<=', $date)
                            ->where('end_date', '>=', $date)
                            ->orderBy('id', 'DESC')
                            ->first();
        
        return view('pages.entering.index', compact('process'));
    }

    public function getAllData($process_id)
    {
        $incomingStudents = FinalScore::with(
                                        'enrollment.postulant.person.document_type',
                                        'enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'enrollment.convocatory_modality_vacancy.headquarter',
                                        'enrollment.convocatory_modality_vacancy.career',
                                        'cepreunu_enrollment.student.person.document_type',
                                        'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'cepreunu_enrollment.convocatory_modality_vacancy.headquarter',
                                        'cepreunu_enrollment.convocatory_modality_vacancy.career'
                                    )
                                    ->where(function ($query) use ($process_id) {
                                        $query->whereRelation('enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id)
                                            ->orWhereRelation('cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id);
                                    })
                                    ->where('state_evaluation', FinalScore::INGRESO)
                                    ->orderBy('enrollment_id', 'desc')
                                    ->paginate();

        return new IncomingStudentResourceCollection($incomingStudents);
    }

    public function search(Request $request)
    {
        $process_id = $request->process_id;
        $search = $request->data;
        
        $incomingStudents = FinalScore::with(
            'enrollment.postulant.person.document_type',
            'enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
            'enrollment.convocatory_modality_vacancy.headquarter',
            'enrollment.convocatory_modality_vacancy.career',
            'cepreunu_enrollment.student.person.document_type',
            'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
            'cepreunu_enrollment.convocatory_modality_vacancy.headquarter',
            'cepreunu_enrollment.convocatory_modality_vacancy.career'
        )
        ->where(function ($query) use ($process_id) {
            $query->whereRelation('enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id)
                ->orWhereRelation('cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id);
        })
        ->where('state_evaluation', FinalScore::INGRESO)
        ->where(function ($query) use ($search) {
            $query->where('enrollment_id', 'LIKE', "%{$search}%")
                    ->orWhereHas('enrollment.postulant.person', function ($q) use ($search) {
                        $q->where('document_number', 'LIKE', "%{$search}%")
                            ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('cepreunu_enrollment.student.person', function ($q) use ($search) {
                        $q->where('document_number', 'LIKE', "%{$search}%")
                            ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                    });
            
        })
        ->orderBy('enrollment_id', 'desc')
        ->orderBy('cepreunu_enrollment_id', 'desc')
        ->paginate();

        return new IncomingStudentResourceCollection($incomingStudents);
    
    }

    public function update(IncomingStudentRequest $request)
    {
        $document_file = $request->file('file');

        $finalStore = FinalScore::find($request->fsId);

        $data = [
            'reason' => $request->reason,
            'file' => $document_file->store('ingresantes', 'archivos', ['recursive' => true]),
        ];

        if($finalStore->state_regulation != FinalScore::RENUNCIO && $finalStore->state_regulation != FinalScore::ABANDONO){
            $data['state_regulation'] = $request->state_regulation;
        }
        
        $finalStore->update($data);

        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function showPdf(FinalScore $finalScore)
    {
        $filename = $finalScore->file;

        $path = Storage::disk('archivos')->path($filename);
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="documento.pdf"'
        ]);
    }
}
