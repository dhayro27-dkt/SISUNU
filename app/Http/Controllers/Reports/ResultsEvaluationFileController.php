<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Evaluation\EvaluationFileController;
use App\Http\Controllers\Reports\Layouts\EvaluationFileHeader;
use App\Models\ConvocatoryModality;
use App\Models\Enrollment;
use App\Models\EvaluationFile;
use App\Models\EvaluationVariable;
use Illuminate\Http\Request;

class ResultsEvaluationFileController extends Controller
{
    public function byOrderAlphabetical($convocatory_modality_id, $evaluation_file_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality', 'convocatory_modality_places.exam_place')
                                ->find($convocatory_modality_id);

        $evaluation_file = EvaluationFile::find($evaluation_file_id);

        $convocatory_name = $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name;
        $modality_abbreviature = $convocatory_modality->modality->abbreviature;
        $modality_name_abreviation = $this->convertText($convocatory_modality->modality->abbreviature);

        $pdf = new EvaluationFileHeader($convocatory_name, $modality_abbreviature, $evaluation_file->description, 'POR ORDEN ALFABÉTICO');

        $pdf->setTitle("POR ORDEN ALFABÉTICO");

        $pdf->SetFont('helvetica', '', 6);

        $pdf->startPageGroup();
        $pdf->AddPage();

        $evaluationFile = new EvaluationFileController;
        $data = $evaluationFile->getDataEnrollments($convocatory_modality_id);
        $enrollments = $data['data'];
        $headquarters = $data['headquarters'];

        $pdf->setFooterHeadquarters($headquarters);

        $i = 0;
        foreach($enrollments as $e){
            $w = 60;
            $_w = 60;
            $i++;

            $heightMC = 2.75;
            $career = $e->headquarter_initials . ' - ' . $e->career_name;

            $numLinesFullname = $pdf->getNumLines($e->fullname, $w);
            $numLinesCareer = $pdf->getNumLines($career, $w - 20);
            $numLinesWithdrawalReason = $pdf->getNumLines($e->withdrawal_reason, $w - 15);

            $maxNumLines = max([$numLinesFullname, $numLinesCareer, $numLinesWithdrawalReason]);

            $heightCell = $heightMC * $maxNumLines;

            $pdf->Cell(10, $heightCell, $i, 0, 0,'C');
            $pdf->Cell(15, $heightCell, $e->exam_code, 0, 0,'C');

            $x = $pdf->getX();
            $y = $pdf->getY();

            if($numLinesFullname > 1){
                $h = $maxNumLines - $numLinesFullname;
                $_h = $heightMC * $h / 2;

                $pdf->setXY($x, $y + $_h);

                $pdf->MultiCell($w, $numLinesFullname, $e->fullname, 0, 'L', false);
                $pdf->setXY($x + $_w, $y);
            }else{
                $pdf->Cell($w, $heightCell, $e->fullname, 0, 0,'L');
            }

            $w -= 20;
            $_w += $w;
            if($numLinesCareer > 1){
                $h = $maxNumLines - $numLinesCareer;
                $_h = $heightMC * $h / 2;

                $pdf->setXY($x + 60, $y + $_h);

                $pdf->MultiCell($w, $numLinesCareer, $career, 0, 'C', false);
                $pdf->setXY($x + $_w , $y);
            }else{
                $pdf->Cell($w, $heightCell, $career,0, 0, 'C');
            }

            $pdf->Cell(20, $heightCell, $e->state_evaluation_value, 0, 0, 'C');

            $w += 5;
            $_w += $w;
            if($numLinesWithdrawalReason > 1){
                $h = $maxNumLines - $numLinesWithdrawalReason;
                $_h = $heightMC * $h / 2;

                $pdf->setXY($x + 120, $y + $_h);

                $pdf->MultiCell($w, $numLinesWithdrawalReason, $e->withdrawal_reason, 0, 'C', false);
                $pdf->setXY($x + $_w , $y);
                $pdf->ln();
            }else{
                $pdf->Cell($w, $heightCell, $e->withdrawal_reason, 0, 1, 'C');
            }
            
            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
        }

        // return $enrollments;

        return $pdf->Output($modality_name_abreviation . '-por-carrera-profesional.pdf', 'I');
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
