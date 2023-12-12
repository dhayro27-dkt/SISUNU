<?php

namespace App\Http\Controllers\Reports\Layouts;

use Illuminate\Support\Facades\Storage;
use TCPDF;

class Constancy extends TCPDF
{
    protected $wallpaperImage = null;

    public function __construct($wallpaperImage, $orientation='P', $unit='mm', $format='A4'){
        $this->wallpaperImage = $wallpaperImage;
        parent::__construct($orientation,$unit,$format);
    }

    public function Header()
    {
        $bMargin = $this->getBreakMargin();
        $this->SetAutoPageBreak(false, 0);
        
        $img_file = Storage::disk('archivos')->path($this->wallpaperImage);
        $this->Image($img_file, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);

        $this->SetAutoPageBreak('', $bMargin);
        $this->setPageMark();
    }

}