<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolRequest;
use App\Models\School;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.schools.index');
    }

    public function getAllData()
    {
        $school = School::with(['schoolType', 'ubigeo'])->orderBy('updated_at', 'desc')->paginate(10);
        return response()->json($school, 200);
    }

    public function getAllDataEnable()
    {
        $school = School::get();
        return response()->json($school, 200);
    }

    public function search(Request $request)
    {
        $code = $request->code;
        $name = $request->name;
        $department = $request->department;
        $province = $request->province;
        $district = $request->district;

        $schools = School::with(['schoolType', 'ubigeo'])
                                    ->where('code', 'like', '%'.$code.'%')
                                    ->where('name', 'like', '%'.$name.'%')
                                    ->whereHas('ubigeo', function($q) use ($department, $province, $district){
                                        if($district) $q->where('id', $district);
                                        else if($province) $q->where('code', 'like', $province.'%');
                                        else $q->where('code', 'like', $department.'%');
                                    })
                                ->orderBy('updated_at', 'desc')
                                ->paginate();

        return response()->json($schools, 200);
    }

    public function searchApi(Request $request)
    {
        $code = $request->code;
        $name = $request->name;
        $department = $request->department_code;
        $province = $request->province_code;
        $district = $request->district_id;
        $school_type_id = $request->school_type_id;
        // return $request->all();
        $schools = School::with('ubigeo')
                                ->where('state', 1)
                                ->where('school_type_id', $school_type_id)
                                ->where('code', 'like', '%'.$code.'%')
                                ->where('name', 'like', '%'.$name.'%')
                                ->whereHas('ubigeo', function($q) use ($department, $province, $district){
                                    if($district) $q->where('id', $district);
                                    else if($province) $q->where('code', 'like', $province.'%');
                                    else $q->where('code', 'like', $department.'%');
                                })
                                ->limit(10)
                                ->get();
        // return $schools;

        return response()->json($schools, 200);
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
    public function store(SchoolRequest $request)
    {
        $school = School::create([
            'code' => $request->code,
            'name' => $request->name,
            'level' => $request->level,
            'state' => 1,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'school_type_id' => $request->school_type,
            'ubigeo_id' => $request->district,
        ]);
        return response()->json(['data' => $school, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(SchoolRequest $request, School $school)
    {
        $school->update([
            'code' => $request->code,
            'name' => $request->name,
            'level' => $request->level,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'state' => $request->state,
            'school_type_id' => $request->school_type,
            'ubigeo_id' => $request->district
        ]);
        return response()->json(['data' => $school, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(School $school)
    {
        $school->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
