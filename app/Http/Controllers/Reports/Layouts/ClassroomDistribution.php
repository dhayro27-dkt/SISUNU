<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class ClassroomDistribution extends TCPDF
{
    protected $convocatory_name;
    protected $exam_place_name;
    protected $pavilion_number;
    protected $classroom_number;
    protected $total_desk_number;
    protected $areas;
    protected $exam_name;

	public function __construct($convocatory_name, $exam_name, $exam_place_name, $areas, $orientation='P', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->exam_name = $exam_name;
        $this->exam_place_name = $exam_place_name;
        $this->areas = $areas;
        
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
        $date_now = 'Pucallpa, ' . Carbon::now()->isoFormat('LL');
        
        $line = 0;

        $this->Image(public_path().'/img/logo-unu.png',14,10,21);

        $this->ln(7);
        $this->SetFont('helvetica', 'B', 13);
        $this->Cell(0, 5, 'UNIVERSIDAD NACIONAL DE UCAYALI', $line, 1, 'C');
        
        $this->SetFont('helvetica','',10);
	    $this->Cell(0,4,'VICERRECTORADO ACADÉMICO',$line,1,'C');
	    $this->Cell(0,4,'DIRECCIÓN DE ADMISIÓN',$line,1,'C');
        $this->Cell(0,4,'COMISIÓN CENTRAL DE ADMISIÓN',$line,1,'C');
	    $this->Cell(0,4,$this->convocatory_name,$line,1,'C');
	    $this->Cell(0,4,$this->exam_name . " - " . $this->exam_place_name,$line,1,'C');
        
	    $this->SetFont('helvetica','B',10);
	    $this->Cell(0,4,"DISTRIBUCIÓN DE EXÁMENES POR AULA Y ÁREA",$line,1,'C');
	    $this->SetFont('helvetica','',10);

        $this->Cell(0,2,$date_now,$line,1,'R');
        $this->SetFont('helvetica','B',10);
        // $this->Line(10, $this->GetY() + 1, $this->getPageWidth() - 10, $this->GetY() + 1);

        $this->ln(2);

        $width_total_cell = 110;
        $count_areas = count($this->areas);
        $width_cell = $width_total_cell/$count_areas;

        $this->SetFillColor(162, 217, 206);
        $this->SetTextColor(11, 83, 69);
        $this->Cell(60, 5, "", 0, 0, 'L', 0);
        $this->Cell($width_total_cell, 5, "AREAS", 1, 1, 'C', 1);
        $this->Cell(20, 5, "",1, 0, 'C',1);
        $this->Cell(15, 5, "N° PISO",1, 0, 'C',1);
        $this->Cell(25, 5, 'N° DE AULA',1, 0, 'C',1);

        foreach($this->areas as $a){
            $this->Cell($width_cell, 5, $a['name'], 1,0,'C',1);
        }
        // $this->SetFillColor(0, 255, 64);
        // $this->Cell(20, 5, "1",1, 0, 'C',1);
        // $this->SetFillColor(0, 255, 191);
        // $this->Cell(20, 5, "2",1, 0, 'C',1);
        // $this->SetFillColor(0, 128, 255);
        // $this->Cell(20, 5, "3",1, 0, 'C',1);
        // $this->SetFillColor(255, 255, 0);
        // $this->Cell(20, 5, "4",1, 0, 'C',1);
        // $this->SetFillColor(255, 128, 0);
        // $this->Cell(20, 5, "5",1, 0, 'C',1);
        // $this->SetFillColor(142, 155, 196);
        $this->Cell(20, 5, "TOTAL",1, 1, 'C',1);

        $this->SetMargins(10, $this->GetY(), 10);
    }

    // Pie de página personalizado
    public function Footer() {
        // Agregar una línea debajo del contenido del pie de página
        $this->SetY(-10); // Posiciona el cursor a 25 unidades desde el borde inferior
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        // Agregar la paginación alineada a la derecha
        $this->SetFont('helvetica', '', 10);

        $totalPages = $this->getAliasNbPages();

        $this->SetY(-9);
        $this->Cell(0, 5, 'Página ' . $this->getPage() . ' de ' . $totalPages, 0, 0, 'C');

    }
}
