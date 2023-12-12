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

class EvaluationModalityFactorController extends Controller
{
    public function getAllFactor(Request $request){

        $cm_id = $request->cm_id;

        $factors = Factor::with('convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                            ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'id', $cm_id)->get();

        $dataFactor = [];
        
        $sumTotals = [
            'total' => 0,
            'available' => 0,
            'cover' => 0,
            'tie' => 0,
            'percentage_available' => 0.0,
            'percentage_cover' => 0.0,
        ];

        foreach($factors as $f)
        {
            $dataFactor[] = [
                'total' => $f->vacancy_total,
                'available' => $f->vacancy_available,
                'cover' => $f->vacancy_cover,
                'tie' => $f->vacancy_tie,
                'vacancy_available_percentage' => $f->vacancy_available_percentage,
                'vacancy_cover_percentage' => $f->vacancy_cover_percentage,
                'max_score' => $f->max_score,
                'factor_value' => $f->factor_value,
                'apply_factor' => $f->apply_factor,
                'headquarter_id' => $f->convocatory_modality_vacancy->headquarter_id,
                'headquarter_name' => $f->convocatory_modality_vacancy->headquarter->name,
                'career_id' => $f->convocatory_modality_vacancy->career_id,
                'career_name' => $f->convocatory_modality_vacancy->career->abbreviature,
            ];

            $sumTotals['total'] += $f->vacancy_total;
            $sumTotals['available'] += $f->vacancy_available;
            $sumTotals['cover'] += $f->vacancy_cover;
            $sumTotals['tie'] += $f->vacancy_tie;
        }

        $transformedData = [];

        foreach ($dataFactor as $factor)
        {
            $headquarterId = $factor['headquarter_id'];
            $headquarterName = $factor['headquarter_name'];
            $careerName = $factor['career_name'];
            $total = $factor['total'];
            $available = $factor['available'];
            $cover = $factor['cover'];
            $tie = $factor['tie'];
            $applyFactor = $factor['apply_factor'];
            $maxScore = $factor['max_score'];
            $factorValue = $factor['factor_value'];
            $availablePercentage = $factor['vacancy_available_percentage'];
            $coverPercentage = $factor['vacancy_cover_percentage'];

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
                'apply_factor' => $applyFactor,
                'max_score' => $maxScore,
                'factor_value' => $factorValue,
            ];
        }

        $transformedData = array_values($transformedData);

        if(count($transformedData)){
            $sumTotals['percentage_available'] = $this->getPercentage($sumTotals['available'], $sumTotals['total']);
            $sumTotals['percentage_cover'] = $this->getPercentage($sumTotals['cover'], $sumTotals['total']);
        }

        return response()->json(['factors' => $transformedData, 'totals' => $sumTotals], 200);
    }

    public function getPercentage($part, $total)
    {
        $percentage = ($part / $total) * 100;

        return number_format($percentage, 2);
    }

    public function vacanciesByModalityForInscription($cm_id){
        $modality_vacancies = ConvocatoryModalityVacancy::with('headquarter', 'career')
                                                        ->where('convocatory_modality_id', $cm_id)
                                                        ->orderby('headquarter_id')
                                                        ->orderby('career_id')
                                                        ->get();
        $data = [];
        foreach($modality_vacancies as $mv){
            if($mv->available){
                $data[$mv->headquarter_id]['id'] = $mv->headquarter_id;
                $data[$mv->headquarter_id]['name'] = $mv->headquarter->name;
                $data[$mv->headquarter_id]['careers'][] = array(
                    'id' => $mv->id,
                    'career_id' => $mv->career_id,
                    'name' => $mv->career->name
                );
            }
        }

        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        ini_set('max_execution_time', 10000);

        DB::beginTransaction();

        try {

            $cm_id = $request->cm_id;
            $convocatory_modality_vacancies = ConvocatoryModalityVacancy::with('headquarter', 'career')
                                                                        ->where('convocatory_modality_id', $cm_id)
                                                                        ->get();

            $maxScores = $this->getMaxScoresByCareers($cm_id);

            $now = Carbon::now();

            $dataVacancies = [];

            foreach($convocatory_modality_vacancies as $cmv)
            {
                $cmvId = $cmv->id;
                $total = $cmv->total;
                $available = $cmv->available;
                $cover = $cmv->cover;
                $tie = $cmv->tie;
                $maxScore = isset($maxScores[$cmv->id]) ? $maxScores[$cmv->id] : 0.0;

                $percentageAvailable = ($available / $total) * 100;
                $applyFactor = $percentageAvailable >= 40 && $maxScore > 0;

                $factorValue = null;
                if($applyFactor)
                {
                    $factorEvaluation = 1 + ((100 - $maxScore) / 100);
                    $factorValue = floatval(number_format($factorEvaluation, 4));
                }

                $dataVacancies[] = [
                    'vacancy_total' => $total,
                    'vacancy_available' => $available,
                    'vacancy_cover' => $cover,
                    'vacancy_tie' => $tie,
                    'apply_factor' => $applyFactor,
                    'max_score' => $this->encryptScore($maxScore),
                    'factor_value' => $this->encryptScore($factorValue),
                    'convocatory_modality_vacancy_id' => $cmvId,
                    'created_at' => $now,
                    'updated_at' => $now
                ];
            }

            Factor::insert($dataVacancies);

            $emc = new EvaluationModalityController;
            $emc->deleteEvaluation($cm_id, false);
            $emc->storeFinalEvaluation($cm_id);

            DB::commit();

            return response()->json(['message' => 'Se obtuvo el factor con éxito!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function destroy($cm_id)
    {
        ini_set('max_execution_time', 10000);

        DB::beginTransaction();

        try {

            $emc = new EvaluationModalityController;
            $emc->deleteEvaluation($cm_id, true);
            $emc->storeFinalEvaluation($cm_id);

            DB::commit();
            
            return response()->json(['message' => 'Se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function getMaxScoresByCareers($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('modality')->find($cm_id);

        if($convocatory_modality->modality->type === 'admission'){
            $final_scores = FinalScore::with('enrollment')
                                        ->where('convocatory_modality_id', $cm_id)
                                        ->get();
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $final_scores = FinalScore::with('cepreunu_enrollment')
                                        ->where('convocatory_modality_id', $cm_id)
                                        ->get();
        }

        $scores = [];
        foreach($final_scores as $fs)
        {
            if($convocatory_modality->modality->type === 'admission') $cmv_id = $fs->enrollment->convocatory_modality_vacancy_id;
            else if($convocatory_modality->modality->type === 'cepreunu') $cmv_id = $fs->cepreunu_enrollment->convocatory_modality_vacancy_id;

            $scores[] = [
                'score_value' => $fs->final_score_value,
                'convocatory_modality_id' => $fs->convocatory_modality_id,
                'convocatory_modality_vacancy_id' => $cmv_id,
            ];
        }

        $groupedDataScores = collect($scores)->groupBy('convocatory_modality_vacancy_id');

        $maxScores = [];

        foreach ($groupedDataScores as $vacancyId => $group)
        {
            $maxScore = $group->max('score_value');
            $maxScores[$vacancyId] = $maxScore;
        }

        return $maxScores;
    }

    public function encryptScore($value)
    {
        return encrypt($value);
    }
}
