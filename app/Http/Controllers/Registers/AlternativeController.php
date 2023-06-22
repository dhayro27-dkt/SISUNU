<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlternativeRequest;
use App\Models\Alternative;
use App\Models\Question;
use Illuminate\Http\Request;

class AlternativeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($mode, Question $question)
    {
        return view('pages.registers.alternatives.index', compact('question', 'mode'));
    }

    public function getAllData(Request $request)
    {
        $alternatives = Alternative::with('otherQuestion')
                                    ->where('mode', 'LIKE', '%' . $request->mode . '%')
                                    ->where('question_id', $request->question_id)
                                    ->orderBy('order', 'asc')
                                    ->paginate(10);
        return response()->json($alternatives, 200);
    }

    public function search(Request $request)
    {
        $alternatives = Alternative::with('otherQuestion')
                                ->where('mode', 'LIKE', '%' . $request->mode . '%')
                                ->where('question_id', $request->question_id)
                                ->where('choice', 'LIKE', '%' . $request->choice . '%')
                                ->orderBy('order', 'asc')
                                ->paginate(10);
        return response()->json($alternatives, 200);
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
    public function store(AlternativeRequest $request)
    {
        $questions = Alternative::create($request->all());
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
    public function update(AlternativeRequest $request, Alternative $alternative)
    {
        $alternative->update([
            'order' => $request->order,
            'choice' => $request->choice,
            'mode' => $request->mode,
            'other_question_id' => $request->other_question_id ? $request->other_question_id : null,
            'state' => $request->state,
        ]);
        return response()->json(['data' => $alternative, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alternative $alternative)
    {
        $alternative->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}