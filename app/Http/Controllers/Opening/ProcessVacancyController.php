<?php

namespace App\Http\Controllers\Opening;

use App\Exports\ProcessVacancy\FormatExport;
use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Headquarter;
use App\Models\Modality;
use App\Models\Process;
use App\Models\ProcessVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ProcessVacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Process $process, $redistributed)
    {
        return view('pages.opening.process_vacancies.index', compact('process', 'redistributed'));
        // if($process->state) return view('pages.opening.process_vacancies.index', compact('process', 'redistributed'));
        // return redirect()->route('processes.index');
    }

    public function vacancies(Process $process, $redistributed){
    	// if($process->state){
            $vacancies = $process->vacancies;
            $id = $process->id;

            $data = $this->getVacanciesProcess($vacancies, $id, $redistributed);

	    	return response()->json($data, 200);

	    // }else{
	    // 	return redirect()->route('processes.index');
	    // }
    }

    public function getModalities($id){
        $modalities = DB::table('process_vacancies as pv')
                            ->selectRaw('distinct(pv.modality_id) as id, m.name')
                            ->join('modalities as m', 'pv.modality_id', '=', 'm.id')
                            ->where('process_id', $id)
                            ->get();
        return $modalities;
    }

    public function getCareers($id){
        $careers = DB::table('process_vacancies as pv')
                            ->selectRaw('distinct(pv.career_id) as id, c.name')
                            ->join('careers as c', 'pv.career_id', '=', 'c.id')
                            ->where('process_id', $id)
                            ->get();
        return $careers;
    }

    public function store(Request $request, Process $process){

        $vacants = $request->vacants;
        $modalities = $request->modalities;
        $headquarters = $request->headquarters;
        $redistributed = $request->redistributed;
        $vacancies = $process->vacancies;
    	
        DB::beginTransaction();

        try {

            foreach ($vacants as $v => $careers) {
                foreach ($careers as $ic => $c) {
                    foreach ($c['modalities'] as $k => $m) {

                        $headquarter_id = $c['headquarter_id'];
                        $career_id = $c['career_id'];
                        $modality_id = $m['id'];
                        $total = $m['total'];

                        $dataVacancy = collect($vacancies)->first(function ($item) use ($headquarter_id, $career_id, $modality_id) {
                            return $item->modality_id == $modality_id &&
                                   $item->career_id == $career_id &&
                                   $item->headquarter_id == $headquarter_id;
                        });

                        if($dataVacancy){

                            $vacancy = $dataVacancy;
                            
                            if($total){

                                // $totalCovered = $vacancy->total - $vacancy->available;
                                // $newAvailable = intval($total) - $totalCovered;

                                // if($newAvailable < 0) {
                                //     DB::rollBack();
                                //     $message = 'Ingresó incorrectamente la vacante de la carrera profesional de ' . $headquarters[$v][$ic]['career_name'] . ' modalidad ' . $modalities[$k]['abbreviature'];
                                //     return response()->json(['message' => $message], 500);
                                // }

                                if($redistributed) $vacancy->redistributed_total = $total;
                                else $vacancy->total = $total;
                                // $vacancy->available = $newAvailable;
                                $vacancy->save();
                            }
                            else if(!$redistributed)
                            {
                                $vacancy->delete();
                            }
                        }else if(!$redistributed && $total){
                            $process->vacancies()->create([
                                'total' => $total,
                                'process_id' => $process->id,
                                'headquarter_id' => $headquarter_id,
                                'career_id' => $career_id,
                                'modality_id' => $modality_id
                            ]);
                        }
                    }
                }
            }

            DB::commit();

    	    return response()->json('Se guardó con éxito!', 200);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Sucedió un error en el servidor: ' . $e->__toString()], 500);
        }
    }

    public function upload(Request $request, $id){
        $file = $request->file('file');
        $redistributed = $request->redistributed;
        $data = $this->getVacanciesProcess([], $id, $redistributed, true, $file);
        return $data;
    }

    public function destroy(Process $process){
    	$process->vacancies()->delete();
    	return response()->json('delete success', 200);
    }

    public function downloadExcel(){
		return Excel::download(new FormatExport, 'format-process.xlsx');
    }

    public function getVacanciesProcess($vacancies, $id, $redistributed = null, $upload = false, $fileUpload = null){
        $modalities = Modality::select('id', 'code', 'name', 'abbreviature')->where('state', 1)->get();
        $headquarters = Headquarter::with(['careers' => function($query){
            $query->where('state', 1);
        }])->withCount(['careers' => function($query){
            $query->where('state', 1);
        }])->where('state', 1)->get();

        $careers = Career::pluck('name', 'id');

        $vacants = array();
        $dataModalities = array();
        $codeModalities = array();
        $codeModalitiesVacancy = array();
        $codeCareersVacancy = array();
        $codeCareers = array();

        foreach ($modalities as $m) {
            $dataModalities[$m->id] = array(
                'id' => $m->id,
                'code' => $m->code,
                'name' => $m->name,
                'abbreviature' => $m->abbreviature,
                'active' => true,
                'total' => 0,
            );
            if(count($vacancies)) $codeModalities[$m->id] = $m->id;
        }

        foreach ($headquarters as $h) {
            $i = 0;
            foreach ($h->careers as $c) {
                if($i === 0) $count = $h->careers_count;
                else $count = 0;

                $vacants[$h->id][$c->pivot->career_id] = [
                    'process_id' => $id,
                    'headquarter_id' => $h->id,
                    'headquarter_name' => $h->name,
                    'career_total' => 0,
                    'careers_count' => $count,
                    'career_id' => $c->pivot->career_id,
                    'career_code' => $c->pivot->code,
                    'career_name' => $careers[$c->pivot->career_id],
                    'active' => true,
                    'modalities' => $dataModalities,
                ];

                $codeCareers[$h->id.$c->pivot->career_id] = $h->id.','.$c->pivot->career_id;

                $i++;
            }
        }
        
        if(count($vacancies)){
            foreach ($vacancies as $v) {
                $totalVacancy = $redistributed ? $v->redistributed_total : $v->total;

                $vacants[$v->headquarter_id][$v->career_id]['modalities'][$v->modality_id]['total'] = $totalVacancy;
                $codeModalitiesVacancy[$v->modality_id] = $v->modality_id;
                $codeCareersVacancy[$v->headquarter_id.$v->career_id] = $v->headquarter_id.','.$v->career_id;
            }

            $dataModalities = $this->updateModality($codeModalities, $codeModalitiesVacancy, $dataModalities);
            $vacants = $this->updateVacants($codeCareers, $codeCareersVacancy, $vacants);

        }elseif($upload){
            $filePath = $fileUpload->getRealPath();

            $file = fopen($filePath, 'r');
            $header = fgetcsv($file);
            $codeCareersVacancy = array();

            while($columns = fgetcsv($file)){
                for ($i=2; $i < count($header); $i++){
                    $h = explode("H",$columns[0])[1];
                    $c = explode("C",$columns[1])[1];
                    $m = explode('M', $header[$i])[1];
                    $vacants[$h][$c]['modalities'][$m]['total'] = $columns[$i];
                    $codeCareersVacancy[$h.$c] = $h.','.$c;
                    $codeModalitiesVacancy[$m] = $m;
                }
            }

            fclose($file);

            $dataModalities = $this->updateModality($codeModalities, $codeModalitiesVacancy, $dataModalities);
            $vacants = $this->updateVacants($codeCareers, $codeCareersVacancy, $vacants);
        }

        $data = array(
            'count_modalities' => count($modalities),
            'modalities' => $dataModalities,
            'vacants' => $vacants
        );

        return $data;
    }

    public function updateModality($codeModalities, $codeModalitiesVacancy, $dataModalities){
        $notModalities = array_diff($codeModalities, $codeModalitiesVacancy);
        foreach($notModalities as $key => $value) {
            $dataModalities[$value]['active'] = false;
        }
        return $dataModalities;
    }

    public function updateVacants($codeCareers, $codeCareersVacancy, $vacants){
        $notCareers = array_diff($codeCareers, $codeCareersVacancy);
        foreach ($notCareers as $key => $value) {
            $hc = explode(',', $value);
            $vacants[$hc[0]][$hc[1]]['active'] = false;
        }
        return $vacants;
    }
}
