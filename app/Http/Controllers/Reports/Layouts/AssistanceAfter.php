<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class AssistanceAfter extends TCPDF
{
    protected $convocatory_name;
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

	public function __construct($convocatory_name, $exam_place_name, $exam_date, $exam_type, $orientation='P', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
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
        $date_now = Carbon::parse($this->exam_date)->isoFormat('DD [de] MMMM [de] YYYY');
        
        $line = 0;
	    // Logo
	    $this->Image(public_path().'/img/logo-unu.png',14,10,16);
	    // helvetica bold 15
	    // Move to the right
	    //$this->Cell(80);
	    // Title

        $this->ln(7);
        $this->SetFont('helvetica', 'B', 13);
        $this->Cell(0, 5, 'UNIVERSIDAD NACIONAL DE UCAYALI', $line, 1, 'C');
        
        $this->SetFont('helvetica','',10);
	    $this->Cell(0,4,'VICERRECTORADO ACADÉMICO',$line,1,'C');
	    $this->Cell(0,4,'DIRECCIÓN DE ADMISIÓN',$line,1,'C');
        $this->Cell(0,4,'COMISIÓN CENTRAL DE ADMISIÓN',$line,1,'C');
	    $this->Cell(0,4,$this->convocatory_name,$line,1,'C');
	    $this->Cell(0,4,"EXAMEN DE ADMISIÓN - " . $this->exam_place_name,$line,1,'C');
        
        $this->ln(2);
	    $this->SetFont('helvetica','B',10);
	    $this->Cell(0,4,"CONTROL DE ASISTENCIA",$line,1,'C');
	    $this->SetFont('helvetica','B',10);
        $this->SetFont('Arial','',7);

	    $this->Cell(20,4,'PABELLON',0,0);
	    $this->Cell(3,4,':',0,0);
	    $this->Cell(5,4,$this->pavilion_number,0,1, 'C');

	    $this->Cell(20,4,'AULA',0,0);
	    $this->Cell(3,4,':',0,0);
	    $this->Cell(5,4,$this->classroom_number,0,1, 'C');

	    $this->Cell(20,4,'CANTIDAD',0,0);
	    $this->Cell(3,4,':',0,0);
	    $this->Cell(5,4,$this->total_desk_number,0,0, 'C');
	    $this->Cell(249,4,$date_now,0,1,'R');

	    $this->ln(2);

		$this->SetFont('helvetica','B',8);
	    $this->SetFillColor(231,231,231);
	    $this->Cell(22,12,'N° CARPETA',1,0,'C', true);
	    $this->Cell(18,12,'CODIGO',1,0,'C', true);

        if($this->exam_type === 'simulacrum'){
            $this->Cell(67,12,'APELLIDOS Y NOMBRES',1,0,'C', true);
            $this->Cell(73,12,'CARRERA PROFESIONAL',1,0,'C', true);
        }else{
            $this->Cell(60,12,'APELLIDOS Y NOMBRES',1,0,'C', true);
            $this->Cell(40,12,'MODALIDAD',1,0,'C', true);
            $this->Cell(40,12,'CARRERA PROFESIONAL',1,0,'C', true);
        }
	    
	    $this->Cell(20,12,'FOTO',1,0,'C', true);
	    $this->Cell(38,12,'FIRMA',1,0,'C', true);
	    $this->Cell(38,12,'HUELLA DIGITAL',1,1,'C', true);
		
        $this->SetMargins(10, $this->GetY(), 10);
    }

    // Pie de página personalizado
    public function Footer() {
        // Agregar una línea debajo del contenido del pie de página
        $this->SetY(-19); // Posiciona el cursor a 25 unidades desde el borde inferior
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());

        // Agregar la paginación alineada a la derecha
        $this->SetFont('helvetica', '', 10);

        $this->SetY(-15);
        $this->Cell(0, 3, 'Página ' . $this->getPageNumGroupAlias() . ' de ' . $this->getPageGroupAlias(), 0, 0, 'C');

        $this->SetY(-18);
        $this->SetFont('helvetica', '', 6);
        foreach($this->footerHeadquarters as $h){
            $this->Cell(0, 3, $h->abreviature . " => " . $h->name, 0, 1);
        }

    }
}
