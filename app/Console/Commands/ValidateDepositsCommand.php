<?php

namespace App\Console\Commands;

use App\Models\CollectionDetail;
use App\Models\Deposit;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
            $collections = CollectionDetail::available()->get();

            $filename = 'recaudos/output.csv';
            Storage::disk('archivos')->put($filename, "CÓDIGO,NÚMERO DOCUMENTO,NÚMERO MOVIMIENTO,FECHA PAGO,MONTO DEPOSITADO");
            
            foreach($deposits as $d)
            {
                $result = $collections->first(function ($c) use ($d) {
                    return $this->normalizeString($c->movement_number) === $this->normalizeString($d->movement_number) && $c->account_id === $d->account_id && $c->payment_date === $d->payment_date && $c->amount_deposited === $d->amount_deposited;
                });

                if($result){
                    $deposit = Deposit::find($d->id);
                    $deposit->collection_detail_id = $result->id;
                    $deposit->save();
                }else{
                    $content = $d->id . "," . $d->document_number . "," . $d->movement_number . "," . $d->payment_date . ",S/." . $d->amount_deposited_format;
                    Storage::disk('archivos')->append($filename, $content);
                    // $this->info('No se pudo validar: [id => ' . $d->id . ', movement_number: ' . $d->movement_number) . ']';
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
        return intval($value);
    }
}
