<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.payment_types.index');
    }

    public function getAllData()
    {
        $paymentTypes = PaymentType::paginate(10);
        return response()->json($paymentTypes, 200);
    }

    public function search(Request $request)
    {
        $paymentTypes = PaymentType::where('name', 'LIKE', '%' . $request->name . '%')->paginate(10);
        return response()->json($paymentTypes, 200);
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
    public function store(Request $request)
    {
        $validateData = $request->validate(
            [
                'name' => [
                    'required',
                    Rule::unique('payment_types')->where(function ($query) {
                        return $query->where('type', PaymentType::TYPE);
                    }),
                ],
            ],
            [
                'name.required' => 'El :attribute es obligatorio',
                'name.unique' => 'Este tipo de pago ya existe',
            ],
            [
                'name' => 'nombre de un tipo de pago',
            ]
        );

        $validateData = $validateData + ['type' => PaymentType::TYPE];
        
        $paymentType = PaymentType::create($validateData);
        return response()->json(['data' => $paymentType, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(Request $request, PaymentType $paymentType)
    {
        $validateData = $request->validate(
            [
                'name' => [
                    'required',
                    Rule::unique('payment_types')->ignore($paymentType->id)->where(function ($query) {
                        return $query->where('type', PaymentType::TYPE);
                    }),
                ],
            ],
            [
                'name.required' => 'El :attribute es obligatorio',
                'name.unique' => 'Este tipo de pago ya existe',
            ],
            [
                'name' => 'nombre de un tipo de pago',
            ]
        );

        $paymentType->update($validateData);
        return response()->json(['data' => $paymentType, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PaymentType $paymentType)
    {
        $paymentType->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
