<?php

namespace App\Exports\Cepreunu\Upload;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FormatExport implements WithMultipleSheets
{

	use Exportable;

    public $convocatory_id = null;

    public function __construct($convocatory_id)
        {
            $this->convocatory_id = $convocatory_id;
        }

    public function sheets(): array
    {
        $id = $this->convocatory_id;
        $countries = DB::table('countries')
                        ->selectRaw('id as code, name as description')
                        ->get();
        $nationalities = DB::table('nationalities')
                        ->selectRaw('id as code, name as description')
                        ->get();
        $ubigeos = DB::table('ubigeos')
                        ->selectRaw('id as code, concat(code, "/", department,"/",province,"/",district) as description')
                        ->where('type', 'reniec')
                        ->get();
        $ethnic_identities = json_decode(json_encode([
            ['code' => 'QUECHUA', 'description' => 'QUECHUA'],
            ['code' => 'AYMARA', 'description' => 'AYMARA'],
            ['code' => 'NATIVO O INDÍGENA DE LA AMAZONIA', 'description' => 'NATIVO O INDÍGENA DE LA AMAZONIA'],
            ['code' => 'PERTENECIENTE O PARTE DE OTRO PUEBLO INDÍGENA U ORIGINARIO', 'description' => 'PERTENECIENTE O PARTE DE OTRO PUEBLO INDÍGENA U ORIGINARIO'],
            ['code' => 'NEGRO/MORENO/ZAMBO/MULATO/PUEBLO AFROPERUANO O AFRODESCENDIENTE', 'description' => 'NEGRO/MORENO/ZAMBO/MULATO/PUEBLO AFROPERUANO O AFRODESCENDIENTE'],
            ['code' => 'BLANCO', 'description' => 'BLANCO'],
            ['code' => 'MESTIZO', 'description' => 'MESTIZO'],
            ['code' => 'OTROS', 'description' => 'OTROS'],
            ['code' => 'NO CUENTA CON INFORMACIÓN', 'description' => 'NO CUENTA CON INFORMACIÓN'],
        ]));
        $native_languages = DB::table('native_languages')
                        ->selectRaw('id as code, description')
                        ->get();
        $foreign_languages = DB::table('foreign_languages')
                        ->selectRaw('id as code, description')
                        ->get();
        $schools = DB::table('schools')
                        ->selectRaw('id as code, concat(code, "/", name) as description')
                        ->get();

        $sheets = [];

        $sheets[0] = new FormatCsv();
        $sheets[1] = new FormatLegends();
        $sheets[2] = new FormatHelp();
        $sheets[3] = new FormatCareers($id);
        $sheets[4] = new FormatData($countries, 'PAISES');
        $sheets[5] = new FormatData($nationalities, 'NACIONALIDADES');
        $sheets[6] = new FormatData($ubigeos, 'UBIGEO');
        $sheets[7] = new FormatData($ethnic_identities, 'IDENTIDAD ETNICA', 80);
        $sheets[8] = new FormatData($native_languages, 'LENGUA NATIVA');
        $sheets[9] = new FormatData($foreign_languages, 'LENGUA EXTRANJERA');
        $sheets[10] = new FormatData($schools, 'COLEGIOS');

        return $sheets;
    }
}
