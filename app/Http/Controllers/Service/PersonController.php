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
        return $response->getData();
    }
}
