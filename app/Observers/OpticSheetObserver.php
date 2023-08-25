<?php

namespace App\Observers;

use App\Models\OpticSheet;
use Illuminate\Support\Facades\Storage;

class OpticSheetObserver
{
    /**
     * Handle the OpticSheet "deleted" event.
     */
    public function deleting(OpticSheet $opticSheet)
    {
        if($opticSheet->type === 'identification') $opticSheet->identification_sheets()->delete();
        if($opticSheet->type === 'answer') $opticSheet->answer_sheets()->delete();
        if($opticSheet->type === 'key') $opticSheet->key_sheets()->delete();

        Storage::disk('archivos')->delete($opticSheet->path_file);
    }

}
