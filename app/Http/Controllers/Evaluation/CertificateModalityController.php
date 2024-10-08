<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\CertificateModality;
use App\Models\ConvocatoryModality;
use App\Models\FinalScore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CertificateModalityController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $data = [
                'signature_president' => $request->signature_president,
                'signature_member_one' => $request->signature_member_one,
                'signature_member_two' => $request->signature_member_two,
                'graduation_year_first' => $request->graduation_year_first,
                'date_expiry_first' => $request->date_expiry_first,
                'graduation_year_second' => $request->graduation_year_second,
                'date_expiry_second' => $request->date_expiry_second,
                'reservation_certificate_id' => $request->reservation_certificate_id,
                'entrance_certificate_id' => $request->entrance_certificate_id,
                'convocatory_modality_id' => $request->convocatory_modality_id,
            ];

            $ce = CertificateModality::create($data);

            $convocatory_modality = ConvocatoryModality::with('convocatory.process', 'modality')->find($request->convocatory_modality_id);
            $process_id = $convocatory_modality->convocatory->process_id;
            
            $maxNumberConstancy = FinalScore::whereRelation('convocatory_modality.convocatory', 'process_id', $process_id)
                                            ->max('number_constancy');

            $maxNumberConstancy += 1;

            if($convocatory_modality->modality->type === 'cepreunu'){
                $finalScores = DB::table('final_scores as fs')
                                        ->select('fs.id', 'st.graduation_year')
                                        ->join('cepreunu_enrollments as e', 'fs.cepreunu_enrollment_id', '=', 'e.id')
                                        ->join('students as st', 'e.student_id', '=', 'st.id')
                                        ->join('people as p', 'st.person_id', '=', 'p.id')
                                        ->where('fs.state_evaluation', FinalScore::INGRESO)
                                        ->where('fs.convocatory_modality_id', $request->convocatory_modality_id)
                                        ->orderBy('p.first_surname')
                                        ->orderBy('p.second_surname')
                                        ->orderBy('p.name')
                                        ->get();
            }else{
                $finalScores = DB::table('final_scores as fs')
                                        ->select('fs.id', 'post.graduation_year')
                                        ->join('enrollments as e', 'fs.enrollment_id', '=', 'e.id')
                                        ->join('postulants as post', 'e.postulant_id', '=', 'post.id')
                                        ->join('people as p', 'post.person_id', '=', 'p.id')
                                        ->where('fs.state_evaluation', FinalScore::INGRESO)
                                        ->where('fs.convocatory_modality_id', $request->convocatory_modality_id)
                                        ->orderBy('p.first_surname')
                                        ->orderBy('p.second_surname')
                                        ->orderBy('p.name')
                                        ->get();
            }
            
            $year_study = $convocatory_modality->convocatory->process->year_study;
            $min_year_graduation = $convocatory_modality->min_year_graduation;
            $max_year_graduation = $convocatory_modality->max_year_graduation;
            $is_reserve = $convocatory_modality->modality->is_reserve;

            foreach ($finalScores as $index => $fs) {
                $academic_semester = $this->getAcademicSemester($fs, $min_year_graduation, $max_year_graduation, $is_reserve, $year_study);
                FinalScore::find($fs->id)->update(['number_constancy' => $maxNumberConstancy + $index, 'academic_semester' => $academic_semester]);
            }

            DB::commit();

            return response()->json(['message' => 'Se guardó con éxito!', 'certificate_modality' => $ce]);

        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function getAcademicSemester($fs, $min_year_graduation, $max_year_graduation, $is_reserve, $year_study)
    {
        $graduation_year = $fs->graduation_year;

        if($graduation_year >= $min_year_graduation && $graduation_year <= $max_year_graduation){
            if($is_reserve){
                if($graduation_year + 1 === $year_study) return $year_study . '-I';
                if($graduation_year === $year_study) return ($year_study + 1) . '-I';
                if($graduation_year - 1 === $year_study) return ($year_study + 2) . '-I';
            }
            
            return $year_study . '-I';
        }

        return "";
    }

    public function update(Request $request, CertificateModality $certificate_modality)
    {
        $data = [
            'signature_president' => $request->signature_president,
            'signature_member_one' => $request->signature_member_one,
            'signature_member_two' => $request->signature_member_two,
            'graduation_year_first' => $request->graduation_year_first,
            'date_expiry_first' => $request->date_expiry_first,
            'graduation_year_second' => $request->graduation_year_second,
            'date_expiry_second' => $request->date_expiry_second,
            'reservation_certificate_id' => $request->reservation_certificate_id,
            'entrance_certificate_id' => $request->entrance_certificate_id,
        ];

        $certificate_modality->update($data);

        return response()->json(['message' => 'Se guardó con éxito!', 'certificate_modality' => $certificate_modality]);
    }
}
