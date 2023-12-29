<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class ClassroomRegisters extends TCPDF
{
    protected $convocatory_name;
    protected $exam_place_name;
    protected $exam_name;
    protected $pavilion_number;
    protected $classroom_number;
    protected $total_desk_number;
    protected $exam_date;

	public function __construct($convocatory_name, $exam_name, $exam_place_name, $exam_date, $orientation='P', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->exam_name = $exam_name;
        $this->exam_place_name = $exam_place_name;
        $this->exam_date = $exam_date;
        
        parent::__construct($orientation,$unit,$format);
    }

    public function setPavilionNumber($pavilion_number)
    {
        $this->pavilion_number = $pavilion_number;
    }

    public function setClassroomNumber($classroom_number)
    {
        $this->classroom_number = $classroom_number;
    }

    public function setTotalDeskNumber($total_desk_number)
    {
        $this->total_desk_number = $total_desk_number;
    }

    public function Header()
    {
        $date_now = 'Pucallpa, '.Carbon::parse($this->exam_date)->isoFormat('LL');
        
        $line = 0;

        $this->Image(public_path().'/img/logo-unu.png',14,10,21);

        $this->ln(7);
        $this->SetFont('helvetica', 'B', 13);
        $this->Cell(0, 5, 'UNIVERSIDAD NACIONAL DE UCAYALI', $line, 1, 'C');
        
        $this->SetFont('helvetica','',9);
	    $this->Cell(0,4,'VICERRECTORADO ACADÉMICO',$line,1,'C');
	    $this->Cell(0,4,'DIRECCIÓN DE ADMISIÓN',$line,1,'C');
        $this->Cell(0,4,'COMISIÓN CENTRAL DE ADMISIÓN',$line,1,'C');
	    $this->Cell(0,4,$this->convocatory_name,$line,1,'C');
	    $this->Cell(0,4,$this->exam_name . " - " . $this->exam_place_name,$line,1,'C');
        
        $this->ln(2);
	    $this->SetFont('helvetica','B',9);
	    $this->Cell(0,4,"UBICACIÓN DE NÚMEROS DE CARPETAS DE POSTULANTES",$line,1,'C');
	    $this->SetFont('helvetica','',9);

        // $this->Line(10, $this->GetY() + 1, $this->getPageWidth() - 10, $this->GetY() + 1);

        $this->ln(3);
        $this->SetFont('helvetica','',9);

	    $this->Cell(20,4,'PABELLON',0,0);
	    $this->Cell(3,4,':',0,0);
	    $this->Cell(5,4,$this->pavilion_number,0,1, 'C');

	    $this->Cell(20,4,'AULA',0,0);
	    $this->Cell(3,4,':',0,0);
	    $this->Cell(5,4,$this->classroom_number,0,1, 'C');

	    $this->Cell(20,4,'CANTIDAD',0,0);
	    $this->Cell(3,4,':',0,0);
	    $this->Cell(5,4,$this->total_desk_number,0,0, 'C');
	    $this->Cell(162,4,$date_now,0,1,'R');

	    $this->ln(1);
	    $this->SetFont('helvetica','B',9);
	    $this->SetFillColor(231,231,231);
	    $this->Cell(15,10,'N°',1,0,'C', true);
	    $this->Cell(30,10,'CODIGO',1,0,'C', true);
	    $this->Cell(120,10,'APELLIDOS Y NOMBRES',1,0,'C', true);
	    $this->Cell(25,10,'N° CARPETA',1,1,'C', true);
        $this->SetFont('helvetica','',8);
        

        $this->SetMargins(10, $this->GetY(), 10);
    }

    // Pie de página personalizado
    public function Footer() {
        // Agregar una línea debajo del contenido del pie de página
        $this->SetY(-17); // Posiciona el cursor a 25 unidades desde el borde inferior
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        // Agregar la paginación alineada a la derecha
        $this->SetFont('helvetica', '', 10);

        $totalPages = $this->getAliasNbPages();

        $this->SetY(-16);
        $this->Cell(0, 3, 'Página ' . $this->getPageNumGroupAlias() . ' de ' . $this->getPageGroupAlias(), 0, 0, 'C');

    }
}
