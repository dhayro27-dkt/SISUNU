<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetenceModelRequest;
use App\Models\CompetenceModel;
use Illuminate\Http\Request;

class CompetenceModelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.competence_models.index');
    }

    public function getAllData()
    {
        $competenceModels = CompetenceModel::paginate();
        return response()->json($competenceModels, 200);
    }

    public function getDataEnable()
    {
        $competenceModels = CompetenceModel::where('state', 1)->get();
        return response()->json($competenceModels, 200);
    }

    public function search(Request $request)
    {
        $competenceModels = CompetenceModel::where('name', 'LIKE', '%' . $request->name . '%')->paginate();
        return response()->json($competenceModels, 200);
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
    public function store(CompetenceModelRequest $request)
    {
        $validated = $request->safe()->only(['abbreviation', 'name']);
        $competenceModel = CompetenceModel::create($validated);
        return response()->json(['data' => $competenceModel, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(CompetenceModelRequest $request, CompetenceModel $competenceModel)
    {
        $validated = $request->safe()->only(['name', 'abbreviation', 'state']);
        $competenceModel->update($validated);
        return response()->json(['data' => $competenceModel, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CompetenceModel $competenceModel)
    {
        $competenceModel->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
