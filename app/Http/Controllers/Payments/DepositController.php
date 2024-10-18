<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepositRequest;
use App\Http\Resources\DepositResourceCollection;
use App\Models\CollectionDetail;
use App\Models\Deposit;
use App\Models\PaymentConcept;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Deposits\InvalidDepositsExport;
use App\Models\Account;
use App\Models\DepositEnrollment;
use App\Models\DepositSimulacrumEnrollment;
use App\Models\SimulacrumEnrollment;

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
                    'state' => $pc['state'],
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
                        $dep = Deposit::find($pc['id']);

                        if($pc['state'] && $dep->state != $pc['state']){
                            if((DepositEnrollment::where('deposit_id', $dep->id)->exists() || DepositSimulacrumEnrollment::where('deposit_id', $dep->id)->exists())){
                                DB::rollback();
                                return response()->json(['message' => 'El estado del concepto de pago no puede ser actualizado porque está en uso'], 500);
                            }
                        }

                        $dep->update([
                            'document_type_id' => $request->document_type_id,
                            'document_number' => $request->document_number,
                            'account_id' => $request->account_id,
                            'payment_date' => $request->payment_date,
                            'movement_number' => $request->movement_number,
                            'amount_deposited' => $pc['amount'],
                            'state' => $pc['state'],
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
                        'state' => $pc['state'],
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

    public function validateDeposits(Request $request)
    {
        DB::beginTransaction();

        try {
            $deposits = Deposit::notValidated()->get();
            $collections = CollectionDetail::available()->get();
            $accounts = Account::with('paymentEntity')->get()->keyBy('id')->toArray();

            $invalidDeposits = []; // Para almacenar los depósitos no válidos

            foreach($deposits as $d)
            {
                $result = $collections->first(function ($c) use ($d) {
                    return $this->normalizeString($c->movement_number) === $this->normalizeString($d->movement_number) && 
                        $c->account_id === $d->account_id && 
                        $c->payment_date === $d->payment_date && 
                        $c->amount_deposited === $d->amount_deposited;
                });

                if ($result) {
                    $deposit = Deposit::find($d->id);
                    $deposit->collection_detail_id = $result->id;
                    $deposit->save();
                } else {
                    // Almacenar la información en el arreglo
                    $invalidDeposits[] = [
                        'CÓDIGO' => $d->id,
                        'NÚMERO DOCUMENTO' => $d->document_number,
                        'ENTIDAD DE PAGO' => $accounts[$d->account_id]['payment_entity']['name'],
                        'NÚMERO DE CUENTA' => $accounts[$d->account_id]['value'],
                        'NÚMERO MOVIMIENTO' => $d->movement_number,
                        'FECHA PAGO' => $d->payment_date,
                        'MONTO DEPOSITADO' => 'S/.' . $d->amount_deposited_format,
                    ];
                }
            }

            if (!empty($invalidDeposits)) {
                // Guardar los datos no válidos en un archivo Excel
                Excel::store(new InvalidDepositsExport($invalidDeposits), 'temp/depositos-no-validados.xlsx', 'public');
            }

            DB::commit();

            return response()->json(['url' => route('payments.deposits.download.invalidate')]);

        } catch (\Exception $e) {
            DB::rollback();
            return $this->error('Error en la validación: ' . $e->getMessage());
        }
    }

    public function downloadInvalidate()
    {
        $filePath = storage_path('app/public/temp/depositos-no-validados.xlsx');

        $currentDate = Carbon::now()->format('Y-m-d');
        $filename = "depositos-no-validados-{$currentDate}.xlsx";

        return response()->download($filePath, $filename)->deleteFileAfterSend(true);
    }

    function normalizeString($value)
    {
        $value = ltrim($value, '0');
        return intval($value);
    }
}
