<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvaluationVariableRequest;
use App\Models\ConvocatoryModality;
use App\Models\EvaluationVariable;
use Illuminate\Http\Request;

class ConvocatorySimulacrumVariableController extends Controller
{
    public function getAllData($simulacrum_id)
    {
        $variables = EvaluationVariable::where('simulacrum_id', $simulacrum_id)->paginate(20);
        return response()->json($variables, 200);
    }

    public function search(Request $request, $simulacrum_id)
    {
        $variables = EvaluationVariable::where('simulacrum_id', $simulacrum_id)
                                ->where('variable', 'LIKE', '%' . $request->fullname . '%')->paginate(20);
        return response()->json($variables, 200);
    }

    public function store(EvaluationVariableRequest $request)
    {
        $request['examen'] = $request->examen ? 1 : 0;
        $variables = EvaluationVariable::create($request->only(['variable', 'description', 'examen', 'simulacrum_id']));
        return response()->json(['data' => $variables, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function update(EvaluationVariableRequest $request, EvaluationVariable $EvaluationVariable)
    {
        $request['examen'] = $request->examen ? 1 : 0;
        $EvaluationVariable->update($request->all(['variable', 'description', 'examen', 'simulacrum_id']));
        return response()->json(['data' => $EvaluationVariable, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy(EvaluationVariable $EvaluationVariable)
    {
        $EvaluationVariable->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
