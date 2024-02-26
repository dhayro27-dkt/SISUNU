<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Http\Request;
use TCPDF;

class AssistanceEntrance extends TCPDF
{
    protected $convocatory_name;
    protected $exam_place_name;
    protected $constancy_type = null;
    protected $modality_name;

	public function __construct($constancy_type, $convocatory_name = '', $modality_name = '', $orientation='L', $unit='mm', $format='A4'){
        $this->constancy_type = $constancy_type;
        $this->convocatory_name = $convocatory_name;
        $this->modality_name = $modality_name;
        
        parent::__construct($orientation,$unit,$format);
    }

    public function Header()
    {
        $date_now = Carbon::now()->isoFormat('LL');
        $cType = $this->constancy_type ? 'INGRESO' : 'RESERVA DE VACANTE';
        $line = 0;
	    // Logo
	    $this->Image(public_path().'/img/logo-unu.png',14,10,16);

        $this->ln(7);
        $this->SetFont('helvetica', 'B', 13);
        $this->Cell(0, 5, 'UNIVERSIDAD NACIONAL DE UCAYALI', $line, 1, 'C');
        
        $this->SetFont('helvetica','',10);
	    $this->Cell(0,4,'VICERRECTORADO ACADÉMICO',$line,1,'C');
	    $this->Cell(0,4,'DIRECCIÓN DE ADMISIÓN',$line,1,'C');
        $this->Cell(0,4,'COMISIÓN CENTRAL DE ADMISIÓN',$line,1,'C');
	    $this->Cell(0,4,$this->convocatory_name,$line,1,'C');
	    $this->Cell(0,4,$this->modality_name,$line,1,'C');
        
        $this->ln(2);
	    $this->SetFont('helvetica','B',12);
	    $this->Cell(0,4,"ENTREGA DE CONSTANCIAS DE " . $cType,$line,1,'C');
	    $this->SetFont('helvetica','B',10);
        $this->SetFont('helvetica','',9);
        $this->Cell(267,4,$date_now,0,1,'R');
	    $this->ln(2);

		$this->SetFont('helvetica','B',7);
	    $this->SetFillColor(231,231,231);
        $y = $this->getY();
	    $this->Cell(18,10,'',1,0,'C', true); //NÚMERO CONSTANCIA
	    $this->Cell(18,10,'',1,0,'C', true); //TIPO DE DOCUMENTO

        $this->Cell(51,10,'APELLIDOS Y NOMBRES',1,0,'C', true);
        $this->Cell(70,10,'CARRERA PROFESIONAL',1,0,'C', true);
	    $this->Cell(38,10,'OBSERVACIÓN',1,0,'C', true);
	    $this->Cell(36,10,'FIRMA',1,0,'C', true);
	    $this->Cell(36,10,'HUELLA DIGITAL',1,1,'C', true);
        $_y = $this->getY();
        $_x = $this->getX();
        $this->Text(19, $y + 2, 'NÚMERO');
        $this->Text(16, $y + 5, 'CONSTANCIA');

        $this->Text(39, $y + 2, 'TIPO');
        $this->Text(34, $y + 5, 'DOCUMENTO');


        $this->setXY($_x, $_y);
		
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
        $this->Cell(0, 3, 'Página ' . $this->PageNo() . ' de ' . $this->getAliasNbPages(), 0, 0, 'C');

    }
}
