<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class JobController extends Controller
{
    public function index()
    {
        return view('pages.jobs.index');
    }

    public function getAllData()
    {
        $jobs = Job::get();
        $data = [];
        foreach($jobs as $j)
        {
            $payloadData = json_decode($j->payload, true);

            // Obtiene solo los datos más relevantes (ajusta según lo que necesites)
            $simplifiedPayload = [
                'job' => $payloadData['displayName'] ?? null,
                'data' => $payloadData['data'] ?? null,
            ];

            $data[] = [
                'id' => $j->id,
                'queue' => $j->queue,
                'payload' => substr($j->payload, 0, 70) . '...',
                'data_payload' => $simplifiedPayload,
                'attempts' => $j->attempts,
                'reserved_at' => $j->reserved_at,
                'available_at' => $j->available_at,
                'created_at' => Carbon::parse($j->created_at)->format('d/m/Y H:i:s')
            ];
        }

        return response()->json($data, 200);
    }

    // public function store(Request $request)
    // {
    //     try{

    //         Artisan::call('queue:work');
    //         Artisan::output();

    //         return response()->json(['message' => 'Las tareas se ejecutaron con éxito!'], 200);

    //     } catch(Exception $e){
    //         Log::info($e->getMessage());
    //         return response()->json(['message' => 'Hubo un error al momento de ejecutar las tareas'], 500);
    //     }
    // }
}
