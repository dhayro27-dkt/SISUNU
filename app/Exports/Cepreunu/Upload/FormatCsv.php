<?php

namespace App\Exports\Cepreunu\Upload;;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class FormatCsv implements FromView, WithTitle
{
    public function view(): View
    {
        return view('exports.cepreunu.upload.format');
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'FORMATO';
    }
}
