<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetenceRequest;
use App\Models\Competence;
use App\Models\CompetenceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompetenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(CompetenceModel $competenceModel)
    {
        return view('pages.registers.competences.index', compact('competenceModel'));
    }

    public function getAllData(Request $request)
    {
        $competences = Competence::with('courses')
                                ->where('competence_model_id', $request->competence_model_id)
                                ->get();
        return response()->json($competences, 200);
    }

    public function search(Request $request)
    {
        $competences = Competence::with('courses')
                                ->where('competence_model_id', $request->competence_model_id)
                                ->where(function ($query) use ($request) {
                                    $query->where('name', 'LIKE', '%' . $request->name . '%')
                                            ->orwhere('denomination', 'LIKE', '%' . $request->name . '%');
                                })
                                ->get();
        return response()->json($competences, 200);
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
    public function store(CompetenceRequest $request)
    {
        DB::beginTransaction();

        try {
            $competence = Competence::create($request->only(['name', 'denomination', 'competence_model_id']));
            $competence->courses()->sync($request->courses);

            DB::commit();

            return response()->json(['data' => $competence, 'message' => 'Se guardó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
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
    public function update(CompetenceRequest $request, Competence $competence)
    {
        $competence->update([
            'name' => $request->name,
            'denomination' => $request->denomination,
            'state' => $request->state,
        ]);
        return response()->json(['data' => $competence, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Competence $competence)
    {
        DB::beginTransaction();

        try {

            $competence->courses()->detach();
            $competence->delete();

            DB::commit();

            return response()->json(['message' => 'Se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }
}