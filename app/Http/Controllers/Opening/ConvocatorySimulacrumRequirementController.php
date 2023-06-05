<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvocatorySimulacrumRequirementRequest;
use App\Models\Requirement;
use App\Models\Simulacrum;
use Illuminate\Http\Request;

class ConvocatorySimulacrumRequirementController extends Controller
{

    public function getAllData(Simulacrum $simulacrum)
    {
        $requirements = $simulacrum->requirements()->paginate(20);
        return response()->json($requirements, 200);
    }

    public function getActivedRequirements(Simulacrum $simulacrum){

    	$ids = array();

    	foreach ($simulacrum->requirements as $mr) {
    		$ids[] = $mr->pivot->requirement_id;
    	}

    	$requirements = Requirement::whereNotIn('id', $ids)->select('id','name')->get();
        return response()->json($requirements, 200);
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
    public function store(ConvocatorySimulacrumRequirementRequest $request)
    {
        $requirement_id = $request->requirement_id;
        $simulacrum_id = $request->simulacrum_id;
        $mandatory = $request->mandatory;
        $required_registration = $request->required_registration;

        $simulacrum = Simulacrum::find($simulacrum_id);
        $requirement = Requirement::find($requirement_id);

        $modalities_requirements = $simulacrum->requirements()->save($requirement, ['mandatory' => $mandatory, 'required_registration' => $required_registration]);

        return response()->json(['data' => $modalities_requirements, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function update(ConvocatorySimulacrumRequirementRequest $request, Simulacrum $simulacrum,)
    {
        $requirement_id = $request->requirement_id;
        $state = $request->state;
        $mandatory = $request->mandatory;
        $required_registration = $request->required_registration;

        $requirement = $simulacrum->requirements()->updateExistingPivot($requirement_id, ['required_registration' => $required_registration, 'mandatory' => $mandatory]);
        return response()->json(['data' => $requirement, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Simulacrum $simulacrum, Request $request)
    {
        $simulacrum->requirements()->detach($request->requirement_id);
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
