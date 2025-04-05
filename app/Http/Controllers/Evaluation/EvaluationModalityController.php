<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\CareerHeadquarter;
use App\Models\CepreunuEnrollment;
use App\Models\CertificateModality;
use App\Models\ConvocatoryModality;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\Enrollment;
use App\Models\Factor;
use App\Models\FinalScore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MathParser\StdMathParser;
use MathParser\Interpreting\Evaluator;

class EvaluationModalityController extends Controller
{
    public function index()
    {
        return view('pages.evaluations.modalities.index');
    }

    public function getAllData(Request $request)
    {
        $now = Carbon::now()->format('Y-m-d');
        $modalities = ConvocatoryModality::with('convocatory.process', 'modality', 'evaluation_formula', 'exam_places', 'certificate_modality')
                                        ->withCount('final_scores')
                                        ->where('convocatory_id', $request->convocatory_id)
                                        ->where('exam_date', '<=', $now)
                                        ->orderBy('exam_date', 'desc')
                                        ->get();
        return response()->json($modalities, 200);
    }

    public function getResults($cm_id)
    {
        $results = ConvocatoryModality::with('evaluation_variables')
                                        ->whereHas('final_scores')
                                        ->find($cm_id);
        // return $results;
        $reports = [];
        if($results){

            if(count($results->evaluation_variables) > 1){
                $reports = [
                    [
                        'name' => 'POR CARRERA PROFESIONAL',
                        'url' => route('reports.results.more-variables-career', $cm_id),
                    ],
                    [
                        'name' => 'POR ORDEN DE MÉRITO GENERAL',
                        'url' => route('reports.results.more-variables-order-merit', $cm_id),
                    ],
                    [
                        'name' => 'POR ORDEN ALFABÉTICO',
                        'url' => route('reports.results.more-variables-order-alphabetical', $cm_id),
                    ]
                ];
            }else{
                $reports = [
                    [
                        'name' => 'POR CARRERA PROFESIONAL',
                        'url' => route('reports.results.career', $cm_id),
                    ],
                    [
                        'name' => 'POR ORDEN DE MÉRITO GENERAL',
                        'url' => route('reports.results.order-merit', $cm_id),
                    ],
                    [
                        'name' => 'POR ORDEN ALFABÉTICO',
                        'url' => route('reports.results.order-alphabetical', $cm_id),
                    ]
                ];
            }
        }

        return response()->json(['reports' => $reports], 200);
    }

    public function manage($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality')->find($cm_id);
        return view('pages.evaluations.modalities.manage', compact('convocatory_modality'));
    }

    public function store(Request $request)
    {
        ini_set('max_execution_time', 10000);

        DB::beginTransaction();

        try {

            $this->storeFinalEvaluation($request->convocatory_modality_id);

            DB::commit();
            return response()->json(['message' => 'La evaluación se realizó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function storeEvaluationWithFactor(Request $request)
    {
        ini_set('max_execution_time', 10000);

        DB::beginTransaction();

        try {
            
            $this->deleteEvaluation($request->convocatory_modality_id, false);
            $this->storeFinalEvaluation($request->convocatory_modality_id);

            DB::commit();
            
            return response()->json(['message' => 'La evaluación se realizó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function destroy($cm_id)
    {
        DB::beginTransaction();

        try {

            $this->deleteEvaluation($cm_id, true);

            DB::commit();

            return response()->json(['message' => 'La evaluación se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function deleteEvaluation($cm_id, $deleteFactor)
    {
        DB::beginTransaction();

        try {

            if($deleteFactor) Factor::whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cm_id)->delete();
            CertificateModality::where('convocatory_modality_id', $cm_id)->delete(); //eliminando las constancias generadas
            FinalScore::where('convocatory_modality_id', $cm_id)->delete();
            ConvocatoryModalityVacancy::where('convocatory_modality_id', $cm_id)->update([
                'available' => DB::raw('total'),
                'cover' => 0,
                'tie' => 0,
            ]);

            DB::commit();

            return response()->json(['message' => 'La evaluación se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function storeFinalEvaluation($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('evaluation_formula', 'modality')->find($cm_id);
        $enrollments = $this->getEnrollmentsWithScoreTotal($cm_id, $convocatory_modality);
        $vacancies = ConvocatoryModalityVacancy::where('convocatory_modality_id', $cm_id)->get()->keyBy('id');
        $career_headquarter = CareerHeadquarter::where('state', 1)->get();

        if($convocatory_modality->modality->type === 'admission') {
            $attendances = DB::table('attendances as a')
                            ->select('cmv.id as cmv_id', 'e.id as enrollment_id')
                            ->join('desks as d', 'a.desk_id', '=', 'd.id')
                            ->join('enrollments as e', 'd.enrollment_id', '=', 'e.id')
                            ->join('convocatory_modality_vacancies as cmv', 'e.convocatory_modality_vacancy_id', '=', 'cmv.id')
                            ->where('cmv.convocatory_modality_id', '=', $cm_id)
                            ->pluck('cmv_id', 'enrollment_id');
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $attendances = DB::table('attendances as a')
                            ->select('cmv.id as cmv_id', 'ce.id as enrollment_id')
                            ->join('desks as d', 'a.desk_id', '=', 'd.id')
                            ->join('cepreunu_enrollments as ce', 'd.cepreunu_enrollment_id', '=', 'ce.id')
                            ->join('convocatory_modality_vacancies as cmv', 'ce.convocatory_modality_vacancy_id', '=', 'cmv.id')
                            ->where('cmv.convocatory_modality_id', '=', $cm_id)
                            ->pluck('cmv_id', 'enrollment_id');
        }
            


        $totalAfterScore = 0.00;
        $totalAfterScoreTie = 0.00;

        $finalScore = [];
        $orderMeritByCareer = [];

        foreach($enrollments as $e){
            $total_score = $e->score;
            $total_tie_score = $e->score;
            $state = FinalScore::NOINGRESO;

            // Obteniendo el orden de merito por carrera
            if(!isset($orderMeritByCareer[$e->convocatory_modality_vacancy_id])){
                $orderMeritByCareer[$e->convocatory_modality_vacancy_id] = 0;
            }
            $orderMeritByCareer[$e->convocatory_modality_vacancy_id]++;
            // termino...

            if($total_score && $e->state_evaluation === Enrollment::ELIGIBLE)
            {
                $minimum_score = 0.01;
                
                if($convocatory_modality->admission_type){
                    $career = collect($career_headquarter)->first(function ($item) use ($e) {
                                return $item->headquarter_id == $e->headquarter_id && $item->career_id == $e->career_id;
                            });

                    $minimum_score = $career->minimum_score;
                }

                if($total_score >= $minimum_score){
                    if($vacancies[$e->convocatory_modality_vacancy_id]->available){
                        $totalAfterScore = $total_score;
                        $totalAfterScoreTie = $total_tie_score;
                        $state = 1;

                        $vacancies[$e->convocatory_modality_vacancy_id]->available--;
                        $vacancies[$e->convocatory_modality_vacancy_id]->cover++;
                    }else if($totalAfterScore == $total_score && $totalAfterScoreTie == $total_tie_score){
                        $state = 1;
                        $vacancies[$e->convocatory_modality_vacancy_id]->tie++;
                    }
                }
            }else{
                //Aqui verificar si asistió o nó, dependiendo se mantendrá en estado = 2 (no ingreso) o cambiará a estado = 3 (nsp).
                if($e->state_evaluation === Enrollment::NOELIGIBLE || $e->state_evaluation === Enrollment::WITHDRAWN) $state = FinalScore::NOINGRESO;
                else if(!isset($attendances[$e->id])) $state = FinalScore::NSP;
            }

            $e->state = $state;
            $e->order_merit_career = $orderMeritByCareer[$e->convocatory_modality_vacancy_id];
        }

        $enrollments = $this->getAllOrderMerit($enrollments);
        $now = Carbon::now();
        $finalScore = [];

        foreach($enrollments as $e)
        {
            if($convocatory_modality->modality->type === 'admission') {
                $finalScore[] = [
                    'final_score_value' => $this->encryptScore($e->score),
                    'order_merit_general' => $e->order_merit_general,
                    'order_merit_career' => $e->order_merit_career,
                    'order_merit_area' => $e->order_merit_area,
                    'state_evaluation' => $e->state,
                    'state_regulation' => $e->state === FinalScore::INGRESO ? FinalScore::INGRESO : FinalScore::NOINGRESO,
                    'convocatory_modality_id' => $e->convocatory_modality_id,
                    'enrollment_id' => $e->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }else if($convocatory_modality->modality->type === 'cepreunu'){
                $finalScore[] = [
                    'final_score_value' => $this->encryptScore($e->score),
                    'order_merit_general' => $e->order_merit_general,
                    'order_merit_career' => $e->order_merit_career,
                    'order_merit_area' => $e->order_merit_area,
                    'state_evaluation' => $e->state,
                    'state_regulation' => $e->state === FinalScore::INGRESO ? FinalScore::POSIBLEABANDONO : FinalScore::NOINGRESO,
                    'convocatory_modality_id' => $e->convocatory_modality_id,
                    'cepreunu_enrollment_id' => $e->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

        }

        $dataChunks = array_chunk($finalScore, 1000);

        foreach ($dataChunks as $chunk) {
            FinalScore::insert($chunk);
        }

        foreach($vacancies as $v){
            ConvocatoryModalityVacancy::find($v->id)->update([
                'available' => $v->available,
                'cover' => $v->cover,
                'tie' => $v->tie,
            ]);
        }

    }

    public function getEnrollmentsWithScoreTotal($cm_id, $convocatory_modality)
    {
        $formulaFromDatabase = $convocatory_modality->evaluation_formula;

        if($convocatory_modality->modality->type === 'admission'){
            $enrollments = Enrollment::select('id', 'exam_code', 'convocatory_modality_id', 'convocatory_modality_vacancy_id', 'state_evaluation')
                                    ->with('scores.evaluation_variable', 'convocatory_modality_vacancy.career')
                                    ->withCount('scores')
                                    ->where('state', Enrollment::INSCRITO)
                                    ->where('convocatory_modality_id', $cm_id)
                                    ->get();
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $enrollments = CepreunuEnrollment::select('id', 'exam_code', 'convocatory_modality_vacancy_id', 'state_evaluation')
                                    ->with('scores.evaluation_variable', 'convocatory_modality_vacancy.career', 'convocatory_modality_vacancy.convocatory_modality')
                                    ->withCount('scores')
                                    ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'id', $cm_id)
                                    ->where('state', CepreunuEnrollment::INSCRITO)
                                    ->get();
        }

        $dataFactors = Factor::whereRelation('convocatory_modality_vacancy.convocatory_modality', 'id', $cm_id)->get();
        $factors = [];

        foreach($dataFactors as $df)
        {
            $factors[$df->convocatory_modality_vacancy_id] = [
                'apply_factor' => $df->apply_factor,
                'factor_value' => $df->factor_value
            ];
        }
                                
        $dataEnrollments = [];
        
        foreach($enrollments as $e)
        {
            $cmv_id = $e->convocatory_modality_vacancy_id;
            $score = $this->getFinalScore($e->scores, $formulaFromDatabase, $cmv_id, $factors);

            if($convocatory_modality->modality->type === 'admission') $convocatory_modality_id = $e->convocatory_modality_id;
            else if($convocatory_modality->modality->type === 'cepreunu') $convocatory_modality_id = $e->convocatory_modality_vacancy->convocatory_modality->id;
            
            $dataEnrollments[] = (Object)[
                'id' => $e->id,
                'exam_code' => $e->exam_code,
                'convocatory_modality_id' => $convocatory_modality_id,
                'convocatory_modality_vacancy_id' => $cmv_id,
                'headquarter_id' => $e->convocatory_modality_vacancy->headquarter_id,
                'career_id' => $e->convocatory_modality_vacancy->career_id,
                'area_id' => $e->convocatory_modality_vacancy->career->area_id,
                'state' => 0,
                'state_evaluation' => $e->state_evaluation,
                'score' => $score->score_value,
                'score_tie_variable' => $score->score_tie_variable,
                'order_merit_general' => null,
                'order_merit_career' => null,
                'order_merit_area' => null,
            ];
        }

        usort($dataEnrollments, function($a, $b) {
            return ($a->convocatory_modality_vacancy_id <=> $b->convocatory_modality_vacancy_id) ?: ($b->score <=> $a->score);
        });
        
        return $dataEnrollments;
    }

    public function getFinalScore($scores, $formulaFromDatabase, $cmv_id, $factors){
        $formula = $formulaFromDatabase->formula;
        $score_tie_variable = $formulaFromDatabase->tie_variable;
        $checkScore = true;

        foreach($scores as $s){
            $formula = str_replace($s->evaluation_variable->variable, $s->score_value, $formula);
            if($formulaFromDatabase->tie_variable) $score_tie_variable = str_replace($s->evaluation_variable->variable, $s->score_value, $score_tie_variable);
            
            if($s->evaluation_variable->examen) $checkScore = false;
        }

        $formula = preg_replace('/[A-Za-z]+/', '0', $formula);

        if($formulaFromDatabase->tie_variable) $score_tie_variable = preg_replace('/[A-Za-z]+/', '0', $score_tie_variable);

        $parser = new StdMathParser();
        $AST = $parser->parse($formula);
        $evaluator = new Evaluator();
        $evaluator->setVariables($formula);
        $score_value = $AST->accept($evaluator);

        if(isset($factors[$cmv_id]) && $factors[$cmv_id]['apply_factor']){
            $score_value = $score_value * $factors[$cmv_id]['factor_value'];
        }
        
        if($checkScore) $score_value = 0;

        $score_value = floatval(number_format($score_value, 4));
        $score_tie_variable = floatval(number_format($score_tie_variable));
        
        return (Object)[
            'score_value' => $score_value,
            'score_tie_variable' => $score_tie_variable
        ];
    }

    public function getAllOrderMerit($enrollments)
    {
        $enrollments = $this->getOrderMeritGeneral($enrollments);
        $enrollments = $this->getOrderMeritByArea($enrollments);

        return $enrollments;
    }

    public function getOrderMeritGeneral($enrollments)
    {
        usort($enrollments, function ($a, $b) {
            // Ordenar por "score" de mayor a menor
            return $b->score <=> $a->score;
        });

        $orderMerit = 1;
        foreach ($enrollments as $objeto) {
            $objeto->order_merit_general = $orderMerit;
            $orderMerit++;
        }

        return $enrollments;
    }

    public function getOrderMeritByArea($enrollments)
    {
        usort($enrollments, function ($a, $b) {
            $areaIdComparison = $a->area_id - $b->area_id;

            if ($areaIdComparison === 0) {
                return $b->score <=> $a->score;
            }
        
            return $areaIdComparison;
        });
        
        $orderMerit = [];
        foreach ($enrollments as $e) {

            if(!isset($orderMerit[$e->area_id])){
                $orderMerit[$e->area_id] = 0;
            }

            $orderMerit[$e->area_id]++;

            $e->order_merit_area = $orderMerit[$e->area_id];
        }
        
        return $enrollments;
    }

    public function encryptScore($value)
    {
        return encrypt($value);
    }
}
