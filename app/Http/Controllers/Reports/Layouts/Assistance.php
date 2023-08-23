<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class Assistance extends TCPDF
{
    protected $convocatory_name;
    protected $exam_place_name;
    protected $headquarters = [];
    protected $modalities;
    protected $classroom_number = '';

	public function __construct($convocatory_name, $exam_place_name, $orientation='P', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->exam_place_name = $exam_place_name;
        
        parent::__construct($orientation,$unit,$format);
    }

    public function setClassroomNumber($classroom_number){
        $this->classroom_number = $classroom_number;
    }

    public function setModalities($modalities)
    {
        $this->modalities = $modalities;
    }

    public function setHeadquarters($modalities)
    {
        $this->modalities = $modalities;
    }

    public function Header()
    {
        $headquarter_name = implode(' / ', $this->headquarters);
        $date_now = Carbon::now()->isoFormat('DD [de] MMMM [de] YYYY');
        
        $line = 0;

	    // Logo
	    $this->Image(public_path().'/img/logo-unu.png',14,10,16);
	    // helvetica bold 15
	    // Move to the right
	    //$this->Cell(80);
	    // Title
	    $this->SetFont('helvetica','B',12);
		$this->ln(15);
	    $this->Cell(0,6, 'ASISTENCIA DE POSTULANTES AL EXAMEN DE ADMISIÓN',$line,1,'C');
		$this->ln(15);

		$this->SetFont('helvetica','B',10);
		$this->Cell(0,7,' PROCESO DE ADMISIÓN',1,0);
		$this->setX(65);
	    $this->Cell(5,7,':',0,0);
		$this->SetFont('helvetica','',10);
	    $this->Cell(85,7, $this->convocatory_name ,0,1);

		$this->SetFont('helvetica','B',10);
		$this->Cell(0,7,' MODALIDAD',1,0);
		$this->setX(65);
	    $this->Cell(5,7,': ',0,0);
		$this->SetFont('helvetica','',10);
	    $this->Cell(85,7, $this->modalities ,0,1);

		$this->SetFont('helvetica','B',10);
		$this->Cell(0,7,' SEDE',1,0);
		$this->setX(65);
	    $this->Cell(5,7,': ',0,0);
		$this->SetFont('helvetica','',10);
	    $this->Cell(85,7, $headquarter_name ,0,1);

		$this->SetFont('helvetica','B',10);
		$this->Cell(0,7,' FECHA',1,0);
		$this->setX(65);
	    $this->Cell(5,7,': ',0,0);
		$this->SetFont('helvetica','',10);
	    $this->Cell(85,7,$date_now,0,1);

	    $this->ln(2);


		$this->SetFont('helvetica','B',8);
	    $this->SetFillColor(83, 129, 54);
		$this->SetTextColor(255,255,255);
		$this->Cell(0,9,'AULA: ' . $this->classroom_number,1,1,'C', true);
	    $this->Cell(8,9,'N°',1,0,'C', true);
	    $this->Cell(18,9,'CODIGO',1,0,'C', true);
	    $this->Cell(35,9,'APELLIDO PATERNO',1,0,'C', true);
	    $this->Cell(35,9,'APELLIDO MATERNO',1,0,'C', true);
	    $this->Cell(38,9,'NOMBRE(S)',1,0,'C', true);
	    $this->Cell(67,9,'CARRERA PROFESIONAL',1,0,'C', true);
	    // $this->Cell(20,9,'FOTO',1,0,'C', true);
	    $this->Cell(38,9,'FIRMA',1,0,'C', true);
	    $this->Cell(38,9,'HUELLA DIGITAL',1,1,'C', true);
		
        $this->SetMargins(10, $this->GetY(), 10);
    }

    // Pie de página personalizado
    public function Footer() {
        // Agregar una línea debajo del contenido del pie de página
        $this->SetY(-17); // Posiciona el cursor a 25 unidades desde el borde inferior
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        // Agregar la paginación alineada a la derecha
        $this->SetFont('helvetica', '', 8);

        $totalPages = $this->getAliasNbPages();

        $this->SetY(-16);
        $this->Cell(0, 5, 'Página ' . $this->getPage() . ' de ' . $totalPages, 0, 0, 'R');

        $this->SetY(-16);
        $this->SetFont('helvetica', '', 6);
        foreach($this->headquarters as $h){
            $this->Cell(0, 3, $h->abreviature . " => " . $h->name, 0, 1);
        }

    }
}
