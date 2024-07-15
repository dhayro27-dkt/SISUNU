<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentEntityRequest;
use App\Models\Account;
use App\Models\PaymentEntity;
use Illuminate\Http\Request;

class PaymentEntityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.payments.payment_entities.index');
    }

    public function getAllData()
    {
        $payment_entities = PaymentEntity::orderBy('order', 'asc')->paginate(5);
        return response()->json($payment_entities, 200);
    }

    public function search(Request $request)
    {
        $payment_entities = PaymentEntity::where('name', 'LIKE', '%' . $request->name . '%')->orderBy('order', 'asc')->paginate(5);
        return response()->json($payment_entities, 200);
    }

    public function getPaymentEntitiesWithAccounts(){
        $payment_entities = PaymentEntity::with(['accounts' => function($q){
                                $q->where('state', 1)
                                ->orderBy('order', 'asc');
                            }])->where('state', 1)
                            ->orderBy('order', 'asc')->get();

        $data = $this->getAllDataEntitiesAccounts($payment_entities);

        return response()->json($data);
    }

    public function getPaymentEntitiesForCollections(){
        $payment_entities = PaymentEntity::with(['accounts' => function($q){
                                $q->where('state', 1)
                                ->where(function($q1){
                                    $q1->where('type', Account::RECAUDOADMISION)
                                    ->orwhere('type', Account::OTROS);
                                })
                                ->orderBy('order', 'asc');
                            }])->where('state', 1)
                            ->orderBy('order', 'asc')->get();

        $data = $this->getAllDataEntitiesAccounts($payment_entities);

        return response()->json($data);
    }

    public function getAllDataEntitiesAccounts($payment_entities)
    {
        $data = array();

        foreach($payment_entities as $pe){
            $accounts = array();
            foreach($pe->accounts as $a){
                $accounts[] = array(
                    'id' => $a->id,
                    'value' => $a->value
                );
            }
            $data[] = array(
                'id' => $pe->id,
                'name' => $pe->name,
                'accounts' => $accounts
            );
        }

        return $data;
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
    public function store(PaymentEntityRequest $request)
    {
        $payment_entities = PaymentEntity::create($request->all());
        return response()->json(['data' => $payment_entities, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(PaymentEntityRequest $request, PaymentEntity $payment_entity)
    {
        $payment_entity->update($request->all());
        return response()->json(['data' => $payment_entity, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PaymentEntity $payment_entity)
    {
        $payment_entity->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
