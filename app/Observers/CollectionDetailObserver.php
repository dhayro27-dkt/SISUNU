<?php

namespace App\Observers;

use App\Models\Collection;
use App\Models\CollectionDetail;

class CollectionDetailObserver
{

    /**
     * Handle the CollectionDetail "updated" event.
     *
     * @param  \App\Models\CollectionDetail  $collectionDetail
     * @return void
     */
    public function updated(CollectionDetail $collectionDetail)
    {
        $collection = Collection::find($collectionDetail->collection_id);
        if($collectionDetail->state != 1) $collection->total_validated = $collection->total_validated + 1;
        else $collection->total_validated = $collection->total_validated - 1;
        $collection->save();
    }

    /**
     * Handle the CollectionDetail "deleted" event.
     *
     * @param  \App\Models\CollectionDetail  $collectionDetail
     * @return void
     */
    public function deleted(CollectionDetail $collectionDetail)
    {
        if($collectionDetail->state != 1){
            $collection = Collection::find($collectionDetail->collection_id);
            $collection->total_validated = $collection->total_validated - 1;
            $collection->save();
        }
    }

}
