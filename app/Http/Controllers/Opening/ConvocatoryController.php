<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvocatoryRequest;
use App\Models\Convocatory;
use App\Models\ConvocatoryModalityPlace;
use App\Models\Process;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ConvocatoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.opening.convocatories.index');
    }

    public function getDataExamPlaces()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $convocatory = Convocatory::where('start_date', '<=', $now)
                                    ->where('end_date', '>=', $now)
                                    ->orderBy('id', 'desc')
                                    ->first();
        
        $examPlaces = [];

        if($convocatory){
            $places = ConvocatoryModalityPlace::with('exam_place')
                                                ->whereRelation('convocatory_modality', 'convocatory_id', $convocatory->id)
                                                ->get();

            $examPlaces = $places->pluck('exam_place')->unique('id')->map(function ($examPlace) {
                return ['id' => $examPlace->id, 'name' => $examPlace->name];
            })
            ->values();
        }
        
        return response()->json(['exam_places' => $examPlaces], 200);
    }

    public function getDataEnable()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $convocatories = Convocatory::with('process', 'convocatory')->where('start_date', '<=', $now)->where('end_date', '>=', $now)->get();

        $data = array();
        foreach($convocatories as $c){
            $data[] = array(
                'id' => $c->id,
                'fullname' => $c->process->name . " - " . $c->name,
                'name' => $c->name,
                'process_id' => $c->process->id,
                'process_name' => $c->process->name
            );
        }
        return response()->json($data, 200);
    }

    public function getDataWithProcess()
    {
        $processes = Process::get();
        $convocatories = [];

        if(isset($processes[3]))
        {
            $process_id = $processes[3]->id;
        
            $convocatories = Convocatory::with('process')
                                        ->whereHas('process', function($q) use($process_id){
                                            $q->where('id', '>=', $process_id);
                                        })
                                        ->orderBy('id', 'desc')
                                        ->get();
        }else{
            $convocatories = Convocatory::with('process')->orderBy('id', 'desc')->get();
        }

        $data = array();
        
        foreach($convocatories as $c) $data[] = array('id' => $c->id, 'name' => $c->name, 'fullname' => $c->process->name . ' - ' . $c->name);
        
        return response()->json($data, 200);
    }

    public function getDataEnableForProcess(Request $request)
    {
        $convocatories = Convocatory::where('process_id', $request->process_id)->get();

        $data = array();
        
        foreach($convocatories as $c) $data[] = array('id' => $c->id, 'name' => $c->name);
        
        return response()->json($data, 200);
    }

    public function getAllData()
    {
        $convocatories = Convocatory::with('process', 'convocatory')->orderBy('id', 'desc')->paginate();

        $convocatory = array();
        if(count($convocatories)){
            if(isset($convocatories[0]) && !$convocatories[0]->state) $convocatory = $convocatories[0];
            if(isset($convocatories[0]) && isset($convocatories[1]) && $convocatories[0]->state && $convocatories[0]->process_id === $convocatories[1]->process_id) $convocatory = $convocatories[1];
        }

        return response()->json(['convocatories' => $convocatories, 'convocatory' => $convocatory], 200);
    }

    public function getPdf(Convocatory $convocatory, $type){
        if($type == 'vacants'){
            $filename = $convocatory->path_resolution_vacants;
            $name = $convocatory->name_resolution_vacants;
        }else if($type == 'cronogram'){
            $filename = $convocatory->path_resolution_cronogram;
            $name = $convocatory->name_resolution_cronogram;
        }else if($type == 'prospect'){
            $filename = $convocatory->path_resolution_prospect;
            $name = $convocatory->name_resolution_prospect;
        }

        $path = Storage::disk('archivos')->path($filename);
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$name.'.pdf"'
        ]);
    }

    public function search(Request $request)
    {
        $convocatories = Convocatory::with('process', 'convocatory')
                                    ->whereHas('process', function($q) use ($request){
                                        $q->where('name', 'LIKE', '%' . $request->name . '%');
                                    })
                                    ->orderBy('id', 'desc')
                                    ->paginate();
        return response()->json($convocatories, 200);
    }

    public function settings($id){
        $convocatory = Convocatory::with('process')->find($id);
        return view('pages.opening.convocatory_settings.index', compact('convocatory'));
    }

    public function simulacrums($id){
        $convocatory = Convocatory::with('process')->find($id);
        return view('pages.opening.convocatory_simulacrums.index', compact('convocatory'));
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
        $file_prospect = $request->file('file_prospect');

        $convocatory = Convocatory::create([
            'name' => $request->name,
            'factor_item' => $request->factor_item,
            'automatic_item' => $request->automatic_item,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'cepreunu_start_date' => $request->cepreunu_start_date,
            'cepreunu_end_date' => $request->cepreunu_end_date,
            'name_resolution_vacants' => $request->name_resolution_vacants,
            'path_resolution_vacants' => $file_vacant->store('convocatorias', 'archivos', ['recursive' => true]),
            'name_resolution_cronogram' => $request->name_resolution_cronogram,
            'path_resolution_cronogram' => $file_cronogram->store('convocatorias', 'archivos', ['recursive' => true]),
            'name_resolution_prospect' => $request->name_resolution_prospect,
            'path_resolution_prospect' => $file_prospect->store('convocatorias', 'archivos', ['recursive' => true]),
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
        $file_prospect = $request->file('file_prospect');

        $data = [
            'name' => $request->name,
            'factor_item' => $request->factor_item,
            'automatic_item' => $request->automatic_item,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'cepreunu_start_date' => $request->cepreunu_start_date,
            'cepreunu_end_date' => $request->cepreunu_end_date,
            'convocatory_id' => $request->convocatory_id,
        ];

        if($request->change_file_vacant == 'true'){
            $data['name_resolution_vacants'] = $request->name_resolution_vacants;
            $data['path_resolution_vacants'] = $file_vacant->store('convocatorias', 'archivos', ['recursive' => true]);
            Storage::disk('archivos')->delete($convocatory->path_resolution_vacants);
        }

        if($request->change_file_cronogram == 'true'){
            $data['name_resolution_cronogram'] = $request->name_resolution_cronogram;
            $data['path_resolution_cronogram'] = $file_cronogram->store('convocatorias', 'archivos', ['recursive' => true]);
            Storage::disk('archivos')->delete($convocatory->path_resolution_vacants);
        }

        if($request->change_file_prospect == 'true'){
            $data['name_resolution_prospect'] = $request->name_resolution_prospect;
            $data['path_resolution_prospect'] = $file_prospect->store('convocatorias', 'archivos', ['recursive' => true]);
            Storage::disk('archivos')->delete($convocatory->path_resolution_vacants);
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
        DB::beginTransaction();
        try {

            $delete = $convocatory->delete();

            if($delete){

                $file = Storage::disk('archivos')->delete($convocatory->path_resolution_vacants);

                if(!$file) throw new Exception("Surgió un problema al momento de eliminar.");

                DB::commit();

                return response()->json(['message' => 'Se eliminó con éxito!'], 200);
            }
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Hubo un error al eliminar el archivo'], 500);
        }
    }
}
