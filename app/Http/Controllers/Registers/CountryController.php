<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CountryRequest;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.countries.index');
    }

    public function getAllData()
    {
        $countries = Country::orderBy('id', 'desc')->paginate(5);
        return response()->json($countries, 200);
    }

    public function getDataEnable()
    {
        $countries = Country::orderBy('id', 'desc')->get();
        return response()->json($countries, 200);
    }

    public function search(Request $request)
    {
        $countries = Country::where('name', 'LIKE', '%' . $request->name . '%')->orderBy('id', 'desc')->paginate(5);
        return response()->json($countries, 200);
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
    public function store(CountryRequest $request)
    {
        $validated = $request->safe()->only(['code', 'name']);
        $country = Country::create($validated);
        return response()->json(['data' => $country, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(CountryRequest $request, Country $country)
    {
        $validated = $request->safe()->only(['code', 'name']);
        $country->update($validated);
        return response()->json(['data' => $country, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Country $country)
    {
        $country->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
