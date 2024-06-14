<?php

namespace App\Http\Controllers\Cepreunu;

use App\Http\Controllers\Controller;
use App\Http\Resources\CepreunuApplicantResourceCollection;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicantController extends Controller
{
    public function index()
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();

        return view('pages.cepreunu.applicants', compact('convocatory'));
    }

    public function getEnrollments($convocatory_id)
    {
        $enrollments = CepreunuEnrollment::with(
                                        'student.person',
                                        'convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'convocatory_modality_vacancy.convocatory_modality.modality',
                                        'convocatory_modality_vacancy.headquarter',
                                        'convocatory_modality_vacancy.career',
                                        'convocatory_modality_place.exam_place',
                                    )
                                    ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory_id)
                                    ->orderBy('id', 'desc')
                                    ->paginate();

        return new CepreunuApplicantResourceCollection($enrollments);
    }

    public function search(Request $request)
    {
        $convocatory_id = $request->convocatory_id;
        $search = $request->search;
        
        $enrollments = CepreunuEnrollment::with(
                                        'student.person',
                                        'convocatory_modality_vacancy.convocatory_modality.convocatory',
                                        'convocatory_modality_vacancy.convocatory_modality.modality',
                                        'convocatory_modality_vacancy.headquarter',
                                        'convocatory_modality_vacancy.career',
                                        'convocatory_modality_place.exam_place',
                                    )
                                    ->orWhereHas('student.person', function ($query) use ($search) {
                                        $query->where('document_number', 'LIKE', "%{$search}%")
                                            ->orWhere(DB::raw("CONCAT(first_surname, ' ', second_surname, ' ', name)"), 'LIKE', "%{$search}%");
                                    })
                                    ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory_id)
                                    ->orderBy('id', 'desc')
                                    ->paginate();

        return new CepreunuApplicantResourceCollection($enrollments);
    }
}
