<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\PetitionerRequest;
use App\Models\ConvocatoryModality;
use App\Models\Petitioner;
use Illuminate\Http\Request;

class ConvocatoryModalityPetitionerController extends Controller
{

    public function getAllData(ConvocatoryModality $convocatory_modality)
    {
        $petitioners = Petitioner::with('document_type', 'payment_type')->where('convocatory_modality_id', $convocatory_modality->id)->paginate(10);
        return response()->json($petitioners, 200);
    }

    public function search(Request $request, $id)
    {
        $petitioners = Petitioner::with('document_type', 'payment_type')
                                ->where('convocatory_modality_id', $id)
                                ->where('fullname', 'LIKE', '%' . $request->fullname . '%')->paginate(10);
        return response()->json($petitioners, 200);
    }

    public function store(PetitionerRequest $request)
    {
        $petitioners = Petitioner::create($request->all());
        return response()->json(['data' => $petitioners, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function update(PetitionerRequest $request, Petitioner $petitioner)
    {
        $petitioner->update($request->all());
        return response()->json(['data' => $petitioner, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function destroy(Petitioner $petitioner)
    {
        $petitioner->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
