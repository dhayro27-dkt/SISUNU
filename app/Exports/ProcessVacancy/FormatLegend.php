<?php

namespace App\Exports\ProcessVacancy;

use App\Models\Career;
use App\Models\Headquarter;
use App\Models\Modality;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class FormatLegend implements FromView, WithTitle
{
    public function view(): View
    {
    	$modalities = Modality::select('id', 'code', 'name', 'abbreviature')->where('state', 1)->get();

    	$headquarters = Headquarter::get();

    	$careers = Career::get();

        return view('exports.processVacancy.legend', [
            'modalities' => $modalities,
            'headquarters' => $headquarters,
            'careers' => $careers
        ]);
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Leyenda';
    }
}
