<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Reports\Layouts\AssistanceEntrance;
use App\Http\Controllers\Reports\Layouts\Constancy;
use App\Models\Authority;
use App\Models\CepreunuEnrollment;
use App\Models\CertificateModality;
use App\Models\ConvocatoryModality;
use App\Models\Enrollment;
use App\Models\EntranceCertificate;
use App\Models\FinalScore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\Return_;
use TCPDF;

class ReportEntranceCertificateController extends Controller
{
    public function generateEntranceCertificate($convocatory_modality_id, $order_by)
    {
        $cm = CertificateModality::with('entrance_certificate')
                                ->where('convocatory_modality_id', $convocatory_modality_id)
                                ->first();

        $data = $this->getDataEntrances($convocatory_modality_id, $order_by);

        $this->showConstancyToPdf($cm->entrance_certificate, $data, true);
    }

    public function generateReservationCertificate($convocatory_modality_id, $order_by)
    {
        $cm = CertificateModality::with('reservation_certificate')
                                ->where('convocatory_modality_id', $convocatory_modality_id)
                                ->first();

        $data = $this->getDataEntrances($convocatory_modality_id, $order_by);

        $this->showConstancyToPdf($cm->reservation_certificate, $data, true);
    }

    public function generateOneEntranceCertificate($convocatory_modality_id, $enrollment_id)
    {
        $cm = CertificateModality::with('entrance_certificate')
                                ->where('convocatory_modality_id', $convocatory_modality_id)
                                ->first();

        $data = $this->getDataOneEntrances($enrollment_id);

        $this->showConstancyToPdf($cm->entrance_certificate, $data, true);
    }

    public function generateOneReservationCertificate($convocatory_modality_id, $enrollment_id)
    {
        $cm = CertificateModality::with('reservation_certificate')
                                ->where('convocatory_modality_id', $convocatory_modality_id)
                                ->first();

        $data = $this->getDataOneEntrances($enrollment_id);

        $this->showConstancyToPdf($cm->reservation_certificate, $data, true);
    }

    public function generateEntranceAssistance($convocatory_modality_id, $order_by)
    {
        $cm = ConvocatoryModality::with('convocatory.process', 'modality')
                                ->find($convocatory_modality_id);

        $data = $this->getDataEntrances($convocatory_modality_id, $order_by);
        // return $data;
        $this->showAssistanceToPdf($data, $cm, 1);
    }

    public function generateReservationAssistance($convocatory_modality_id, $order_by)
    {
        $cm = ConvocatoryModality::with('convocatory.process', 'modality')
                                ->find($convocatory_modality_id);

        $data = $this->getDataEntrances($convocatory_modality_id, $order_by);
        // return $data;
        $this->showAssistanceToPdf($data, $cm, 0);
    }

    public function showAssistanceToPdf($data, $cm, $constancy_type)
    {
        $convocatory_name = $cm->convocatory->process->name . ' ' . $cm->convocatory->name;
        $modality_name = $cm->modality->name;

        $pdf = new AssistanceEntrance($constancy_type, $convocatory_name, $modality_name);
        $cName = $constancy_type ? 'ingreso' : ' reserva de vacante';
        $pdf->setTitle('Control de asistencia de la constancia de ' . $cName);
        $pdf->SetMargins(15, 0, 15);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(0);
        $pdf->AddPage();

        $pdf->SetFont('helvetica','',7);

        $i = 0;
        foreach($data as $d){
            $i++;

            if($i === 7) {
                $pdf->AddPage();
                $i = 1;
            }
            $y = $pdf->getY();
            $document_type = $d->document_type . ' N° ' . $d->document_number;
            $career_name = $d->headquarter . ' ' . $d->career;
            $x = 18;
            $pdf->setXY($x - 3, $y);
            $pdf->SetFont('helvetica','',8);
            $pdf->Cell(18,20,$d->number_constancy,1,0,'C');
            $pdf->SetFont('helvetica','',7);
            $x += 18;
            // $pdf->Cell(18,20,$d->document_type . ' N° ' . $d->document_number,1,0,'C');
            $pdf->MultiCell(18,20,$document_type,1, 'C');
            $pdf->setXY($x + 15, $y);

            $x += 51;
            // $pdf->Cell(51,20,$d->fullname,1, 0, 'C');
            $pdf->MultiCell(51,20,$d->fullname,1,'C');
            $pdf->setXY($x + 15, $y);
            $x += 70;
            // $pdf->Cell(70,20,$d->headquarter . ' ' . $d->career,1,0,'C');
            $pdf->MultiCell(70, 20, $career_name, 1, 'C');
            $pdf->setXY($x + 15, $y);
            $x += 70;
            $pdf->Cell(38,20,'',1,0,'C');
            $pdf->Cell(36,20,'',1,0,'C');
            $pdf->Cell(36,20,'',1,1,'C');
        }

        $pdf->Output();
        exit;
    }

    public function getDataOneEntrances($enrollment_id)
    {
        $enrollments = Enrollment::with(
                                        'final_score',
                                        'postulant.person.document_type',
                                        'convocatory_modality.certificate_modality',
                                        'convocatory_modality.convocatory.process',
                                        'convocatory_modality.modality',
                                        'convocatory_modality_vacancy.career',
                                        'convocatory_modality_vacancy.headquarter',
                                        'convocatory_modality_place.exam_place',
                                        'convocatory_modality_place.place',
                                    )
                                    ->whereRelation('final_score', 'state_regulation', FinalScore::INGRESO)
                                    ->where('id', $enrollment_id)
                                    ->get();

        $data = $this->getDataEnrollments($enrollments);

        return $data;
    }

    public function getDataEntrances($convocatory_modality_id, $order_by)
    {
        $enrollments = Enrollment::with(
                                        'final_score',
                                        'postulant.person.document_type',
                                        'convocatory_modality.certificate_modality',
                                        'convocatory_modality.convocatory.process',
                                        'convocatory_modality.modality',
                                        'convocatory_modality_vacancy.career',
                                        'convocatory_modality_vacancy.headquarter',
                                        'convocatory_modality_place.exam_place',
                                        'convocatory_modality_place.place',
                                    )
                                    ->whereRelation('final_score', 'state_regulation', FinalScore::INGRESO)
                                    ->where('convocatory_modality_id', $convocatory_modality_id)
                                    ->get();

        $data = $this->getDataEnrollments($enrollments);

        if($order_by){
            usort($data, function ($a, $b) {
                $headquarterComparison = $a->headquarter_id - $b->headquarter_id;
                if ($headquarterComparison === 0) {
                    $careerComparison = $a->career_id - $b->career_id;

                    if ($careerComparison === 0) {
                        return strcmp($a->fullname, $b->fullname);
                    }

                    return $careerComparison;
                }

                return $headquarterComparison;
            });
        }else{
            usort($data, function ($a, $b) {
                return $a->number_constancy - $b->number_constancy;
            });
        }

        return $data;
    }

    public function getDataEnrollments($enrollments)
    {
        $data = [];

        foreach($enrollments as $e)
        {
            $person = $e->postulant->person;
            $cmv = $e->convocatory_modality_vacancy;
            $cmp = $e->convocatory_modality_place;
            $cm = $e->convocatory_modality;
            $convocatory = $e->convocatory_modality->convocatory;
            $process = $convocatory->process;
            $certificate = $cm->certificate_modality;
            $m = $cm->modality;
            $ep = $cmp->exam_place;
            $p = $cmp->place;
            $fs = $e->final_Score;
            $graduation_year = $e->postulant->graduation_year;
            $exam_date = $this->getDateFormatText($cm->exam_date);

            $document_type = $person->document_type->abbreviation;
            $document_number = $person->document_number;
            $last_name = $person->only_one_lastname ? $person->first_surname :  $person->first_surname . " " . $person->second_surname;
            $name = $person->name;
            $headquarter = $cmv->headquarter->name;
            $career = $cmv->career->name;
            $modality = $m->name;
            $score = $fs->final_score_value;
            $registration_place = $p->name;
            $exam_date = strtoupper($exam_date);
            $exam_place = $ep->name;
            $academic_semester = $fs->academic_semester;
            $order_merit_general = $fs->order_merit_general;
            $date_expiried = $this->getDateExpired($m, $certificate, $graduation_year);
            $now = Carbon::now()->format('Y-m-d');
            $date_now = $this->getDateFormatText($now);
            $convocatory_name = $convocatory->name;
            $process_name = "PROCESO DE ADMISIÓN " . $process->name;
            $number_constancy = $fs->number_constancy;
            $headquarter_id = $cmv->headquarter_id;
            $career_id = $cmv->career_id;

            $data[] = (Object)[
                'document_type' => $document_type,
                'document_number' => $document_number,
                'last_name' => $last_name,
                'name' => $name,
                'fullname' => $last_name . ' ' . $name,
                'headquarter_id' => $headquarter_id,
                'headquarter' => $headquarter,
                'career_id' => $career_id,
                'career' => $career,
                'modality' => $modality,
                'score' => $score,
                'registration_place' => $registration_place,
                'exam_date' => $exam_date,
                'exam_place' => $exam_place,
                'academic_semester' => $academic_semester,
                'order_merit_general' => $order_merit_general,
                'date_expiried' => $date_expiried,
                'date_now' => $date_now,
                'convocatory_name' => $convocatory_name,
                'process_name' => $process_name,
                'number_constancy' => $number_constancy,
            ];
        }

        return $data;
    }

    public function preview(EntranceCertificate $entrance_certificate)
    {
        $this->showConstancyToPdf($entrance_certificate);
    }

    public function showConstancyToPdf($entrance_certificate, $enrollments = [], $boolData = false)
    {
        $content = $entrance_certificate->content;
        $position_init = $entrance_certificate->position_init;
        $position_signature = $entrance_certificate->position_signature;
        $colorRGB = $this->convertHexColorToRGB($entrance_certificate->color_signature);
        $background_image = $entrance_certificate->background_image;
        $stamp_image = $entrance_certificate->stamp_image;
        $stamp_image_path = Storage::disk('archivos')->path($stamp_image);

        $authorities = Authority::where('state', 1)->get();
        $dataPresident = $this->findDataByCharge($authorities, 'president');
        $dataMemberOne = $this->findDataByCharge($authorities, 'member_one');
        $dataMemberTwo = $this->findDataByCharge($authorities, 'member_two');

        $html = $this->convertFormatColor($content);

        $pdf = new Constancy($background_image);

        $pdf->setTitle($entrance_certificate->name);
        $pdf->SetMargins(15, 0, 15);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(0);

        if($boolData){
            foreach($enrollments as $e){
                $dataHtml = $this->changeDataHtml($html, $e);
                $order_number = $e->number_constancy;

                $this->showBody($pdf,
                            $position_init,
                            $dataHtml,
                            $position_signature,
                            $order_number,
                            $colorRGB,
                            $stamp_image_path,
                            $dataPresident,
                            $dataMemberOne,
                            $dataMemberTwo);
            }
        }else{
            $this->showBody($pdf,
                            $position_init,
                            $html,
                            $position_signature,
                            1,
                            $colorRGB,
                            $stamp_image_path,
                            $dataPresident,
                            $dataMemberOne,
                            $dataMemberTwo);
        }
        
        $pdf->Output();
        exit;
    }

    public function changeDataHtml($html, $enrollment)
    {
        $replacements = [
            '[TIPO_DOCUMENTO]' => $enrollment->document_type,
            '[NUMERO_DOCUMENTO]' => $enrollment->document_number,
            '[APELLIDOS]' => $enrollment->last_name,
            '[NOMBRES]' => $enrollment->name,
            '[PROCESO_ADMISION]' => $enrollment->process_name,
            '[CONVOCATORIA]' => $enrollment->convocatory_name,
            '[SEDE_FILIAL]' => $enrollment->headquarter,
            '[CARRERA_PROFESIONAL]' => $enrollment->career,
            '[MODALIDAD_ADMISION]' => $enrollment->modality,
            '[PUNTAJE_OBTENIDO]' => $enrollment->score,
            '[LUGAR_INSCRIPCION]' => $enrollment->registration_place,
            '[FECHA_EXAMEN]' => $enrollment->exam_date,
            '[LUGAR_EXAMEN]' => $enrollment->exam_place,
            '[SEMESTRE_ACADEMICO]' => $enrollment->academic_semester,
            '[ORDEN_MERITO_GENERAL]' => $enrollment->order_merit_general,
            '[FECHA_VIGENCIA]' => $enrollment->date_expiried,
            '[FECHA_ACTUAL]' => $enrollment->date_now,
        ];

        return Str::replace(array_keys($replacements), array_values($replacements), $html);
    }

    public function getDateFormatText($date)
    {
        $months = [
            'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto',
            'setiembre', 'octubre', 'noviembre', 'diciembre'
        ];

        $date = Carbon::createFromFormat('Y-m-d', $date)->format('d-m-Y');
        list($day, $month, $year) = explode('-', $date);
        $monthName = $months[(int)$month - 1];

        return $day . ' de ' . $monthName . ' de ' . $year;
    }

    public function getDateExpired($m, $certificate, $graduation_year)
    {
        if($m->is_reserve){
            if($graduation_year == $certificate->graduation_year_first) return strtoupper($this->getDateFormatText($certificate->date_expiry_first));
            if($graduation_year == $certificate->graduation_year_second) return strtoupper($this->getDateFormatText($certificate->date_expiry_second));
            return "ERROR FECHA_EXPIRACION NO IDENTIFICADO";
        }

        return "";
    }

    public function showBody($pdf, $position_init, $html, $position_signature, $order_number, $colorRGB, $stamp_image_path, $dataPresident, $dataMemberOne, $dataMemberTwo)
    {
        $pdf->AddPage();
        $pdf->SetFont('', '', 12);
        $pdf->setY($position_init);
        $pdf->writeHTML($html);

        $pdf->setY($position_signature);
        $this->showSignatures($position_signature, 
                                $colorRGB, 
                                $stamp_image_path, 
                                $dataPresident, 
                                $dataMemberOne, 
                                $dataMemberTwo, 
                                $pdf);

        $pdf->SetFillColor(255,255,255);
        $pdf->Circle(10,285,4,0, 360, 'F');

        $pdf->SetFont('', 'B', 10);
        $pdf->setXY(6.47 ,282.4);
        $pdf->Cell(7,5, $order_number , 0, 1, 'C');
    }

    public function showSignatures($position_signature, $colorRGB, $stamp_image_path, $dataPresident, $dataMemberOne, $dataMemberTwo, $pdf)
    {
        $president = isset($dataPresident->dni) ? $dataPresident['fullname'] : '';
        $president_charge_description = isset($dataPresident->dni) ? $dataPresident['job_description'] : '';
        $memberOne = isset($dataMemberOne->dni) ? $dataMemberOne['fullname'] : '';
        $memberOne_charge_description = isset($dataMemberOne->dni) ? $dataMemberOne['job_description'] : '';
        $memberTwo = isset($dataMemberTwo->dni) ? $dataMemberTwo['fullname'] : '';
        $memberTwo_charge_description = isset($dataMemberTwo->dni) ? $dataMemberTwo['job_description'] : '';

        $pdf->SetTextColor($colorRGB[0], $colorRGB[1], $colorRGB[2]);
        $pdf->SetLineStyle(array('width' => 0.4, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array($colorRGB[0], $colorRGB[1], $colorRGB[2])));
        
        $pdf->Image($stamp_image_path, 48, $position_signature - 24, 30, 30, '', '', '', false, 300, '', false, false, 0);
        
        $pdf->Line(63, $position_signature, 150, $position_signature);
        $pdf->Cell(0,5,$president, 0, 1, 'C');
        $pdf->Cell(0,5,$president_charge_description, 0, 1, 'C');

        $pdf->setY($position_signature + 38);
        $pdf->Line(27, $position_signature + 38, 95, $position_signature + 38);
        $pdf->Cell(90,5,$memberOne, 0, 0, 'C');
        $pdf->Line(114, $position_signature + 38, 187, $position_signature + 38);
        $pdf->Cell(90,5,$memberTwo, 0, 1, 'C');
        
        $pdf->Cell(90,5,$memberOne_charge_description, 0, 0, 'C');
        $pdf->Cell(90,5,$memberTwo_charge_description, 0, 1, 'C');
    }

    public function findDataByCharge($authorities, $desiredCharge)
    {
        foreach ($authorities as $authority) {
            if ($authority->charge == $desiredCharge) {
                return $authority;
            }
        }

        return [];
    }

    public function convertFormatColor($content)
    {
        // Expresión regular para buscar colores HSL en la cadena HTML
        $pattern = '/color:hsl\(\s*(\d+),\s*(\d+)%,\s*(\d+)%\s*\);/';

        // Función de reemplazo para la expresión regular
        $replacementCallback = function ($matches) {
            $hslColor = [
                'h' => $matches[1],
                's' => $matches[2],
                'l' => $matches[3],
            ];
            $rgbColor = $this->hslToRgb($hslColor['h'], $hslColor['s'], $hslColor['l']);
            return "color:rgb({$rgbColor['r']},{$rgbColor['g']},{$rgbColor['b']});";
        };

        // Aplicar la expresión regular y la función de reemplazo
        $html = preg_replace_callback($pattern, $replacementCallback, $content);

        return $html;
    }

    public function convertHexColorToRGB($colorHex)
    {
        $rojo = hexdec(substr($colorHex, 1, 2));
        $verde = hexdec(substr($colorHex, 3, 2));
        $azul = hexdec(substr($colorHex, 5, 2));

        return [$rojo, $verde, $azul];
    }

    public function hslToRgb($h, $s, $l){
        $h /= 360;
        $s /= 100;
        $l /= 100;
    
        $r = $l;
        $g = $l;
        $b = $l;
    
        $v = ($l <= 0.5) ? ($l * (1.0 + $s)) : ($l + $s - $l * $s);
        
        if ($v > 0) {
            $m = null;
            $sv = null;
            $sextant = null;
            $fract = null;
            $vsf = null;
    
            $m = $l + $l - $v;
            $sv = ($v - $m ) / $v;
            $h *= 6.0;
            $sextant = floor($h);
            $fract = $h - $sextant;
            $vsf = $v * $sv * $fract;
            $mid1 = $m + $vsf;
            $mid2 = $v - $vsf;
    
            switch ($sextant) {
                case 0:
                    $r = $v;
                    $g = $mid1;
                    $b = $m;
                    break;
                case 1:
                    $r = $mid2;
                    $g = $v;
                    $b = $m;
                    break;
                case 2:
                    $r = $m;
                    $g = $v;
                    $b = $mid1;
                    break;
                case 3:
                    $r = $m;
                    $g = $mid2;
                    $b = $v;
                    break;
                case 4:
                    $r = $mid1;
                    $g = $m;
                    $b = $v;
                    break;
                case 5:
                    $r = $v;
                    $g = $m;
                    $b = $mid2;
                    break;
            }
        }
    
        return array(
            'r' => round($r * 255.0),
            'g' => round($g * 255.0),
            'b' => round($b * 255.0)
        );
    }
    
}
