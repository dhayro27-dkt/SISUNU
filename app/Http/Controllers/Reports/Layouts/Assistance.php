<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class Assistance extends TCPDF
{
    protected $convocatory_name;
    protected $exam_name;
    protected $exam_place_name;
    protected $headquarters = [];
    protected $footerHeadquarters = [];
    protected $headquarter_name = "";
    protected $modalities;
    protected $exam_date = '';
    protected $exam_type = '';
    protected $pavilion_number = '';
    protected $classroom_number = '';
    protected $total_desk_number = '';

	public function __construct($convocatory_name, $exam_name, $exam_place_name, $exam_date, $exam_type, $orientation='P', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->exam_name = $exam_name;
        $this->exam_place_name = $exam_place_name;
        $this->exam_date = $exam_date;
        $this->exam_type = $exam_type;
        
        parent::__construct($orientation,$unit,$format);
    }

    public function setClassroomNumber($classroom_number)
    {
        $this->classroom_number = $classroom_number;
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

    public function setPavilionNumber($pavilion_number)
    {
        $this->pavilion_number = $pavilion_number;
    }

    public function setTotalDeskNumber($total_desk_number)
    {
        $this->total_desk_number = $total_desk_number;
    }

    public function Header()
    {
        $date_now = Carbon::parse($this->exam_date)->isoFormat('LL');
        
        $line = 0;
	    $this->Image(public_path().'/img/logo-unu.png',14,7,16);

        $this->ln(7);
        $this->SetFont('helvetica', 'B', 13);
        $this->Cell(0, 5, 'PROCESO DE ADMISIÓN ' . $this->convocatory_name, $line, 1, 'C');
	    $this->Cell(0,4,$this->exam_name, $line,1,'C');
	    $this->Cell(0,4,$this->exam_place_name, $line,1,'C');

        $this->ln(2);
        $this->SetFont('helvetica', 'B', 16);
        $this->Cell(0, 5, 'LISTA DE ASISTENCIA DE POSTULANTES', $line, 1, 'C');

        $this->ln(1);
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 5, 'Pucallpa, ' . $date_now, $line, 1, 'R');

        $this->ln(1);
        $this->SetFont('helvetica', '', 12);
        $this->Cell(63, 5, 'N° PABELLÓN', $line, 0, 'C');
        $this->Cell(64, 5, 'N° AULA', $line, 0, 'C');
        $this->Cell(63, 5, 'N° POSTULANTES', $line, 1, 'C');
        $this->SetFont('helvetica', 'B', 14);
        $this->Cell(60, 5, $this->pavilion_number, 1, 0, 'C');
        $this->Cell(3, 5, '', $line, 0, 'C');
        $this->Cell(64, 5, $this->classroom_number, 1, 0, 'C');
        $this->Cell(3, 5, '', $line, 0, 'C');
        $this->Cell(60, 5, $this->total_desk_number, 1, 1, 'C');

        $this->ln(2);
    }

    // Pie de página personalizado
    public function Footer() {
        $x = 10;
        $y = -40;
        $this->setXY($x, $y);
        $this->Cell(0, 21, '', 1, 0, 'C');

        $this->setXY($x, $y + 24);
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(0, 5, 'FOR-PM01.02.004-V1.1', 0, 0, 'R');

        $this->setXY($x + 2, $y + 1);
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(0, 6, 'OBSERVACIONES', 0, 0, 'L');

        $y += 5;

        $this->Line(45, $this->GetY() + 5, $this->getPageWidth() - 15, $this->GetY() + 5);
        $this->Line(12, $this->GetY() + 10, $this->getPageWidth() - 15, $this->GetY() + 10);
        $this->Line(12, $this->GetY() + 15, $this->getPageWidth() - 15, $this->GetY() + 15);

        // Agregar una línea debajo del contenido del pie de página
        $this->SetY(-16); // Posiciona el cursor a 25 unidades desde el borde inferior
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        // Agregar la paginación alineada a la derecha
        $this->SetFont('helvetica', '', 10);

        $this->SetY(-14);
        $this->Cell(0, 3, 'Página ' . $this->getPageNumGroupAlias() . ' de ' . $this->getPageGroupAlias(), 0, 0, 'C');

        $this->SetY(-15);
        $this->SetFont('helvetica', '', 6);
        foreach($this->footerHeadquarters as $h){
            $this->Cell(0, 3, $h->abreviature . " => " . $h->name, 0, 1);
        }

    }
}
