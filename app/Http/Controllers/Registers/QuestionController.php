<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.questions.index');
    }

    public function getAllData()
    {
        $questions = Question::orderBy('order', 'asc')->paginate(10);
        return response()->json($questions, 200);
    }

    public function getAllDataNotPublished($question_id)
    {
        $questions = Question::where('state', 2)->orderBy('order', 'asc')->where('id', '<>', $question_id)->get();
        return response()->json($questions, 200);
    }

    public function getAllDataforProduction()
    {
        $questions = Question::with('alternatives')->withCount('alternatives')->orderBy('order', 'asc')->get()->toArray();
        $data = array();

        foreach($questions as $q){
            if($q['state'] === 1){
                $data[] = $this->getAlternatives($q, $questions);
            }
        }

        return response()->json($data, 200);
    }

    public function getAlternatives($q, $questions){
        $data = array();
        $alternatives = array();

        foreach($q['alternatives'] as $a){
            if($a['exist_other_question']){
                $newquestion = $this->searchQuestion($questions, 'id', $a['other_question_id']); //obteniendo el nuevo arreglo
                $alternatives[] = array(
                    'id' => $a['id'],
                    'choice' => $a['choice'],
                    'checked' => false,
                    'order' => $a['order'],
                    'exist_other_question' => $a['exist_other_question'],
                    'other_question' => $this->getAlternatives($newquestion[1], $questions),
                );
            }else{
                $alternatives[] = array(
                    'id' => $a['id'],
                    'choice' => $a['choice'],
                    'checked' => false,
                    'order' => $a['order'],
                    'exist_other_question' => $a['exist_other_question'],
                    'other_question' => array()
                );
            }
        }

        $data = array(
            'id' => $q['id'],
            'order' => $q['order'],
            'ask' => $q['ask'],
            'orientation' => $q['orientation'],
            'type' => $q['type'],
            'type_alternative' => $q['type_alternative'],
            'answer_id' => null,
            'answer_description' => '',
            'alternatives' => $alternatives
        );
        return $data;
    }

    function searchQuestion($array, $key, $value) {
        $results = array();

        if (is_array($array)) {
            if (isset($array[$key]) && $array[$key] == $value) {
                $results[] = $array;
            }

            foreach ($array as $subarray) {
                $results = array_merge($results, $this->searchQuestion($subarray, $key, $value));
            }
        }

        return $results;
    }

    public function search(Request $request)
    {
        $questions = Question::where('ask', 'LIKE', '%' . $request->ask . '%')->orderBy('order', 'asc')->paginate(10);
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
        // dd($request->all());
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
    public function update(QuestionRequest $request, Question $question)
    {
        $question->update([
            'order' => $request->order,
            'ask' => $request->ask,
            'orientation' => $request->orientation,
            'type' => $request->type,
            'type_alternative' => $request->type_alternative,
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
