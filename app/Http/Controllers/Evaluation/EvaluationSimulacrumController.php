<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Simulacrum;
use App\Models\SimulacrumEnrollment;
use App\Models\SimulacrumFinalScore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MathParser\StdMathParser;
use MathParser\Interpreting\Evaluator;

class EvaluationSimulacrumController extends Controller
{
    public function index()
    {
        return view('pages.evaluations.simulacrums.index');
    }

    public function getAllData()
    {
        $now = Carbon::now()->format('Y-m-d');
        $modalities = Simulacrum::with('convocatory.process', 'evaluation_formula', 'places')
                                        ->where('exam_date', '<=', $now)
                                        ->orderBy('exam_date', 'desc')
                                        ->paginate();
        return response()->json($modalities, 200);
    }

    public function getResults($sId)
    {
        $results = Simulacrum::whereRelation('simulacrum_final_scores', 'simulacrum_id', $sId)->exists();

        $reports = [];
        if($results){
            $reports = [
                [
                    'name' => 'POR ORDEN DE MÉRITO GENERAL',
                    'url' => '/reports/simulacrums/results/' . $sId . '/by-order-merit',
                ],
            ];
        }

        return response()->json(['reports' => $reports], 200);
    }

    public function manage($sId)
    {
        $simulacrum = Simulacrum::with('convocatory.process')->find($sId);
        return view('pages.evaluations.simulacrums.manage', compact('simulacrum'));
    }

    public function store(Request $request)
    {
        ini_set('max_execution_time', 10000);

        DB::beginTransaction();

        try {

            $this->storeFinalEvaluation($request->simulacrum_id);

            DB::commit();
            return response()->json(['message' => 'La evaluación se realizó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function destroy($sId)
    {
        DB::beginTransaction();

        try {

            $this->deleteEvaluation($sId);

            DB::commit();

            return response()->json(['message' => 'La evaluación se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function deleteEvaluation($sId)
    {
        DB::beginTransaction();

        try {
            SimulacrumFinalScore::where('simulacrum_id', $sId)->delete();

            DB::commit();

            return response()->json(['message' => 'La evaluación se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function storeFinalEvaluation($sId)
    {
        $enrollments = $this->getEnrollmentsWithScoreTotal($sId);
        $careers = Career::get();

        $simulacrum = Simulacrum::find($sId);

        $attendances = DB::table('attendances as a')
                            ->select('sp.id as sp_id', 'se.id as enrollment_id')
                            ->join('desks as d', 'a.desk_id', '=', 'd.id')
                            ->join('simulacrum_enrollments as se', 'd.simulacrum_enrollment_id', '=', 'se.id')
                            ->join('simulacrum_places as sp', 'se.simulacrum_place_id', '=', 'sp.id')
                            ->where('sp.simulacrum_id', '=', $sId)
                            ->pluck('sp_id', 'enrollment_id');

        $totalAfterScore = 0.00;
        $totalAfterScoreTie = 0.00;

        $finalScore = [];

        foreach($enrollments as $e){
            $total_score = $e->score;
            $total_tie_score = $e->score_tie_variable;
            $state = 2;

            if($total_score){

                $minimum_score = 0.01;
                
                if($simulacrum->minimum_score){
                    $career = collect($careers)->first(function ($item) use ($e) {
                        return $item->id == $e->career_id;
                    });

                    $minimum_score = $career->minimum_score;
                }

                if($total_score >= $minimum_score){
                    if($simulacrum->beneficiaries){
                        $totalAfterScore = $total_score;
                        $totalAfterScoreTie = $total_tie_score;
                        $state = 1;

                        $simulacrum->beneficiaries--;
                    }else if($totalAfterScore == $total_score && $totalAfterScoreTie == $total_tie_score){
                        $state = 1;
                    }
                }
            }else{
                //Aqui verificar si asistió o nó, dependiendo se mantendrá en estado = 2 o cambiará a estado = 3
                if(isset($attendances[$e->id])) $state = 3;
            }

            $e->state = $state;
        }

        $enrollments = $this->getAllOrderMerit($enrollments);
        $now = Carbon::now();
        $finalScore = [];

        foreach($enrollments as $e)
        {
            $finalScore[] = [
                'final_score_value' => $this->encryptScore($e->score),
                'order_merit_general' => $e->order_merit_general,
                'state_evaluation' => $e->state,
                'simulacrum_id' => $e->simulacrum_id,
                'simulacrum_enrollment_id' => $e->id,
                'created_at' => $now,
                'updated_at' => $now,
            ];

        }

        $dataChunks = array_chunk($finalScore, 1000);

        foreach ($dataChunks as $chunk) {
            SimulacrumFinalScore::insert($chunk);
        }

    }

    public function getEnrollmentsWithScoreTotal($sId)
    {
        $simulacrum = Simulacrum::with('evaluation_formula')->find($sId);
        $formulaFromDatabase = $simulacrum->evaluation_formula;

        $enrollments = SimulacrumEnrollment::select('id', 'exam_code', 'career_id', 'simulacrum_place_id')
                                ->with('scores.evaluation_variable', 'career', 'simulacrum_place.simulacrum')
                                ->withCount('scores')
                                ->whereRelation('simulacrum_place.simulacrum', 'id', $sId)
                                ->where('state', 1)
                                ->get();
                                
        $dataEnrollments = [];
        
        foreach($enrollments as $e)
        {
            $score = $this->getFinalScore($e->scores, $formulaFromDatabase);
 
            $dataEnrollments[] = (Object)[
                'id' => $e->id,
                'exam_code' => $e->exam_code,
                'simulacrum_id' => $sId,
                'career_id' => $e->career_id,
                'area_id' => $e->career->area_id,
                'state' => 0,
                'score' => $score->score_value,
                'score_tie_variable' => $score->score_tie_variable,
                'order_merit_general' => null,
            ];
        }

        usort($dataEnrollments, function($a, $b) {
            return $b->score <=> $a->score;
        });
        
        return $dataEnrollments;
    }

    public function getFinalScore($scores, $formulaFromDatabase){
        $formula = $formulaFromDatabase->formula;
        $score_tie_variable = $formulaFromDatabase->tie_variable;

        foreach($scores as $s){
            $formula = str_replace($s->evaluation_variable->variable, $s->score_value, $formula);
            if($formulaFromDatabase->tie_variable) $score_tie_variable = str_replace($s->evaluation_variable->variable, $s->score_value, $score_tie_variable);
        }

        $formula = preg_replace('/[A-Za-z]+/', '0', $formula);

        if($formulaFromDatabase->tie_variable) $score_tie_variable = preg_replace('/[A-Za-z]+/', '0', $score_tie_variable);
        $score_tie_variable = floatval(number_format($score_tie_variable));

        $parser = new StdMathParser();
        $AST = $parser->parse($formula);
        $evaluator = new Evaluator();
        $evaluator->setVariables($formula);
        $score_value = $AST->accept($evaluator);

        $score_value = floatval(number_format($score_value, 4));
        
        return (Object)[
            'score_value' => $score_value,
            'score_tie_variable' => $score_tie_variable
        ];
    }

    public function getAllOrderMerit($enrollments)
    {
        $enrollments = $this->getOrderMeritGeneral($enrollments);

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

    public function encryptScore($value)
    {
        return encrypt($value);
    }
}
