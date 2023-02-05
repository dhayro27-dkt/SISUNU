<?php

namespace App\Imports;

use App\Models\CepreunuEnrollment;
use App\Models\Person;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CepreunuEnrollmentImport implements ToCollection, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        foreach($collection as $row){
            $person = Person::where('document_type_id', $row['codigo_tipo_documento'])
                                    ->where('document_number', $row['numero_documento'])
                                    ->first();
            $exist = false;
            if($person) $exist = true;
            else $person = new Person;

            if(!$exist){
                $person->document_type_id = $row['codigo_tipo_documento'];
                $person->document_number = $row['numero_documento'];
            }

            if(!$exist || ($exist && !$person->validated)){
                $person->only_one_lastname = $row['solo_un_apellido'];
                $person->first_surname = $row['primer_apellido'];
                $person->second_surname = $row['segundo_apellido'];
                $person->name = $row['nombres'];
                $person->gender = $row['sexo'];
                $person->country_birth_id = $row['codigo_nacimiento_pais'];
                $person->nationality_id = $row['codigo_nacionalidad'];
                $person->ubigeo_birth_id = $row['codigo_nacimiento_ubigeo'];
                $person->birthdate = $row['fecha_nacimiento'];
            }

            $person->civil_status = $row['estado_civil'];
            $person->married_name = $row['apellido_casada'];
            $person->disabling_condition = $row['condicion_discapacidad'];
            if($row['condicion_discapacidad']) $person->disability_id = $row['tipo_discapacidad'];
            $person->cellphone = $row['celular'];
            $person->phone = $row['telefono'];
            $person->email = $row['correo_electronico'];
            $person->ubigeo_address_id = $row['codigo_ubigeo_direccion'];
            $person->address = $row['direccion'];
            $person->graduation_year = $row['graduacion'];
            $person->country_school_id = $row['codigo_pais_colegio'];

            if($row['codigo_colegio']) $person->school_id = $row['codigo_colegio'];
            else $person->school_name = $row['nombre_colegio'];

            $person->post_unu = $row['veces_post_unu'];
            $person->post_others = $row['veces_post_otros'];
            $person->mother_tongue = $row['lengua_materna'];
            $person->ethnic_identity = $row['identidad_etnica'];
            $person->native_language_id = $row['lengua_nativa'];
            $person->foreign_language_id = $row['lengua_extranjera'];
            $person->save();

            $enrollment = new CepreunuEnrollment();
            $enrollment->convocatory_modality_place_id = $row['codigo_lugar_examen'];
            $enrollment->convocatory_modality_vacancy_id = $row['codigo_carrera'];
            $enrollment->description = $row['obvervacion'];
            $enrollment->person_id = $person->id;
            $enrollment->save();
        }
    }

    public function rules(): array
    {

        return [
            '*.codigo_tipo_documento' => 'required|exists:document_types,id',
            '*.numero_documento' => 'required|min:8',
            '*.solo_un_apellido' => 'required',
            '*.primer_apellido' => 'required',
            '*.segundo_apellido' => 'required',
            '*.nombres' => 'required',
            '*.sexo' => 'required',
            '*.codigo_nacimiento_pais' => 'required|exists:countries,id',
            '*.codigo_nacionalidad' => 'required|exists:nationalities,id',
            '*.codigo_nacimiento_ubigeo' => 'required',
            '*.fecha_nacimiento' => 'required',
            '*.estado_civil' => 'required',
            '*.apellido_casada' => 'required',
            '*.condicion_discapacidad' => 'required',
            '*.tipo_discapacidad' => 'required',
            '*.celular' => 'required',
            '*.telefono' => 'required',
            '*.correo_electronico' => 'required',
            '*.codigo_ubigeo_direccion' => 'required',
            '*.direccion' => 'required',
            '*.graduacion' => 'required',
            '*.codigo_pais_colegio' => 'required|exists:countries,id',
            '*.codigo_colegio' => 'required|exists:schools,id',
            '*.nombre_colegio' => 'required',
            '*.veces_post_unu' => 'required',
            '*.veces_post_otros' => 'required',
            '*.lengua_materna' => 'required',
            '*.identidad_etnica' => 'nullable',
            '*.lengua_nativa' => 'nullable|exists:native_languages,id',
            '*.lengua_extranjera' => 'nullable|exists:foreign_languages,id',
            '*.codigo_lugar_examen' => 'required|exists:convocatory_modality_places,id',
            '*.codigo_carrera' => 'required',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'codigo_tipo_documento.required' => 'El :attribute es obligatorio',
            'codigo_tipo_documento.exists' => 'El :attribute no existe',
            'numero_documento.required' => 'El :attribute es obligatorio',
            'numero_documento.min' => 'El :attribute debe ser de 8 digitos',
        ];
    }

    public function customValidationAttributes()
    {
        return [
            'codigo_tipo_documento' => 'CODIGO_TIPO_DOCUMENTO',
            'numero_documento' => 'NUMERO_DOCUMENTO',
            'solo_un_apellido' => 'SOLO_UN_APELLIDO',
            'primer_apellido' => 'PRIMER_APELLIDO',
            'segundo_apellido' => 'SEGUNDO_APELLIDO',
            'nombres' => 'NOMBRES',
            'estado_civil' => 'ESTADO_CIVIL',
            'apellido_casada' => 'APELLIDO_CASADA',
            'sexo' => 'SEXO',
            'codigo_nacimiento_pais' => 'CODIGO_NACIMIENTO_PAIS',
            'codigo_nacionalidad' => 'CODIGO_NACIONALIDAD',
            'codigo_nacimiento_ubigeo' => 'CODIGO_NACIMIENTO_UBIGEO',
            'fecha_nacimiento' => 'FECHA_NACIMIENTO',
            'condicion_discapacidad' => 'CONDICION_DISCAPACIDAD',
            'tipo_discapacidad' => 'TIPO_DISCAPACIDAD',
            'celular' => 'CELULAR',
            'telefono' => 'TELEFONO',
            'correo_electronico' => 'CORREO_ELECTRONICO',
            'codigo_ubigeo_direccion' => 'CODIGO_UBIGEO_DIRECCION',
            'direccion' => 'DIRECCION',
            'graduacion' => 'GRADUACION',
            'codigo_pais_colegio' => 'CODIGO_PAIS_COLEGIO',
            'codigo_colegio' => 'CODIGO_COLEGIO',
            'nombre_colegio' => 'NOMBRE_COLEGIO',
            'veces_post_unu' => 'VECES_POST_UNU',
            'veces_post_otros' => 'VECES_POST_OTROS',
            'lengua_materna' => 'LENGUA_MATERNA',
            'identidad_etnica' => 'IDENTIDAD_ETNICA',
            'lengua_nativa' => 'LENGUA_NATIVA',
            'lengua_extranjera' => 'LENGUA_EXTRANJERA',
            'codigo_lugar_examen' => 'CODIGO_LUGAR_EXAMEN',
            'codigo_carrera' => 'CODIGO_CARRERA',
            'obvervacion' => 'OBSERVACION',
        ];
    }

    public function batchSize(): int
    {
        return 3000;
    }

    public function chunkSize(): int
    {
        return 3000;
    }
}
