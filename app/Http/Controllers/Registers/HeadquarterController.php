<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeadquarterRequest;
use App\Models\Headquarter;
use Illuminate\Http\Request;

class HeadquarterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.headquarters.index');
    }

    public function getAllData()
    {
        $headquarters = Headquarter::paginate(5);
        return response()->json($headquarters, 200);
    }

    public function search(Request $request)
    {
        $headquarters = Headquarter::where('name', 'LIKE', '%' . $request->name . '%')->paginate(5);
        return response()->json($headquarters, 200);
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
    public function store(HeadquarterRequest $request)
    {
        // dd($request->all());
        $headquarters = Headquarter::create($request->all());
        return response()->json(['data' => $headquarters, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(HeadquarterRequest $request, Headquarter $headquarter)
    {
        $headquarter->update([
            'name' => $request->name,
            'state' => $request->state,
        ]);
        return response()->json(['data' => $headquarter, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Headquarter $headquarter)
    {
        $headquarter->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
