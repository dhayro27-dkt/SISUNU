<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvocatoryRequest;
use App\Models\Convocatory;
use Exception;
use Illuminate\Http\Request;

class ExamTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.evaluation.index');
    }

    public function getAllData()
    {
        $convocatories = Convocatory::with('process')->paginate(5);
        return response()->json($convocatories, 200);
    }

    public function getPdf(Convocatory $convocatory, $type){
        if($type){
            $filename = $convocatory->path_resolution_vacants;
            $name = $convocatory->name_resolution_vacants;
        }else{
            $filename = $convocatory->path_resolution_cronogram;
            $name = $convocatory->name_resolution_cronogram;
        }

        $path = storage_path('app').'/'.$filename;
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$name.'.pdf"'
        ]);
    }

    public function search(Request $request)
    {
        $convocatories = Convocatory::where('name', 'LIKE', '%' . $request->name . '%')->orderBy('order', 'asc')->paginate(5);
        return response()->json($convocatories, 200);
    }

    public function settings($id){
        $convocatory = Convocatory::with('process')->find($id);
        return view('pages.opening.convocatory_settings.index', compact('convocatory'));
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
    public function store(ConvocatoryRequest $request)
    {
        // dd($request->all());
        $file_vacant = $request->file('file_vacant');
        $file_cronogram = $request->file('file_cronogram');

        $convocatory = Convocatory::create([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'name_resolution_vacants' => $request->name_resolution_vacants,
            'path_resolution_vacants' => $file_vacant->store('convocatories', 'local'),
            'name_resolution_cronogram' => $request->name_resolution_cronogram,
            'path_resolution_cronogram' => $file_cronogram->store('convocatories', 'local'),
            'process_id' => $request->process_id,
            'convocatory_id' => $request->convocatory_id,
        ]);
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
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
    public function update(ConvocatoryRequest $request, Convocatory $convocatory)
    {
        $file_vacant = $request->file('file_vacant');
        $file_cronogram = $request->file('file_cronogram');

        $data = [
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'convocatory_id' => $request->convocatory_id,
        ];

        if($request->change_file_vacant == 'true'){
            $data['name_resolution_vacants'] = $request->name_resolution_vacants;
            $data['path_resolution_vacants'] = $file_vacant->store('convocatories', 'local');
        }

        if($request->change_file_cronogram == 'true'){
            $data['name_resolution_cronogram'] = $request->name_resolution_cronogram;
            $data['path_resolution_cronogram'] = $file_cronogram->store('convocatories', 'local');
        }

        $convocatory->update($data);

        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Convocatory $convocatory)
    {

    }
}
