<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CareerRequest;
use App\Models\Area;
use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Area $area)
    {
        return view('pages.registers.careers.index', compact('area'));
    }

    public function getAllData(Request $request)
    {
        $careers = Career::where('area_id', $request->area_id)
                                ->paginate(5);
        return response()->json($careers, 200);
    }

    public function search(Request $request)
    {
        $careers = Career::where('area_id', $request->area_id)
                                ->where('name', 'LIKE', '%' . $request->name . '%')
                                ->paginate(5);
        return response()->json($careers, 200);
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
    public function store(CareerRequest $request)
    {
        $areas = Career::create($request->only(['name', 'abbreviature', 'minimum_score']));
        return response()->json(['data' => $areas, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(CareerRequest $request, Career $career)
    {
        $career->update($request->only(['name', 'abbreviature', 'minimum_score']));
        return response()->json(['data' => $career, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Career $career)
    {
        $career->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
