<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UbigeoRequest;
use App\Models\Ubigeo;
use Illuminate\Http\Request;

class UbigeoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $typeubigeo = $request->typeubigeo;
        return view('pages.registers.ubigeos.index', compact('typeubigeo'));
    }

    public function getAllData(Request $request)
    {
        $ubigeos = Ubigeo::where('type', $request->typeubigeo)->paginate(5);
        return response()->json($ubigeos, 200);
    }

    public function getAllDataUbigeos(Request $request)
    {
        $ubigeos = Ubigeo::where('type', $request->typeubigeo)->get();
        return response()->json($ubigeos, 200);
    }

    public function relations(Request $request)
    {
        $ubigeos = Ubigeo::where('type', $request->typeubigeo)
            ->get()
            ->makeHidden(['created_at', 'updated_at', 'type'])
            ->toArray();

        $departments = $this->getUniqueData($ubigeos, 'department_code');
        $data = array();
        foreach ($departments as $dep) {
            $dataProvinces = $this->getProvinces($ubigeos, $dep);
            $department_code = $dep['department_code'];
            $data[] = array(
                'code' => $department_code,
                'name' => $dep['department'],
                'provinces' => $dataProvinces
            );
        }

        return response()->json($data, 200);
    }

    public function search(Request $request, $type)
    {
        $department = $request->department_code;
        $province = $request->province_code;
        $district = $request->district_code;

        $ubigeos = Ubigeo::where('type', $type);

        if ($district) $ubigeos = $ubigeos->where('code', $district);
        else if ($province) $ubigeos = $ubigeos->where('code', 'LIKE', $province . '%');
        else $ubigeos = $ubigeos->where('code', 'LIKE', $department . '%');

        $ubigeos = $ubigeos->paginate(5);

        return response()->json($ubigeos, 200);
    }

    public function getDataByCode($type, $code)
    {
        $ubigeo = Ubigeo::where('type', $type)->where('code', $code)->first();
        if($ubigeo) return response()->json($ubigeo, 200);

        return response()->json(['message' => 'El ubigeo ingresado es incorrecto!'], 403);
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
    public function store(UbigeoRequest $request)
    {
        $validated = $request->safe()->only(['code', 'department', 'province', 'district', 'type']);
        $ubigeo = Ubigeo::create($validated);
        return response()->json(['data' => $ubigeo, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(UbigeoRequest $request, $typeubigeo, Ubigeo $ubigeo)
    {
        $validated = $request->safe()->only(['code', 'department', 'province', 'district']);
        $ubigeo->update($validated);
        return response()->json(['data' => $ubigeo, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($typeubigeo, Ubigeo $ubigeo)
    {
        $ubigeo->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }

    public function getProvinces($ubigeos, $dep)
    {
        $dataProvinces = array();
        $provinces = array_filter($ubigeos, function ($e) use ($dep) {
            return $e['department_code'] == $dep['department_code'];
        });
        $provinces = $this->getUniqueData($provinces, 'province_code');
        foreach ($provinces as $prov) {
            $province_code = $prov['province_code'];
            $dataProvinces[] = array(
                'code' => $province_code,
                'name' => $prov['province'],
                'districts' => $this->getDistricts($ubigeos, $prov)
            );
        }
        return $dataProvinces;
    }

    public function getDistricts($ubigeos, $prov)
    {
        $dataDistricts = array();
        $districts = array_filter($ubigeos, function ($e) use ($prov) {
            return $e['province_code'] == $prov['province_code'];
        });
        $districts = $this->getUniqueData($districts, 'code');
        foreach ($districts as $dist) {
            $code = $dist['code'];
            $id = $dist['id'];
            $dataDistricts[] = array(
                'id' => $id,
                'code' => $code,
                'name' => $dist['district'],
            );
        }
        return $dataDistricts;
    }

    public function getUniqueData($array, $key)
    {
        $temp_array = array();
        $key_array = array();

        foreach ($array as $val) {
            if (!in_array($val[$key], $key_array)) {
                $key_array[] = $val[$key];
                $temp_array[] = $val;
            }
        }
        return $temp_array;
    }
}
