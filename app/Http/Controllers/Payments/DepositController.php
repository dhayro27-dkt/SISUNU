<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepositRequest;
use App\Http\Resources\DepositResourceCollection;
use App\Models\Deposit;
use App\Models\PaymentConcept;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $deposits = Deposit::with('document_type', 'payment_concept', 'account', 'account.paymentEntity', 'deposit_details.payment_concept')
                            ->where('user_id', auth()->id())
                            ->whereNull('deposit_id')
                            ->orderBy('id', 'desc')
                            ->paginate(10);
                            
        return new DepositResourceCollection($deposits);
    }

    public function search(Request $request)
    {
        $deposits = Deposit::with('document_type', 'payment_concept', 'account', 'account.paymentEntity', 'deposit_details.payment_concept')
                            ->where('document_type_id', 'LIKE', '%' . $request->document_type_id . '%')
                            ->where('document_number', 'LIKE', '%' . $request->document_number . '%')
                            ->where('movement_number', 'LIKE', '%' . $request->movement_number . '%')
                            ->whereNull('deposit_id')
                            ->orderBy('id', 'desc')
                            ->paginate(10);
        return new DepositResourceCollection($deposits);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DepositRequest $request)
    {
        DB::beginTransaction();

        try{
            
            $dataFather = [
                'document_type_id' => $request->document_type_id,
                'document_number' => $request->document_number,
                'account_id' => $request->account_id,
                'payment_date' => $request->payment_date,
                'movement_number' => $request->movement_number,
                'amount_deposited' => $request->amount_deposited,
                'collection_detail_id' => $request->collection_detail_id,
                'user_id' => auth()->id(),
                'observation' => $request->observation,
                'state' => Deposit::STATELESS,
            ];

            $depositFather = Deposit::create($dataFather);

            $dataChildren = [];
            $now = Carbon::now();

            foreach($request->payment_concepts as $pc)
            {
                $dataChildren[] = [
                    'document_type_id' => $request->document_type_id,
                    'document_number' => $request->document_number,
                    'payment_concept_id' => $pc['payment_concept_id'],
                    'account_id' => $request->account_id,
                    'payment_date' => $request->payment_date,
                    'movement_number' => $request->movement_number,
                    'amount_deposited' => $pc['amount'],
                    'collection_detail_id' => null,
                    'user_id' => auth()->id(),
                    'observation' => $request->observation,
                    'state' => Deposit::AVAILABLE,
                    'deposit_id' => $depositFather->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            
            Deposit::insert($dataChildren);
            
            DB::commit();

            return response()->json(['message' => 'Se guardó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return $e;
        }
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
        DB::beginTransaction();

        try{
            if($deposit->collection_detail_id) 
            $validated = $request->safe()->only(['document_type_id', 'document_number', 'payment_concept_id', 'observation', 'state']);
            else $validated = $request->all();

            $deposit->update($validated + ['user_id' => auth()->id()]);
            $dataFather = [];

            if($deposit->collection_detail_id){
                $dataFather = [
                    'document_type_id' => $request->document_type_id,
                    'document_number' => $request->document_number,
                    'user_id' => auth()->id(),
                    'observation' => $request->observation,
                ];
            }else{
                $dataFather = [
                    'document_type_id' => $request->document_type_id,
                    'document_number' => $request->document_number,
                    'account_id' => $request->account_id,
                    'payment_date' => $request->payment_date,
                    'movement_number' => $request->movement_number,
                    'amount_deposited' => $request->amount_deposited,
                    'collection_detail_id' => $request->collection_detail_id,
                    'user_id' => auth()->id(),
                    'observation' => $request->observation,
                ];
            }

            $deposit->update($dataFather);

            foreach($request->payment_concepts as $pc)
            {
                if($pc['id']){
                    if($pc['deleted']) Deposit::find($pc['id'])->delete();
                    else{
                        Deposit::find($pc['id'])->update([
                            'document_type_id' => $request->document_type_id,
                            'document_number' => $request->document_number,
                            'account_id' => $request->account_id,
                            'payment_date' => $request->payment_date,
                            'movement_number' => $request->movement_number,
                            'amount_deposited' => $pc['amount'],
                            'user_id' => auth()->id(),
                            'observation' => $request->observation,
                        ]);
                    }
                }else{
                    Deposit::create([
                        'document_type_id' => $request->document_type_id,
                        'document_number' => $request->document_number,
                        'payment_concept_id' => $pc['payment_concept_id'],
                        'account_id' => $request->account_id,
                        'payment_date' => $request->payment_date,
                        'movement_number' => $request->movement_number,
                        'amount_deposited' => $pc['amount'],
                        'collection_detail_id' => null,
                        'user_id' => auth()->id(),
                        'observation' => $request->observation,
                        'state' => Deposit::AVAILABLE,
                        'deposit_id' => $deposit->id,
                    ]);
                }
            }

            DB::commit();

            return response()->json(['data' => $deposit, 'message' => 'Se guardó con éxito!'], 200);
            
            } catch (\Exception $e) {
                DB::rollback();
                Log::info($e);
                return $e;
            }
        }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($deposit_id)
    {
        DB::beginTransaction();

        try{
            $deposit = Deposit::find($deposit_id);
            $deposit->deposit_details()->delete();
            $deposit->delete();

            DB::commit();

            return response()->json(['message' => 'Se eliminó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Hubo un error en la eliminación!'], 500);
        }
    }
}
