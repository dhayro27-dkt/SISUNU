<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class OneVariable extends TCPDF
{
    protected $convocatory_name;
    protected $modality_name;
    protected $headquarters = [];
    protected $footerHeadquarters = [];
    protected $headquarter_name = "";
    protected $modalities;
    protected $exam_place = '';
    protected $report_type = '';
    protected $boolFactor = false;
    protected $factorArt = '';

	public function __construct($convocatory_name, $modality_name, $exam_place, $report_type, $factorArt = "", $orientation='P', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->modality_name = $modality_name;
        $this->report_type = $report_type;
        $this->exam_place = $exam_place;
        $this->factorArt = $factorArt;
        
        parent::__construct($orientation,$unit,$format);
    }

    public function Header()
    {
        $date_now = Carbon::now()->isoFormat('LL');
        $date_now = str_replace('septiembre', 'setiembre', $date_now);

        $line = 0;
	    $this->Image(public_path().'/img/logo-unu.png',14,10,16);
        $this->ln(7);
        $this->SetFont('helvetica','B',12);
	    $this->Cell(0,4,'UNIVERSIDAD NACIONAL DE UCAYALI',$line,1,'C');
	    $this->SetFont('helvetica','',9);
	    $this->Cell(0,4,'VICERRECTORADO ACADÉMICO',$line,1,'C');
	    $this->Cell(0,4,'OFICINA GENERAL DE ADMISIÓN',$line,1,'C');
	    $this->Cell(0,4,$this->convocatory_name,$line,1,'C');
	    $this->Cell(0,4,$this->modality_name,$line,1,'C');
	    $this->Cell(0,4,$this->exam_place,$line,1,'C');
        $this->ln(3);
	    $this->SetFont('helvetica','B',10);
	    $this->Cell(0,4,$this->report_type,$line,1,'C');

        $this->ln(3);
	    $this->SetFont('helvetica','',9);
	    $this->Cell(0,4,'Pucallpa, '. $date_now,$line,1,'R');
	    $this->Line(10, $this->GetY() + 1, 200, $this->GetY() + 1);

        $this->ln(1);

        // $data = [
        //     (Object)['text' => 'N°', 'width' => 10, 'height' => 5],
        //     (Object)['text' => 'ORDEN GENERAL', 'width' => 15, 'height' => 5],
        //     (Object)['text' => 'CÓDIGO (DNI)', 'width' => 15, 'height' => 5],
        //     (Object)['text' => 'APELLIDOS Y NOMBRES', 'width' => 60, 'height' => 5],
        //     (Object)['text' => 'CARRERA PROFESIONAL', 'width' => 40, 'height' => 5],
        //     (Object)['text' => 'PUNTAJE TOTAL', 'width' => 30, 'height' => 5],
        //     (Object)['text' => 'ESTADO', 'width' => 20, 'height' => 5],
        // ];

	    $this->SetFont('Arial','',7);
	    $this->Cell(10, 7.5, 'N°', $line, 0, 'C');

        $x = $this->getX();
        $y = $this->getY();
        $cellWidth = 15;

        $_x = $cellWidth;
        $this->setXY($x, $y + 0.55);
        $this->MultiCell($cellWidth, 7.5, "ORDEN GENERAL",$line,'C');

        $this->setXY($x + $cellWidth, $y + 0.55);
        $this->MultiCell($cellWidth, 7.5, "CÓDIGO EXAMEN",$line,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y);
        $cellWidth = 60;
        $this->Cell($cellWidth,7.5, "APELLIDOS Y NOMBRES",$line , 1,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y);
        $cellWidth = 40;
        $this->Cell($cellWidth,7.5, "CARRERA PROFESIONAL",$line , 1,'C');

        $_x += $cellWidth;
        $cellWidth = 30;
        if($this->boolFactor) {
            $this->setXY($x + $_x, $y + 0.55);
            $this->MultiCell($cellWidth, 7.5, "PUNTAJE TOTAL\nRGA (ART. N° " . $this->factorArt . ")", $line,'C');
        }else{
            $this->setXY($x + $_x, $y);
            $this->Cell($cellWidth,7.5, "PUNTAJE TOTAL",$line , 1,'C');
        }

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y);
        $cellWidth = 20;
        $this->Cell($cellWidth,7.5, "ESTADO",$line , 1,'C');

	    $this->Line(10, $this->GetY(), 200, $this->GetY());

        // $ancho = 30;
        // $alto = 10;
        // $texto = "Este es un texto largo que debería hacer que la celda se divida en múltiples líneas si no cabe en una sola fila.";
        // $numLineas = $this->getNumLines($texto, $ancho);
        // $this->MultiCell($ancho, $alto, $texto, 1, 'L', false);

        // $this->SetFont('helvetica','',7);
        // $this->Cell(10,3.75,"1",$line , 0,'C');
        // $this->Cell(15,3.75,"3651",$line , 0,'C');
        // $this->Cell(15,3.75,"74500488",$line , 0,'C');
        // $this->Cell(60,3.75," POLO QUISPE JOSE LUIS",$line , 0,'L');
        // $this->Cell(40,3.75,"SCP-C - ING.SISTEMAS",$line , 0,'C');
        // $this->Cell(30,3.75,"38.50",$line , 0,'C');
        // $this->Cell(20,3.75,"INGRESÓ",$line , 1,'C');
        $this->SetMargins(10, $this->GetY(), 10);
    }

    // Pie de página personalizado
    public function Footer() 
    {
        $y = -20;
        $this->SetY($y);
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        $this->SetFont('helvetica', '', 10);

        $this->SetY($y + 4);
        $this->Cell(0, 3, 'Página ' . $this->getPageNumGroupAlias() . ' de ' . $this->getPageGroupAlias(), 0, 0, 'C');

        $this->SetY($y + 1);
        $this->SetFont('helvetica', '', 6);
        $this->Cell(0, 3, "RGA => REGLAMENTO GENERAL DE ADMISIÓN DE PREGRADO", 0, 1);
        $this->Cell(0, 3, "NSP => NO SE PRESENTÓ", 0, 1);
        foreach($this->footerHeadquarters as $h){
            $this->Cell(0, 3, $h->abreviature . " => " . $h->name, 0, 1);
        }
    }

    public function setModalities($modalities)
    {
        $this->modalities = $modalities;
    }

    public function setBoolFactor($boolFactor)
    {
        $this->boolFactor = $boolFactor;
    }

    public function setHeadquarters($headquarters)
    {
        $this->headquarters = $headquarters;
        $headquarter = [];
        foreach($headquarters as $h){
            $headquarter[] = $h->name;
        }

        $this->headquarter_name = implode(' / ', $headquarter);
    }

    public function setFooterHeadquarters($footerHeadquarters){
        $this->footerHeadquarters = $footerHeadquarters;
    }

}
