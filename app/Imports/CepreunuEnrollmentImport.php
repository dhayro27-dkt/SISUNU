<?php

namespace App\Imports;

use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\ConvocatoryModalityPlace;
use App\Models\ConvocatoryModalityVacancy;
use App\Models\Country;
use App\Models\Disability;
use App\Models\DocumentType;
use App\Models\ForeignLanguage;
use App\Models\Nationality;
use App\Models\NativeLanguage;
use App\Models\School;
use App\Models\Ubigeo;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CepreunuEnrollmentImport implements WithMultipleSheets
{

    public function sheets(): array
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');

        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();

        $document_types = DocumentType::where('state', 1)->pluck('abbreviation', 'id');
        $countries = Country::pluck('name', 'id');
        $nationalities = Nationality::pluck('name', 'id');
        $disabilities = Disability::pluck('description', 'id');
        $native_languages = NativeLanguage::pluck('description', 'id');
        $foreign_languages = ForeignLanguage::pluck('description', 'id');
        $convocatory_modality_places = ConvocatoryModalityPlace::select('id', 'convocatory_modality_id', 'place_id')
                                                                ->whereRelation('convocatory_modality', 'convocatory_id', $convocatory->id)
                                                                ->whereRelation('convocatory_modality.modality', 'type', 'cepreunu')
                                                                ->pluck('convocatory_modality_id', 'id');
        $convocatory_modality_vacancies = ConvocatoryModalityVacancy::select('id', 'convocatory_modality_id', 'headquarter_id', 'career_id')
                                                                ->whereRelation('convocatory_modality', 'convocatory_id', $convocatory->id)
                                                                ->whereRelation('convocatory_modality.modality', 'type', 'cepreunu')
                                                                ->pluck('convocatory_modality_id', 'id');

        $schools = School::pluck('id', 'code');
        $ubigeos = Ubigeo::where('type', 'reniec')->pluck('id', 'code');

        $cepreunu_enrollments = CepreunuEnrollment::with('student.person')
                                                    ->whereRelation('convocatory_modality_vacancy.convocatory_modality', 'convocatory_id', $convocatory->id)
                                                    ->get();

        $dataCepreEnrollments = [];

        foreach($cepreunu_enrollments as $ce)
        {
            $dtId = $ce->student->person->document_type_id;
            $dn = $ce->student->person->document_number;

            $dataCepreEnrollments[$dtId.$dn] = (Object)[
                'document_type_id' => $dtId,
                'document_number' => $dn,
                'convocatory_modality_place_id' => $ce->convocatory_modality_place_id,
            ];
        }

        return [
            new CepreunuEnrollmentFirstSheetImport($document_types, $countries, $nationalities, $disabilities, $native_languages, $foreign_languages, $convocatory_modality_places, $convocatory_modality_vacancies, $schools, $ubigeos, $dataCepreEnrollments)
        ];
    }
}
