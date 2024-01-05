<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CareerHeadquarterRequest;
use App\Models\Career;
use App\Models\Headquarter;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CareerHeadquarterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Headquarter $headquarter)
    {
        return view('pages.registers.headquarters.careers.index', compact('headquarter'));
    }

    public function getAllData(Headquarter $headquarter)
    {
        $careers = $headquarter->careers()->orderby('order','ASC')->paginate(20);
        return response()->json($careers, 200);
    }

    public function search(Headquarter $headquarter, Request $request)
    {
        $careers = $headquarter->careers()->orderby('order','ASC')->where('name', 'LIKE',"%$request->name%")->paginate(20);
        return response()->json($careers, 200);
    }

    public function getActivedCareers(Headquarter $headquarter){

    	$ids = array();

    	foreach ($headquarter->careers as $mr) {
    		$ids[] = $mr->pivot->career_id;
    	}

    	$careers = Career::whereNotIn('id', $ids)->select('id','name')->get();
        return response()->json($careers, 200);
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
    public function store(CareerHeadquarterRequest $request)
    {
        // dd($request->all());
        $career_id = $request->career_id;
        $headquarter_id = $request->headquarter_id;
        $code = $request->code;
        $minimum_score = $request->minimum_score;
        $now = Carbon::now();

        $headquarter = Headquarter::find($headquarter_id);
        $career = Career::find($career_id);

        $quantity = $headquarter->careers()->count() + 1;

        $headquarter_career = $headquarter->careers()->save($career, ['code' => $code, 'order' => $quantity, 'minimum_score' => $minimum_score, 'state' => 1, 'created_at' => $now, 'updated_at' => $now]);

        return response()->json(['data' => $headquarter_career, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(CareerHeadquarterRequest $request, Headquarter $headquarter)
    {
        $career_id = $request->career_id;
        $order = $request->order;
        $state = $request->state;
        $code = $request->code;
        $minimum_score = $request->minimum_score;
        $now = Carbon::now();

        $career = $headquarter->careers()->updateExistingPivot($career_id, ['code' => $code, 'order' => $order, 'minimum_score' => $minimum_score, 'state' => $state, 'updated_at' => $now]);
        return response()->json(['data' => $career, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Headquarter $headquarter, Request $request)
    {
        $headquarter->careers()->detach($request->career_id);
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
