<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Requirement;

class RequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.requirements.index');
    }

    public function getAllData()
    {
        $requirements = Requirement::where('type', Requirement::TYPE)->orderBy('id', 'desc')->paginate(10);
        return response()->json($requirements, 200);
    }

    public function search(Request $request)
    {
        $requirements = Requirement::where('type', Requirement::TYPE)
                                    ->where('name', 'LIKE', '%' . $request->name . '%')
                                    ->orderBy('id', 'desc')
                                    ->paginate(10);
                                    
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
    public function store(Request $request)
    {
        $validateData = $request->validate(
            ['name' => 'required|unique:requirements'],
            ['name.required' => 'El :attribute es obligatorio', 'name.unique' => 'Este requisito ya existe'],
            ['name' => 'nombre de un requisito']
        );

        $data = $validateData + ['type' => Requirement::TYPE];

        $requirement = Requirement::create($data);
        return response()->json(['data' => $requirement, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(Request $request, Requirement $requirement)
    {
        $validateData = $request->validate(
            ['name' => 'required|unique:requirements,name,' . $requirement->id],
            ['name.required' => 'El :attribute es obligatorio', 'name.unique' => 'Este requisito ya existe'],
            ['name' => 'nombre de un requisito']
        );
        $requirement->update($validateData);
        return response()->json(['data' => $requirement, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Requirement $requirement)
    {
        $requirement->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
