<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Services\DniService;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public $dniService;

    public function __construct(DniService $dniService)
    {
        $this->dniService = $dniService;
    }

    public function getPersonByDni($dni){
        $response = $this->dniService->getPersonByDni($dni);
        $statusCode = $response->getStatusCode();
        $exists = false;
        if($statusCode === 200) $exists = true;
        return response()->json(['person' => $response->getData(), 'exists' => $exists], $statusCode);
    }

    public function getDataPersonByDni(Request $request){
        $dni = $request->document_number;
        
        $response = $this->dniService->getPersonByDni($dni);
        $statusCode = $response->getStatusCode();
        $exists = false;
        if(isset($response->getData()->nombres) && $response->getData()->nombres != '' ) $exists = true;
        return response()->json(['person' => $response->getData(), 'exists' => $exists], 200);
    }
}
