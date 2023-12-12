<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class GeneralRegisters extends TCPDF
{
    protected $convocatory_name;
    protected $exam_name;
    protected $exam_place_name;
    protected $exam_date = '';
    protected $headquarters;

	public function __construct($convocatory_name, $exam_name, $exam_place_name, $exam_date, $headquarters, $orientation='P', $unit='mm', $format='A4'){
        $this->convocatory_name = $convocatory_name;
        $this->exam_name = $exam_name;
        $this->exam_place_name = $exam_place_name;
        $this->exam_date = $exam_date;
        $this->headquarters = $headquarters;
        
        parent::__construct($orientation,$unit,$format);
    }

    public function Header()
    {
        $date_now = Carbon::parse($this->exam_date)->isoFormat('LL');
        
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
	    $this->Cell(0,4,"PADRON GENERAL DE POSTULANTES",$line,1,'C');
	    $this->SetFont('helvetica','',9);
	    $this->Cell(0,4,"Pucallpa, " . $date_now,$line,1,'R');

        $this->Line(10, $this->GetY() + 1, $this->getPageWidth() - 10, $this->GetY() + 1);

        $this->ln();
        $this->SetFont('helvetica', '', 6);
	    $this->SetFillColor(231,231,231);
	    $this->Cell(10,7,'N°',1,0,'C', true);
	    $this->Cell(15,7,'CODIGO',1,0,'C', true);
	    $this->Cell(60,7,'APELLIDOS Y NOMBRES',1,0,'C', true);
	    $this->Cell(70,7,'CARRERA PROFESIONAL',1,0,'C', true);
	    $this->Cell(13,7,'PABELLON',1,0,'C', true);
	    $this->Cell(10,7,'AULA',1,0,'C', true);
	    $this->Cell(12,7,'CARPETA',1,1,'C', true);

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
