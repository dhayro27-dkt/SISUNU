<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModalityPaymentTypeRequest;
use App\Models\Modality;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class ModalityPaymentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Modality $modality)
    {
        return view('pages.registers.modalities.payment_types.index', compact('modality'));
    }

    public function getAllData(Modality $modality)
    {
        $payment_types = $modality->payment_types()->orderby('order','ASC')->paginate(20);
        return response()->json($payment_types, 200);
    }

    public function getAllDataEnabled(Modality $modality)
    {
        $payment_types = $modality->payment_types()->where('check_out', 1)->where('state', 1)->orderby('order','ASC')->get();
        return response()->json($payment_types, 200);
    }

    public function search(Modality $modality, Request $request)
    {
        $payment_types = $modality->payment_types()->orderby('order','ASC')->where('name', 'LIKE',"%$request->name%")->paginate(20);
        return response()->json($payment_types, 200);
    }

    public function getActivedPaymentTypes(Modality $modality){

    	$ids = array();

    	foreach ($modality->payment_types as $mr) {
    		$ids[] = $mr->pivot->payment_type_id;
    	}

    	$payment_types = PaymentType::whereNotIn('id', $ids)->select('id','name')->get();
        return response()->json($payment_types, 200);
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
    public function store(ModalityPaymentTypeRequest $request)
    {
        $payment_type_id = $request->payment_type_id;
        $modality_id = $request->modality_id;
        $amount = $request->amount;
        $amount_by_registered = $request->amount_by_registered;
        $check_out = $request->check_out;

        $modality = Modality::find($modality_id);
        $payment_type = PaymentType::find($payment_type_id);

        $quantity = $modality->payment_types()->where('state', 1)->count() + 1;

        $modalities_payment_type = $modality->payment_types()->save($payment_type, ['order' => $quantity, 'amount' => $amount, 'amount_by_registered' => $amount_by_registered, 'check_out' => $check_out, 'state' => 1]);

        return response()->json(['data' => $modalities_payment_type, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(ModalityPaymentTypeRequest $request, Modality $modality,)
    {
        $payment_type_id = $request->payment_type_id;
        $order = $request->order;
        $state = $request->state;
        $amount = $request->amount;
        $amount_by_registered = $request->amount_by_registered;
        $check_out = $request->check_out;

        $payment_type = $modality->payment_types()->updateExistingPivot($payment_type_id, ['order' => $order, 'amount' => $amount, 'amount_by_registered' => $amount_by_registered, 'check_out' => $check_out, 'state' => $state]);
        return response()->json(['data' => $payment_type, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Modality $modality, Request $request)
    {
        $modality->payment_types()->detach($request->payment_type_id);
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
