<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Reports\Layouts\Assistance;
use App\Http\Controllers\Reports\Layouts\GeneralRegisters;
use App\Models\Desk;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Person;
use Illuminate\Http\Request;

class ReportClassroomLocationController extends Controller
{
    public function generalRegisters($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;

        $desks = Desk::with([
                                'enrollment.person', 
                                'enrollment.convocatory_modality_vacancy.headquarter', 
                                'enrollment.convocatory_modality_vacancy.career',
                                'classroom.floor.pavilion'
                            ])
                            ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam_id)
                            ->get();

        $enrollments = [];
        $headquarters = [];

        foreach($desks as $d){
            $exam_code = $d->enrollment->exam_code;
            $fullname = $d->enrollment->person->first_surname . ' ' . $d->enrollment->person->second_surname . ', ' . $d->enrollment->person->name;
            $headquarter_name = $this->getInitialsFromText($d->enrollment->convocatory_modality_vacancy->headquarter->name);
            $career_name = $d->enrollment->convocatory_modality_vacancy->career->abbreviature;
            $desk_number = $d->number;
            $classroom_number = $d->classroom->number;
            $pavilion_number = $d->classroom->floor->pavilion->number;
            $headquarter = $d->enrollment->convocatory_modality_vacancy->headquarter;

            if (!isset($headquarters[$headquarter->id])) {
                $headquarters[$headquarter->id] = (Object)[
                    'name'=> $headquarter->name,
                    'abreviature'=> $this->getInitialsFromText($headquarter->name),
                ];
            }

            $enrollments[] = (Object)[
                'exam_code' => $exam_code,
                'fullname' => $fullname,
                'headquarter_name' => $headquarter_name,
                'career_name' => $career_name,
                'desk_number' => $desk_number,
                'classroom_number' => $classroom_number,
                'pavilion_number' => $pavilion_number
            ];
        }

        usort($enrollments, function ($a, $b) {
            return strcmp($a->fullname, $b->fullname);
        });


        $pdf = new GeneralRegisters($convocatory_name, $exam_place_name, $headquarters);

        $pdf->setTitle("");

        $pdf->AddPage();

        $pdf->SetFont('helvetica', '', 6);
        $pdf->SetFillColor(231,231,231);

        $i = 0;
        foreach ($enrollments as $e) {
            $i++;
            $pdf->Cell(10,4,$i,1,0,'C',true);
            $pdf->Cell(15,4,$e->exam_code,1,0,'C');
            $pdf->Cell(60,4,$e->fullname,1,0);
            $pdf->Cell(70,4,$e->headquarter_name . ' - ' . $e->career_name,1,0,'C');
            //$pdf->Cell(10,4,$p->idarea,1,0,'C');
            $pdf->Cell(13,4,$e->pavilion_number,1,0,'C');
            $pdf->Cell(10,4,$e->classroom_number,1,0,'C');
            $pdf->Cell(12,4,$e->desk_number,1,1,'C');
        }

        return $pdf->Output('Padron General.pdf', 'I');
    }

    public function assistance($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place', 'modality_variable_exams.convocatory_modality_place.convocatory_modality.modality'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;
        $modalities = [];
        foreach($exam->modality_variable_exams as $mve){
            $modalities[] = $mve->convocatory_modality_place->convocatory_modality->modality->name;
        }

        $desks = Desk::with([
                                'enrollment.person',
                                'enrollment.convocatory_modality.modality',
                                'enrollment.convocatory_modality_vacancy.headquarter', 
                                'enrollment.convocatory_modality_vacancy.career',
                                'classroom.floor.pavilion'
                            ])
                            ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam_id)
                            ->get();

        $enrollments = [];

        foreach($desks as $d){
            $exam_code = $d->enrollment->exam_code;
            $document_number = $d->enrollment->person->document_number;
            $first_surname = $d->enrollment->person->first_surname;
            $second_surname = $d->enrollment->person->second_surname;
            $name = $d->enrollment->person->name;
            $fullname = $first_surname . ' ' . $second_surname . ', ' . $name;
            $headquarter_name = $this->getInitialsFromText($d->enrollment->convocatory_modality_vacancy->headquarter->name);
            $career_name = $d->enrollment->convocatory_modality_vacancy->career->abbreviature;
            $desk_number = intval($d->number);
            $classroom_number = intval($d->classroom->number);
            $pavilion_number = $d->classroom->floor->pavilion->number;
            $headquarter = $d->enrollment->convocatory_modality_vacancy->headquarter;
            $modality = $d->enrollment->convocatory_modality->modality;

            $enrollments[] = (Object)[
                'document_number' => $document_number,
                'exam_code' => $exam_code,
                'fullname' => $fullname,
                'first_surname' => $first_surname,
                'second_surname' => $second_surname,
                'name' => $name,
                'modality' => $modality,
                'headquarter' => $headquarter,
                'headquarter_name' => $headquarter_name,
                'career_name' => $career_name,
                'desk_number' => $desk_number,
                'classroom_number' => $classroom_number,
                'pavilion_number' => $pavilion_number
            ];
        }

        usort($enrollments, function ($a, $b) {
            if ($a->classroom_number === $b->classroom_number) {
                return $a->desk_number - $b->desk_number;
            }

            return $a->classroom_number - $b->classroom_number;
        });

        $pdf = new Assistance($convocatory_name, $exam_place_name, 'L');

        $pdf->setTitle("");

        $pdf->AddPage();

        $pdf->SetFont('helvetica', '', 6);
        $pdf->SetFillColor(231,231,231);
        
        foreach ($enrollments as $e) {
            $pdf->SetFont('Arial','',8);
            $pdf->SetFillColor(231,231,231);
            $pdf->Cell(8,17,$e->desk_number,1,0,'C');
            $pdf->Cell(18,17,$e->exam_code,1,0,'C');
            $pdf->SetFont('Arial','',6.5);
            $pdf->Cell(35,17,$e->first_surname,1,0, 'C');
            $pdf->Cell(35,17,$e->second_surname,1,0,'C');
            $pdf->Cell(38,17,$e->name,1,0,'C');
            $pdf->SetFont('Arial','',6.5);
            $pdf->Cell(67,17,$e->headquarter_name . " " . $e->career_name,1,0,'C');
            $pdf->SetFont('Arial','',6.5);
            $image_format = strtolower(pathinfo(public_path('storage/fotos/').md5($e->document_number).'.JPG', PATHINFO_EXTENSION));
            $pdf->Cell(38,17,'',1,0,'C');
            $pdf->Cell(38,17,'',1,1,'C');
        }

        return $pdf->Output('Control de asistencia.pdf', 'I');
    }

    function getInitialsFromText($text) {
        $words = explode(' ', $text);
        $initials = '';
    
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
    
        return $initials;
    }
}
