<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\CollectionDetail;
use Illuminate\Http\Request;

class CollectionDetailController extends Controller
{
    public function disable(CollectionDetail $collection_detail, Request $request){
            $collection_detail->update(['state' => $request->state, 'observation' => $request->observation]);
            $collection = $collection_detail->collection;

            return response()->json(['data' => ['state' => $collection_detail->state,
                                                'total_validated' => $collection->total_validated,
                                                'percentage' => $collection->percentage],
                                                'message' => 'Se inhabilitó con éxito!'],
                                    200);
    }

    public function getAllData(Request $request){
        $data_search = $request->data_search;
        $collection_details = CollectionDetail::with('account', 'account.paymentEntity')
                                                ->where('office_id', Collection::OFFICE_DA)
                                                ->where('state', '<>', 4)
                                                ->where(function($query) use ($data_search){
                                                    $query->where('movement_number', 'LIKE', '%'.$data_search.'%')
                                                    ->orWhere('references', 'LIKE', '%'.$data_search.'%');
                                                })
                                                ->limit(10)
                                                ->get();
        // dd($collection_details);
        return response()->json($collection_details, 200);
    }
}
