<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Models\Alternative;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $mode = $request->mode;
        return view('pages.registers.questions.index', compact('mode'));
    }

    public function getAllData(Request $request)
    {
        $questions = Question::where('mode', 'like', '%'.$request->mode.'%')
                                ->orderBy('order', 'asc')
                                ->paginate(20);

        return response()->json($questions, 200);
    }

    public function getAllQuestionWithAlternatives(Request $request)
    {
        // dd($request->mode, $request->inscription_type);
        $modes = ['presentially' => 1, 'virtual' => 2, 'private' => 1];
        $mode = $modes[$request->mode];
        
        $questions = Question::with('alternatives')
                                ->where('mode', 'like', '%'.$request->inscription_type.'%')
                                ->where(function ($query) use ($mode) {
                                    $query->where('inscription_type', $mode)
                                        ->orWhere('inscription_type', 3);
                                })
                                ->orderBy('order', 'asc')
                                ->get();

        $dataQuestions = [];

        foreach($questions as $q){
            $alternatives = [];

            foreach($q->alternatives as $a){
                $alternatives[] = [
                    'id' => $a->id,
                    'checked' => false,
                    'choice' => $a->choice,
                    'other_question_id' => $a->other_question_id,
                    'question_id' => $a->question_id
                ];
            }

            $dataQuestions[] = [
                'id' => $q->id,
                'ask' => $q->ask,
                'answer_id' => null,
                'answer_description' => null,
                'active' => $q->state == 1,
                'orientation' => $q->orientation,
                'type' => $q->type,
                'type_alternative' => $q->type_alternative,
                'state' => $q->state,
                'alternatives' => $alternatives
            ];
        }
        
        return response()->json($dataQuestions, 200);
    }

    public function getAllDataNotPublished($mode, $question_id)
    {
        $questions = Question::where('state', 2)
                    ->where('mode', 'like', '%'.$mode.'%')
                    ->where('id', '<>', $question_id)
                    ->orderBy('order', 'asc')
                    ->get();

        return response()->json($questions, 200);
    }

    public function getAllDataforProduction($mode)
    {
        $rootQuestions = Question::where('state', 1)
                                    ->where('mode', 'like', '%'.$mode.'%')
                                    ->orderBy('order')
                                    ->get(); // Obtener las preguntas raíz (aquellas sin una pregunta enlazada)

        $tree = [];

        foreach ($rootQuestions as $rootQuestion) {
            $tree[] = $this->buildQuestionTree($rootQuestion);
        }

        return $tree;
    }

    public function buildQuestionTree($question)
    {
        $questionData = [
            'id' => $question->id,
            'ask' => $question->ask,
            'orientation' => $question->orientation,
            'type' => $question->type,
            'type_alternative' => $question->type_alternative,
            'alternatives' => []
        ];

        $alternatives = $question->alternatives;

        foreach ($alternatives as $alternative) {
            $alternativeData = [
                'id' => $alternative->id,
                'choice' => $alternative->choice,
                'order' => $alternative->order,
                'other_question' => null
            ];

            if ($alternative->otherQuestion && $alternative->otherQuestion->state === 2) {
                $alternativeData['other_question'] = $this->buildQuestionTree($alternative->otherQuestion);
            }

            $questionData['alternatives'][] = $alternativeData;
        }

        return $questionData;
    }

    public function search(Request $request)
    {
        $questions = Question::where('ask', 'LIKE', '%' . $request->ask . '%')
                                ->where('mode', 'like', '%'.$request->mode.'%')
                                ->orderBy('order', 'asc')
                                ->paginate(20);
        return response()->json($questions, 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(QuestionRequest $request)
    {
        $questions = Question::create($request->all());
        return response()->json(['data' => $questions, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(QuestionRequest $request, $mode, Question $question)
    {
        $mode = ['admission', 'cepreunu', 'simulacrum'];
        $questionMode = $request->mode;

        if($question->state == 2){
            if($request->state == 2){
                $missingElements = array_diff($mode, $questionMode);
                if(!empty($missingElements)){
                    $exists = Alternative::where('other_question_id', $question->id)
                                            ->where(function ($query) use ($missingElements) {
                                                foreach ($missingElements as $i => $e) {
                                                    if($i == 0) $query->where('mode', 'LIKE', '%' . $e . '%');
                                                    else $query->orWhere('mode', 'LIKE', '%' . $e . '%');
                                                }
                                            })
                                            ->exists();
                    if($exists) return response()->json(['errors' => ['mode' => ['Esta pregunta depende de una alternativa de diferente modo de inscripción']]], 422);
                }
            }else{
                $exists = Alternative::where('other_question_id', $question->id)->exists();
                if($exists) return response()->json(['errors' => ['state' => ['Esta pregunta depende de una alternativa']]], 422);
            }
        }

        $question->update([
            'order' => $request->order,
            'ask' => $request->ask,
            'orientation' => $request->orientation,
            'type' => $request->type,
            'type_alternative' => $request->type_alternative,
            'mode' => $request->mode,
            'inscription_type' => $request->inscription_type,
            'state' => $request->state,
        ]);
        return response()->json(['data' => $question, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Question $question)
    {
        $question->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}