<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CurricularAreaRequest;
use App\Models\CurricularArea;
use Illuminate\Http\Request;

class CurricularAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.curricular_areas.index');
    }

    public function getAllData()
    {
        $curricularAreas = CurricularArea::paginate();
        return response()->json($curricularAreas, 200);
    }

    public function getDataEnable()
    {
        $curricularAreas = CurricularArea::get();
        return response()->json($curricularAreas, 200);
    }

    public function search(Request $request)
    {
        $curricularAreas = CurricularArea::where('name', 'LIKE', '%' . $request->name . '%')->paginate();
        return response()->json($curricularAreas, 200);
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
    public function store(CurricularAreaRequest $request)
    {
        $validated = $request->safe()->only(['abbreviation', 'name']);
        $curricularArea = CurricularArea::create($validated);
        return response()->json(['data' => $curricularArea, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(CurricularAreaRequest $request, CurricularArea $curricularArea)
    {
        $validated = $request->safe()->only(['name', 'abbreviation', 'state']);
        $curricularArea->update($validated);
        return response()->json(['data' => $curricularArea, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CurricularArea $curricularArea)
    {
        $curricularArea->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
