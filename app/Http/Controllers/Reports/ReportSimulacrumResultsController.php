<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Reports\Layouts\SimulacrumResults;
use App\Models\Simulacrum;
use App\Models\SimulacrumEnrollment;

class ReportSimulacrumResultsController extends Controller
{
    public function byOrderMerito($sId)
    {
        $simulacrum = Simulacrum::with('convocatory.process', 'simulacrum_places')->find($sId);
        $enrollments = SimulacrumEnrollment::with('simulacrum_final_score', 'participant.person', 'career', 'scores')
                                ->whereRelation('simulacrum_place.simulacrum', 'id', $sId)
                                ->get();
        
        $exam_places = $simulacrum->simulacrum_places->pluck('exam_place.name')->unique()->values()->all();
        $exam_place = implode(', ', $exam_places);

        $convocatory_name = $simulacrum->convocatory->process->name . " - " . $simulacrum->convocatory->name;

        $postulants = $this->getPostulants($enrollments);

        usort($postulants, function($a, $b) {
            return $a->order_merit_general - $b->order_merit_general;
        });

        $pdf = new SimulacrumResults($convocatory_name, $simulacrum->description, $exam_place, 'POR ORDEN DE MÉRITO GENERAL');
        $pdf->setTitle("SIMULACRO DE EXAMEN DE ADMISIÓN");
        $pdf->SetFont('helvetica', '', 6);

        $pdf->startPageGroup();
        $pdf->AddPage();

        foreach($postulants as $p)
        {
            $w = 64;
            $_w = 65;

            if(isset($p->scores[0])){
                $correct = $p->scores[0]->correct_score_total;
                $incorrect = $p->scores[0]->incorrect_score_total;
                $blank = $p->scores[0]->blank_score_total;
            }else{
                $correct = '';
                $incorrect = '';
                $blank = '';
            }

            $height = 3;
            $numLineasFullname = $pdf->getNumLines($p->fullname, $w);
            $numLineasCareer = $pdf->getNumLines($p->career, $w);

            if($numLineasFullname > 1 || $numLineasCareer > 1){
                if($numLineasFullname > $numLineasCareer) $height *= $numLineasFullname;
                else $height *= $numLineasCareer;
            }

            $pdf->Cell(10, $height, $p->order_merit_general, 0, 0,'C');
            $pdf->Cell(15, $height, $p->exam_code, 0, 0,'C');

            $x = $pdf->getX();
            $y = $pdf->getY();

            if($numLineasFullname > 1){
                $pdf->MultiCell($w, $height, $p->fullname, 0,'C', false);
                $pdf->setXY($x + $_w, $y);
            }else{
                $pdf->Cell($w, $height, $p->fullname, 0, 0,'L');
            }

            $_w += $w;
            if($numLineasCareer > 1){
                $pdf->MultiCell($w, $height, $p->career,0, 'C', false);
                $pdf->setXY($x+$_w , $y);
            }else{
                $pdf->Cell($w, $height, $p->career,0, 0,'C');
            }
            
            $pdf->Cell(31, $height, $correct, 0, 0,'C');
            $pdf->Cell(31, $height, $blank, 0, 0,'C');
            $pdf->Cell(31, $height, $incorrect, 0, 0,'C');
            $pdf->Cell(25, $height, $p->score,0, 0,'C');
            $pdf->SetFont('helvetica', 'B', 6);
            $pdf->Cell(5, $height, $p->state_evaluation, 0, 1,'C');
            $pdf->SetFont('helvetica', '', 6);

            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 287, $pdf->GetY());
        }

        return $pdf->Output('simulacro-orden-merito-general.pdf', 'I');
    }

    public function getPostulants($enrollments)
    {
        $postulants = [];
        foreach($enrollments as $e)
        {
            $order_merit_general = $e->simulacrum_final_score->order_merit_general;
            $exam_code = $e->exam_code;
            $fullname = $e->participant->person->first_surname . " " . $e->participant->person->second_surname . ", " . $e->participant->person->name;
            $career = $e->career->abbreviature;
            $score = number_format($e->simulacrum_final_score->final_score_value, 4);
            $state_evaluation = $e->simulacrum_final_score->state_evaluation_value;

            $postulants[] = (Object)[
                'order_merit_general' => $order_merit_general,
                'exam_code' => $exam_code,
                'fullname' => $fullname,
                'career' => $career,
                'scores' => $e->scores,
                'score' => $score,
                'state_evaluation' => $state_evaluation,
            ];

        }

        return $postulants;
    }

    function getInitialsFromText($text) {
        $words = explode(' ', $text);
        $initials = '';
    
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
    
        return $initials;
    }

    public function convertText($text)
    {
        $text = strtolower($text);
        $text = str_replace(' ', '-', $text);
        return $text;
    }
}
