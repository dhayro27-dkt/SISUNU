<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModalityRequest;
use App\Models\Modality;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ModalityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.modalities.index');
    }

    public function getAllData()
    {
        $modalities = Modality::orderBy('id', 'asc')->paginate(10);
        return response()->json($modalities, 200);
    }

    public function search(Request $request)
    {
        $modalities = Modality::where('name', 'LIKE', '%' . $request->name . '%')->orderBy('id', 'asc')->paginate(10);
        return response()->json($modalities, 200);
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
    public function store(ModalityRequest $request)
    {
        // dd($request->all());
        $request['slug'] = Str::slug($request->abbreviature);
        $modalities = Modality::create($request->all());
        return response()->json(['data' => $modalities, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(ModalityRequest $request, Modality $modality)
    {
        $request['slug'] = Str::slug($request->abbreviature);
        $modality->update($request->all());
        return response()->json(['data' => $modality, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Modality $modality)
    {
        $modality->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
