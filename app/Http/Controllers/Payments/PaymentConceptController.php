<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentConceptRequest;
use App\Models\PaymentConcept;
use Illuminate\Http\Request;

class PaymentConceptController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.payments.payment_concepts.index');
    }

    public function getAllData()
    {
        $payment_concepts = PaymentConcept::orderBy('order')->paginate(20);
        return response()->json($payment_concepts, 200);
    }

    public function search(Request $request)
    {
        $payment_concepts = PaymentConcept::where('description', 'LIKE', '%' . $request->description . '%')
                            ->orderBy('order')
                            ->paginate(20);

        return response()->json($payment_concepts, 200);
    }

    public function getDataEnable()
    {
        $payment_concepts = PaymentConcept::with([
                                                'amounts' => function($q){
                                                    $q->orderBy('order');
                                                }
                                            ])
                                            ->where('state', 1)
                                            ->orderBy('order')
                                            ->get();

        $data = [];

        foreach($payment_concepts as $pc){
            $amounts = [];

            foreach($pc->amounts as $a){
                $amounts[] = [
                    'description' => $a->description,
                    'amount' => $a->amount,
                    'payment_concept_id' => $a->payment_concept_id,
                    'selected' => false,
                    'defined_amount' => true,
                ];
            }

            $amounts[] = [
                'description' => 'OTRO MONTO',
                'amount' => null,
                'payment_concept_id' => $a->payment_concept_id,
                'selected' => false,
                'defined_amount' => false,
            ];

            $data[] = [
                'id' => $pc->id,
                'description' => $pc->description,
                'type' => $pc->type,
                'amounts' => $amounts,
                'amount_total' => 0,
                'show' => false, 
            ];
        }
                                            
        return response()->json($data, 200);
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
    public function store(PaymentConceptRequest $request)
    {
        $payment_concepts = PaymentConcept::create($request->all());
        return response()->json(['data' => $payment_concepts, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(PaymentConceptRequest $request, PaymentConcept $payment_concept)
    {
        $payment_concept->update($request->all());
        return response()->json(['data' => $payment_concept, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PaymentConcept $payment_concept)
    {
        $payment_concept->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
