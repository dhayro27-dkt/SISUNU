<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepositRequest;
use App\Models\Deposit;
use App\Models\PaymentConcept;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.payments.deposits.index');
    }

    public function getAllData()
    {
        $deposits = Deposit::with('payment_concept', 'account', 'account.paymentEntity')
                            ->orderBy('id', 'desc')
                            ->paginate(10);
        return response()->json($deposits, 200);
    }

    public function search(Request $request)
    {
        $deposits = Deposit::with('payment_concept', 'account', 'account.paymentEntity')
                            ->where('document_type_id', $request->document_type_id)
                            ->where('document_number', 'LIKE', '%' . $request->document_number . '%')
                            ->where('movement_number', 'LIKE', '%' . $request->movement_number . '%')
                            ->orderBy('id', 'desc')
                            ->paginate(10);
        return response()->json($deposits, 200);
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
    public function store(DepositRequest $request)
    {
        $request['user_id'] = auth()->id();
        $validated = $request->safe()->only(['document_type_id', 'document_number', 'payment_concept_id',
                                            'account_id', 'movement_number', 'payment_date', 'collection_detail_id',
                                            'amount_deposited', 'user_id', 'observation', 'state']);
        $deposit = Deposit::create($validated);

        return response()->json(['data' => $deposit, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(DepositRequest $request, Deposit $deposit)
    {
        if($deposit->collection_detail_id) $validated = $request->safe()->only(['document_type_id', 'document_number', 'payment_concept_id', 'observation', 'state']);
        else $validated = $request->all();

        $validated['state'] = 0;
        $validated['user_id'] = auth()->id();

        if($deposit->state){
            $concept = PaymentConcept::find($request->payment_concept_id);
            if($concept->type) $validated['state'] = 1;
        }

        $deposit->update($validated);

        return response()->json(['data' => $deposit, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Deposit $deposit)
    {
        $deposit->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
