<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\ReniecConsultation;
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
        $consultation = $this->getAllDataReniec($dni);
        return response()->json(['person' => $consultation['data'], 'exists' => $consultation['exists']], 200);
    }

    public function getDataPersonByDni(Request $request){
        $dni = $request->document_number;
        $consultation = $this->getAllDataReniec($dni);

        return response()->json(['person' => $consultation['data'], 'exists' => $consultation['exists']], 200);
    }

    public function getAllDataReniec($dni)
    {
        $person = ReniecConsultation::where('dni', $dni)->first();

        $exists = false;

        if($person){
            $data = (Object)[
                'numeroDocumento' => $person->dni,
                'apellidoPaterno' => $person->first_surname,
                'apellidoMaterno' => $person->second_surname,
                'nombres' => $person->name,
            ];
            $exists = true;
        }else{
            $response = $this->dniService->getPersonByDni($dni);
            $statusCode = $response->getStatusCode();
            $exists = false;

            $data = $response->getData();

            if(isset($response->getData()->nombres) && $response->getData()->nombres != '' && $statusCode == 200) {

                ReniecConsultation::create([
                    'dni' => $data->numeroDocumento,
                    'first_surname' => $data->apellidoPaterno,
                    'second_surname' => $data->apellidoMaterno,
                    'name' => $data->nombres,
                ]);

                $exists = true;
            }
        }

        return [
            'data' => $data,
            'exists' => $exists
        ];
    }
}
