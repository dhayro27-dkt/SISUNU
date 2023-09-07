<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\Factor;
use App\Models\FinalScore;
use App\Models\ProcessVacancy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationModalityVacancyController extends Controller
{
    public function getAllVacancies(Request $request)
    {
        $cm_id = $request->cm_id;

        $vacancies = ConvocatoryModalityVacancy::with('headquarter', 'career')
                                                ->whereRelation('convocatory_modality', 'id', $cm_id)
                                                ->get();

        $dataVacancy = [];
        
        $sumTotals = [
            'total' => 0,
            'available' => 0,
            'cover' => 0,
            'tie' => 0,
            'percentage_available' => 0.0,
            'percentage_cover' => 0.0,
        ];

        foreach($vacancies as $v)
        {
            $dataVacancy[] = [
                'total' => $v->total,
                'available' => $v->available,
                'cover' => $v->cover,
                'tie' => $v->tie,
                'available_percentage' => $v->available_percentage,
                'cover_percentage' => $v->cover_percentage,
                'headquarter_id' => $v->headquarter_id,
                'headquarter_name' => $v->headquarter->name,
                'career_id' => $v->career_id,
                'career_name' => $v->career->abbreviature,
            ];

            $sumTotals['total'] += $v->total;
            $sumTotals['available'] += $v->available;
            $sumTotals['cover'] += $v->cover;
            $sumTotals['tie'] += $v->tie;
        }

        $transformedData = [];

        foreach ($dataVacancy as $vacancy)
        {
            $headquarterId = $vacancy['headquarter_id'];
            $headquarterName = $vacancy['headquarter_name'];
            $careerName = $vacancy['career_name'];
            $total = $vacancy['total'];
            $available = $vacancy['available'];
            $cover = $vacancy['cover'];
            $tie = $vacancy['tie'];
            $availablePercentage = $vacancy['available_percentage'];
            $coverPercentage = $vacancy['cover_percentage'];

            if (!isset($transformedData[$headquarterId]))
            {
                $transformedData[$headquarterId] = [
                    'headquarter_id' => $headquarterId,
                    'headquarter_name' => $headquarterName,
                    'career_total' => 1,
                    'careers' => [],
                ];
            }

            $transformedData[$headquarterId]['career_total']++;

            $transformedData[$headquarterId]['careers'][] = [
                'career_id' => $careerName,
                'career_name' => $careerName,
                'total' => $total,
                'available' => $available,
                'cover' => $cover,
                'tie' => $tie,
                'available_percentage' => $availablePercentage,
                'cover_percentage' => $coverPercentage,
            ];
        }
        
        $sumTotals['percentage_available'] = $this->getPercentage($sumTotals['available'], $sumTotals['total']);
        $sumTotals['percentage_cover'] = $this->getPercentage($sumTotals['cover'], $sumTotals['total']);

        $transformedData = array_values($transformedData);

        return response()->json(['vacancies' => $transformedData, 'totals' => $sumTotals], 200);
    }

    public function getPercentage($part, $total)
    {
        $percentage = ($part / $total) * 100;

        return number_format($percentage, 2);
    }

}
