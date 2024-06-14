<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Reports\Layouts\MoreVariable;
use App\Http\Controllers\Reports\Layouts\OneVariable;
use App\Models\CepreunuEnrollment;
use App\Models\ConvocatoryModality;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Foreach_;

class ResultsMoreVariablesController extends Controller
{
    public function byCareer($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality', 'evaluation_variables', 'evaluation_formula', 'convocatory_modality_places.exam_place')->find($cm_id);
        
        $cepre = 1;
        if($convocatory_modality->modality->type === 'admission'){
            $enrollments = Enrollment::with('final_score', 'scores', 'postulant.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->where('convocatory_modality_id', $cm_id)
                                    ->where('state_evaluation', '!=', Enrollment::NOELIGIBLE)
                                    ->get();
            $cepre = 0;
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $enrollments = CepreunuEnrollment::with('final_score', 'scores', 'student.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cm_id)
                                    ->where('state_evaluation', '!=', CepreunuEnrollment::NOELIGIBLE)
                                    ->get();
        }
                            
        $variables = [];

        foreach($convocatory_modality->evaluation_variables as $ev){
            $variables[] = [
                'id' => $ev->id,
                'variable' => $ev->variable,
                'description' => $ev->description,
                'date' => $ev->date,
                'examen' => $ev->examen
            ];
        }
        
        usort($variables, function($a, $b) {
            return $a['examen'] - $b['examen'];
        });
        
        $exam_places = $convocatory_modality->convocatory_modality_places->pluck('exam_place.name')->unique()->values()->all();
        $exam_place = implode(', ', $exam_places);

        $convocatory_name = $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name;
        $modality_name = $convocatory_modality->modality->name;
        $modality_name_abreviation = $this->convertText($convocatory_modality->modality->name);

        $postulants = $this->getPostulants($enrollments, $cepre);

        usort($postulants, function($a, $b) {
            if ($a->convocatory_modality_vacancy_id == $b->convocatory_modality_vacancy_id) {
                return $a->order_merit_career - $b->order_merit_career;
            }
            
            return $a->convocatory_modality_vacancy_id - $b->convocatory_modality_vacancy_id;
        });

        $formula = $convocatory_modality->evaluation_formula->formula;

        $pdf = new MoreVariable($convocatory_name, $modality_name, $variables, $formula, $exam_place, 'POR CARRERA PROFESIONAL');

        $pdf->setTitle("POR CARRERA PROFESIONAL");

        $pdf->SetFont('helvetica', '', 6);
        
        $convocatory_modality_vacancy_id = 0;

        foreach($postulants as $p)
        {
            if($convocatory_modality_vacancy_id != $p->convocatory_modality_vacancy_id){
                $headquarters = [];
                $headquarters[] = (Object)[
                    'name'=> $p->headquarter_name,
                    'abreviature'=> $this->getInitialsFromText($p->headquarter_name),
                ];

                $pdf->startPageGroup();
                $pdf->AddPage();

                $pdf->setFooterHeadquarters($headquarters);
                $convocatory_modality_vacancy_id = $p->convocatory_modality_vacancy_id;
            }

            $w = 60;
            $_w = 60;

            $height = 3;
            $numLineasFullname = $pdf->getNumLines($p->fullname, $w);
            $numLineasCareer = $pdf->getNumLines($p->career, $w - 20);

            if($numLineasFullname > 1 || $numLineasCareer > 1){
                if($numLineasFullname > $numLineasCareer) $height *= $numLineasFullname;
                else $height *= $numLineasCareer;
            }

            $y = $pdf->getY();

            if($y + $height > 170) {
                $pdf->AddPage();
                $y = $pdf->getY();
            }

            $pdf->Cell(10, $height, $p->order_merit_career, 0, 0,'C');
            $pdf->Cell(15, $height, $p->order_merit_general, 0, 0,'C');
            $pdf->Cell(15, $height, $p->exam_code, 0, 0,'C');

            $x = $pdf->getX();

            if($numLineasFullname > 1){
                $pdf->MultiCell($w, $height, $p->fullname, 0,'C', false);
                $pdf->setXY($x+$_w, $y);
            }else{
                $pdf->Cell($w, $height, $p->fullname, 0, 0,'L');
            }

            $w -= 20;
            $_w += $w;
            if($numLineasCareer > 1){
                $pdf->MultiCell($w, $height, $p->career,0, 'C', false);
                $pdf->setXY($x+$_w , $y);
            }else{
                $pdf->Cell($w, $height, $p->career,0, 0,'C');
            }

            $scoresEnrollment = $p->scores;
            
            $variablesEnrollment = collect($variables)->map(function ($objetoA) use ($scoresEnrollment) {
                $objetoB = collect($scoresEnrollment)->firstWhere('evaluation_variable_id', $objetoA['id']);
                
                if ($objetoB) {
                    $objetoA['score_value'] = $objetoB['score_value'];
                }
            
                return $objetoA;
            })->toArray();

            $totalWidthVariables = 87 / count($variables);

            foreach($variablesEnrollment as $v){
                $variable_score_value = isset($v['score_value']) ? $v['score_value'] : 0;
                
                if($variable_score_value) $variable_score_value = number_format($variable_score_value, 4);
                else $variable_score_value = '-';

                $pdf->Cell($totalWidthVariables, $height, $variable_score_value, 0, 0,'C');
            }

            $score = $p->score;
            if($score == '00.0000') $score = '-';

            $pdf->Cell(30, $height, $score, 0, 0,'C');
            $pdf->Cell(20, $height, $p->state_evaluation, 0, 1,'C');
            
            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 287, $pdf->GetY());
        }

        return $pdf->Output($modality_name_abreviation . '-por-carrera-profesional.pdf', 'I');
    }

    public function byOrderMerito($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality', 'convocatory_modality_places.exam_place')->find($cm_id);
        
        $cepre = 1;
        if($convocatory_modality->modality->type === 'admission'){
            $enrollments = Enrollment::with('final_score', 'person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->where('convocatory_modality_id', $cm_id)
                                    ->get();
            $cepre = 0;
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $enrollments = CepreunuEnrollment::with('final_score', 'person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cm_id)
                                    ->get();
        }

        $variables = [];

        foreach($convocatory_modality->evaluation_variables as $ev){
            $variables[] = [
                'id' => $ev->id,
                'variable' => $ev->variable,
                'description' => $ev->description,
                'date' => $ev->date,
                'examen' => $ev->examen
            ];
        }
        
        usort($variables, function($a, $b) {
            return $a['examen'] - $b['examen'];
        });
        
        $exam_places = $convocatory_modality->convocatory_modality_places->pluck('exam_place.name')->unique()->values()->all();
        $exam_place = implode(', ', $exam_places);

        $convocatory_name = $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name;
        $modality_name = $convocatory_modality->modality->name;
        $modality_name_abreviation = $this->convertText($convocatory_modality->modality->name);

        $postulants = $this->getPostulants($enrollments, $cepre);

        $headquarters = [];
        foreach($postulants as $p)
        {
            $headquarters[$p->headquarter_id] = (Object)[
                'name'=> $p->headquarter_name,
                'abreviature'=> $this->getInitialsFromText($p->headquarter_name),
            ];
        }

        usort($postulants, function($a, $b) {
            return $a->order_merit_general - $b->order_merit_general;
        });

        $formula = $convocatory_modality->evaluation_formula->formula;

        $pdf = new MoreVariable($convocatory_name, $modality_name, $variables, $formula, $exam_place, 'POR ORDEN DE MÉRITO GENERAL');
        $pdf->setTitle("POR ORDEN DE MÉRITO GENERAL");
        $pdf->SetFont('helvetica', '', 6);

        $pdf->startPageGroup();
        $pdf->AddPage();

        $pdf->setFooterHeadquarters($headquarters);

        $headquarters = [];
        $page_actual = $pdf->getPage();

        foreach($postulants as $p)
        {
            $w = 60;
            $_w = 60;

            $height = 3;
            $numLineasFullname = $pdf->getNumLines($p->fullname, $w);
            $numLineasCareer = $pdf->getNumLines($p->career, $w - 20);

            if($numLineasFullname > 1 || $numLineasCareer > 1){
                if($numLineasFullname > $numLineasCareer) $height *= $numLineasFullname;
                else $height *= $numLineasCareer;
            }

            $pdf->Cell(10, $height, $p->order_merit_general, 0, 0,'C');
            $pdf->Cell(15, $height, $p->order_merit_general, 0, 0,'C');
            $pdf->Cell(15, $height, $p->exam_code, 0, 0,'C');

            $x = $pdf->getX();
            $y = $pdf->getY();

            if($numLineasFullname > 1){
                $pdf->MultiCell($w, $height, $p->fullname, 0,'C', false);
                $pdf->setXY($x+$_w, $y);
            }else{
                $pdf->Cell($w, $height, $p->fullname, 0, 0,'L');
            }

            $w -= 20;
            $_w += $w;
            if($numLineasCareer > 1){
                $pdf->MultiCell($w, $height, $p->career,0, 'C', false);
                $pdf->setXY($x+$_w , $y);
            }else{
                $pdf->Cell($w, $height, $p->career,0, 0,'C');
            }

            $scoresEnrollment = $p->scores;
            
            $variablesEnrollment = collect($variables)->map(function ($objetoA) use ($scoresEnrollment) {
                $objetoB = collect($scoresEnrollment)->firstWhere('evaluation_variable_id', $objetoA['id']);
                
                if ($objetoB) {
                    $objetoA['score_value'] = $objetoB['score_value'];
                }
            
                return $objetoA;
            })->toArray();

            $totalWidthVariables = 87 / count($variables);

            foreach($variablesEnrollment as $v){
                $variable_score_value = isset($v['score_value']) ? $v['score_value'] : 0;
                
                if($variable_score_value) $variable_score_value = number_format($variable_score_value, 4);
                else $variable_score_value = '-';

                $pdf->Cell($totalWidthVariables, $height, $variable_score_value, 0, 0,'C');
            }

            $score = $p->score;
            if($score == '00.0000') $score = '-';

            $pdf->Cell(30, $height, $score, 0, 0,'C');
            $pdf->Cell(20, $height, $p->state_evaluation, 0, 1,'C');
            
            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 287, $pdf->GetY());
        }

        return $pdf->Output($modality_name_abreviation . '-por-orden-merito-general.pdf', 'I');
    }

    public function byOrderAlphabetical($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality', 'convocatory_modality_places.exam_place')->find($cm_id);
        
        $cepre = 1;
        if($convocatory_modality->modality->type === 'admission'){
            $enrollments = Enrollment::with('final_score', 'person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                        ->where('convocatory_modality_id', $cm_id)
                                        ->get();
            $cepre = 0;
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $enrollments = CepreunuEnrollment::with('final_score', 'person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                        ->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cm_id)
                                        ->get();
        }

        $variables = [];

        foreach($convocatory_modality->evaluation_variables as $ev){
            $variables[] = [
                'id' => $ev->id,
                'variable' => $ev->variable,
                'description' => $ev->description,
                'date' => $ev->date,
                'examen' => $ev->examen
            ];
        }
        
        usort($variables, function($a, $b) {
            return $a['examen'] - $b['examen'];
        });
        
        $exam_places = $convocatory_modality->convocatory_modality_places->pluck('exam_place.name')->unique()->values()->all();
        $exam_place = implode(', ', $exam_places);

        $convocatory_name = $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name;
        $modality_name = $convocatory_modality->modality->name;
        $modality_name_abreviation = $this->convertText($convocatory_modality->modality->name);

        $postulants = $this->getPostulants($enrollments, $cepre);

        $headquarters = [];
        foreach($postulants as $p)
        {
            $headquarters[$p->headquarter_id] = (Object)[
                'name'=> $p->headquarter_name,
                'abreviature'=> $this->getInitialsFromText($p->headquarter_name),
            ];
        }

        usort($postulants, function($a, $b) {
            return strcmp($a->fullname, $b->fullname);
        });

        $formula = $convocatory_modality->evaluation_formula->formula;

        $pdf = new MoreVariable($convocatory_name, $modality_name, $variables, $formula, $exam_place, 'POR ORDEN ALFABÉTICO');
        $pdf->setTitle("POR ORDEN ALFABÉTICO");
        $pdf->SetFont('helvetica', '', 6);

        $pdf->startPageGroup();
        $pdf->AddPage();

        $pdf->setFooterHeadquarters($headquarters);

        $headquarters = [];
        $order = 0;

        foreach($postulants as $p)
        {
            $w = 60;
            $_w = 60;

            $order++;

            $height = 3;
            $numLineasFullname = $pdf->getNumLines($p->fullname, $w);
            $numLineasCareer = $pdf->getNumLines($p->career, $w - 20);

            if($numLineasFullname > 1 || $numLineasCareer > 1){
                if($numLineasFullname > $numLineasCareer) $height *= $numLineasFullname;
                else $height *= $numLineasCareer;
            }

            $pdf->Cell(10, $height, $order, 0, 0,'C');
            $pdf->Cell(15, $height, $p->order_merit_general, 0, 0,'C');
            $pdf->Cell(15, $height, $p->exam_code, 0, 0,'C');

            $x = $pdf->getX();
            $y = $pdf->getY();

            if($numLineasFullname > 1){
                $pdf->MultiCell($w, $height, $p->fullname, 0,'C', false);
                $pdf->setXY($x+$_w, $y);
            }else{
                $pdf->Cell($w, $height, $p->fullname, 0, 0,'L');
            }

            $w -= 20;
            $_w += $w;
            if($numLineasCareer > 1){
                $pdf->MultiCell($w, $height, $p->career,0, 'C', false);
                $pdf->setXY($x+$_w , $y);
            }else{
                $pdf->Cell($w, $height, $p->career,0, 0,'C');
            }

            $scoresEnrollment = $p->scores;
            
            $variablesEnrollment = collect($variables)->map(function ($objetoA) use ($scoresEnrollment) {
                $objetoB = collect($scoresEnrollment)->firstWhere('evaluation_variable_id', $objetoA['id']);
                
                if ($objetoB) {
                    $objetoA['score_value'] = $objetoB['score_value'];
                }
            
                return $objetoA;
            })->toArray();

            $totalWidthVariables = 87 / count($variables);

            foreach($variablesEnrollment as $v){
                $variable_score_value = isset($v['score_value']) ? $v['score_value'] : 0;
                
                if($variable_score_value) $variable_score_value = number_format($variable_score_value, 4);
                else $variable_score_value = '-';

                $pdf->Cell($totalWidthVariables, $height, $variable_score_value, 0, 0,'C');
            }

            $score = $p->score;
            if($score == '00.0000') $score = '-';

            $pdf->Cell(30, $height, $score, 0, 0,'C');
            $pdf->Cell(20, $height, $p->state_evaluation, 0, 1,'C');
            
            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 287, $pdf->GetY());
        }

        return $pdf->Output($modality_name_abreviation . '-por-orden-alfabetico.pdf', 'I');
    }

    public function getPostulants($enrollments, $cepre)
    {
        $postulants = [];
        foreach($enrollments as $e)
        {
            if($cepre) $person = $e->student->person;
            else $person = $e->postulant->person;

            $order_merit_general = $e->final_score->order_merit_general;
            $order_merit_career = $e->final_score->order_merit_career;
            $exam_code = $e->exam_code;
            $fullname = $person->first_surname . " " . $person->second_surname . ", " . $person->name;
            $headquarter_id = $e->convocatory_modality_vacancy->headquarter_id;
            $headquarter_name = $e->convocatory_modality_vacancy->headquarter->name;
            $career = $this->getInitialsFromText($headquarter_name) . " - " . $e->convocatory_modality_vacancy->career->abbreviature;
            $score = number_format($e->final_score->final_score_value, 4);
            $state_evaluation = $e->final_score->state_evaluation_value;
            $convocatory_modality_vacancy_id = $e->convocatory_modality_vacancy_id;

            $postulants[] = (Object)[
                'order_merit_general' => $order_merit_general,
                'order_merit_career' => $order_merit_career,
                'exam_code' => $exam_code,
                'fullname' => $fullname,
                'headquarter_id' => $headquarter_id,
                'headquarter_name' => $headquarter_name,
                'career' => $career,
                'convocatory_modality_vacancy_id' => $convocatory_modality_vacancy_id,
                'score' => $score,
                'state_evaluation' => $state_evaluation,
                'scores' => $e->scores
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
