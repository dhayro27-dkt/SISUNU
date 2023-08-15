<?php

namespace App\Observers;

use App\Models\Collection;
use Illuminate\Support\Facades\Storage;

class CollectionObserver
{

    /**
     * Handle the Collection "deleted" event.
     *
     * @param  \App\Models\Collection  $collection
     * @return void
     */
    public function deleting(Collection $collection)
    {
        $collection->collection_details()->delete();
        Storage::disk('archivos')->delete($collection->file_url);
    }

}
