<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Reports\Layouts\OneVariable;
use App\Models\CepreunuEnrollment;
use App\Models\ConvocatoryModality;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class ResultsController extends Controller
{
    public function byCareer($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality', 'convocatory_modality_places.exam_place')->find($cm_id);
        
        $cepre = 1;
        if($convocatory_modality->modality->type === 'admission'){
            $enrollments = Enrollment::with('final_score', 'postulant.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->where('convocatory_modality_id', $cm_id)
                                    ->where('state', Enrollment::INSCRITO)
                                    ->where('state_evaluation', '!=',Enrollment::NOELIGIBLE)
                                    ->get();
            $cepre = 0;
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $enrollments = CepreunuEnrollment::with('final_score', 'student.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cm_id)
                                    ->where('state', CepreunuEnrollment::INSCRITO)
                                    ->get();
        }

        $factors = DB::table('factors as f')
                            ->select('cmv.id as cmv_id', 'f.apply_factor as apply_factor')
                            ->join('convocatory_modality_vacancies as cmv', 'f.convocatory_modality_vacancy_id', '=', 'cmv.id')
                            ->where('cmv.convocatory_modality_id', '=', $cm_id)
                            ->pluck('apply_factor', 'cmv_id');
        
        $exam_places = $convocatory_modality->convocatory_modality_places->pluck('exam_place.name')->unique()->values()->all();
        $exam_place = implode(', ', $exam_places);

        $convocatory_name = $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name;
        $modality_name = $convocatory_modality->modality->name;
        $modality_name_abreviation = $this->convertText($convocatory_modality->modality->name);

        $postulants = $this->getPostulants($enrollments, $cepre);
        $factor_item = $convocatory_modality->convocatory->factor_item;

        usort($postulants, function($a, $b) {
            if ($a->convocatory_modality_vacancy_id == $b->convocatory_modality_vacancy_id) {
                return $a->order_merit_career - $b->order_merit_career;
            }
            
            return $a->convocatory_modality_vacancy_id - $b->convocatory_modality_vacancy_id;
        });

        $pdf = new OneVariable($convocatory_name, $modality_name, $exam_place, 'POR CARRERA PROFESIONAL', $factor_item);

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
                
                if(count($factors) && $factors[$p->convocatory_modality_vacancy_id]) $pdf->setBoolFactor(true);
                else $pdf->setBoolFactor(false);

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

            $pdf->Cell(10, $height, $p->order_merit_career, 0, 0,'C');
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

            $pdf->Cell(30, $height, $p->score,0, 0,'C');
            $pdf->Cell(20, $height, $p->state_evaluation, 0, 1,'C');
            
            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
        }

        return $pdf->Output($modality_name_abreviation . '-por-carrera-profesional.pdf', 'I');
    }

    public function byOrderMerito($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality', 'convocatory_modality_places.exam_place')->find($cm_id);
        
        $cepre = 1;
        if($convocatory_modality->modality->type === 'admission'){
            $enrollments = Enrollment::with('final_score', 'postulant.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->where('convocatory_modality_id', $cm_id)
                                    ->where('state', Enrollment::INSCRITO)
                                    ->where('state_evaluation', '!=',Enrollment::NOELIGIBLE)
                                    ->get();
            $cepre = 0;
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $enrollments = CepreunuEnrollment::with('final_score', 'student.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                    ->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cm_id)
                                    ->where('state', CepreunuEnrollment::INSCRITO)
                                    ->get();
        }

        $factors = DB::table('factors as f')
                            ->select('cmv.id as cmv_id', 'f.apply_factor as apply_factor')
                            ->join('convocatory_modality_vacancies as cmv', 'f.convocatory_modality_vacancy_id', '=', 'cmv.id')
                            ->where('cmv.convocatory_modality_id', '=', $cm_id)
                            ->where('f.apply_factor', 1)
                            ->pluck('apply_factor', 'cmv_id');
        
        $exam_places = $convocatory_modality->convocatory_modality_places->pluck('exam_place.name')->unique()->values()->all();
        $exam_place = implode(', ', $exam_places);

        $convocatory_name = $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name;
        $modality_name = $convocatory_modality->modality->name;
        $modality_name_abreviation = $this->convertText($convocatory_modality->modality->name);

        $postulants = $this->getPostulants($enrollments, $cepre);
        $factor_item = $convocatory_modality->convocatory->factor_item;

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

        $pdf = new OneVariable($convocatory_name, $modality_name, $exam_place, 'POR ORDEN DE MÉRITO GENERAL', $factor_item);
        $pdf->setTitle("POR ORDEN DE MÉRITO GENERAL");
        $pdf->SetFont('helvetica', '', 6);

        if(count($factors)) $pdf->setBoolFactor(true);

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

            $pdf->Cell(30, $height, $p->score,0, 0,'C');
            $pdf->Cell(20, $height, $p->state_evaluation, 0, 1,'C');
            
            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
        }

        return $pdf->Output($modality_name_abreviation . '-por-orden-merito-general.pdf', 'I');
    }

    public function byOrderAlphabetical($cm_id)
    {
        $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality', 'convocatory_modality_places.exam_place')->find($cm_id);
        $cepre = 1;
        if($convocatory_modality->modality->type === 'admission'){
            $enrollments = Enrollment::with('final_score', 'postulant.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                        ->where('convocatory_modality_id', $cm_id)
                                        ->where('state', Enrollment::INSCRITO)
                                        ->where('state_evaluation', '!=',Enrollment::NOELIGIBLE)
                                        ->get();
            $cepre = 0;
        }else if($convocatory_modality->modality->type === 'cepreunu'){
            $enrollments = CepreunuEnrollment::with('final_score', 'student.person', 'convocatory_modality_vacancy.headquarter', 'convocatory_modality_vacancy.career')
                                        ->whereRelation('convocatory_modality_vacancy', 'convocatory_modality_id', $cm_id)
                                        ->where('state', CepreunuEnrollment::INSCRITO)
                                        ->get();
        }
        
        $factors = DB::table('factors as f')
                            ->select('cmv.id as cmv_id', 'f.apply_factor as apply_factor')
                            ->join('convocatory_modality_vacancies as cmv', 'f.convocatory_modality_vacancy_id', '=', 'cmv.id')
                            ->where('cmv.convocatory_modality_id', '=', $cm_id)
                            ->where('f.apply_factor', 1)
                            ->pluck('apply_factor', 'cmv_id');
        
        $exam_places = $convocatory_modality->convocatory_modality_places->pluck('exam_place.name')->unique()->values()->all();
        $exam_place = implode(', ', $exam_places);

        $convocatory_name = $convocatory_modality->convocatory->process->name . " - " . $convocatory_modality->convocatory->name;
        $modality_name = $convocatory_modality->modality->name;
        $modality_name_abreviation = $this->convertText($convocatory_modality->modality->name);

        $postulants = $this->getPostulants($enrollments, $cepre);
        $factor_item = $convocatory_modality->convocatory->factor_item;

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

        $pdf = new OneVariable($convocatory_name, $modality_name, $exam_place, 'POR ORDEN ALFABÉTICO', $factor_item);
        $pdf->setTitle("POR ORDEN ALFABÉTICO");
        $pdf->SetFont('helvetica', '', 6);

        if(count($factors)) $pdf->setBoolFactor(true);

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

            $pdf->Cell(30, $height, $p->score,0, 0,'C');
            $pdf->Cell(20, $height, $p->state_evaluation, 0, 1,'C');
            
            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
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
