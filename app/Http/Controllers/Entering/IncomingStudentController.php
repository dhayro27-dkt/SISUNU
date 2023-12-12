<?php

namespace App\Http\Controllers\Entering;

use App\Http\Controllers\Controller;
use App\Http\Resources\IncomingStudentResourceCollection;
use App\Models\FinalScore;
use App\Models\Process;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
                                        'enrollment.person.document_type',
                                        'enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'enrollment.convocatory_modality_vacancy.headquarter',
                                        'enrollment.convocatory_modality_vacancy.career',
                                        'cepreunu_enrollment.person.document_type',
                                        'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'cepreunu_enrollment.convocatory_modality_vacancy.headquarter',
                                        'cepreunu_enrollment.convocatory_modality_vacancy.career'
                                    )
                                    ->where(function ($query) use ($process_id) {
                                        $query->whereRelation('enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id)
                                            ->orWhereRelation('cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id);
                                    })
                                    ->where('state_evaluation', 1)
                                    ->orderBy('enrollment_id', 'desc')
                                    ->paginate();

        return new IncomingStudentResourceCollection($incomingStudents);
    }

    public function search(Request $request)
    {
        $process_id = $request->process_id;
        $search = $request->data;
        
        $incomingStudents = FinalScore::with(
            'enrollment.person.document_type',
            'enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
            'enrollment.convocatory_modality_vacancy.headquarter',
            'enrollment.convocatory_modality_vacancy.career',
            'cepreunu_enrollment.person.document_type',
            'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory',
            'cepreunu_enrollment.convocatory_modality_vacancy.headquarter',
            'cepreunu_enrollment.convocatory_modality_vacancy.career'
        )
        ->where(function ($query) use ($process_id) {
            $query->whereRelation('enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id)
                ->orWhereRelation('cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory', 'process_id', $process_id);
        })
        ->where('state_evaluation', 1)
        ->where(function ($query) use ($search) {
            $query->where('enrollment_id', 'LIKE', "%{$search}%")
                    ->orWhereHas('enrollment.person', function ($q) use ($search) {
                        $q->where('document_number', 'LIKE', "%{$search}%")
                            ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('cepreunu_enrollment.person', function ($q) use ($search) {
                        $q->where('document_number', 'LIKE', "%{$search}%")
                            ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                    });
            
        })
        ->orderBy('enrollment_id', 'desc')
        ->orderBy('cepreunu_enrollment_id', 'desc')
        ->paginate();

        return new IncomingStudentResourceCollection($incomingStudents);
    
    }
}
