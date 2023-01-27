<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\NationalityRequest;
use App\Models\Nationality;
use Illuminate\Http\Request;

class NationalityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.nationalities.index');
    }

    public function getAllData()
    {
        $nationalities = Nationality::orderBy('id', 'desc')->paginate(5);
        return response()->json($nationalities, 200);
    }

    public function getDataEnable()
    {
        $nationalities = Nationality::orderBy('id', 'desc')->get();
        return response()->json($nationalities, 200);
    }

    public function search(Request $request)
    {
        $nationalities = Nationality::where('name', 'LIKE', '%' . $request->name . '%')->orderBy('id', 'desc')->paginate(5);
        return response()->json($nationalities, 200);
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
    public function store(NationalityRequest $request)
    {
        $validated = $request->safe()->only(['code', 'name']);
        $nationality = Nationality::create($validated);
        return response()->json(['data' => $nationality, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(NationalityRequest $request, Nationality $nationality)
    {
        $validated = $request->safe()->only(['code', 'name']);
        $nationality->update($validated);
        return response()->json(['data' => $nationality, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Nationality $nationality)
    {
        $nationality->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
