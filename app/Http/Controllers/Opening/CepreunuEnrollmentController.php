<?php

namespace App\Http\Controllers\Opening;

use App\Exports\Cepreunu\Upload\FormatExport;
use App\Http\Controllers\Controller;
use App\Imports\CepreunuEnrollmentImport;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class CepreunuEnrollmentController extends Controller
{
    public function index(){
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();
        return view('pages.opening.cepreunu.index', compact('convocatory'));
    }

    public function getAllData($convocatory_id)
    {
        $cepreunuEnrollments = CepreunuEnrollment::with(
                                                        'person',
                                                        'person.document_type',
                                                        'convocatory_modality_place.convocatory_modality.convocatory',
                                                        'convocatory_modality_place.convocatory_modality.modality',
                                                        'convocatory_modality_place',
                                                        'convocatory_modality_place.place',
                                                        'convocatory_modality_vacancy',
                                                        'convocatory_modality_vacancy.headquarter',
                                                        'convocatory_modality_vacancy.career',
                                                    )
                                                    ->whereRelation('convocatory_modality_place.convocatory_modality.convocatory', 'id', $convocatory_id)
                                                    ->paginate(10);
        // $cepreunuEnrollments = DB::table('cepreunu_enrollments as ce')
        //                             ->join('people as p', 'ce.person_id', '=', 'p.id')
        //                             ->join('convocatory_modality_places as cmp', 'ce.convocatory_modality_place_id', '=', 'cmp.id')
        //                             ->join('convocatory_modalities as cm', 'cmp.convocatory_modality_id', '=', 'cm.id')
        //                             ->join('convocatories as c', 'cm.convocatory_id', '=', 'c.id')
        //                             ->join('modalities as m', 'cm.modality_id', '=', 'm.id')
        //                             ->join('convocatory_modality_vacancies as cmv', 'ce.convocatory_modality_vacancy_id', '=', 'cmv.id')
        //                             ->join('headquarters as h', 'cmv.headquarter_id', '=', 'cmv.id')
        //                             ->join('careers as car', 'cmv.career_id', '=', 'car.id')
        //                             ->where('c.id', $convocatory_id)
        //                             ->paginate(20);

        return response()->json($cepreunuEnrollments, 200);
    }

    public function downloadExcel($convocatory_id){
		return Excel::download(new FormatExport($convocatory_id), 'format-cepreunu.xlsx');
    }

    public function store(Request $request, $convocatory_id){
        ini_set('max_execution_time', 100000);

        $request->validate(
            ['file' => 'required|mimes:xlsx'],
            ['file.required' => 'El :attribute es obligatorio', 'file.mimes' => 'El :attribute debe tener extensión .xlsx'],
            ['file' => 'archivo']
        );

        DB::beginTransaction();

        try{
            
            Excel::import(new CepreunuEnrollmentImport, $request->file('file'));
            DB::commit();
            return response()->json('state', 200);

        } catch (ValidationException $e) {

            DB::rollback();
            return $e->failures();
            $failures = $e->failures();
            $errors = [];
            foreach($failures as $failure){
                $errors[] = array(
                    'row' => $failure->row(),
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors(),
                    'values' => $failure->values(),
                );
            }

            return response()->json($errors, 403);
        }

    }

}
