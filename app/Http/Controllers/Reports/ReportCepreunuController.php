<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Reports\Layouts\CepreunuEligible;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportCepreunuController extends Controller
{
    public function eligible($convocatory_id)
    {
        $convocatory = Convocatory::find($convocatory_id);
        $enrollments = CepreunuEnrollment::with(
                                                'student.person.document_type', 
                                                'student.person.ubigeo_birth', 
                                                'student.person.country_birth', 
                                                'student.country_school', 
                                                'student.school',
                                                'student.disability',
                                                'convocatory_modality_vacancy.convocatory_modality.modality',
                                                'convocatory_modality_place.place',
                                                'convocatory_modality_vacancy.career',
                                                'convocatory_modality_vacancy.headquarter',
                                            )->whereRelation('convocatory_modality_vacancy.convocatory_modality.modality', 'type', 'cepreunu')
                                            ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory_id)
                                            ->get();

        $eh = $this->getDataEnrollments($enrollments);

        $enrollments = $eh['data'];
        
        $line = 0;
        
        $pdf = new CepreunuEligible('L');

        $pdf->SetMargins(10, 49, 10);

        $pdf->setTitle("POR CARRERA PROFESIONAL");

        $pdf->SetFont('helvetica', '', 6);

        $i = 1;

        $newCM = 0;
        $newCMP = 0;

        $pdf->setConvocatory($convocatory);
        
        foreach($enrollments as $e)
        {

            if($newCM != $e->convocatory_modality_id && $newCMP != $e->convocatory_modality_place_id){
                $pdf->setModality($e->modality);
                $pdf->setPlace($e->place);
                $pdf->startPageGroup();
                $pdf->AddPage();
                $pdf->setFooterHeadquarters($eh['headquarters']);
                $newCM = $e->convocatory_modality_id;
                $newCMP = $e->convocatory_modality_place_id;
                $i = 1;
            }

            $num = [];
            $num[] = $pdf->getNumLines($e->document_indentity, 14);
            $num[] = $pdf->getNumLines($e->fullname, 30);
            $num[] = $pdf->getNumLines($e->birthplace, 27);
            $num[] = $pdf->getNumLines($e->disability, 20);
            $num[] = $pdf->getNumLines($e->address, 30);
            $num[] = $pdf->getNumLines($e->school_name, 30);
            $num[] = $pdf->getNumLines($e->mother_tongue, 22);
            $num[] = $pdf->getNumLines($e->hc_name, 40);

            $a = $pdf->getNumLines($e->document_indentity, 14);
            $b = $pdf->getNumLines($e->fullname, 30);
            $c = $pdf->getNumLines($e->birthplace, 27);
            $d = $pdf->getNumLines($e->disability, 20);
            $ee = $pdf->getNumLines($e->address, 30);
            $f = $pdf->getNumLines($e->school_name, 30);
            $g = $pdf->getNumLines($e->mother_tongue, 22);
            $h = $pdf->getNumLines($e->hc_name, 40);

            $numMax = max($num);

            if($pdf->getY() + 2.8 * $numMax > 186){
                $pdf->AddPage();
            }

            $_x = $pdf->getX();
            $_y = $pdf->getY();

            $pdf->setXY($_x,$_y);
            $pdf->Cell(8, 2.8 * $numMax, $i, $line, 0, 'C');
            $_x += 8;

            if($a > 1){
                if($a < $numMax) $pdf->setXY($_x, $_y + (($numMax - $a)*2.8)/2 );
                $pdf->MultiCell(14, 2.8, $e->document_indentity, $line, 'C');
            }else{
                $pdf->Cell(14, 2.8 * $numMax, $e->document_indentity, $line, 0, 'C');
            }
            $_x += 14;

            $pdf->setXY($_x,$_y);
            if($b > 1){
                if($b < $numMax) $pdf->setXY($_x, $_y + (($numMax - $b)*2.8)/2 );
                $pdf->MultiCell(30, 2.8, $e->fullname, $line, 'L');
            }else{
                $pdf->Cell(30, 2.8 * $numMax, $e->fullname, $line, 0, 'L');
            }
            $_x += 30;

            $pdf->setXY($_x,$_y);
            $pdf->Cell(8, 2.8 * $numMax, $e->gender, $line, 1, 'C');
            $_x += 8;

            $pdf->setXY($_x,$_y);
            if($c > 1){
                if($c < $numMax) $pdf->setXY($_x, $_y + (($numMax - $c)*2.8)/2 );
                $pdf->MultiCell(27, 2.8, $e->birthplace, $line, 'C');
            }else{
                $pdf->Cell(27, 2.8 * $numMax, $e->birthplace, $line, 0, 'C');
            }
            $_x += 27;

            $pdf->setXY($_x, $_y);
            $pdf->Cell(15, 2.8 * $numMax, $e->birthdate, $line, 1, 'C');
            $_x += 15;

            $pdf->setXY($_x,$_y);
            if($d > 1){
                if($d < $numMax) $pdf->setXY($_x, $_y + (($numMax - $d)*2.8)/2 );
                $pdf->MultiCell(20, 2.8, $e->disability, $line, 'C');
            }else{
                $pdf->Cell(20, 2.8 * $numMax, $e->disability, $line, 0, 'C');
            }
            $_x += 20;

            $pdf->setXY($_x,$_y);
            if($ee > 1){
                if($ee < $numMax) $pdf->setXY($_x, $_y + (($numMax - $ee)*2.8)/2 );
                $pdf->MultiCell(30, 2.8, $e->address, $line, 'L');
            }else{
                $pdf->Cell(30, 2.8 * $numMax, $e->address, $line, 0, 'L');
            }
            $_x += 30;

            $pdf->setXY($_x, $_y);
            $pdf->Cell(18, 2.8 * $numMax, $e->country_school, $line, 1, 'C');
            $_x += 18;

            $pdf->setXY($_x, $_y);
            if($f > 1){
                if($f < $numMax) $pdf->setXY($_x, $_y + (($numMax - $f)*2.8)/2 );
                $pdf->MultiCell(30, 2.8, $e->school_name, $line, 'L');
            }else{
                $pdf->Cell(30, 2.8 * $numMax, $e->school_name, $line, 0, 'L');
            }
            $_x += 30;

            $pdf->setXY($_x, $_y);
            $pdf->Cell(17, 2.8 * $numMax, $e->graduation_year, $line, 1, 'C');
            $_x += 17;

            $pdf->setXY($_x, $_y);
            if($g > 1){
                if($g < $numMax) $pdf->setXY($_x, $_y + (($numMax - $g)*2.8)/2 );
                $pdf->MultiCell(22, 2.8, mb_strtoupper($e->mother_tongue), $line, 'C');
            }else{
                $pdf->Cell(22, 2.8 * $numMax, mb_strtoupper($e->mother_tongue), $line, 0, 'C');
            }
            $_x += 22;

            $pdf->setXY($_x, $_y);
            if($h > 1){
                if($h < $numMax) $pdf->setXY($_x, $_y + (($numMax - $h)*2.8)/2 );
                $pdf->MultiCell(40, 2.8, $e->hc_name, $line, 'C');
            }else{
                $pdf->Cell(40, 2.8 * $numMax, $e->hc_name, $line, 1, 'C');
            }
            $_x += 40;

            $pdf->setXY(10, $_y + 2.8 * $numMax);

            $pdf->SetDrawColor(214, 219, 223);
            $pdf->Line(10, $pdf->GetY(), 290, $pdf->GetY());
            $i++;
        }

        return $pdf->Output('por-carrera-profesional.pdf', 'I');
    }

    public function getDataEnrollments($enrollments){
        $data = [];
        $headquarters = [];

        foreach($enrollments as $e)
        {
            $student = $e->student;
            $person = $student->person;

            $document_indentity = $person->document_type->abbreviation . " N° " . $person->document_number;
            $fullname = ($person->only_one_lastname ? $person->first_surname : $person->first_surname . " " . $person->second_surname) . ', ' . $person->name;
            $birthplace = $person->country_birth->name . ( $person->ubigeo_birth_id ? ' / ' . $person->ubigeo_birth->department . ' / ' . $person->ubigeo_birth->province . ' / ' . $person->ubigeo_birth->district : '');
            $birthdate = Carbon::parse($person->birthdate)->format('d/m/Y');
            $disability = $student->disability_id ? $student->disability->description : '';
            $address = $student->address;
            $country_school = $student->country_school->name;
            $school_name = $student->school_id ? $student->school->name : $student->school_name;
            $mother_tongue = $person->mother_tongue;
            $headquarter_abbreviature = $this->getInitialsFromText($e->convocatory_modality_vacancy->headquarter->name);
            $career_name = $e->convocatory_modality_vacancy->career->abbreviature;
            $hc_name = $headquarter_abbreviature . ' - ' . $career_name;
            $gender = $person->gender;
            $graduation_year = $student->graduation_year;
            $convocatory_modality_id = $e->convocatory_modality_vacancy->convocatory_modality_id;
            $modality = $e->convocatory_modality_vacancy->convocatory_modality->modality->name;
            $convocatory_modality_place_id = $e->convocatory_modality_place_id;
            $convocatory_modality_vacancy_id = $e->convocatory_modality_vacancy_id;
            
            if(!isset($headquarters[$e->convocatory_modality_vacancy->headquarter_id])){
                $headquarters[$e->convocatory_modality_vacancy->headquarter_id] = (Object)[
                    'abreviature' => $headquarter_abbreviature,
                    'name' => $e->convocatory_modality_vacancy->headquarter->name,

                ];
            }

            $place = $e->convocatory_modality_place->place->name;

            $data[] = (Object)[
                'document_indentity' => $document_indentity,
                'fullname' => $fullname,
                'gender' => $gender,
                'birthplace' => $birthplace,
                'birthdate' => $birthdate,
                'disability' => $disability,
                'address' => $address,
                'country_school' => $country_school,
                'school_name' => $school_name,
                'graduation_year' => $graduation_year,
                'mother_tongue' => $mother_tongue,
                'hc_name' => $hc_name,
                'modality' => $modality,
                'place' => $place,
                'convocatory_modality_id' => $convocatory_modality_id,
                'convocatory_modality_place_id' => $convocatory_modality_place_id,
                'convocatory_modality_vacancy_id' => $convocatory_modality_vacancy_id,
            ];
        }

        //ordenar por: modalidad, lugar_examen, apellidos y nombres
        $collection = collect($data)->sortBy([
                        'convocatory_modality_id',
                        'convocatory_modality_place_id',
                        'fullname'
                    ]);
                    
        return [
            'data' => $collection->values()->all(),
            'headquarters' => array_values($headquarters)
        ];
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
