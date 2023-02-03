<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Models\Disability;
use Illuminate\Http\Request;

class DisabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.disabilities.index');
    }

    public function getAllData()
    {
        $disabilities = Disability::orderBy('id', 'desc')->paginate(5);
        return response()->json($disabilities, 200);
    }

    public function getDataEnable(){
        $disabilities = Disability::select('id', 'code', 'description')->get();
        return response()->json($disabilities, 200);
    }

    public function search(Request $request)
    {
        $disabilities = Disability::where('description', 'LIKE', '%' . $request->description . '%')->orderBy('id', 'desc')->paginate(5);
        return response()->json($disabilities, 200);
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
            ['code' => 'required', 'description' => 'required|unique:disabilities'],
            ['code.required' => 'El :attribute es obligatorio', 'description.required' => 'La :attribute es obligatoria', 'description.unique' => 'Esta discapacidad ya existe'],
            ['code' => 'código', 'description' => 'discapacidad']
        );
        $disability = Disability::create($validateData);
        return response()->json(['data' => $disability, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(Request $request, Disability $disability)
    {
        $validateData = $request->validate(
            ['code' => 'required', 'description' => 'required|unique:disabilities,description,' . $disability->id],
            ['code.required' => 'El :attribute es obligatorio', 'description.required' => 'La :attribute es obligatoria', 'description.unique' => 'Esta discapacidad ya existe'],
            ['code' => 'código', 'description' => 'discapacidad']
        );
        $disability->update($validateData);
        return response()->json(['data' => $disability, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Disability $disability)
    {
        $disability->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
