<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class SimulacrumResults extends TCPDF
{
    protected $convocatory_name;
    protected $simulacrum_description;
    protected $headquarters = [];
    protected $footerHeadquarters = [];
    protected $headquarter_name = "";
    protected $modalities;
    protected $exam_place = '';
    protected $report_type = '';

	public function __construct($convocatory_name, $simulacrum_description, $exam_place, $report_type, $orientation='L', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->simulacrum_description = $simulacrum_description;
        $this->report_type = $report_type;
        $this->exam_place = $exam_place;
        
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
	    $this->Cell(0,4,$this->simulacrum_description,$line,1,'C');
	    $this->Cell(0,4,$this->exam_place,$line,1,'C');
        $this->ln(3);
	    $this->SetFont('helvetica','B',10);
	    $this->Cell(0,4,$this->report_type,$line,1,'C');

        $this->ln(3);
	    $this->SetFont('helvetica','',9);
	    $this->Cell(0,4,'Pucallpa, '. $date_now,$line,1,'R');
	    $this->Line(10, $this->GetY() + 1, 287, $this->GetY() + 1);

        $this->ln(1);

	    $this->SetFont('Arial','',7);
	    $this->Cell(10, 7.5, 'N°', $line, 0, 'C');

        $x = $this->getX();
        $y = $this->getY();
        $cellWidth = 15;

        $_x = $cellWidth;
        $this->setXY($x, $y + 0.55);
        $this->MultiCell($cellWidth, 7.5, "CÓDIGO EXAMEN",$line,'C');

        // $_x += $cellWidth;
        $this->setXY($x + $_x, $y);
        $cellWidth = 64;
        $this->Cell($cellWidth, 7.5, "APELLIDOS Y NOMBRES",$line , 1,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y);
        $cellWidth = 65;
        $this->Cell($cellWidth,7.5, "CARRERA PROFESIONAL",$line , 1,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y + 0.55);
        $cellWidth = 31;
        $this->MultiCell($cellWidth, 7.5, "N° DE RESPUESTAS ACERTADAS (+1)",$line,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y + 0.55);
        $cellWidth = 31;
        $this->MultiCell($cellWidth, 7.5, "N° DE RESPUESTAS EN BLANCO (+0.1)",$line,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y + 0.55);
        $cellWidth = 31;
        $this->MultiCell($cellWidth, 7.5, "N° DE RESPUESTAS ERRADAS (-0.01)",$line,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y);
        $cellWidth = 25;
        $this->Cell($cellWidth, 7.5, "PUNTAJE TOTAL",$line , 1,'C');

        $_x += $cellWidth;
        $this->setXY($x + $_x, $y);
        $cellWidth = 5;
        $this->Cell($cellWidth,7.5, "",$line , 1,'C');

	    $this->Line(10, $this->GetY(), 287, $this->GetY());

        $this->SetMargins(10, $this->GetY(), 10);
    }

    // Pie de página personalizado
    public function Footer() 
    {
        $y = -17;
        $this->SetY($y);
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        $this->SetFont('helvetica', '', 10);

        $this->SetY($y + 4);
        $this->Cell(0, 3, 'Página ' . $this->getPageNumGroupAlias() . ' de ' . $this->getPageGroupAlias(), 0, 0, 'C');

        if ($this->getPage() == 1) {
            $this->SetY($y + 1);
            $this->SetFont('helvetica', 'B', 6);
            $this->Cell(4, 3, "(*)", 0, 0);
            $this->SetFont('helvetica', '', 6);
            $this->Cell(0, 3, " =>  Exonerado del derecho de inscripción del Examen de Admisión", 0, 1);
            $this->SetFont('helvetica', 'B', 6);
            // $this->Cell(4, 3, "(**)", 0, 0);
            // $this->SetFont('helvetica', '', 6);
            // $this->Cell(0, 3, " =>  No se presentó en el examen", 0, 1);
        }
    }

    public function setModalities($modalities)
    {
        $this->modalities = $modalities;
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
