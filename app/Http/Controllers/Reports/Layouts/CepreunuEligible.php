<?php

namespace App\Http\Controllers\Reports\Layouts;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use TCPDF;

class CepreunuEligible extends TCPDF
{
    protected $modality = '';
    protected $place = '';
    protected $footerHeadquarters = [];
    protected $convocatory_name = '';

    public function __construct($orientation='P', $unit='mm', $format='A4'){
        parent::__construct($orientation,$unit,$format);
    }

    public function Header()
    {
        $line = 0;
        $line2 = 0;
        $date_now = Carbon::now()->isoFormat('LL');
        $date_now = str_replace('septiembre', 'setiembre', $date_now);
        
        $this->Image(public_path().'/img/logo-unu.png',14,7,15);

        $this->ln(7);
        $this->SetFont('helvetica', 'B', 11);
        $this->Cell(0, 5, 'UNIVERSIDAD NACIONAL DE UCAYALI', $line, 1, 'C');
        $this->SetFont('helvetica','',8);
	    $this->Cell(0,4,'VICERRECTORADO ACADÉMICO',$line,1,'C');

        $this->ln(2);
	    $this->Cell(0,4, $this->convocatory_name, $line,1,'C');
	    $this->Cell(0,4, $this->modality, $line,1,'C');
	    $this->Cell(0,4,'PUCALLPA',$line,1,'C');

        $this->ln(2);
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(0,4,'LISTADO DE POSTULANTES APTOS',$line,1,'C');

        $this->SetFont('helvetica','',8);
	    $this->Cell(0,4,'Pucallpa, '. $date_now,$line,1,'R');

        $this->ln(3);
        $this->SetFont('helvetica','B', 6);
        $this->Cell(8, 5.5, '#', $line2, 0, 'C');
        $this->Cell(14, 5.5, 'DOC. IDENT.', $line2, 0, 'C');
        $this->Cell(30, 5.5, 'APELLIDOS Y NOMBRES', $line2, 0, 'C');
        // $this->Cell(15, 3, 'CONTACTO', $line2, 0, 'C');
        // $this->Cell(15, 3, 'CORREO', $line2, 0, 'C');//ESTADO CIVIL
        $this->Cell(8, 5.5, 'SEXO', $line2, 0, 'C');

        $_x = $this->getX() + 27;
        $_y = $this->getY();
        $this->MultiCell(27, 3, "LUGAR DE\nNACIMIENTO", $line2, 'C');//PAIS-DEP-PROV-DIST
        $this->setXY($_x, $_y);

        // $this->Cell(18, 3, 'NACIONALIDAD', $line2, 0, 'C');
        $this->Cell(15, 5.5, 'FEC. NAC.', $line2, 0, 'C');
        $this->Cell(20, 5.5, 'DISCAPACIDAD', $line2, 0, 'C');
        $this->Cell(30, 5.5, 'DOMICILIO', $line2, 0, 'C'); //DEP-PROV-DIST-DIRECCIÓN
        $this->Cell(18, 5.5, 'PAIS COLEGIO', $line2, 0, 'C'); //
        $this->Cell(30, 5.5, 'NOMBRE COLEGIO', $line2, 0, 'C'); //

        $_x = $this->getX() + 17;
        $this->MultiCell(17, 3, "AÑO\nGRADUACIÓN", $line2, 'C'); //
        $this->setXY($_x, $_y);

        $this->Cell(22, 5.5, 'LENGUA MATERNA', $line2, 0, 'C'); //
        // $this->Cell(10, 3, 'IDENTIDAD ETNICA', $line2, 0, 'C'); //
        // $this->Cell(10, 3, 'LENGUA NATIVA', $line2, 0, 'C'); //
        $this->Cell(40, 5.5, 'CARRERA PROFESIONAL', $line2, 1, 'C'); //
        
        $this->Line(10, $this->getY(), 290, $this->getY());
    }

    public function Footer() 
    {
        $y = -20;
        $this->SetY($y);
        $this->Line(10, $this->GetY(), 290, $this->GetY());

        $this->SetFont('helvetica', '', 9);

        $this->SetY($y + 4);
        $this->Cell(0, 3, 'Página ' . $this->getPageNumGroupAlias() . ' de ' . $this->getPageGroupAlias(), 0, 0, 'C');

        $this->SetY($y + 1);
        $this->SetFont('helvetica', '', 6);
        foreach($this->footerHeadquarters as $h){
            $this->Cell(0, 3, $h->abreviature . " => " . $h->name, 0, 1);
        }
    }

    public function setConvocatory($convocatory)
    {
        $this->convocatory_name = $convocatory->process->name . ' - ' . $convocatory->name;
    }

    public function setModality($modality)
    {
        $this->modality = $modality;
    }

    public function setPlace($place)
    {
        $this->place = $place;
    }

    public function setFooterHeadquarters($footerHeadquarters){
        $this->footerHeadquarters = $footerHeadquarters;
    }
}