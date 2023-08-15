<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\EvaluationVariableRequest;
use App\Models\ConvocatoryModality;
use App\Models\EvaluationVariable;
use Illuminate\Http\Request;

class ConvocatoryModalityVariableController extends Controller
{
    public function getAllData($id)
    {
        $variables = EvaluationVariable::where('convocatory_modality_id', $id)->paginate(20);
        return response()->json($variables, 200);
    }

    public function search(Request $request, $id)
    {
        $variables = EvaluationVariable::where('convocatory_modality_id', $id)
                                ->where('variable', 'LIKE', '%' . $request->fullname . '%')->paginate(20);
        return response()->json($variables, 200);
    }

    public function store(EvaluationVariableRequest $request)
    {
        $request['examen'] = $request->examen ? 1 : 0;
        $variables = EvaluationVariable::create($request->all(['variable', 'description', 'examen', 'convocatory_modality_id']));
        return response()->json(['data' => $variables, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function update(EvaluationVariableRequest $request, EvaluationVariable $EvaluationVariable)
    {
        $request['examen'] = $request->examen ? 1 : 0;
        $EvaluationVariable->update($request->all(['variable', 'description', 'examen', 'convocatory_modality_id']));
        return response()->json(['data' => $EvaluationVariable, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy(EvaluationVariable $EvaluationVariable)
    {
        $EvaluationVariable->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
