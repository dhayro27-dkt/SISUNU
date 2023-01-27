<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvocatoryModalityRequest;
use App\Http\Resources\ConvocatoryModalityResource;
use App\Models\Convocatory;
use App\Models\ConvocatoryModality;
use App\Models\Modality;
use Illuminate\Http\Request;

class ConvocatoryModalityController extends Controller
{
    public function index($id)
    {
        $convocatory = Convocatory::with('process')->find($id);
        return view('pages.opening.convocatory_modalities.index', compact('convocatory'));
    }

    public function getAllData()
    {
        $modalities = ConvocatoryModality::with('modality', 'places')->get();
        $data = ConvocatoryModalityResource::collection($modalities);
        return response()->json($data, 200);
    }

    public function store(ConvocatoryModalityRequest $request){
        $cm =ConvocatoryModality::create($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function update(ConvocatoryModalityRequest $request, ConvocatoryModality $convocatory_modality){
        $convocatory_modality->update($request->all());
        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }
}
