<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.places.index');
    }

    public function getAllData()
    {
        $places = Place::orderBy('id', 'desc')->paginate(5);
        return response()->json($places, 200);
    }

    public function getDataEnable(){
        $places = Place::select('id', 'name')->get();
        return response()->json($places, 200);
    }

    public function search(Request $request)
    {
        $places = Place::where('name', 'LIKE', '%' . $request->name . '%')->orderBy('id', 'desc')->paginate(5);
        return response()->json($places, 200);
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
            ['name' => 'required|unique:places'],
            ['name.required' => 'El :attribute es obligatorio', 'name.unique' => 'Este lugar ya existe'],
            ['name' => 'nombre de un lugar']
        );
        $place = Place::create($validateData);
        return response()->json(['data' => $place, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(Request $request, Place $place)
    {
        $validateData = $request->validate(
            ['name' => 'required|unique:places,name,' . $place->id],
            ['name.required' => 'El :attribute es obligatorio', 'name.unique' => 'Este lugar ya existe'],
            ['name' => 'nombre de un lugar']
        );
        $place->update($validateData);
        return response()->json(['data' => $place, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Place $place)
    {
        $place->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
