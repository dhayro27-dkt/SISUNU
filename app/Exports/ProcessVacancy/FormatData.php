<?php

namespace App\Exports\ProcessVacancy;

use App\Models\Headquarter;
use App\Models\Modality;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class FormatData implements FromView, WithTitle
{
    public function view(): View
    {
    	$modalities = Modality::select('id', 'code', 'name', 'abbreviature')->where('state', 1)->get();

    	$headquarters = Headquarter::with(['careers' => function($query){
    		$query->where('state', 1);
    	}])->withCount(['careers' => function($query){
    		$query->where('state', 1);
    	}])->where('state', 1)->get();

        return view('exports.processVacancy.data', [
            'modalities' => $modalities,
            'headquarters' => $headquarters
        ]);
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Formato-convertir-csv';
    }
}
