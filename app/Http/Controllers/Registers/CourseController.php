<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\CurricularArea;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(CurricularArea $curricularArea)
    {
        return view('pages.registers.courses.index', compact('curricularArea'));
    }

    public function getAllDataOnlyCourses()
    {
        $courses = Course::where('state', 1)->get();

        $data = [];
        foreach($courses as $c){
            $data[] = [
                'id' => $c->id,
                'name' => $c->name,
                'abbreviation' => $c->abbreviation,
                'selected' => 0
            ];
        }

        return response()->json($data);
    }

    public function getAllData(Request $request)
    {
        $courses = Course::where('curricular_area_id', $request->curricular_area_id)
                                ->paginate();
        return response()->json($courses, 200);
    }

    public function search(Request $request)
    {
        $courses = Course::where('curricular_area_id', $request->curricular_area_id)
                                ->where('name', 'LIKE', '%' . $request->name . '%')
                                ->paginate();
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
    public function store(CourseRequest $request)
    {
        $curricullarAreas = Course::create($request->all());
        return response()->json(['data' => $curricullarAreas, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(CourseRequest $request, Course $course)
    {
        $course->update([
            'name' => $request->name,
            'abbreviation' => $request->abbreviation,
            'curricular_area_id' => $request->curricular_area_id ? $request->curricular_area_id : null,
            'state' => $request->state,
        ]);
        return response()->json(['data' => $course, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}