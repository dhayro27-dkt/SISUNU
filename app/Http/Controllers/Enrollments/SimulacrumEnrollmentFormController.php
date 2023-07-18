<?php

namespace App\Http\Controllers\Enrollments;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\SimulacrumEnrollment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Elibyy\TCPDF\Facades\TCPDF;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Spatie\PdfToImage\Pdf;
use Intervention\Image\Facades\Image;
use TCPDF_FONTS;

class SimulacrumEnrollmentFormController extends Controller
{
    public function index()
    {
      return view('pages.simulacrum_enrollments.files');
    }

    public function getMissingFile(){
      $enrollments = Enrollment::select('id', 'code')->where(function ($query) {
          $query->where('file', '')
                ->orWhereNull('file');
      })->paginate();
      return response()->json($enrollments, 200);
    }

    public function upload(Request $request)
    {
      $validator = Validator::make($request->all(), [
        'file' => 'required|file|mimes:pdf|max:10240' // Tamaño máximo de 1M en kilobytes (1024 KB)
      ]);

      if ($validator->fails()) return response()->json(['message' => 'El archivo debe ser un PDF con un tamaño máximo de 10MB', 'errors' => $validator->errors()], 422);

      $pdfFile = $request->file('file');
      $enrollment_id = explode(".",$pdfFile->getClientOriginalName())[0];
      
      $enrollment = Enrollment::with('convocatory_modality', 'convocatory_modality.convocatory')->find($enrollment_id);
      
      if($enrollment)
      {
        $path = $enrollment->convocatory_modality->convocatory->process_id . "/fichas/" . $enrollment->code . ".pdf";

        $outputPdfPath = Storage::disk('archivos')->path($path);
        $outputPath = Storage::disk('public')->path('temp/'.$enrollment->id);

        if (!Storage::exists($outputPath)) Storage::makeDirectory($outputPath);

        $pdfPath = $pdfFile->store('temp/'.$enrollment->id, 'public');
        $pdfPath = Storage::disk('public')->path($pdfPath);

        $pdf = new Pdf($pdfPath);
        $pdf->saveAllPagesAsImages($outputPath);

        // Obtener la lista de archivos de imagen
        $imageFiles = glob($outputPath . '/*.jpg');

        // Comprimir las imágenes
        $this->compressImages($imageFiles);

        $this->convertImagesToPdf($imageFiles, $outputPdfPath);

        $this->deleteDirectory($outputPath);

        $enrollment->file = $path;
        $enrollment->save();

        cache()->forget('enrollment_' . $enrollment->code);

        return response()->json(['status' => 'OK', 'message' => 'Se guardó con correctamente!']);
      }

      return response()->json(['status' => 'fallido', 'message' => 'Código de ficha incorrecto'], 500);

    }

    public function compressImages($imageFiles)
    {
      foreach ($imageFiles as $imageFile) {
        $image = Image::make($imageFile);
        $image->save($imageFile, 40, 'jpg');
      }
    }

    public function convertImagesToPdf($imageFiles, $outputPdfPath)
    {
      // Convertir las imágenes comprimidas en un nuevo PDF
      $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
      $pdf->SetAutoPageBreak(false, 0);

      foreach ($imageFiles as $imageFile) {
        $image = Image::make($imageFile);
        $pdf->AddPage();
        $pdf->Image($image->dirname . '/' . $image->basename, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0, false, false, false);
      }

      // Guardar el nuevo PDF
      $pdf->Output($outputPdfPath, 'F');
    }

    public function deleteDirectory($outputPath)
    {
      $archivos = Storage::files($outputPath);
      foreach ($archivos as $archivo) {
        Storage::delete($archivo);
      }

      File::deleteDirectory($outputPath);
    }

    public function enrollment($code)
    {
      $enrollment = SimulacrumEnrollment::with([
          'person',
          'person.ubigeo_birth',
          'person.country_birth',
          'person.nationality',
          'person.ubigeo_address',
          'person.school',
          'person.school.schoolType',
          'person.disability',
          'simulacrum_place',
          'career',
          'deposits',
          'deposits.account',
          'deposits.account.paymentEntity',
          'deposits.payment_concept',
          'requirements'
        ])
        ->where('code', $code)
        ->first();

      // return $enrollment;

      if(!$enrollment) abort(404);

      if($enrollment->file){
        // return $enrollment->file;
        return $this->showFilePDF($enrollment->file);
      }else{

        $person = $enrollment->person;
        $process_name = $enrollment->simulacrum_place->simulacrum->convocatory->process->name;
        $convocatory_name = $enrollment->simulacrum_place->simulacrum->convocatory->name;
        $imagePath = $enrollment->person->photo_src;
        
        $imageFullPath = $enrollment->person->gender == 'M' ? public_path('img/').'man.png' : public_path('img/').'women.png';
        if ($imagePath) $imageFullPath = Storage::disk('archivos')->path($imagePath);

        $month = array('Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre');

        $fechai = explode(' ', Date('Y-m-d'));
        $fechaii = explode('-', $fechai[0]);

        $dateExam = explode('-', $enrollment->simulacrum_place->simulacrum->exam_date);

        $pdf = new TCPDF();

        $arial = TCPDF_FONTS::addTTFfont(public_path('fonts/').'arial.ttf');
        $pdf::setTitle("Ficha de Inscripción");
        
        $pdf::AddPage();
        $line = 0;
        $alti = 27;

        $pdf::SetFont('helvetica', 'B', 14);
        $pdf::Cell(0,5,'UNIVERSIDAD NACIONAL DE UCAYALI', 0, 1, 'C');
        $pdf::SetFont('helvetica', '', 11);
        $pdf::Cell(0,5,'OFICINA GENERAL DE ADMISIÓN', 0, 1, 'C');
        $pdf::SetFont('helvetica', '', 10);
        $pdf::Cell(0,5,'COMISIÓN CENTRAL DE ADMISIÓN', 0, 1, 'C');
        $pdf::ln(3);
        $pdf::SetFont('helvetica', 'B', 13);
        $pdf::Cell(0,5,'CONSTANCIA DE INSCRIPCIÓN', 0, 1, 'C');

        $pdf::setDrawColor(104,104,104);
        $pdf::Line(18,$alti,200,$alti);

        $pdf::setFillColor(255,255,255);
        $pdf::Rect(171.1, 8, 23.6, 28, 'FD');
        $pdf::Image($imageFullPath,172,9.25,22,26);

        $pdf::SetFont('helvetica', 'B', 10);
        $pdf::Cell(0,7,'AL '.$process_name . " " . $convocatory_name, 0, 1, 'C');

        $pdf::SetFont('helvetica', '', 10);
        $pdf::ln(2);
        $pdf::SetLeftMargin(19);
        $html = 'La comisión Central de Admisión, hace constar que <b>'.$person->first_surname.' '.$person->second_surname.', '.$person->name.'</b> Identificado(a) con '.$person->document_type->abbreviation.' N° <b>'.$person->document_number.'</b> queda inscrito al examen de SIMULACRO en la carrera profesional de <b>'.$enrollment->career->name.'</b>, para rendir su examen en la localidad de <b>'.$enrollment->simulacrum_place->exam_place->name.'</b>.';

        $pdf::writeHTML($html, true, false, true, false, 'J');
        $pdf::ln(3);
        $pdf::SetFont('helvetica', 'BU', 10);
        $pdf::writeHTML('NOTA INFORMATIVA', true, false, true, false, 'J');
        $pdf::ln(3);
        $pdf::SetFont('helvetica', '', 10);
        $html = 'El día del Examen de Simulacro <b>('.$dateExam[2].' de '.$month[$dateExam[1]-1].' de '.$dateExam[0].')</b> no se permitirá el ingreso portando celulares, relojes, carteras, mochilas, vinchas anchas, papeles, pulseras, calculadoras, llaveros, lentes de sol, billeteras, gorras, canguros, y otros elementos similares. LA OFICINA GENERAL DE ADMISIÓN no recibirá en custodia ninguno de los objetos señalados, siendo de entera responsabilidad del postulante ver dónde los deja. <br><b>La hora de ingreso se estará comunicando por la Página y Facebook de la Universidad, así como tambien por el Facebook de Admisión UNU</b>.';
        $pdf::writeHTML($html, true, false, true, false, 'J');

        $pdf::ln(4);
        
        $pdf::Cell(0,8,'Pucallpa, '.$fechaii[2].' de '.$month[$fechaii[1]-1].' de '.$fechaii[0], 0, 1, 'R');

        $pdf::Cell(0,7,'Atentamente,', 0, 1);
        $pdf::Cell(0,7,'Comisión Central de Admisión', 0, 1);

        $pdf::setDrawColor(191,191,191);
        $pdf::Line(0,132.5,210,132.5);
        
        $pdf::setY(135);
        $alti = 151.8;

        $pdf::SetFont('helvetica', 'B', 14);
        $pdf::Cell(0,5,'UNIVERSIDAD NACIONAL DE UCAYALI', 0, 1, 'C');
        $pdf::SetFont('helvetica', '', 11);
        $pdf::Cell(0,5,'OFICINA GENERAL DE ADMISIÓN', 0, 1, 'C');
        $pdf::SetFont('helvetica', '', 10);
        $pdf::Cell(0,5,'COMISIÓN CENTRAL DE ADMISIÓN', 0, 1, 'C');
        $pdf::ln(1);
        $pdf::SetFont('helvetica', 'B', 11);

        $pdf::setDrawColor(104,104,104);
        $pdf::Line(18,$alti,200,$alti);

        $pdf::Cell(0,5,'FICHA DE INSCRIPCIÓN', 0, 1, 'C');
        $pdf::Cell(0,5,"SIMULACRO DE ADMISIÓN / " . $process_name . " " . $convocatory_name, 0, 1, 'C');

        $pdf::setDrawColor(104,104,104);
        $pdf::Line(18,$alti + 11,200,$alti + 11);

        $pdf::setFillColor(255,255,255);
        // $pdf::Rect(171.1, 18, 23.6, 28, 'FD');
        $pdf::Rect(174.1, 138, 23.6, 28, 'FD');
        $pdf::Image($imageFullPath,174.8,139.25,22,26);

        $pdf::ln(3);

        $pdf::SetFont('helvetica', '', 9);

        $pdf::Cell(45,6,'Código Examen: ', $line, 0, 'R');
        $pdf::Cell(20,6,$enrollment->exam_code, $line, 1, 'L');

        $pdf::Cell(45,6,'Tipo Documento: ', $line, 0, 'R');
        $pdf::Cell(45,6,$person->document_type->abbreviation.' N° '.$person->document_number, $line, 1, 'L');

        $pdf::Cell(45,6,'Nombre completo: ', $line, 0, 'R');
        $pdf::Cell(80,6,$person->first_surname."/".$person->second_surname."/".$person->name, $line, 1, 'L');

        $pdf::Cell(45,6,'Telefono/Celular: ', $line, 0, 'R');
        $pdf::Cell(20,6,$person->phone." / ".$person->cellphone, $line, 1, 'L');

        $pdf::Cell(45,6,'Correo Electrónico: ', $line, 0, 'R');
        $pdf::Cell(45,6,$person->email, $line, 1, 'L');

        $pdf::Cell(45,6,'Dirección: ', $line, 0, 'R');
        $pdf::Cell(45,6,$person->address, $line, 1, 'L');

        $pdf::Cell(45,6,'Discapacidad: ', $line, 0, 'R');
        $pdf::SetFont('helvetica', 'B', 9);
        $pdf::Cell(100,6,$person->disability == '' ? 'NINGUNO' : $person->disability, $line, 1, 'L');
        $pdf::SetFont('helvetica', '', 9);

        $pdf::Cell(45,6,'Nombre Colegio: ', $line, 0, 'R');
        $pdf::Cell(10,6,$person->school->name, $line, 1, 'L');

        $pdf::Cell(45,6,'Carrera Profesional: ', $line, 0, 'R');
        $pdf::Cell(55,6,$enrollment->career->name, $line, 1, 'L');

        $pdf::Cell(45,6,'Lugar de examen: ', $line, 0, 'R');
        $pdf::Cell(55,6,$enrollment->simulacrum_place->exam_place->name, $line, 1, 'L');

        $pdf::ln(3);
        
        $pdf::setX(18);
        $pdf::MultiCell(0, 8, "DECLARO BAJO JURAMENTO QUE LOS DATOS CONSIGNADOS EN EL PRESENTE DOCUMENTO SON FIDEDIGNOS, EN CASO DE FALTAR A LA VERDAD, PERDERÉ MIS DERECHOS DE PARTICIPANTE AL EXAMEN DE SIMULACRO, SOMETIÉNDOME A LAS SANCIONES REGLAMENTARIAS.\n");

        $dateNow = Carbon::now()->locale('es');
        $pdf::Cell(0,8,'Pucallpa, ' . $dateNow->format('d \d\e F \d\e Y'), 0, 1, 'R');

        $pdf::ln(15);

        $pdf::Cell(0,2,'.............................................................................', 0, 1, 'C');
        $pdf::Cell(0,2,$person->first_surname.' '.$person->second_surname.', '.$person->name, 0, 1, 'C');
        $pdf::Cell(0,2,$person->document_type->abbreviation.' N° '.$person->document_number, 0, 1, 'C');

        $pdf::setDrawColor(0,0,0);
        $pdf::Rect(170, 248.5, 25, 28);

        $pdf::SetTextColor(104,104,104);
        $pdf::Text(172.3,269,'Huella Digital');
        $pdf::Text(171,272,'Indice Derecho');

        $pdf::Output('example_002.pdf', 'I');
        // return $pdf::Output($enrollment->person->document_number . ' - Ficha de Inscripción.pdf', 'I');
      }
    }

    /**
     * Pie de página
     */
    function footer($pdf, $enrollment)
    {
        // define barcode style
        $style = array(
          'position' => 'C',
          'align' => 'C',
          'stretch' => false,
          'fitwidth' => false,
          'cellfitalign' => '',
          'border' => false,
          'hpadding' => 'auto',
          'vpadding' => 'auto',
          'fgcolor' => array(0,0,0),
          'bgcolor' => false,
          'text' => false,
          'font' => 'helvetica',
          'fontsize' => 8,
          'stretchtext' => 4
        );

      TCPDF::setFooterCallback(function($pdf) use ($style, $enrollment) {
        $pdf->SetXY(6, -17);
        $pdf->Line(10,280,200,280);

        $style['position'] = 'C';
        $style['align'] = 'L';

        $pdf->write1DBarcode($enrollment->code, 'C128', '', '', '', 8, 0.2, $style, 'N');

        $pdf->SetFont('Helvetica', 'B', 8);
        $pdf->SetY(-19);
        $pdf->Write(10, 'DIRECCIÓN DE ADMISIÓN', 'http://portal.unu.edu.pe/admision/index.php', false, 'R', TRUE);
        $pdf->SetY(-15);
        $pdf->Write(10, 'Página '.$pdf->getAliasNumPage().' de '.$pdf->getAliasNbPages(), '', false, 'R', TRUE);
      });
    }

    /**
     * Encabezado de la ficha
     */
    function tabHeader($pdf, $enrollment, $imageFullPath)
    {
      $pdf::Image(public_path('img/').'logo-unu.png',10,15,21,24);

      $pdf::Image($imageFullPath,172,9.25,22,26);
      $pdf::Rect(171.1, 8, 23.6, 28);

      $pdf::setY(6);
      $pdf::SetFont('helvetica', 'B', 16);
      $pdf::Cell(0,5,'FICHA N° '.$enrollment->id, 0, 0, 'L');
      
      $pdf::setY(17);

      // return $enrollment->convocatory_modality->convocatory

      $process_name = $enrollment->convocatory_modality->convocatory->process->name;
      $convocatory_name = $enrollment->convocatory_modality->convocatory->name;
      
      $pdf::SetFont('helvetica', 'B', 12);
      $pdf::Cell(0,5.2,'UNIVERSIDAD NACIONAL DE UCAYALI', 0, 1, 'C');
      $pdf::SetFont('helvetica', '', 10);
      $pdf::Cell(0,5.2,'DIRECCIÓN DE ADMISION', 0, 1, 'C');
      $pdf::Cell(0,5.2,'PROCESO ' . $process_name . ' ' . $convocatory_name, 0, 1, 'C');
      $pdf::ln(1.2);
      $pdf::SetFont('helvetica', 'B', 13);
      $pdf::Cell(0,5,'FICHA DE INSCRIPCIÓN DEL POSTULANTE', 0, 1, 'C');
      $pdf::Cell(160,5,'', 0, 0, 'R');
      // $pdf::Cell(130,5,'', 0, 0, 'C');
      $pdf::setY(37);
      $pdf::SetFont('helvetica', '', 10);
      $pdf::Cell(0,5,$enrollment->created_at, 0, 1, 'R');
      $pdf::Line(10,43,200,43);
      $pdf::ln(5);
    }

    /**
     * Depositos de la ficha
     */
    function tokenDeposits($pdf, $enrollment)
    {
      $payment = 0;
      
      $pdf::setXY(144,45);
      $pdf::SetFont('helvetica', 'B', 9);
      $pdf::Cell(18,5,'FECHA', $payment, 0, 'C');
      $pdf::Cell(20,5,'OPERACION', $payment, 0, 'C');
      $pdf::Cell(18,5,'MONTO', $payment, 1, 'C');
      $pdf::Line(128,50,200,50);

      $i=0; $sum = 0;

      foreach($enrollment->deposits as $d){
          $i++;
          $pdf::setX(127);
          $pdf::SetFont('helvetica', '', 9);
          $pdf::Cell(17,5,"PAGO ".$i.": ", $payment, 0, 'C');
          $pdf::Cell(18,5,$d->payment_date_format, $payment, 0, 'C');
          $pdf::Cell(20,5,$d->movement_number, $payment, 0, 'C');
          $pdf::Cell(18,5,"S/ ".number_format($d->amount_deposited, 2), $payment, 1, 'R');
          $sum += $d->amount_deposited;
      }

      $pdf::setX(162);
      $pdf::SetFont('helvetica', 'B', 9);
      $pdf::Line(128,50+5*$i,200,50+5*$i);
      $pdf::Cell(20,5,'TOTAL', $payment, 0, 'C');
      $pdf::Cell(18,5,"S/ ".number_format($sum,2), $payment, 1, 'R');
    }

    /**
     * Ficha de Inscripción
     */
    function bodyForm($pdf, $enrollment)
    {
      $number_careers = [
        1 => 'PRIMERA CARRERA UNIVERSITARIA',
        2 => 'SEGUNDA CARRERA UNIVERSITARIA',
        3 => 'TERCERA CARRERA UNIVERSITARIA',
        4 => 'CUARTA CARRERA UNIVERSITARIA',
        5 => 'QUINTA CARRERA UNIVERSITARIA'
      ];
      /* CUADRADO VISTA */
      $line = 0;

      if($enrollment->convocatory_modality->modality->university_origin == 1) $my = 6.7;
      else $my = 7;
      
      // ===== CONTENIDO CUERPO ======
      $pdf::setXY(10,45);
      $pdf::SetFont('helvetica', '', 9);
      $pdf::Cell(45,$my,'Código Examen: ', $line, 0, 'R');
      $pdf::Cell(20,$my,$enrollment->exam_code, $line, 1, 'L');

      $pdf::Cell(45,$my,'Tipo Documento: ', $line, 0, 'R');
      $pdf::Cell(45,$my,$enrollment->person->document_type->abbreviation.' N° '.$enrollment->person->document_number, $line, 1, 'L');

      $pdf::Cell(45,$my,'Nombre completo: ', $line, 0, 'R');
      $pdf::Cell(70,$my,$enrollment->person->first_surname." / ".$enrollment->person->second_surname." / ".$enrollment->person->name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Genero: ', $line, 0, 'R');
      $pdf::Cell(45,$my,$enrollment->person->gender == 'M' ? 'MASCULINO' : 'FEMENINO', $line, 1, 'L');

      $pdf::Cell(45,$my,'Telefono/Celular: ', $line, 0, 'R');
      $pdf::Cell(20,$my,$enrollment->person->phone." / ".$enrollment->person->cellphone, $line, 1, 'L');

      $pdf::Cell(45,$my,'Correo Electrónico: ', $line, 0, 'R');
      $pdf::Cell(45,$my,$enrollment->person->email, $line, 1, 'L');

      $pdf::Cell(45,$my,'Dirección: ', $line, 0, 'R');
      $pdf::Cell(45,$my,$enrollment->person->address, $line, 1, 'L');

      if($enrollment->person->country_birth_id == 1) $text_birth = 'Lugar de Nacimiento: ';
      else $text_birth = 'País de Nacimiento: ';

      $ubigeo_birth = $enrollment->person->ubigeo_birth;
      $pdf::Cell(45,$my,$text_birth, $line, 0, 'R');
      $pdf::Cell(100,$my,$enrollment->person->country_birth_id == 1 ? $ubigeo_birth->department . " / " . $ubigeo_birth->province . " / " . $ubigeo_birth->district : $enrollment->person->country_birth->name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Fecha Nacimiento: ', $line, 0, 'R');
      $pdf::Cell(20,$my,date("d / m / Y", strtotime($enrollment->person->birthdate)), $line, 1, 'L');

      $pdf::Cell(45,$my,'Discapacidad: ', $line, 0, 'R');
      $pdf::SetFont('helvetica', 'B', 9);
      $pdf::Cell(100,$my,$enrollment->person->disabling_condition ? $enrollment->person->disability->description : "", $line, 1, 'L');
      $pdf::SetFont('helvetica', '', 9);

      $pdf::Cell(45,$my,'País del Colegio: ', $line, 0, 'R');
      $pdf::Cell(25,$my,$enrollment->person->country_school->name, $line, 1, 'L');
      
      $pdf::Cell(45,$my,'Tipo Colegio: ', $line, 0, 'R');
      $pdf::Cell(25,$my,$enrollment->person->school_type->name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Nombre Colegio: ', $line, 0, 'R');
      $pdf::Cell(10,$my,$enrollment->person->country_school_id == 1 ? $enrollment->person->school->code.' - '.$enrollment->person->school->name : $enrollment->person->school_name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Año de Egreso: ', $line, 0, 'R');
      $pdf::Cell(10,$my,$enrollment->person->graduation_year, $line, 1, 'L');

      $pdf::Cell(45,$my,'Postula por su: ', $line, 0, 'R');
      $pdf::SetFont('helvetica', 'B', 9);
      $pdf::Cell(45,$my,$number_careers[$enrollment->studied_university], $line, 1, 'L');
      $pdf::SetFont('helvetica', '', 9);

      $pdf::Cell(45,$my,'Modalidad de Admisión: ', $line, 0, 'R');
      $pdf::Cell(65,$my,$enrollment->convocatory_modality->modality->name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Tipo Pago: ', $line, 0, 'R');
      $pdf::Cell(45,$my,$enrollment->payment_type->name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Sede / Filial: ', $line, 0, 'R');
      $pdf::Cell(55,$my,$enrollment->convocatory_modality_vacancy->headquarter->name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Carrera Profesional: ', $line, 0, 'R');
      $pdf::Cell(55,$my,$enrollment->convocatory_modality_vacancy->career->name, $line, 1, 'L');

      $pdf::Cell(45,$my,'Lugar de Examen: ', $line, 0, 'R');
      $pdf::Cell(55,$my,$enrollment->convocatory_modality_place->place->name, $line, 1, 'L');

      if($enrollment->convocatory_modality->modality->university_origin == 1){
        $pdf::Cell(45,$my,'Tipo de Universidad ', $line, 0, 'R');
        $pdf::Cell(55,$my,$enrollment->university_type, $line, 1, 'L');
        $pdf::Cell(45,$my,'Universidad / Ciclo: ', $line, 0, 'R');
        $pdf::Cell(55,$my,$enrollment->university . " / " . $enrollment->cycle, $line, 1, 'L');
      }

      $pdf::ln(2);
      $pdf::SetFont('helvetica', '', 10);
      $pdf::MultiCell(0,5,"Declaro bajo juramento que toda la información registrada es auténtica, en caso de faltar a la verdad, perderé mis derechos de postulante sometiendome a las sanciones reglamentarias y legales que correspondan. Declaro no tener antecedentes policiales. Autorizo a la Dirección de Admisión (DA) el uso de mis datos personales que libremente proporciono, para los fines que involucran las actividades propias de la DA, y la publicación en todo medio de comunicación de los resultados del examen rendido.\n", $line, 'J', false);
      
      $pdf::Line(35,255,85,255);
      $pdf::text(43, 256, "Firma del Postulante");


      $pdf::Rect(135, 227, 35, 35);
      $pdf::setXY(135, 252);
      $pdf::Cell(35,3,'Huella Digital', 0, 1, 'C');
      $pdf::setX(135);
      $pdf::Cell(35.5,3,'Indice Derecho', 0, 1, 'C');

    }

    /**
     * Declaración Jurada
     */
    function swornDeclaration($pdf, $enrollment, $imageFullPath)
    {
      $pdf::AddPage();
      $altiY = 8;
      $alti = 22;
      $pdf::setY($altiY);

      $pdf::ln(5);
      $pdf::SetFont('helvetica', 'B', 16);
      $pdf::Cell(0,8,'DECLARACIÓN JURADA', 0, 1, 'C');

      $pdf::setDrawColor(104,104,104);
      $pdf::Line(18,$alti,200,$alti);

      $pdf::setFillColor(255,255,255);
      $pdf::Rect(171.1, $altiY-4, 23.6, 28, 'FD');
      $pdf::Image($imageFullPath,172,$altiY-2.75,22,26);

      $pdf::ln(1);
      $pdf::SetFont('helvetica', 'B', 9);
      $pdf::Cell(0,8,'DECRETO SUPREMO N° 005-2019-MINEDU', 0, 1, 'C');

      $pdf::SetFont('helvetica', '', 9);
      $pdf::ln(2);
      $html = "Yo <b>".$enrollment->person->first_surname." ".$enrollment->person->second_surname.", ".$enrollment->person->name."</b> Identificado(a) con ".$enrollment->person->document_type->abbreviation." N° <b>".$enrollment->person->document_number."</b>, con domicilio en <b>".$enrollment->person->address."</b>, postulante de la carrera profesional de <b>".$enrollment->convocatory_modality_vacancy->career->name." (".$enrollment->convocatory_modality_vacancy->headquarter->name.")</b> bajo la modalidad de <b>".$enrollment->convocatory_modality->modality->name.".</b> <br>En cumplimiento con lo dispuesto al Decreto Supremo N° 005-2019-MINEDU.";
      $pdf::writeHTML($html, true, false, true, false, 'J');
      $pdf::ln(2);
      $pdf::SetFont('helvetica', 'BU', 10);
      $pdf::writeHTML('DECLARO BAJO JURAMENTO:', true, false, true, false, 'J');
      $pdf::ln(2);
      $pdf::SetFont('helvetica', '', 9);

      $dateNow = Carbon::now();

      $html = 'No haber sido condenado(a) por el delito de terrorismo o apología al terrorismo en cualquiera de sus modalidades.</br>Lo declarado es conforme al principio de Presunción de veracidad que rige los procedimientos administrativos previstos en el numeral 1.7 del IV del Titulo Preliminar de TUO de la Ley N° 27444 "Ley de Procedimiento Administrativo General".</br>En caso de que lo declarado no se ajuste a la verdad, me someto a las sanciones administrativas, civiles y/o penales, <b>PERDIENDO AUTOMÁTICAMENTE MI INGRESO</b> a la UNIVERSIDAD NACIONAL DE UCAYALI.';
      $pdf::writeHTML($html, true, false, true, false, 'J');
      $pdf::ln(5);
      $pdf::Cell(0,8,'Pucallpa, ' . $dateNow->format('d \d\e F \d\e Y') , 0, 0, 'R');

      $pdf::ln(20);
      $pdf::Cell(0,5,'........................................................................................', 0, 1, 'C');
      $pdf::Cell(0,5,$enrollment->person->first_surname.' '.$enrollment->person->second_surname.', '.$enrollment->person->name, 0, 1, 'C');
      $pdf::Cell(0,5,$enrollment->person->document_type->abbreviation.' '.$enrollment->person->document_number, 0, 1, 'C');

      $pdf::setDrawColor(0,0,0);
      $pdf::Rect(33, $altiY+82, 25, 27);
      $pdf::setXY(28, $altiY+110);
      $pdf::Cell(35,3,'Huella Digital', 0, 1, 'C');
      $pdf::setX(28);
      $pdf::Cell(35,3,'Indice Derecho', 0, 1, 'C');

      $pdf::setDrawColor(104,104,104);
    }

    /**
     * Deposits
     */
    function depositsFormat($pdf, $enrollment)
    {
      $i = 1;
      foreach($enrollment->deposits as $d){
        if($d->account_id == 1 || $d->account_id == 2){ //cuentas de admisión
          $fecha = explode("-", $d->payment_date_format);
          if($i == 1){
            $pdf::AddPage();
            $pdf::setPrintHeader(false);
            // $pdf::setPrintFooter(false);
            $pdf::setPageOrientation('L');

            $pdf::Image(public_path('img').'/formato.png',10,10,148.50,210);

            if($d->account_id == 1){
              // BANCO CONTINENTAL
              $pdf::setXY(57, 54);
              $pdf::Cell(4, 2, "X", 0, 1, 'L');
              // NUMERO DE OPERACIÓN
              $pdf::setXY(82, 94);
              $pdf::Cell(4, 2, $d->movement_number, 0, 1, 'L');
            }

            if($d->account_id == 2){
              // BANCO DE LA NACION
              $pdf::setXY(57, 106.3);
              $pdf::Cell(4, 2, "X", 0, 1, 'L');
              // NUMERO DE OPERACIÓN
              $pdf::setXY(82, 121.2);
              $pdf::Cell(4, 2, $d->movement_number, 0, 1, 'L');
            }
            
            // MONTO
            $pdf::setXY(57, 141);
            $pdf::Cell(4, 2, number_format($d->amount_deposited, 2), 0, 1, 'L');
            // DIA
            $pdf::setXY(57, 146);
            $pdf::Cell(4, 2, $fecha[0], 0, 1, 'L');
            // MES
            $pdf::setXY(64, 146);
            $pdf::Cell(4, 2, $fecha[1], 0, 1, 'L');
            // AÑO
            $pdf::setXY(71, 146);
            $pdf::Cell(4, 2, $fecha[2], 0, 1, 'L');
            // NOMBRES
            $pdf::setXY(57, 150.5);
            $pdf::Cell(4, 2, $enrollment->person->name, 0, 1, 'L');
            // APELLIDOS
            $pdf::setXY(57, 155);
            $pdf::Cell(4, 2, $enrollment->person->first_surname . " " . $enrollment->person->second_surname, 0, 1, 'L');
            
            if($enrollment->person->document_type_id == 1){
              // DNI
              $pdf::setXY(57, 159.7);
              $pdf::Cell(4, 2, $enrollment->person->document_number, 0, 1, 'L');
            }else{
              // OTRO
              $pdf::setXY(57, 164.5);
              $pdf::Cell(4, 2, $enrollment->person->document_type->abbreviation . " N° " . $enrollment->person->document_number, 0, 1, 'L');
            }
            
            $i++;

          }else if($i == 2){
            $pdf::Image(public_path('img').'/formato.png',158.50,10,148.50,210);

            if($d->account_id == 1){
              $pdf::setXY(205.5, 54);
              $pdf::Cell(4, 2, "X", 0, 1, 'L');
              // NUMERO DE OPERACIÓNx
              $pdf::setXY(230, 94);
              $pdf::Cell(4, 2, $d->number_operation, 0, 1, 'L');
            }
            
            if($d->account_id == 2){
              // BANCO DE LA NACION
              $pdf::setXY(205.5, 106.3);
              $pdf::Cell(4, 2, "X", 0, 1, 'L');
              // NUMERO DE OPERACIÓN
              $pdf::setXY(230, 121.2);
              $pdf::Cell(4, 2, $d->number_operation, 0, 1, 'L');
            }
      
            // MONTO
            $pdf::setXY(205.5, 141);
            $pdf::Cell(4, 2, number_format($d->amount, 2), 0, 1, 'L');
            // DIA
            $pdf::setXY(205.5, 146);
            $pdf::Cell(4, 2, $fecha[0], 0, 1, 'L');
            // MES
            $pdf::setXY(212.5, 146);
            $pdf::Cell(4, 2, $fecha[1], 0, 1, 'L');
            // AÑO
            $pdf::setXY(219.5, 146);
            $pdf::Cell(4, 2, $fecha[2], 0, 1, 'L');
            // NOMBRES
            $pdf::setXY(205.5, 150.5);
            $pdf::Cell(4, 2, $enrollment->person->name, 0, 1, 'L');
            // APELLIDOS
            $pdf::setXY(205.5, 155);
            $pdf::Cell(4, 2, $enrollment->person->first_surname . " " . $enrollment->person->second_surname, 0, 1, 'L');
            if($enrollment->person->document_type_id == 1){
              // DNI
              $pdf::setXY(205.5, 159.7);
              $pdf::Cell(4, 2, $enrollment->person->document_number, 0, 1, 'L');
            }else{
              // OTRO
              $pdf::setXY(205.5, 164.5);
              $pdf::Cell(4, 2, $enrollment->person->document_type->abbreviation . " N° " . $enrollment->person->document_number, 0, 1, 'L');
            }

            $i = 1;
          }
        }
      }
    }

    public function showFilePDF($pdfFilePath)
    {
        $pdfPath = Storage::disk('archivos')->path($pdfFilePath);

        // Verificar si el archivo PDF existe en el disco de almacenamiento
        if (!Storage::disk('archivos')->exists($pdfFilePath)) {
            abort(404);
        }

        // Obtener el tipo de contenido del archivo PDF
        $contentType = Storage::disk('archivos')->mimeType($pdfFilePath);

        // Devolver el archivo PDF como respuesta
        return response()->file($pdfPath, [
            'Content-Type' => $contentType,
            'Cache-Control' => 'no-cache, must-revalidate',
            'Content-Disposition' => 'inline; filename="archivo.pdf"',
        ]);
    }

    public function destroy(Enrollment $enrollment){
      Storage::disk('archivos')->delete($enrollment->file);
      $enrollment->file = "";
      $enrollment->save();
      
      return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
