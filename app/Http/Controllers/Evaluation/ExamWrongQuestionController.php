<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\WrongQuestion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExamWrongQuestionController extends Controller
{
    public function getAllData($exam_id)
    {
        $wrongQuestions = WrongQuestion::with('area')
                                        ->where('exam_id', $exam_id)
                                        ->orderBy('area_id')
                                        ->orderBy('question_number')
                                        ->paginate();
                                        
        return response()->json($wrongQuestions, 200);
    }

    public function store(Request $request)
    {
        $exam_id = $request->exam_id;
        $areas = $request->areas;
        $question_number = $request->question_number;
        $question_score = $request->question_score;
        $reason = $request->reason;

        $data = [];
        $now = Carbon::now();

        foreach($areas as $a)
        {
            $data[] = [
                'question_number' => $question_number,
                'question_score' => $question_score,
                'reason' => $reason,
                'area_id' => $a,
                'exam_id' => $exam_id,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        WrongQuestion::insert($data);

        return response()->json(['message' => 'Se agregó con éxito!'], 200);
    }

    public function destroy(WrongQuestion $wrong_question)
    {
        $wrong_question->delete();
        return response()->json(['message' => 'Se eliminó con éxito!']);
    }
}
