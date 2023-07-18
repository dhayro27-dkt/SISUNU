<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvaluationFormulaRequest;
use App\Models\EvaluationFormula;
use Illuminate\Http\Request;

class EvaluationFormulaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.evaluation_formulas.index');
    }

    public function getAllData()
    {
        $evaluationFormulas = EvaluationFormula::paginate(5);
        return response()->json($evaluationFormulas, 200);
    }

    public function getDataEnable()
    {
        $evaluationFormulas = EvaluationFormula::where('state', 1)->get();
        return response()->json($evaluationFormulas, 200);
    }

    public function search(Request $request)
    {
        $evaluationFormulas = EvaluationFormula::where('description', 'LIKE', '%' . $request->description . '%')->paginate(5);
        return response()->json($evaluationFormulas, 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EvaluationFormulaRequest $request)
    {
        $evaluationFormulas = EvaluationFormula::create($request->all());
        return response()->json(['data' => $evaluationFormulas, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EvaluationFormulaRequest $request, EvaluationFormula $evaluation_formula)
    {
        $evaluation_formula->update($request->all());
        return response()->json(['data' => $evaluation_formula, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(EvaluationFormula $evaluation_formula)
    {
        $evaluation_formula->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
