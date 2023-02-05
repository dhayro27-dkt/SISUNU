<?php

namespace App\Imports;

use App\Models\CepreunuEnrollment;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CepreunuEnrollmentImportPRUEBA implements ToModel, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return [
            'document_type_id'     =>  $row['codigo_tipo_documento'],
            'document_number'   =>  $row['numero_documento'],
        ];
    }

    public function rules(): array
    {
        return [
            'codigo_tipo_documento' => 'required|exists:document_types,id',
            '*.codigo_tipo_documento' => 'required|exists:document_types,id',
            'numero_documento' => 'required|min:8|max:8',
            '*.numero_documento' => 'required|min:8|max:8',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'codigo_tipo_documento.required' => 'El :attribute es obligatorio',
            'codigo_tipo_documento.exists' => 'El :attribute no existe',
            'numero_documento.required' => 'El :attribute es obligatorio',
            'numero_documento.min' => 'El :attribute debe ser de 8 digitos',
            'numero_documento.max' => 'El :attribute debe ser de 8 digitos',
        ];
    }

    public function customValidationAttributes()
    {
        return [
            'codigo_tipo_documento' => 'CODIGO_TIPO_DOCUMENTO',
            'numero_documento' => 'NUMERO_DOCUMENTO'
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
