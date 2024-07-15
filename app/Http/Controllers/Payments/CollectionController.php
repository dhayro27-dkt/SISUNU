<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\CollectionRequest;
use App\Models\Collection;
use App\Models\CollectionDetail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{
    public function index()
    {
        return view('pages.payments.collections.index');
    }

    public function getAllData(){
        $collections = Collection::with('collection_details')
                                    ->where('office_id', Collection::OFFICE_DA)
                                    ->orderBy('date_process', 'DESC')->paginate();
        return response()->json($collections, 200);
    }

    public function getFile(Collection $collection){
        $url = $collection->file_url;
        $date = Carbon::parse($collection->date_process)->format('d-m-Y');
        $name = $collection->description.'-'.$date.'.txt';

        return Storage::disk('archivos')->download($url, $name);
    }

    public function search(Request $request){
        $description = $request->description;
        $collections =Collection::with('collection_details')
                                ->where('office_id', Collection::OFFICE_DA)
                                ->whereHas('collection_details', function(Builder $query) use ($description){
                                    $query->where('movement_number', 'LIKE', '%'.$description.'%')
                                    ->orWhere('references', 'LIKE', '%'.$description.'%');
                                })
                                ->orderBy('date_process', 'DESC')
                                ->paginate();
        return response()->json($collections, 200);
    }

    public function store(CollectionRequest $request){
        ini_set('max_execution_time', 100000);

        DB::beginTransaction();
        try{
            $file = $request->file('file');
            $total_validated = 0;
            $total_records = 0;
            $total_payments = 0;
            $total_deposits = 0;
            $total_arrears = 0;
            $data_totals = '';
            $account_id = $request->account_id;
            $collections = array();
            $collection = null;
            $collection_details = null;

            $content = fopen($file,'r');

            while(!feof($content)){

                $line = fgets($content);
                $typeRegister = substr($line, 0, 2);

                if($typeRegister === "01"){
                    $data_collection = $this->getDataCollection($line);
                    $collection = Collection::create($data_collection);

                    $dateFile = Carbon::parse($data_collection['date_process']);
                    $dateFile = $dateFile->subDay(30)->format('Y-m-d');
                    $collections = CollectionDetail::where('office_id', Collection::OFFICE_DA)
                                                    ->where('payment_date', '>=', $dateFile)
                                                    ->get();
                }

                if($typeRegister === "02"){
                    $data = $this->getCollectionDetails($collections, $collection, $line, $total_validated, $account_id);
                    $collection_details[] = $data['details'];
                    $total_validated = $data['total_validated'];
                }

                if($typeRegister === "03"){
                    $total_records = substr($line, 2, 9);
                    $total_payments = $this->convertStringToDecimal(substr($line, 11, 15));
                    $total_deposits = $this->convertStringToDecimal(substr($line, 26, 15));
                    $total_arrears = $this->convertStringToDecimal(substr($line, 41, 15));
                    $data_totals = substr($line, 0, 56);
                }

            }

            fclose($content);

            $details = CollectionDetail::insert($collection_details);

            $collection->update([
                'total_records' => intval($total_records),
                'total_payments' => $total_payments,
                'total_deposits' => $total_deposits,
                'total_arrears' => $total_arrears,
                'data_totals' => $data_totals,
                'total_validated' => $total_validated,
                'file_url' => $file->store('recaudos', 'archivos')
            ]);

            DB::commit();

            return response()->json(['data' => $details, 'message' => 'Se guardó con éxito!'], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return $e;
            // something went wrong
        }

    }

    function convertStringToDecimal($string){
        $entero = substr($string, 0, 13);
        $decimal = substr($string, 13, 2);
        return intval($entero) + (intval($decimal)/100);
    }

    function convertStringToDate($string){
        return substr($string, 0, 4)."-".substr($string, 4, 2)."-".substr($string, 6, 2);
    }

    function getDataCollection($line){
        $ruc = substr($line, 2, 11);
        $class_code = substr($line, 13, 3);
        $type_currency = substr($line, 16, 3);
        $date_process = $this->convertStringToDate(substr($line, 19, 8));
        $collection_account = substr($line, 27, 18);
        $data_headboard = substr($line, 0, 45);

        //guardando la cabecera del recaudo
        $collection = array(
            'description' => 'RECAUDO13247',
            'ruc' => $ruc,
            'class_code' => $class_code,
            'type_currency' => $type_currency,
            'date_process' => $date_process,
            'collection_account' => $collection_account,
            'data_headboard' => $data_headboard,
            'office_id' => Collection::OFFICE_DA
        );

        return $collection;
    }

    function getCollectionDetails($collections, $collection, $line, $total_validated, $account_id){
        $customer_name = substr($line, 2, 30);
        $references = substr($line, 32, 48);
        $source_amount = $this->convertStringToDecimal(substr($line, 80, 15));
        $amount_deposited = $this->convertStringToDecimal(substr($line, 95, 15));
        $delinquent_amount = $this->convertStringToDecimal(substr($line, 110, 15));
        $payment_office = substr($line, 125, 4);
        $movement_number = substr($line, 129, 6);
        $payment_date = $this->convertStringToDate(substr($line, 135, 8));
        $value_type = $this->getValueType(substr($line, 143, 2));
        $input_channel = $this->getChannel(substr($line, 145, 2));
        $data_details = substr($line, 0, 152);
        $account_id = $account_id;
        $state = 1;
        $observation = "";
        
        //verificando si el recaudo ya ha sido ingresado CollectionDetail::where('data_details', $data_details)->first()
        $collectionDetail = $this->verifyCollectionExist($collections, $data_details);
        if($collectionDetail){
            $state = 4; //duplicado
            $observation = "El recaudo fue subido el " . $collectionDetail->payment_date;
            //actualizando el total de recaudos validados
            $total_validated++;
        }

        $details = array(
            'customer_name' => utf8_encode($customer_name),
            'references' => utf8_encode($references),
            'source_amount' => $source_amount,
            'amount_deposited' => $amount_deposited,
            'delinquent_amount' => $delinquent_amount,
            'payment_office' => $payment_office,
            'movement_number' => $movement_number,
            'payment_date' => $payment_date,
            'value_type' => $value_type,
            'input_channel' => $input_channel,
            'data_details' => utf8_encode($data_details),
            'observation' => $observation,
            'office_id' => Collection::OFFICE_DA,
            'state' => $state,
            'account_id' => $account_id,
            'collection_id' => $collection->id
        );

        return [
            'details' => $details,
            'total_validated' => $total_validated
        ];
    }

    function verifyCollectionExist($collections, $data_details){
        foreach($collections as $collection){
            if($collection->data_details == $data_details) return $collection;
        }
        return [];
    }

    function getValueType($code){
        $valueTypes = array(
            "01" => "Efectivo",
            "02" => "Cargo en cuenta",
            "03" => "Cheque BBVA o propio Banco",
            "04" => "Cheque otro Banco",
            "07" => "Tarjeta de crédito",
        );

        return $valueTypes[$code];
    }

    function getChannel($code){
        $channels = array(
            "01" => "TF (Terminal Financiero-Ventanilla)",
            "02" => "MC (Cajero Automático)",
            "03" => "BT (Banca Telefónica)",
            "04" => "CN (Banca por Internet)",
            "06" => "RD (Red de Agentes)",
            "07" => "PL (Pagos en Línea)",
        );

        return $channels[$code];
    }

    public function destroy(Collection $collection)
    {
        $collection->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
