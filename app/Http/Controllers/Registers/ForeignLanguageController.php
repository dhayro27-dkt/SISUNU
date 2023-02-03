<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Models\ForeignLanguage;
use Illuminate\Http\Request;

class ForeignLanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.foreignLanguages.index');
    }

    public function getAllData()
    {
        $laguages = ForeignLanguage::orderBy('id', 'desc')->paginate(5);
        return response()->json($laguages, 200);
    }

    public function getDataEnable()
    {
        $laguages = ForeignLanguage::orderBy('description')->get();
        return response()->json($laguages, 200);
    }

    public function search(Request $request)
    {
        $laguages = ForeignLanguage::where('description', 'LIKE', '%' . $request->description . '%')->orderBy('id', 'desc')->paginate(5);
        return response()->json($laguages, 200);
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
            ['description' => 'required|unique:foreign_languages'],
            ['description.required' => 'La :attribute es obligatoria', 'description.unique' => 'Esta :attribute ya existe'],
            ['description' => 'descripción']
        );
        $foreignLanguage = ForeignLanguage::create($validateData);
        return response()->json(['data' => $foreignLanguage, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(Request $request, ForeignLanguage $foreignLanguage)
    {
        $validateData = $request->validate(
            ['description' => 'required|unique:foreign_languages,description,' . $foreignLanguage->id],
            ['description.required' => 'La :attribute es obligatoria', 'description.unique' => 'Esta :attribute ya existe'],
            ['description' => 'descripción']
        );
        $foreignLanguage->update($validateData);
        return response()->json(['data' => $foreignLanguage, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ForeignLanguage $foreignLanguage)
    {
        $foreignLanguage->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
