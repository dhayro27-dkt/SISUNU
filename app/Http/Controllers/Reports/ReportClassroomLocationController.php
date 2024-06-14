<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Reports\Layouts\Assistance;
use App\Http\Controllers\Reports\Layouts\AssistanceAfter;
use App\Http\Controllers\Reports\Layouts\AssistanceCalidad;
use App\Http\Controllers\Reports\Layouts\ClassroomDistribution;
use App\Http\Controllers\Reports\Layouts\ClassroomRegisters;
use App\Http\Controllers\Reports\Layouts\GeneralRegisters;
use App\Models\Desk;
use App\Models\Exam;
use Illuminate\Support\Facades\Storage;

class ReportClassroomLocationController extends Controller
{
    public function generalRegisters($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;

        if($exam->type === 'admission')
        {   $desks = Desk::with([
                                    'enrollment.postulant.person', 
                                    'enrollment.convocatory_modality_vacancy.headquarter', 
                                    'enrollment.convocatory_modality_vacancy.career',
                                    'classroom.floor.pavilion'
                                ])
                                ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam_id)
                                ->get();
        }else if($exam->type === 'cepreunu')
        {   $desks = Desk::with([
                                    'cepreunu_enrollment.student.person', 
                                    'cepreunu_enrollment.convocatory_modality_vacancy.headquarter', 
                                    'cepreunu_enrollment.convocatory_modality_vacancy.career',
                                    'classroom.floor.pavilion'
                                ])
                                ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam_id)
                                ->get();
        }else if($exam->type === 'simulacrum')
        {
            $desks = Desk::with([
                                    'simulacrum_enrollment.participant.person',
                                    'simulacrum_enrollment.career',
                                    'classroom.floor.pavilion'
                                ])
                                ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam_id)
                                ->get();
        }

        $enrollments = [];
        $headquarters = [];

        foreach($desks as $d)
        {
            if($exam->type === 'simulacrum'){
                $enrollment = $d->simulacrum_enrollment;
                $person = $enrollment->participant->person;
                $headquarter_name = "";
                $career_name = $enrollment->career->abbreviature;
            }else{

                if($exam->type === 'admission') {
                    $enrollment = $d->enrollment;
                    $person = $enrollment->postulant->person;
                }else{
                    $enrollment = $d->cepreunu_enrollment;
                    $person = $enrollment->student->person;
                } 

                $headquarter_name = $this->getInitialsFromText($enrollment->convocatory_modality_vacancy->headquarter->name);
                $career_name = $enrollment->convocatory_modality_vacancy->career->abbreviature;
                $headquarter = $enrollment->convocatory_modality_vacancy->headquarter;

                if (!isset($headquarters[$headquarter->id])) {
                    $headquarters[$headquarter->id] = (Object)[
                        'name'=> $headquarter->name,
                        'abreviature'=> $this->getInitialsFromText($headquarter->name),
                    ];
                }
            }

            $exam_code = $enrollment->exam_code;
            $fullname = $person->first_surname . ' ' . $person->second_surname . ', ' . $person->name;
            $desk_number = $d->number;
            $classroom_number = $d->classroom->number;
            $pavilion_number = $d->classroom->floor->pavilion->number;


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


        $pdf = new GeneralRegisters($convocatory_name, $exam->description, $exam_place_name, $exam->exam_date, $headquarters);

        $pdf->setTitle("Padrón General");

        $pdf->AddPage();

        $pdf->SetFont('helvetica', '', 6);
        $pdf->SetFillColor(231,231,231);

        $i = 0;
        foreach ($enrollments as $e) {
            $i++;
            $career_name = $e->headquarter_name ? $e->headquarter_name . ' - ' . $e->career_name : $e->career_name;
            $pdf->Cell(10,4,$i,1,0,'C',true);
            $pdf->Cell(15,4,$e->exam_code,1,0,'C');
            $pdf->Cell(60,4,$e->fullname,1,0);
            $pdf->Cell(70,4,$career_name,1,0,'C');
            //$pdf->Cell(10,4,$p->idarea,1,0,'C');
            $pdf->Cell(13,4,$e->pavilion_number,1,0,'C');
            $pdf->Cell(10,4,$e->classroom_number,1,0,'C');
            $pdf->Cell(12,4,$e->desk_number,1,1,'C');
        }

        return $pdf->Output('Padron General.pdf', 'I');
    }

    public function assistanceCalidadUNU($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place', 'modality_variable_exams.convocatory_modality_place.convocatory_modality.modality'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;

        $desks = $this->getDataDesk($exam);

        $enrollments = [];

        foreach($desks as $d){
            $modality = [];

            if($exam->type === 'admission') 
            {
                $enrollment = $d->enrollment;
                $person = $enrollment->postulant->person;
                $modality = $enrollment->convocatory_modality->modality;
                $career_name = $enrollment->convocatory_modality_vacancy->career->abbreviature;
                $headquarter_name = $this->getInitialsFromText($enrollment->convocatory_modality_vacancy->headquarter->name);
                $headquarter = $enrollment->convocatory_modality_vacancy->headquarter;

            }else if($exam->type === 'cepreunu')
            {
                $enrollment = $d->cepreunu_enrollment;
                $person = $enrollment->student->person;
                $modality = $enrollment->convocatory_modality_vacancy->convocatory_modality->modality;
                $career_name = $enrollment->convocatory_modality_vacancy->career->abbreviature;
                $headquarter_name = $this->getInitialsFromText($enrollment->convocatory_modality_vacancy->headquarter->name);
                $headquarter = $enrollment->convocatory_modality_vacancy->headquarter;
            }else if($exam->type === 'simulacrum')
            {
                $enrollment = $d->simulacrum_enrollment;
                $person = $enrollment->participant->person;
                $modality = $enrollment->simulacrum_place->simulacrum;
                $headquarter = [];
                $headquarter_name = "";
                $career_name = $enrollment->career->abbreviature;
            }

            $exam_code = $enrollment->exam_code;
            $document_number = $person->document_number;
            $first_surname = $person->first_surname;
            $second_surname = $person->second_surname;
            $name = $person->name;
            $fullname = $first_surname . ' ' . $second_surname . ', ' . $name;
            $desk_number = intval($d->number);
            $classroom_number = intval($d->classroom->number);
            $pavilion_number = $d->classroom->floor->pavilion->number;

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


        $i = 0;
        $data = [];
        $modalities = [];
        $headquarters = [];
        
        $classroom_number = 0;
        foreach($enrollments as $j => $e)
        {
            $i++;
            if($classroom_number != $e->classroom_number){
                $classroom_number = $e->classroom_number;
                $i = 1;
            }

            if($exam->type === 'admission' || $exam->type === 'cepreunu'){
                if (!isset($headquarters[$e->headquarter->id])) {
                    $headquarters[$e->headquarter->id] = (Object)[
                        'name'=> $e->headquarter->name,
                        'abreviature'=> $this->getInitialsFromText($e->headquarter->name),
                    ];
                }
            }else if($exam->type === 'simulacrum')
            {
                $headquarters[0] = (Object)[
                    'name' => $exam_place_name,
                    'abreviature' => $exam_place_name,
                ];
            }

            if (!isset($modalities[$e->modality->id])) {
                if($exam->type === 'simulacrum') $modalities[$e->modality->id] = $e->modality->description;
                else $modalities[$e->modality->id] = $e->modality->name;
            }

            if(isset($enrollments[$j + 1]) && $classroom_number != $enrollments[$j + 1]->classroom_number){
                $data[] = [
                    'index' => $i,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $i = 0;
                $headquarters = [];
                $modalities = [];
            }else if($i == 6){
                $data[] = [
                    'index' => 6,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $i = 0;
                $headquarters = [];
                $modalities = [];
            }elseif(!isset($enrollments[$j + 1])){
                $data[] = [
                    'index' => $i,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $headquarters = [];
                $modalities = [];
            }
        }

        $pdf = new AssistanceCalidad($convocatory_name, $exam_place_name, $exam->exam_date, 'L');

        $pdf->setTitle("Control de Asistencia");

        $pdf->SetFont('helvetica', '', 6);
        $pdf->SetFillColor(231,231,231);

        $i = 0;
        $k = -1;
        $classroom_number = 0;
        
        foreach ($enrollments as $j => $e) {
            $i++;

            if($classroom_number != $e->classroom_number){
                $k++;
                $classroom_number = $e->classroom_number;
                $pdf->setHeadquarters($data[$k]['headquarters']);
                $pdf->setModalities(implode(' / ', $data[$k]['modalities']));
                $pdf->setFooterHeadquarters($data[$k]['headquarters']);
                $pdf->setClassroomNumber($classroom_number);
                $pdf->startPageGroup();
                $pdf->AddPage();
                $i = 1;
            }else if(isset($data[$k]) && $i === (intval($data[$k]['index']) + 1)){
                $k++;
                $pdf->setHeadquarters($data[$k]['headquarters']);
                $pdf->setModalities(implode(' / ', $data[$k]['modalities']));
                $pdf->setFooterHeadquarters($data[$k - 1]['headquarters']);
                $pdf->AddPage();
                $i = 1;
            }

            $pdf->SetFont('helvetica','',8);
            $pdf->SetFillColor(231,231,231);
            $pdf->Cell(8,17,$e->desk_number,1,0,'C');
            $pdf->Cell(18,17,$e->exam_code,1,0,'C');
            $pdf->SetFont('helvetica','',6.5);
            $pdf->Cell(35,17,$e->first_surname,1,0, 'C');
            $pdf->Cell(35,17,$e->second_surname,1,0,'C');
            $pdf->Cell(38,17,$e->name,1,0,'C');
            $pdf->SetFont('helvetica','',6.5);
            $pdf->Cell(67,17,$e->headquarter_name . " " . $e->career_name,1,0,'C');
            $pdf->SetFont('helvetica','',6.5);
            // $image_format = strtolower(pathinfo(public_path('storage/fotos/').md5($e->document_number).'.JPG', PATHINFO_EXTENSION));
            $pdf->Cell(38,17,'',1,0,'C');
            $pdf->Cell(38,17,'',1,1,'C');
        }

        return $pdf->Output('Control de asistencia.pdf', 'I');
    }

    public function assistanceAfter($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place', 'modality_variable_exams.convocatory_modality_place.convocatory_modality.modality'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;

        $desks = $this->getDataDesk($exam);

        $enrollments = [];

        foreach($desks as $d){

            $modality = [];

            if($exam->type === 'simulacrum'){
                $enrollment = $d->simulacrum_enrollment;
                $person = $enrollment->simulacrum->person;
                $modality = [];
                $headquarter = [];
                $headquarter_name = "";
                $career_name = $enrollment->career->abbreviature;
                $area_name = $enrollment->career->area->name;
            }else{
                if($exam->type === 'admission'){
                    $enrollment = $d->enrollment;
                    $person = $enrollment->postulant->person;
                    $modality = $enrollment->convocatory_modality->modality;
                }else{
                    $enrollment = $d->cepreunu_enrollment;
                    $person = $enrollment->student->person;
                    $modality = $enrollment->convocatory_modality_vacancy->convocatory_modality->modality;
                }

                $headquarter_name = $this->getInitialsFromText($enrollment->convocatory_modality_vacancy->headquarter->name);
                $career_name = $enrollment->convocatory_modality_vacancy->career->abbreviature;
                $headquarter = $enrollment->convocatory_modality_vacancy->headquarter;
                $area_name = $enrollment->convocatory_modality_vacancy->career->area->name;
            }

            $exam_code = $enrollment->exam_code;
            $document_number = $person->document_number;
            $first_surname = $person->first_surname;
            $second_surname = $person->second_surname;
            $name = $person->name;
            $fullname = $first_surname . ' ' . $second_surname . ', ' . $name;
            $desk_number = intval($d->number);
            $classroom_number = intval($d->classroom->number);
            $pavilion_number = $d->classroom->floor->pavilion->number;
            $imagePath = $person->photo_src;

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
                'area_name' => $area_name,
                'desk_number' => $desk_number,
                'classroom_number' => $classroom_number,
                'pavilion_number' => $pavilion_number,
                'photo_src' => $imagePath,
            ];
        }

        usort($enrollments, function ($a, $b) {
            if ($a->classroom_number === $b->classroom_number) {
                return $a->desk_number - $b->desk_number;
            }

            return $a->classroom_number - $b->classroom_number;
        });


        $i = 0;
        $data = [];
        $modalities = [];
        $classroom_number = 0;
        $headquarters = [];

        foreach($enrollments as $j => $e)
        {
            $i++;
            if($classroom_number != $e->classroom_number){
                $classroom_number = $e->classroom_number;
                $i = 1;
            }

            if (isset($e->headquarter->id) && !isset($headquarters[$e->headquarter->id])) {
                $headquarters[$e->headquarter->id] = (Object)[
                    'name'=> $e->headquarter->name,
                    'abreviature'=> $this->getInitialsFromText($e->headquarter->name),
                ];
            }

            if (isset($e->modality->id) && !isset($modalities[$e->modality->id])) {
                $modalities[$e->modality->id] = $e->modality->name;
            }

            if(isset($enrollments[$j + 1]) && $classroom_number != $enrollments[$j + 1]->classroom_number){
                $data[] = [
                    'index' => $i,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $i = 0;
                $headquarters = [];
                $modalities = [];
            }else if($i == 6){
                $data[] = [
                    'index' => 6,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $i = 0;
                $headquarters = [];
                $modalities = [];
            }elseif(!isset($enrollments[$j + 1])){
                $data[] = [
                    'index' => $i,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $headquarters = [];
                $modalities = [];
            }
        }


        $pdf = new AssistanceAfter($convocatory_name, $exam_place_name, $exam->exam_date, $exam->type, 'L');

        $pdf->setTitle("Control de Asistencia");

        $pdf->SetFont('helvetica', '', 6);
        $pdf->SetFillColor(231,231,231);

        $groupedData = [];

        foreach ($enrollments as $enrollment) {
            $pavilionNumber = $enrollment->pavilion_number;
            $classroomNumber = $enrollment->classroom_number;
            
            if (!isset($groupedData[$classroomNumber])) {
                $groupedData[$classroomNumber] = [
                    'pavilion_number' => $pavilionNumber,
                    'total_desk' => 0,
                ];
            }

            $groupedData[$classroomNumber]['total_desk']++;
        }

        $i = 0;
        $k = -1;
        $classroom_number = 0;
        
        foreach ($enrollments as $j => $e) {
            $i++;

            if($classroom_number != $e->classroom_number){
                $k++;
                $classroom_number = $e->classroom_number;
                $pdf->setHeadquarters($data[$k]['headquarters']);
                // $pdf->setModalities(implode(' / ', $data[$k]['modalities']));
                $pdf->setFooterHeadquarters($data[$k]['headquarters']);
                $pdf->setPavilionNumber($groupedData[$classroom_number]['pavilion_number']);
                $pdf->setClassroomNumber($classroom_number);
                $pdf->setTotalDeskNumber($groupedData[$classroom_number]['total_desk']);
                $pdf->startPageGroup();
                $pdf->AddPage();
                $i = 1;
            }else if($i === (intval($data[$k]['index']) + 1)){
                $k++;
                $pdf->setHeadquarters($data[$k]['headquarters']);
                // $pdf->setModalities(implode(' / ', $data[$k]['modalities']));
                $pdf->setFooterHeadquarters($data[$k - 1]['headquarters']);
                $pdf->AddPage();
                $i = 1;
            }

            $pdf->SetFont('helvetica','',7);
            $pdf->SetFillColor(231,231,231);
            $pdf->Cell(22,20,$e->desk_number,1,0,'C',true);
            $pdf->Cell(18,20,$e->exam_code,1,0,'C');
            $pdf->SetFont('helvetica','',6.5);
            
            if($exam->type === 'simulacrum'){
                $pdf->Cell(67,20,$e->fullname,1,0);
                $pdf->Cell(73,20,$e->area_name.' - '. $e->career_name,1,0,'C');
            }else{
                $pdf->Cell(60,20,$e->fullname,1,0);
                $pdf->Cell(40,20,$e->modality->name,1,0,'C');
                $pdf->SetFont('helvetica','',5);
                $pdf->Cell(40,20,$e->area_name.' - '.$e->headquarter_name . "-" . $e->career_name,1,0,'C');
            }
            
            $pdf->SetFont('helvetica','',6.5);
        
            if ($e->photo_src) {
                $imageFullPath = Storage::disk('archivos')->path($e->photo_src);
                $pdf->Image($imageFullPath, $pdf->GetX()+2.7,$pdf->GetY()+2.4, 15, 16);
            }
            
            $pdf->Cell(20,20,'',1,0,'C');
            $pdf->Cell(38,20,'',1,0,'C');
            $pdf->Cell(38,20,'',1,1,'C');
        }

        return $pdf->Output('Control de asistencia.pdf', 'I');
    }

    public function assistance($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place', 'modality_variable_exams.convocatory_modality_place.convocatory_modality.modality'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;

        $desks = $this->getDataDesk($exam);

        $enrollments = [];

        foreach($desks as $d){

            $modality = [];

            if($exam->type === 'simulacrum'){
                $enrollment = $d->simulacrum_enrollment;
                $person = $enrollment->participant->person;
                $modality = [];
                $headquarter = [];
                $headquarter_name = "";
                $career_name = $enrollment->career->abbreviature;
                $area_name = $enrollment->career->area->name;
                $process_year_study = $enrollment->simulacrum_place->simulacrum->convocatory->process->year_study;
            }else{
                if($exam->type === 'admission'){
                    $enrollment = $d->enrollment;
                    $person = $enrollment->postulant->person;
                    $modality = $enrollment->convocatory_modality->modality;
                }else{
                    $enrollment = $d->cepreunu_enrollment;
                    $person = $enrollment->student->person;
                    $modality = $enrollment->convocatory_modality_vacancy->convocatory_modality->modality;
                }

                $headquarter_name = $this->getInitialsFromText($enrollment->convocatory_modality_vacancy->headquarter->name);
                $career_name = $enrollment->convocatory_modality_vacancy->career->abbreviature;
                $headquarter = $enrollment->convocatory_modality_vacancy->headquarter;
                $area_name = $enrollment->convocatory_modality_vacancy->career->area->name;
                $process_year_study = $enrollment->convocatory_modality_vacancy->convocatory_modality->convocatory->process->year_study;
            }

            $exam_code = $enrollment->exam_code;
            $document_number = $person->document_number;
            $first_surname = $person->first_surname;
            $second_surname = $person->second_surname;
            $name = $person->name;
            $fullname = $first_surname . ' ' . $second_surname . ', ' . $name;
            $desk_number = intval($d->number);
            $classroom_number = intval($d->classroom->number);
            $pavilion_number = $d->classroom->floor->pavilion->number;

            if($exam->type === 'cepreunu') $imagePath = $exam->convocatory->process->year_study.'/cepreunu/fotos/'.md5($document_number).'.jpg';
            else $imagePath = $person->photo_src;

            $enrollments[] = (Object)[
                'id' => $enrollment->id,
                'exam_type' => $exam->type,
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
                'area_name' => $area_name,
                'desk_number' => $desk_number,
                'classroom_number' => $classroom_number,
                'pavilion_number' => $pavilion_number,
                'process_year_study' => $process_year_study,
                'photo_src' => $imagePath,
            ];
        }

        usort($enrollments, function ($a, $b) {
            if ($a->classroom_number === $b->classroom_number) {
                return $a->desk_number - $b->desk_number;
            }

            return $a->classroom_number - $b->classroom_number;
        });


        $i = 0;
        $data = [];
        $modalities = [];
        $classroom_number = 0;
        $headquarters = [];

        foreach($enrollments as $j => $e)
        {
            $i++;
            if($classroom_number != $e->classroom_number){
                $classroom_number = $e->classroom_number;
                $i = 1;
            }

            if (isset($e->headquarter->id) && !isset($headquarters[$e->headquarter->id])) {
                $headquarters[$e->headquarter->id] = (Object)[
                    'name'=> $e->headquarter->name,
                    'abreviature'=> $this->getInitialsFromText($e->headquarter->name),
                ];
            }

            if (isset($e->modality->id) && !isset($modalities[$e->modality->id])) {
                $modalities[$e->modality->id] = $e->modality->name;
            }

            if(isset($enrollments[$j + 1]) && $classroom_number != $enrollments[$j + 1]->classroom_number){
                $data[] = [
                    'index' => $i,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $i = 0;
                $headquarters = [];
                $modalities = [];
            }else if($i == 10){
                $data[] = [
                    'index' => 10,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $i = 0;
                $headquarters = [];
                $modalities = [];
            }elseif(!isset($enrollments[$j + 1])){
                $data[] = [
                    'index' => $i,
                    'headquarters' => $headquarters,
                    'modalities' => $modalities,
                    'classroom_number' => $classroom_number
                ];
                $headquarters = [];
                $modalities = [];
            }
        }


        $pdf = new Assistance($convocatory_name, $exam->description, $exam_place_name, $exam->exam_date, $exam->type);

        $pdf->setTitle("Control de Asistencia");

        $pdf->SetFont('helvetica', '', 6);
        $pdf->SetFillColor(231,231,231);

        $groupedData = [];

        foreach ($enrollments as $enrollment) {
            $pavilionNumber = $enrollment->pavilion_number;
            $classroomNumber = $enrollment->classroom_number;
            
            if (!isset($groupedData[$classroomNumber])) {
                $groupedData[$classroomNumber] = [
                    'pavilion_number' => $pavilionNumber,
                    'total_desk' => 0,
                ];
            }

            $groupedData[$classroomNumber]['total_desk']++;
        }

        // $pdf->AddPage();

        $i = 0;
        $k = -1;
        $classroom_number = 0;

        $x = 10;
        $y = 54;
        $j = 1;
        
        foreach ($enrollments as $w => $e) {
            // $i++;

            if($classroom_number != $e->classroom_number){
                $k++;
                $classroom_number = $e->classroom_number;
                if($e->exam_type != 'simulacrum'){
                    $pdf->setHeadquarters($data[$k]['headquarters']);
                    $pdf->setFooterHeadquarters($data[$k]['headquarters']);
                }

                $pdf->setPavilionNumber($groupedData[$classroom_number]['pavilion_number']);
                $pdf->setClassroomNumber($classroom_number);
                $pdf->setTotalDeskNumber($groupedData[$classroom_number]['total_desk']);
                $pdf->startPageGroup();
                $pdf->AddPage();
                $j = 1;
            }
            // else if($i === (intval($data[$k]['index']) + 1)){
            //     $k++;
            //     $pdf->setHeadquarters($data[$k]['headquarters']);
                
            //     $pdf->setFooterHeadquarters($data[$k - 1]['headquarters']);
            //     $pdf->AddPage();
            //     $i = 1;
            // }

            if($j <= 5) $_x = $x;
            else if($j > 5) $_x = $x + 95;

            if($j == 1 || $j == 6) $_y = $y;

            $this->printAssistance($pdf, $_x, $_y, $e);

            $_y += 40;
            if($j === 10 && isset($enrollments[$w + 1]) && $classroom_number === $enrollments[$w + 1]->classroom_number) {
                $j = 0;
                $k++;
                if($e->exam_type != 'simulacrum'){
                    $pdf->setHeadquarters($data[$k]['headquarters']);
                    $pdf->setFooterHeadquarters($data[$k - 1]['headquarters']);
                }
                $pdf->AddPage();
            }

            $j++;
        }

        return $pdf->Output('Control de asistencia.pdf', 'I');
    }

    public function printAssistance($pdf, $x, $y, $e)
    {
        $width = 95;
        $height = 40;

        $pdf->setXY($x, $y);
        $pdf->Cell($width, $height, '', 1, 0, 'C');

        $hCode = 9;
        $wPhoto = 20;
        $hPhoto = $height - $hCode;

        $style = array(
            'position' => '',
            'align' => 'C',
        );
        
        $pdf->write1DBarcode($e->exam_code." ".$e->id." ".$e->exam_type, 'C128', $x + $wPhoto, $y+1, 50, 7, 0.7, $style, 'N');

        $pdf->setXY($x, $y);
        $pdf->SetFont('helvetica', 'B', 15);
        $pdf->Cell($wPhoto - 10, $hCode, ' ' . $e->desk_number, 0, 1, 'L');
        // $pdf->Cell($wPhoto, $hCode / 2, ' 74500488', 1, 1, 'L');
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->setXY($x, $y + $hCode);
        $pdf->Cell($wPhoto, 5, ' ' . $e->exam_code, 1, 1, 'L');
        $pdf->SetFont('helvetica', 'B', 10);

        $pdf->setXY($x, $y + $hCode);
        if($e->photo_src){
            if($e->exam_type === 'cepreunu'){
                $namePhoto = $e->process_year_study . '/cepreunu/fotos/' . md5($e->exam_code) .'.jpg';
                $imageFullPath = Storage::disk('archivos')->path($namePhoto);
            }else{
                $imageFullPath = Storage::disk('archivos')->path($e->photo_src);
            }
            
            $pdf->Image($imageFullPath,$x, $y + $hCode + 7, 20);
        }

        $pdf->Cell($wPhoto, $hPhoto, '', 1, 1, 'C');

        $wName = 50;
        $hName = 17;

        $pdf->setXY($x + $wPhoto, $y + $hCode);
        $pdf->Cell($wName, $hName , '', 1, 1, 'C');

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->setXY($x + $wPhoto + 1, $y + $hCode + 0.6);
        $pdf->Cell($wName, 4, $e->first_surname . " " . $e->second_surname, 0, 1, 'L');
        $pdf->setX($x + $wPhoto + 1);
        $pdf->Cell($wName, 4, $e->name, 0, 1, 'L');

        $pdf->SetFont('helvetica', '', 7);
        $pdf->setX($x + $wPhoto + 1);
        $pdf->MultiCell($wName - 2, 3, $e->area_name . ': ' . $e->headquarter_name . ' - ' . $e->career_name, 0, 'L');
        
        $pdf->SetFont('helvetica', 'B', 7);
        $pdf->setXY($x + $wPhoto + $wName, $y + $hCode + $hName - 4);
        $pdf->setFontSpacing(-0.09);
        $pdf->Cell($width - $wPhoto - $wName, 4, 'HUELLA DACTILAR', 0, 1, 'C');

        $pdf->setXY($x + $wPhoto, $y + $hCode + $hName);
        $pdf->Cell($width - $wPhoto, $height - $hCode - $hName, '', 1, 1, 'C');

        $pdf->setFontSpacing(0);
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->setXY($x + $wPhoto + 1, $y + $hCode + $height - $hCode - 4);
        $pdf->Cell($width - $wPhoto, 4, 'FIRMA', 0, 1, 'L');
    }

    public function classroomRegisters($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;

        $desks = $this->getDataDesk($exam);

        $enrollments = [];
        $headquarters = [];

        foreach($desks as $d){

            if($exam->type === 'simulacrum'){
                $enrollment = $d->simulacrum_enrollment;
                $person = $enrollment->participant->person;
                $headquarter_name = "";
                $career_name = $enrollment->career->abbreviature;
            }else{
                if($exam->type === 'admission') {
                    $enrollment = $d->enrollment;
                    $person = $enrollment->postulant->person;
                }else if($exam->type === 'cepreunu') {
                    $enrollment = $d->cepreunu_enrollment;
                    $person = $enrollment->student->person;
                }

                $headquarter_name = $this->getInitialsFromText($enrollment->convocatory_modality_vacancy->headquarter->name);
                $career_name = $enrollment->convocatory_modality_vacancy->career->abbreviature;
            }

            $exam_code = $enrollment->exam_code;
            $fullname = $person->first_surname . ' ' . $person->second_surname . ', ' . $person->name;
            
            $desk_number = intval($d->number);
            $classroom_number = intval($d->classroom->number);
            $pavilion_number = $d->classroom->floor->pavilion->number;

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
            if ($a->classroom_number === $b->classroom_number) {
                return strcmp($a->fullname, $b->fullname);
            }
            
            return $a->classroom_number - $b->classroom_number;
        });

        $pdf = new ClassroomRegisters($convocatory_name, $exam->description, $exam_place_name, $exam->exam_date);

        $pdf->setTitle("Ubicación carpetas por aula");

        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetFillColor(231,231,231);

        $groupedData = [];

        foreach ($enrollments as $enrollment) {
            $pavilionNumber = $enrollment->pavilion_number;
            $classroomNumber = $enrollment->classroom_number;
            
            // Agregar el classroom al array si aún no existe
            if (!isset($groupedData[$classroomNumber])) {
                $groupedData[$classroomNumber] = [
                    'pavilion_number' => $pavilionNumber,
                    'total_desk' => 0,
                ];
            }

            // Incrementar el contador de total_desk para este classroom
            $groupedData[$classroomNumber]['total_desk']++;
        }

        $i = 0;
        $classroom_number = 0;
        foreach ($enrollments as $e) {
            $i++;

            if($classroom_number != $e->classroom_number){
                $classroom_number = $e->classroom_number;
                $pdf->setPavilionNumber($groupedData[$classroom_number]['pavilion_number']);
                $pdf->setClassroomNumber($classroom_number);
                $pdf->setTotalDeskNumber($groupedData[$classroom_number]['total_desk']);
                $pdf->startPageGroup();
                $pdf->AddPage();
                $i = 1;
            }

            $pdf->Cell(15,7,$i,1,0,'C',true);
            $pdf->Cell(30,7,$e->exam_code,1,0,'C');
            $pdf->Cell(120,7,$e->fullname,1,0);
            $pdf->Cell(25,7,$e->desk_number,1,1,'C',true);
        }

        return $pdf->Output('Padron General.pdf', 'I');
    }

    public function classroomDistribution($exam_id)
    {
        $exam = Exam::with(['convocatory.process', 'exam_place'])->find($exam_id);
        $convocatory_name = $exam->convocatory->process->name . " - " . $exam->convocatory->name;
        $exam_place_name = $exam->exam_place->name;

        $desks = $this->getDataDesk($exam);

        $enrollments = [];
        $headquarters = [];

        foreach($desks as $d){
            
            if($exam->type === 'simulacrum'){
                $enrollment = $d->simulacrum_enrollment;
                $person = $enrollment->participant->person;

                $headquarter_name = "";
                $area_name = $enrollment->career->area->name;
                $career_name = $enrollment->career->abbreviature;
            }else{
                if($exam->type === 'admission') {
                    $enrollment = $d->enrollment;
                    $person = $enrollment->postulant->person;
                }else if($exam->type === 'cepreunu') {
                    $enrollment = $d->cepreunu_enrollment;
                    $person = $enrollment->student->person;
                }

                $headquarter_name = $this->getInitialsFromText($enrollment->convocatory_modality_vacancy->headquarter->name);
                $area_name = $enrollment->convocatory_modality_vacancy->career->area->name;
                $career_name = $enrollment->convocatory_modality_vacancy->career->abbreviature;
            }

            $exam_code = $enrollment->exam_code;
            $fullname = $person->first_surname . ' ' . $person->second_surname . ', ' . $person->name;
            $desk_number = intval($d->number);
            $classroom_number = intval($d->classroom->number);
            $floor_number = $d->classroom->floor->number;
            $pavilion_number = $d->classroom->floor->pavilion->number;

            $enrollments[] = (Object)[
                'exam_code' => $exam_code,
                'fullname' => $fullname,
                'headquarter_name' => $headquarter_name,
                'area_name' => $area_name,
                'career_name' => $career_name,
                'desk_number' => $desk_number,
                'classroom_number' => $classroom_number,
                'floor_number' => $floor_number,
                'pavilion_number' => $pavilion_number
            ];
        }

        usort($enrollments, function ($a, $b) {
            // Primero, compara por pavilion_number (cadena)
            $pavilionComparison = strcmp($a->pavilion_number, $b->pavilion_number);
            if ($pavilionComparison !== 0) {
                return $pavilionComparison;
            }
        
            // Si pavilion_number es igual, compara por floor_number (número)
            if ($a->floor_number !== $b->floor_number) {
                return $a->floor_number - $b->floor_number;
            }
        
            // Si pavilion_number y floor_number son iguales, compara por classroom_number (número)
            if ($a->classroom_number !== $b->classroom_number) {
                return $a->classroom_number - $b->classroom_number;
            }
        
            // Si todos los anteriores son iguales, compara por desk_number (número)
            return strcmp($a->area_name, $b->area_name);
        });

        $groupedData = [];
        $areas = [];

        foreach ($enrollments as $enrollment) {
            $pavilionNumber = $enrollment->pavilion_number;
            $floorNumber = $enrollment->floor_number;
            $classroomNumber = $enrollment->classroom_number;
            $areaName = $enrollment->area_name;

            if (!isset($groupedData[$pavilionNumber])) {
                $groupedData[$pavilionNumber] = [
                    'classroom_total' => 0, // Agregamos un contador total para los classroom de este pavilion
                    'floor_data' => [],
                ];
            }
            if (!isset($groupedData[$pavilionNumber]['floor_data'][$floorNumber])) {
                $groupedData[$pavilionNumber]['floor_data'][$floorNumber] = [
                    'classroom_total' => 0, // Agregamos un contador total para los classroom de este floor
                    'classroom_data' => [],
                ];
            }
            if (!isset($groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_data'][$classroomNumber])) {
                $groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_data'][$classroomNumber] = [
                    'total' => 0, // Agregamos un contador total para este classroom
                    'area_data' => [],
                ];
                $groupedData[$pavilionNumber]['classroom_total']++; // Incrementamos el contador total de los classroom del pavilion
                $groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_total']++; // Incrementamos el contador total de los classroom del floor
            }
            
            if (!isset($groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_data'][$classroomNumber]['area_data'][$areaName])) {
                $groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_data'][$classroomNumber]['area_data'][$areaName] = [];
            }

            $groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_data'][$classroomNumber]['area_data'][$areaName][] = $enrollment;
            
            $total = $groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_data'][$classroomNumber]['total'];
            $groupedData[$pavilionNumber]['floor_data'][$floorNumber]['classroom_data'][$classroomNumber]['total'] = $total + 1; // Incrementamos el contador total para este classroom

            if(!isset($areas[$areaName])){
                $areas[$areaName] = [
                    'name' => $areaName,
                    'total' => 0
                ];
            }

            $areas[$areaName]['total']++;
        }

        usort($areas, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        $pdf = new ClassroomDistribution($convocatory_name, $exam->description, $exam_place_name, $areas);

        $pdf->setTitle("Distribución de exámenes por aula y área");

        $pdf->SetFont('helvetica', '', 10);
        $pdf->SetFillColor(235, 245, 251);
        $pdf->SetTextColor(21, 67, 96);

        $pdf->AddPage();

        $width_total_cell = 110;
        $count_areas = count($areas);
        $width_cell = $width_total_cell/$count_areas;

        foreach ($groupedData as $pavilionNumber => $pavilion) {
            $pdf->SetFont('helvetica','B',10);
            $totalForPavilionClassrooms = isset($pavilion['classroom_total']) ? $pavilion['classroom_total'] : 0;
            $pdf->Cell(20, $totalForPavilionClassrooms * 5, 'PAB. '.$pavilionNumber, 1,0,'C',1);
        
            foreach ($pavilion['floor_data'] as $floorNumber => $floor) {
                $totalForFloorClassrooms = isset($floor['classroom_total']) ? $floor['classroom_total'] : 0;

                $pdf->setX(30);
                $pdf->Cell(15, $totalForFloorClassrooms * 5, $floorNumber, 1,0,'C',1);

                foreach ($floor['classroom_data'] as $classroomNumber => $classroom) {

                    $totalForClassroom = $classroom['total'];
                    $pdf->setX(45);
                    $pdf->SetFont('helvetica','B',10);
                    $pdf->Cell(25, 5, $classroomNumber, 1,0,'C',1);

                    $pdf->SetFont('helvetica','',10);

                    foreach($areas as $i => $a){
                        $areaName = $a['name'];
                        if(isset($classroom['area_data'][$areaName])){
                            $pdf->Cell($width_cell, 5, count($classroom['area_data'][$areaName]), 1,0,'C');
                        }else{
                            $pdf->Cell($width_cell, 5, '', 1,0,'C');
                        }
                    }

                    // foreach ($classroom['area_data'] as $areaName => $area) {
                    //     $pdf->SetFillColor(0, 255, 64);
                    //     $pdf->Cell(20, 5, count($classroom['area_data'][$areaName]), 1,0,'C',1);
                    // }
                    $pdf->SetFont('helvetica','B',10);
                    $pdf->Cell(20, 5, $totalForClassroom, 1,1,'C',1);
                }
            }
        }

        $total_max = 0;

        $pdf->Cell(60, 5, 'TOTAL', 1, 0, 'C', 1);

        
        foreach($areas as $areaName => $a){
            $pdf->Cell($width_cell, 5, $a['total'], 1,0,'C',1);
            $total_max += $a['total'];
        }

        $pdf->Cell(20, 5, $total_max, 1,1,'C',1);

        return $pdf->Output('Padron General.pdf', 'I');
    }

    public function getDataDesk($exam)
    {
        if($exam->type === 'admission'){
            $desks = Desk::with([
                            'enrollment.postulant.person',
                            'enrollment.convocatory_modality.modality',
                            'enrollment.convocatory_modality_vacancy.headquarter', 
                            'enrollment.convocatory_modality_vacancy.career.area',
                            'enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory.process', 
                            'classroom.floor.pavilion'
                        ])
                        ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam->id)
                        ->get();
        }else if($exam->type === 'cepreunu'){
            $desks = Desk::with([
                            'cepreunu_enrollment.student.person',
                            'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.modality',
                            'cepreunu_enrollment.convocatory_modality_vacancy.convocatory_modality.convocatory.process',
                            'cepreunu_enrollment.convocatory_modality_vacancy.headquarter',
                            'cepreunu_enrollment.convocatory_modality_vacancy.career.area',
                            'classroom.floor.pavilion'
                        ])
                        ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam->id)
                        ->get();
        }else if($exam->type === 'simulacrum'){
            $desks = Desk::with([
                            'simulacrum_enrollment.participant.person',
                            'simulacrum_enrollment.simulacrum_place.simulacrum.convocatory.process',
                            'simulacrum_enrollment.career.area',
                            'classroom.floor.pavilion'
                        ])
                        ->whereRelation('classroom.floor.pavilion', 'exam_id', $exam->id)
                        ->get();
        }

        return $desks;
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
