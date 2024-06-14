<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssistanceEnrollmentResource;
use App\Models\Attendance;
use App\Models\Desk;
use App\Models\Exam;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;

class AssistControlController extends Controller
{
    public function getData(Request $request)
    {
        $exam = Exam::where('code', $request->codeExam)->first();

        if($exam->state_attendance === 0) return response()->json(['state' => 0], 422);
        if($exam->state_attendance === 2) return response()->json(['state' => 1], 422);
        
        $attendaces = Attendance::with('desk.enrollment.postulant.person', 'desk.cepreunu_enrollment.student.person', 'desk.simulacrum_enrollment.participant.person')
                                ->where('exam_id', $exam->id)
                                ->orderBy('id', 'desc')
                                ->limit(2)
                                ->get();

        $data = [];

        foreach($attendaces as $a){
            if(isset($a->desk->simulacrum_enrollment)){
                $enrollment = $a->desk->simulacrum_enrollment;
                $person = $enrollment->participant->person;
            }else{
                if(isset($a->desk->cepreunu_enrollment)){
                    $enrollment = $a->desk->cepreunu_enrollment;
                    $person = $enrollment->student->person;
                }else{
                    $enrollment = $a->desk->enrollment;
                    $person = $enrollment->postulant->person;
                }
            }

            
            
            $data[] = [
                'id' => $enrollment->id,
                'exam_code' => $enrollment->exam_code,
                'photo_src' => $person->photo_src ? '/api/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
                'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
                'pavilion' => $a->desk->classroom->floor->pavilion->number,
                'floor' => $a->desk->classroom->floor->number,
                'classroom' => $a->desk->classroom->number,
                'desk' => $a->desk->number,
                'entry_datetime' => $a->entry_datetime
            ];
        }

        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        $exam = Exam::where('code', $request->codeExam)->first();

        if(!$exam->state_attendance) abort(404);

        if($exam->type === 'admission'){
            $assist = Attendance::whereRelation('desk.enrollment', 'exam_code', $request->code)
                            ->where('exam_id', $exam->id)
                            ->first();
        }else if($exam->type === 'cepreunu'){
            $assist = Attendance::whereRelation('desk.cepreunu_enrollment', 'exam_code', $request->code)
                                ->where('exam_id', $exam->id)
                                ->first();
        }else if($exam->type === 'simulacrum'){
            $assist = Attendance::whereRelation('desk.simulacrum_enrollment', 'exam_code', $request->code)
                                ->where('exam_id', $exam->id)
                                ->first();
        }

        $message = '';
        $assistPostulant = false;
        $exist = false;
        $data = [];

        if($assist) {
            $message = 'Ya has registrado tu asistencia previamente.';
            $assistPostulant = true;
            $exist = true;
        }else{
            if($exam->type === 'admission'){
                $desk = Desk::with(
                            'enrollment.postulant.person', 
                            'classroom.floor.pavilion', 
                            'enrollment.convocatory_modality_vacancy.headquarter', 
                            'enrollment.convocatory_modality_vacancy.career'
                        )
                        ->whereRelation('enrollment', 'exam_code', $request->code)
                        ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam->id)
                        ->first();
            }else if($exam->type === 'cepreunu'){
                $desk = Desk::with(
                            'cepreunu_enrollment.student.person',
                            'classroom.floor.pavilion',
                            'cepreunu_enrollment.convocatory_modality_vacancy.headquarter',
                            'cepreunu_enrollment.convocatory_modality_vacancy.career'
                        )
                        ->whereRelation('cepreunu_enrollment', 'exam_code', $request->code)
                        ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam->id)
                        ->first();
            }else if($exam->type === 'simulacrum'){
                $desk = Desk::with(
                            'simulacrum_enrollment.participant.person',
                            'classroom.floor.pavilion',
                            'simulacrum_enrollment.career'
                        )
                        ->whereRelation('simulacrum_enrollment', 'exam_code', $request->code)
                        ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam->id)
                        ->first();
            }

            if($desk){
                $attendace = Attendance::create(['entry_datetime' => Carbon::now(), 'desk_id' => $desk->id, 'exam_id' => $exam->id]);
                $data = new AssistanceEnrollmentResource($desk);
                $message = '¡Registro de asistencia exitoso!';
                $exist = true;
            }else{
                $message = 'No se encontró ningún registro de este postulante.';
            }
        }

        return response()->json(['message' => $message, 'assist' => $assistPostulant, 'exist' => $exist, 'data' => $data], 200);
    }
}
