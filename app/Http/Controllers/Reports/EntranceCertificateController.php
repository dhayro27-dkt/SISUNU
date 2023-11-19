<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use TCPDF;

class EntranceCertificateController extends Controller
{
    public function generate()
    {
        $contenido = "<p style=\"text-align:center;\">&nbsp;</p><p style=\"text-align:center;\">&nbsp;</p><p style=\"text-align:center;\">&nbsp;</p><p style=\"text-align:center;\">&nbsp;</p><p style=\"text-align:center;\"><strong>UNIVERSIDAD NACIONAL DE UCAYALI</strong><br><strong>[PROCESO_ADMISION]</strong><br><strong>[CONVOCATORIA]</strong></p><p style=\"text-align:center;\"><strong>CONSTANCIA DE INGRESO</strong></p><p style=\"text-align:justify;\"><br>LA COMISIÓN CENTRAL DE ADMISIÓN DE LA UNIVERSIDAD NACIONAL DE UCAYALI, HACE CONSTAR:</p><p style=\"text-align:justify;\"><br>Que, <strong>[APELLIDOS], [NOMBRES]</strong>, identificado con <strong>[TIPO_DOCUMENTO] N° [NUMERO_DOCUMENTO]</strong> ha ingresado a la carrera profesional de <strong>[CARRERA_PROFESIONAL] - [SEDE_FILIAL]</strong>, modalidad de admisión por <strong>[MODALIDAD_ADMISION]</strong>, obteniendo <strong>[PUNTAJE_OBTENIDO]</strong> puntos, en el examen desarrollado el <strong>[FECHA_EXAMEN]</strong>.</p><p style=\"text-align:justify;\"><br>Se expide la presente constancia, para los trámites del proceso de matrícula en el Semestre Académico <strong>[SEMESTRE_ACADEMICO]</strong>.</p><p style=\"text-align:right;\">[FECHA_ACTUAL]</p>";

        // Crear una nueva instancia de TCPDF
        $pdf = new TCPDF();

        // Configurar el documento PDF
        $pdf->SetCreator('Tu Aplicación');
        $pdf->SetAuthor('Tu Nombre');
        $pdf->SetTitle('Título del PDF');
        $pdf->SetSubject('Asunto del PDF');

        // Agregar contenido al PDF con los datos del editor
        $pdf->AddPage();
        $pdf->writeHTML($contenido);

        // Guardar el PDF en el servidor o devolverlo al usuario
        $pdf->Output('documento.pdf', 'I');
    }
}
