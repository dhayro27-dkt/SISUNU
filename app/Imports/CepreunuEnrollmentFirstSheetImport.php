<?php

namespace App\Imports;

use App\Models\CepreunuEnrollment;
use App\Models\Person;
use App\Models\Ubigeo;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CepreunuEnrollmentFirstSheetImport implements ToCollection, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading
{
    use Importable;

    protected $documentType = array();
    protected $documentNumber = array();
    protected $birthCountry = array();
    protected $schoolCountry = array();
    protected $schools = array();
    protected $ubigeos = array();

    public function __construct($schools, $ubigeos)
    {
        $this->schools = $schools;
        $this->ubigeos = $ubigeos;
    }
    
    public function collection(Collection $rows)
    {
        foreach($rows as $row){
            $person = Person::where('document_type_id', $row['codigo_tipo_documento'])
                                    ->where('document_number', $row['numero_documento'])
                                    ->first();
                                    
            $exist = false;
            if($person) $exist = true;
            else $person = new Person;

            if(!$exist){
                $person->document_type_id = $row['codigo_tipo_documento'];
                $person->document_number = $row['numero_documento'];
            // }

            // if(!$exist || ($exist && !$person->validated)){
                $person->only_one_lastname = $row['codigo_solo_un_apellido'];
                $person->first_surname = $row['primer_apellido'];
                if($row['codigo_solo_un_apellido'] == 0) $person->second_surname = $row['segundo_apellido'];
                $person->name = $row['nombres'];
                $person->gender = $row['sexo'];
                $person->country_birth_id = $row['codigo_nacimiento_pais'];
                $person->nationality_id = $row['codigo_nacionalidad'];

                if($row['codigo_nacimiento_pais'] == 1) $person->ubigeo_birth_id = $this->ubigeos[$row['codigo_nacimiento_ubigeo']];

                $birthdate = $row['fecha_nacimiento'];

                if (is_numeric($birthdate)) {
                    $person->birthdate = Carbon::createFromTimestampUTC(($birthdate - 25569) * 86400)->format('Y-m-d');
                } else {
                    $person->birthdate = Carbon::createFromFormat('Y-m-d', $birthdate);
                }
            // }

                $person->civil_status = $row['estado_civil'];
                $person->married_name = $row['apellido_casada'];
                $person->disabling_condition = $row['condicion_discapacidad'];
                if($row['condicion_discapacidad']) $person->disability_id = $row['tipo_discapacidad'];
                $person->cellphone = $row['celular'];
                $person->phone = $row['telefono'];
                $person->email = $row['correo_electronico'];
                $person->ubigeo_address_id = $this->ubigeos[$row['codigo_ubigeo_direccion']];
                $person->address = $row['direccion'];
                $person->graduation_year = $row['graduacion'];
                $person->country_school_id = $row['codigo_pais_colegio'];

                if($row['codigo_pais_colegio'] == 1) $person->school_id = $this->schools[$row['codigo_colegio']];
                else {
                    $person->school_name = $row['nombre_colegio'];
                    $person->school_type_id = $row['tipo_colegio'];
                }

                $person->post_unu = $row['veces_post_unu'];
                $person->post_others = $row['veces_post_otros'];
                $person->mother_tongue = $row['lengua_materna'];
                $person->ethnic_identity = $row['identidad_etnica'];
                $person->native_language_id = $row['lengua_nativa'];
                $person->foreign_language_id = $row['lengua_extranjera'];
                $person->save();
            }

            $enrollment = new CepreunuEnrollment();
            $enrollment->exam_code = str_pad(substr($row['numero_documento'], -8), 8, "0", STR_PAD_LEFT);
            $enrollment->convocatory_modality_place_id = $row['codigo_lugar_inscripcion'];
            $enrollment->convocatory_modality_vacancy_id = $row['codigo_carrera'];
            $enrollment->description = $row['observacion'];
            $enrollment->person_id = $person->id;
            $enrollment->save();
        }

    }



    public function rules(): array
    {
        return [
            '*.codigo_tipo_documento' => [
                'required',
                'exists:document_types,id',
                function ($attribute, $value, $fail) {
                    $this->documentType[$attribute] = $value;
                }
            ],
            '*.numero_documento' => [
                'required',
                function ($attribute, $value, $fail) {
                    $this->documentNumber[$attribute] = $value;

                    $codigoTipoDocumento = $this->documentType[explode('.', $attribute)[0] . ".codigo_tipo_documento"];
                    
                    if ($codigoTipoDocumento == 1 && strlen($value) !== 8) {
                        $fail('El número de documento debe tener 8 caracteres.');
                    }
                    
                    if ($codigoTipoDocumento != 1 && strlen($value) < 8) {
                        $fail('El número de documento debe tener al menos 8 caracteres.');
                    }
                }
            ],
            '*.codigo_solo_un_apellido' => 'required',
            '*.primer_apellido' => 'required',
            '*.segundo_apellido' => 'required_if:codigo_solo_un_apellido,==,0',
            '*.nombres' => 'required',
            '*.sexo' => 'required|in:M,F',
            '*.codigo_nacimiento_pais' => [
                'required',
                'exists:countries,id',
                function ($attribute, $value, $fail) {
                    $this->birthCountry[$attribute] = $value;
                }
            ],
            '*.codigo_nacionalidad' => 'required|exists:nationalities,id',
            '*.codigo_nacimiento_ubigeo' => [
                'required_if:codigo_nacimiento_pais,==,1',
                function ($attribute, $value, $fail) {
                    $codigoNacimientoPais = $this->birthCountry[explode('.', $attribute)[0] . ".codigo_nacimiento_pais"];

                    if ($codigoNacimientoPais == 1) {

                        if (!isset($this->ubigeos[$value])) {
                            $fail('El ubigeo de nacimiento no existe o no cumple con los requisitos.');
                        }

                    }
                },
            ],
            '*.fecha_nacimiento' => [
                'required',
                function ($attribute, $value, $fail) {
                    $fechaNacimiento = null;
                    try{
                        if (is_numeric($value)) {
                            $fechaNacimiento = Carbon::createFromTimestampUTC(($value - 25569) * 86400);
                        } else {
                            $fechaNacimiento = Carbon::createFromFormat('d/m/Y', $value);
                        }

                        if (!$fechaNacimiento) {
                            $fail('El campo ' . $attribute . ' no es una fecha válida en el formato d/m/Y.');
                        }
                    }catch(Exception $e){
                        $fail('El campo ' . $attribute . ' no es una fecha válida en el formato d/m/Y.');
                    }
                },
            ],
            '*.estado_civil' => 'required',
            '*.apellido_casada' => 'nullable',
            '*.condicion_discapacidad' => 'required|in:0,1',
            '*.tipo_discapacidad' => 'nullable|exists:disabilities,id',
            '*.celular' => 'required',
            '*.telefono' => 'nullable',
            '*.correo_electronico' => 'required|email',
            '*.codigo_ubigeo_direccion' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!isset($this->ubigeos[$value])) {
                        $fail('El ubigeo de dirección del postulante no existe.');
                    }
                }
            ],
            '*.direccion' => 'required',
            '*.graduacion' => 'required|integer',
            '*.codigo_pais_colegio' => [
                'required',
                'exists:countries,id',
                function ($attribute, $value, $fail) {
                    $this->schoolCountry[$attribute] = $value;
                }
            ],
            '*.codigo_colegio' => [
                'required_if:codigo_pais_colegio,==,1',
                function ($attribute, $value, $fail) {
                    $codigoColegioPais = $this->schoolCountry[explode('.', $attribute)[0] . ".codigo_pais_colegio"];

                    if ($codigoColegioPais == 1) {
                        if (!isset($this->schools[$value])) {
                            $fail('El código modular del colegio del postulante no existe.');
                        }
                    }
                },
            ],
            '*.nombre_colegio' => 'nullable|required_if:codigo_pais_colegio,!=,1',
            '*.tipo_colegio' => 'nullable|required_if:codigo_pais_colegio,!=,1',
            '*.veces_post_unu' => 'required|integer',
            '*.veces_post_otros' => 'required|integer',
            '*.lengua_materna' => 'required',
            '*.identidad_etnica' => 'nullable',
            '*.lengua_nativa' => 'nullable|exists:native_languages,id',
            '*.lengua_extranjera' => 'nullable|exists:foreign_languages,id',
            '*.codigo_lugar_inscripcion' => [
                'required',
                'exists:convocatory_modality_places,id',
                function ($attribute, $value, $fail) {
                    try{
                        $indice = explode('.', $attribute)[0];
                        $document_type = $this->documentType[$indice . ".codigo_tipo_documento"];
                        $document_number = $this->documentNumber[$indice . ".numero_documento"];

                        $ce = CepreunuEnrollment::whereHas('person', function($q) use($document_type, $document_number){
                                                    $q->where('document_type_id', $document_type)
                                                    ->where('document_number', $document_number);
                                                })
                                                ->where('convocatory_modality_place_id', $value)
                                                ->first();

                        if ($ce) {
                            $fail('El postulante ya se encuentra registrado!');
                        }
                    }catch(Exception $e){
                        $fail('El campo ' . $attribute . ' no es válido.');
                    }
                },
            ],
            '*.codigo_carrera' => 'required|exists:convocatory_modality_vacancies,id',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'codigo_tipo_documento.required' => 'El :attribute es obligatorio',
            'codigo_tipo_documento.exists' => 'El :attribute no existe',
            'numero_documento.required' => 'El :attribute es obligatorio',
            'numero_documento.min' => 'El :attribute debe ser de 8 digitos',
            'codigo_solo_un_apellido.required' => 'El :attribute es obligatorio',
            'primer_apellido.required' => 'El :attribute es obligatorio',
            'segundo_apellido.required_if' => 'El :attribute es obligatorio',
            'nombres.required' => 'El :attribute es obligatorio',
            'sexo.required' => 'El :attribute es obligatorio',
            'sexo.in' => 'El :attribute debe ser M o F',
            'codigo_nacimiento_pais.required' => 'El :attribute es obligatorio',
            'codigo_nacimiento_pais.exists' => 'El :attribute no existe',
            'codigo_nacionalidad.required' => 'La :attribute es obligatoria',
            'codigo_nacionalidad.exists' => 'La :attribute no existe',
            'codigo_nacimiento_ubigeo.required_if' => 'El :attribute es obligatorio',
            'codigo_nacimiento_ubigeo.exists' => 'El :attribute no existe',
            'fecha_nacimiento.required' => 'La :attribute es obligatorio',
            'fecha_nacimiento.date_format' => 'La :attribute debe estar en formato d/m/Y',
            'estado_civil.required' => 'El :attribute es obligatorio',
            'condicion_discapacidad.required' => 'La :attribute es obligatorio',
            'condicion_discapacidad.in' => 'La :attribute debe ser 0 -> NO, 1 -> SI',
            'tipo_discapacidad.required' => 'El :attribute es obligatorio',
            'tipo_discapacidad.exists' => 'El :attribute no existe',
            'celular.required' => 'El :attribute es obligatorio',
            'correo_electronico.required' => 'El :attribute es obligatorio',
            'correo_electronico.email' => 'El :attribute no es válido',
            'codigo_ubigeo_direccion.required' => 'El :attribute es obligatorio',
            'codigo_ubigeo_direccion.exists' => 'El :attribute no existe',
            'direccion.required' => 'La :attribute es obligatoria',
            'graduacion.required' => 'El :attribute es obligatorio',
            'graduacion.integer' => 'El :attribute debe ser un número entero',
            'codigo_pais_colegio.required' => 'El :attribute es obligatorio',
            'codigo_pais_colegio.exists' => 'El :attribute no existe',
            'codigo_colegio.required_if' => 'El :attribute es obligatorio',
            'codigo_colegio.exists' => 'El :attribute no existe',
            'nombre_colegio.required_if' => 'El :attribute es obligatorio',
            'tipo_colegio.required_if' => 'El :attribute es obligatorio',
            'veces_post_unu.required' => 'El :attribute es obligatorio',
            'veces_post_unu.integer' => 'El :attribute debe ser un número entero',
            'veces_post_otros.required' => 'El :attribute es obligatorio',
            'veces_post_otros.integer' => 'El :attribute debe ser un número entero',
            'lengua_materna.required' => 'La :attribute es obligatorio',
            'lengua_nativa.exists' => 'La :attribute no existe',
            'lengua_extranjera.exists' => 'La :attribute no existe',
            'codigo_lugar_inscripcion.required' => 'El :attribute es obligatorio',
            'codigo_lugar_inscripcion.exists' => 'El :attribute no existe',
            'codigo_carrera.required' => 'El :attribute es obligatorio',
            'codigo_carrera.exists' => 'El :attribute no existe'
        ];
    }

    public function customValidationAttributes()
    {
        return [
            'codigo_tipo_documento' => 'CODIGO_TIPO_DOCUMENTO',
            'numero_documento' => 'NUMERO_DOCUMENTO',
            'codigo_solo_un_apellido' => 'CODIGO_SOLO_UN_APELLIDO',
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
            'tipo_colegio' => 'TIPO_COLEGIO',
            'veces_post_unu' => 'VECES_POST_UNU',
            'veces_post_otros' => 'VECES_POST_OTROS',
            'lengua_materna' => 'LENGUA_MATERNA',
            'identidad_etnica' => 'IDENTIDAD_ETNICA',
            'lengua_nativa' => 'LENGUA_NATIVA',
            'lengua_extranjera' => 'LENGUA_EXTRANJERA',
            'codigo_lugar_inscripcion' => 'CODIGO_LUGAR_INSCRIPCION',
            'codigo_carrera' => 'CODIGO_CARRERA',
            'obvervacion' => 'OBSERVACION',
        ];
    }

    public function batchSize(): int
    {
        return 500;
    }

    public function chunkSize(): int
    {
        return 500;
    }
}