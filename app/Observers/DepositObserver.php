<?php

namespace App\Observers;

use App\Models\Collection;
use App\Models\CollectionDetail;
use App\Models\Deposit;

class DepositObserver
{
    public function creating(Deposit $deposit)
    {
        if($deposit->collection_detail_id) {
            $cd = CollectionDetail::where('office_id', Collection::OFFICE_DA)
                                    ->where('id', $deposit->collection_detail_id)
                                    ->first();
            $cd->state = 2;
            $cd->save();
        };
    }

    public function updated(Deposit $deposit)
    {
        if($deposit->collection_detail_id) {
            $cd = CollectionDetail::where('office_id', Collection::OFFICE_DA)
                                    ->where('id', $deposit->collection_detail_id)
                                    ->first();
            $cd->state = 2;
            $cd->save();
        };
    }

    public function deleting(Deposit $deposit)
    {
        if($deposit->collection_detail_id) {
            $cd = CollectionDetail::where('office_id', Collection::OFFICE_DA)
                                    ->where('id', $deposit->collection_detail_id)
                                    ->first();
            $cd->state = 1;
            $cd->save();
        };
    }
}
