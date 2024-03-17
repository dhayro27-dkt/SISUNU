<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class MoreVariable extends TCPDF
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
    protected $variables = [];
    protected $formula = '';

	public function __construct($convocatory_name, $modality_name, $variables, $formula, $exam_place, $report_type, $orientation='L', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->modality_name = $modality_name;
        $this->report_type = $report_type;
        $this->exam_place = $exam_place;
        $this->variables = $variables;
        $this->formula = $formula;
        
        parent::__construct($orientation,$unit,$format);
    }

    public function Header()
    {
        $date_now = Carbon::now()->isoFormat('LL');
        $date_now = str_replace('septiembre', 'setiembre', $date_now);
        $totalWidthVariables = 87 / count($this->variables);

        $line = 0;
	    $this->Image(public_path().'/img/logo-unu.png',14,10,16);
        $this->ln(7);
        $this->SetFont('helvetica','B',12);
	    $this->Cell(0,4,'UNIVERSIDAD NACIONAL DE UCAYALI',$line,1,'C');
	    $this->SetFont('helvetica','',9);
	    $this->Cell(0,4,'VICERRECTORADO ACADÉMICO',$line,1,'C');
	    $this->Cell(0,4,'DIRECCIÓN DE ADMISIÓN',$line,1,'C');
	    $this->Cell(0,4,$this->convocatory_name,$line,1,'C');
	    $this->Cell(0,4,$this->modality_name,$line,1,'C');
	    $this->Cell(0,4,$this->exam_place,$line,1,'C');
        $this->ln(3);
	    $this->SetFont('helvetica','B',10);
	    $this->Cell(0,4,$this->report_type,$line,1,'C');

        $this->ln(3);
	    $this->SetFont('helvetica','',9);
	    $this->Cell(0,4,'Pucallpa, '. $date_now,$line,1,'R');
	    $this->Line(10, $this->GetY() + 1, 287, $this->GetY() + 1);

        $this->ln(1);

	    $this->SetFont('helvetica','',7);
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
        $cellWidth = 87;
        $this->setXY($x + $_x, $y + 0.2);
        $this->Cell($cellWidth, 3, 'PUNTAJES', $line, 0, 'C');
        $this->Line($_x + 20, $y + 3.5, $_x + 20 + $cellWidth, $y + 3.5);
        $_x -= $cellWidth;


        foreach($this->variables as $v){
            $_x += $cellWidth;
            $cellWidth = $totalWidthVariables;
            $this->setXY($x + $_x, $y + 3.8);
            $this->MultiCell($cellWidth, 2.7, $v['variable'], $line,'C');
        }

        $_x += $cellWidth;
        $cellWidth = 30;
        $this->setXY($x + $_x, $y + 0.2);
        $this->Cell($cellWidth, 7.5, 'PUNTAJE TOTAL', $line, 0, 'C');

        $_x += $cellWidth;
        $cellWidth = 20;
        $this->setXY($x + $_x, $y);
        $this->Cell($cellWidth,7.5, "ESTADO",$line , 1,'C');

	    $this->Line(10, $this->GetY(), 287, $this->GetY());

        $this->SetMargins(10, $this->GetY(), 10);
    }

    // Pie de página personalizado
    public function Footer() 
    {
        $y = -40;
        
        $this->SetY($y);
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        $this->SetFont('helvetica', '', 10);

        $this->SetY($y + 4);
        $this->Cell(0, 3, 'Página ' . $this->getPageNumGroupAlias() . ' de ' . $this->getPageGroupAlias(), 0, 0, 'C');

        $this->SetY($y + 1);
        // $this->SetFont('helvetica', 'B', 6);
        // $this->Cell(0, 3, "NOTA", 0, 1);
        $this->SetFont('helvetica', '', 6);
        // $this->Cell(0, 3, "RGA => REGLAMENTO GENERAL DE ADMISIÓN DE PREGRADO", 0, 1);
        $this->Cell(0, 3, "PUNTAJE TOTAL => " . $this->formula, 0, 1);
        foreach($this->variables as $v){
            $this->Cell(0, 3, $v['variable'] . " => " . $v['description'], 0, 1);
        }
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
