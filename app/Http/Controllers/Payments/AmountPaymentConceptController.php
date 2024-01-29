<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\AmountPaymentConceptRequest;
use App\Models\AmountPaymentConcept;
use App\Models\PaymentConcept;
use Illuminate\Http\Request;

class AmountPaymentConceptController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PaymentConcept $paymentConcept)
    {
        return view('pages.payments.amount_payment_concepts.index', compact('paymentConcept'));
    }

    public function getAllData(Request $request)
    {
        $amountPaymentConcepts = AmountPaymentConcept::where('payment_concept_id', $request->payment_concept_id)
                                    ->orderBy('order', 'asc')
                                    ->paginate(20);
        return response()->json($amountPaymentConcepts, 200);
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
    public function store(AmountPaymentConceptRequest $request)
    {
        $amountPaymentConcept = AmountPaymentConcept::create([
            'description' => $request->description,
            'amount' => $request->amount,
            'payment_concept_id' => $request->payment_concept_id
        ]);
        return response()->json(['data' => $amountPaymentConcept, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(AmountPaymentConceptRequest $request, AmountPaymentConcept $amountPaymentConcept)
    {
        $amountPaymentConcept->update($request->only('order', 'description', 'amount'));
        return response()->json(['data' => $amountPaymentConcept, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(AmountPaymentConcept $amountPaymentConcept)
    {
        $amountPaymentConcept->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
