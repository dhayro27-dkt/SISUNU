<?php

namespace App\Console\Commands;

use App\Models\CollectionDetail;
use App\Models\Deposit;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ValidateDepositsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:validate-deposits-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando validación de depósitos...');

        DB::beginTransaction();

        try {
            $deposits = Deposit::notValidated()->get();
            $collections = CollectionDetail::available()->get()->toArray();
            
            foreach($deposits as $d)
            {
                // $result = $collections->filter(function ($c) use ($d) {
                //     return true;
                // });
                // break;
                $result = $collections->filter(function ($c) use ($d) {
                    return $this->normalizeString($c->movement_number) === $this->normalizeString($d->movement_number) && $c->account_id === $d->account_id && $c->payment_date === $d->payment_date && $c->amount_deposited === $d->amount_deposited;
                });

                if($result){
                    $d->collection_detail_id = $result->id;
                    $d->save();
                }else{
                    $this->info('No se pudo validar: ' . $d);
                }
            }

            DB::commit();
            $this->info('Validación exitosa. Los registros han sido actualizados.');
        } catch (\Exception $e) {
            DB::rollback();
            $this->error('Error en la validación: ' . $e->getMessage());
        }
    }

    function normalizeString($value)
    {
        $value = ltrim($value, '0');
        return $value;
    }
}
