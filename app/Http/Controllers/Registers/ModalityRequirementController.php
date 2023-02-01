<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModalityRequirementRequest;
use App\Models\Modality;
use Illuminate\Http\Request;
use App\Models\Requirement;

class ModalityRequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Modality $modality)
    {
        return view('pages.registers.modalities.requirements.index', compact('modality'));
    }

    public function getAllData(Modality $modality)
    {
        $requirements = $modality->requirements()->orderby('order','ASC')->paginate(20);
        return response()->json($requirements, 200);
    }

    public function search(Modality $modality, Request $request)
    {
        $requirements = $modality->requirements()->orderby('order','ASC')->where('name', 'LIKE',"%$request->name%")->paginate(20);
        return response()->json($requirements, 200);
    }

    public function getActivedRequirements(Modality $modality){

    	$ids = array();

    	foreach ($modality->requirements as $mr) {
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
    public function store(ModalityRequirementRequest $request)
    {
        $requirement_id = $request->requirement_id;
        $modality_id = $request->modality_id;
        $mandatory = $request->mandatory;
        $required_registration = $request->required_registration;

        $modality = Modality::find($modality_id);
        $requirement = Requirement::find($requirement_id);

        $quantity = $modality->requirements()->count() + 1;

        $modalities_requirements = $modality->requirements()->save($requirement, ['order' => $quantity, 'mandatory' => $mandatory, 'required_registration' => $required_registration, 'state' => 1]);

        return response()->json(['data' => $modalities_requirements, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(ModalityRequirementRequest $request, Modality $modality,)
    {
        $requirement_id = $request->requirement_id;
        $order = $request->order;
        $state = $request->state;
        $mandatory = $request->mandatory;
        $required_registration = $request->required_registration;

        $requirement = $modality->requirements()->updateExistingPivot($requirement_id, ['order' => $order, 'state' => $state, 'required_registration' => $required_registration, 'mandatory' => $mandatory]);
        return response()->json(['data' => $requirement, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Modality $modality, Request $request)
    {
        $modality->requirements()->detach($request->requirement_id);
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
