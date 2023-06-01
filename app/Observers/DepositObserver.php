<?php

namespace App\Observers;

use App\Models\CollectionDetail;
use App\Models\Deposit;
use App\Models\PaymentConcept;

class DepositObserver
{
    public function creating(Deposit $deposit)
    {
        if($deposit->collection_detail_id) {
            $cd = CollectionDetail::find($deposit->collection_detail_id);
            $cd->state = 2;
            $cd->save();
        };

        // $concept = PaymentConcept::find($deposit->payment_concept_id);
        // if($concept->type) $deposit->state = 1;
        // else $deposit->state = 0;
    }

    public function updated(Deposit $deposit)
    {
        if($deposit->collection_detail_id) {
            $cd = CollectionDetail::find($deposit->collection_detail_id);
            $cd->state = 2;
            $cd->save();
        };

        // $concept = PaymentConcept::find($deposit->payment_concept_id);
        // if($concept->type) $deposit->state = 1;
        // else $deposit->state = 0;
    }

    public function deleting(Deposit $deposit)
    {
        if($deposit->collection_detail_id) {
            $cd = CollectionDetail::find($deposit->collection_detail_id);
            $cd->state = 1;
            $cd->save();
        };
    }
}
