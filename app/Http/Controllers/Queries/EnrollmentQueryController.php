<?php

namespace App\Http\Controllers\Queries;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\Enrollment;
use App\Models\Modality;
use App\Models\ModalityEnrollmentMessage;
use App\Models\SimulacrumEnrollment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EnrollmentQueryController extends Controller
{
    public function getData($modality_id, $type)
    {
        $query = ModalityEnrollmentMessage::where('modality_id', $modality_id)->where('type', $type)->first();

        return response()->json(['edit' => $query ? true : false, 'query' => $query], 200);
    }

    public function store(Request $request)
    {
        if($request->id){
            $query = ModalityEnrollmentMessage::find($request->id);
            $query->presentation = $request->presentation;
            $query->closing = $request->closing;
            $query->enrollment_form = $request->enrollment_form;
            $query->prospect = $request->prospect;
            $query->sketch = $request->sketch;
            $query->save();
        }else{
            $query = ModalityEnrollmentMessage::create([
                'presentation' => $request->presentation,
                'closing' => $request->closing,
                'enrollment_form' => $request->enrollment_form,
                'prospect' => $request->prospect,
                'sketch' => $request->sketch,
                'modality_id' => $request->modality_id,
                'type' => $request->type
            ]);
        }

        return response()->json(['message' => 'Se guardó con éxito', 'query' => $query]);
    }
}
