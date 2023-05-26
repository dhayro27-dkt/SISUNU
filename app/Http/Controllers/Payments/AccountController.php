<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRequest;
use App\Models\Account;
use App\Models\PaymentEntity;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PaymentEntity $paymentEntity)
    {
        return view('pages.payments.accounts.index', compact('paymentEntity'));
    }

    public function getAllData(Request $request)
    {
        $accounts = Account::where('payment_entity_id', $request->payment_entity_id)
                                    ->orderBy('order', 'asc')
                                    ->paginate(5);
        return response()->json($accounts, 200);
    }

    public function search(Request $request)
    {
        $accounts =Account::where('payment_entity_id', $request->payment_entity_id)
                                ->where('value', 'LIKE', '%' . $request->value . '%')
                                ->orderBy('order', 'asc')
                                ->paginate(5);
        return response()->json($accounts, 200);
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
    public function store(AccountRequest $request)
    {
        $paymentEntities =Account::create($request->all());
        return response()->json(['data' => $paymentEntities, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(AccountRequest $request, Account $account)
    {
        $account->update($request->only('value', 'type_file', 'order', 'state'));
        return response()->json(['data' => $account, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Account $account)
    {
        $account->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
