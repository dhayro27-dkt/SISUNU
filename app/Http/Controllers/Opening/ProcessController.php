<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessRequest;
use App\Models\Career;
use App\Models\Process;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.opening.processes.index');
    }

    public function getAllData()
    {
        $processes = Process::paginate(5);
        return response()->json($processes, 200);
    }

    public function getAllDataForSelect()
    {
        $processes = Process::get();
        return response()->json($processes, 200);
    }

    public function getCareerForSimulacrum(Process $process)
    {
        $process_id = $process->id;

        $careers = Career::whereHas('process_vacancies', function ($query) use($process_id) {
                    $query->where('total', '>', 0)
                        ->where('process_id', $process_id);
                })
                ->select('id', 'name')
                ->distinct()
                ->orderBy('id')
                ->get();

        return response()->json($careers, 200);
    }

    public function getDataEnable()
    {
        $date = Carbon::now()->format('Y-m-d');
        $processes = Process::select('id', 'name', 'start_date', 'end_date')->get();

        $data = [];
        foreach($processes as $p){
            if(!$p->state){
                $data[] = [
                    'id' => $p->id,
                    'name' => $p->name
                ];
            }
        }

        return response()->json($data, 200);
    }

    public function getVacantsPdf(Process $process){
        $filename = $process->path_resolution_vacants;
        $path = Storage::disk('archivos')->path($filename);
        $name = $process->name_resolution_vacants;

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$name.'.pdf"'
        ]);
    }

    public function search(Request $request)
    {
        $processes = Process::where('name', 'LIKE', '%' . $request->name . '%')->orderBy('order', 'asc')->paginate(5);
        return response()->json($processes, 200);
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
    public function store(ProcessRequest $request)
    {
        $file = $request->file('file');

        $process = Process::create([
            'name' => $request->name,
            'year_study' => $request->year_study,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'competence_model_id' => $request->competence_model_id,
            'name_resolution_vacants' => $request->name_resolution_vacants,
            'path_resolution_vacants' => $file->store('procesos', 'archivos', ['recursive' => true])
        ]);

        $route = Storage::disk('archivos')->path($process->year_study);
        mkdir($route, 0777, true);
        mkdir($route."/fotos", 0777, true);
        mkdir($route."/fichas", 0777, true);
        mkdir($route."/cepreunu", 0777, true);
        mkdir($route."/cepreunu/fotos", 0777, true);
        mkdir($route."/cepreunu/documentos", 0777, true);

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
    public function update(ProcessRequest $request, Process $process)
    {
        $file = $request->file('file');
        $data = array();

        if($request->change_file == 'true'){
            Storage::disk('archivos')->delete($process->path_resolution_vacants);
            $data = [
                'name' => $request->name,
                'year_study' => $request->year_study,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'competence_model_id' => $request->competence_model_id,
                'name_resolution_vacants' => $request->name_resolution_vacants,
                'path_resolution_vacants' => $file->store('procesos', 'archivos', ['recursive' => true])
            ];
        }else $data = [
                'name' => $request->name,
                'year_study' => $request->year_study,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ];

        $process->update($data);

        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Process $process)
    {
        DB::beginTransaction();
        try {

            $delete = $process->delete();

            if($delete){

                $file = Storage::disk('archivos')->delete($process->path_resolution_vacants);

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
