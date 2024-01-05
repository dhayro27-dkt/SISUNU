<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AreaCourseRequest;
use App\Models\Career;
use App\Models\Area;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AreaCourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Area $area)
    {
        return view('pages.registers.areas.courses.index', compact('area'));
    }

    public function getAllData(Area $area)
    {
        $courses = $area->courses()
                        ->orderByRaw("CAST(SUBSTRING_INDEX(range_questions, '-', 1) AS UNSIGNED), CAST(SUBSTRING_INDEX(range_questions, '-', -1) AS UNSIGNED)")
                        ->paginate(30);
        return response()->json($courses, 200);
    }

    public function search(Area $area, Request $request)
    {
        $courses = $area->courses()
                        ->orderByRaw("CAST(SUBSTRING_INDEX(range_questions, '-', 1) AS UNSIGNED), CAST(SUBSTRING_INDEX(range_questions, '-', -1) AS UNSIGNED)")
                        ->where('name', 'LIKE',"%$request->name%")
                        ->paginate(30);

        return response()->json($courses, 200);
    }

    public function getActivedCourses(Area $area){

    	$ids = array();

    	foreach ($area->courses as $mr) {
    		$ids[] = $mr->pivot->course_id;
    	}

    	$courses = Course::whereNotIn('id', $ids)->select('id','name')->get();
        return response()->json($courses, 200);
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
    public function store(AreaCourseRequest $request)
    {
        $course_id = $request->course_id;
        $area_id = $request->area_id;
        $range_questions = $request->range_questions;
        $now = Carbon::now();

        $area = Area::find($area_id);
        $course = Course::find($course_id);

        $area_course = $area->courses()->save($course, ['range_questions' => $range_questions, 'state' => 1, 'created_at' => $now, 'updated_at' => $now]);

        return response()->json(['data' => $area_course, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(AreaCourseRequest $request, Area $area)
    {
        $course_id = $request->course_id;
        $state = $request->state;
        $range_questions = $request->range_questions;
        $now = Carbon::now();

        $course = $area->courses()->updateExistingPivot($course_id, ['range_questions' => $range_questions, 'state' => $state, 'updated_at' => $now]);
        return response()->json(['data' => $course, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Area $area, Request $request)
    {
        $area->courses()->detach($request->course_id);
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
