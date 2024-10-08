<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Convocatory;
use App\Models\Person;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

class PhotoController extends Controller
{

    public function index(){
        return view('pages.enrollments.photos');
    }

    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|max:10240|image|mimes:jpeg,png' // Tamaño máximo de 1M en kilobytes (1024 KB)
        ]);

        if ($validator->fails()) return response()->json(['message' => 'El archivo debe ser una imagen (JPG o PNG) con un tamaño máximo de 10MB'], 422);

        $image = $request->file('file');

        $route = Storage::disk('local')->path('temp/fotos');
        if(!file_exists($route)) mkdir($route, 0777, true);

        $name = explode(".",$image->getClientOriginalName())[0];
        $name = md5($name);

        $path = $route . "/" . $name . ".jpg";

        $img = Image::make($image);
        $img->resize(240, 288);
        $img->encode('jpg');
        $img->save($path);

        return response()->json(['status' => 'OK', 'message' => 'Se guardó con correctamente!']);

    }

    public function show(Person $person)
    {
        $imagePath = $person->photo_src;
        
        if (Storage::disk('archivos')->exists($imagePath)) {
            $imageFullPath = Storage::disk('archivos')->path($imagePath);
            $mimeType = Storage::disk('archivos')->mimeType($imagePath);

            return response()->file($imageFullPath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'no-cache, must-revalidate', // Agregar encabezado de control de caché
                'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT', // Fecha de expiración pasada para invalidar la caché
            ]);
        } else {
            // La imagen no existe
            abort(404);
        }
    }

    public function showPhotoCepreunu($document_number)
    {
        $date = Carbon::now()->format('Y-m-d H:i:s');
        $convocatory = Convocatory::with('process')
                        ->where('start_date', '<=', $date)
                        ->where('end_date', '>=', $date)
                        ->orderBy('id', 'DESC')
                        ->first();

        $img = md5($document_number) . ".jpg";
        $imagePath = $convocatory->process->year_study . "/cepreunu/fotos/" . $img;

        if (Storage::disk('archivos')->exists($imagePath)) {
            $imageFullPath = Storage::disk('archivos')->path($imagePath);
            $mimeType = Storage::disk('archivos')->mimeType($imagePath);

            return response()->file($imageFullPath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'no-cache, must-revalidate', // Agregar encabezado de control de caché
                'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT', // Fecha de expiración pasada para invalidar la caché
            ]);
        } else {
            // La imagen no existe
            abort(404);
        }
    }

    public function showTemporary($name_img){
        $directory = 'temp/fotos';
        $imagePath = $directory . '/' . $name_img . '.jpg';
        // return $imagePath;
        if (Storage::disk('local')->exists($imagePath)) {
            $imageFullPath = Storage::disk('local')->path($imagePath);
            $mimeType = Storage::disk('local')->mimeType($imagePath);

            return response()->file($imageFullPath, ['Content-Type' => $mimeType]);
        } else {
            // La imagen no existe
            abort(404);
        }
    }

    public function removeTemporary($name_img){
        $directory = 'temp/fotos';
        $imagePath = $directory . '/' . $name_img . '.jpg';

        if (Storage::disk('local')->exists($imagePath)) {
            Storage::disk('local')->delete($imagePath);
            return response()->json(['message' => 'Se eliminó con éxito!'], 200);
        } else {
            return response()->json(['message' => 'Imagen no enontrada'], 404);
        }
    }

    public function getPhotoList()
    {
        $directory = 'temp/fotos';

        $files = Storage::disk('local')->allFiles($directory);

        usort($files, function ($a, $b) {
            return Storage::disk('local')->lastModified($b) <=> Storage::disk('local')->lastModified($a);
        });

        $limitedFiles = array_slice($files, 0, 15);

        $imageUrls = [];
        foreach ($limitedFiles as $file) {
            $doc = explode('/', $file);
            $doc = explode('.', $doc[2]);
            $imageUrl = '/opening/photos/' . $doc[0] . '/show-temporary';
            $imageUrls[] = array(
                'name' => $doc[0],
                'url' => $imageUrl
            );
        }
        
        return response()->json(['imageUrls' => $imageUrls]);
    }

    public function store(Request $request, $convocatory_id)
    {

        $convocatory = Convocatory::with('process')->find($convocatory_id);

        $files = array();
        $count = 0;

        $images = $request->file('images');
        
        $lotes = array_chunk($images, 100);

        foreach ($lotes as $lote) {
            foreach ($lote as $image) {
                try{
                    $this->proccessImage($image, $convocatory->process->year_study . "/cepreunu/fotos/", $convocatory);
                    $count++;
                }catch(Exception $e){
                    $files[] = array(
                        'file' => $image->getClientOriginalName(),
                        'error' => $e->getMessage(),
                    );
                }
            }
        }

        return response()->json(['observation' => $files, 'upload_count' => $count, 'observation_count' => count($files)], 200);
    }

    function proccessImage($image, $route, $convocatory)
    {
        $document_number = explode(".",$image->getClientOriginalName())[0];
        $name = md5($document_number) . ".jpg";

        if (!$image->isValid() || !in_array($image->getClientOriginalExtension(), ['jpeg', 'jpg', 'png', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF'])) {
            throw new Exception('Este archivo no es una imagen');
        }

        if($this->verifyPostulant($document_number, $convocatory)) {
            throw new Exception('El postulante de esta foto no esta registrado!');
        }
        
        $path = Storage::disk('archivos')->path($route . $name);

        $img = Image::make($image);
        $img->resize(240, 288);
        $img->encode('jpg', 75);
        $img->save($path);
    }

    public function verifyPostulant($document_number, $convocatory)
    {
        $postulant = CepreunuEnrollment::whereRelation('convocatory_modality_place.convocatory_modality', 'convocatory_id', $convocatory->id)
                            ->whereRelation('student.person', 'document_number', $document_number)
                            ->first();

        if($postulant) return 0;
        
        return 1;
    }

    public function showPhotoByDNI($dni)
    {
        $person = Person::where('document_number', $dni)->first();
        $imagePath = $person->photo_src;
        
        if (Storage::disk('archivos')->exists($imagePath)) {
            $imageFullPath = Storage::disk('archivos')->path($imagePath);
            $mimeType = Storage::disk('archivos')->mimeType($imagePath);

            return response()->file($imageFullPath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'no-cache, must-revalidate', // Agregar encabezado de control de caché
                'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT', // Fecha de expiración pasada para invalidar la caché
            ]);
        } else {
            // La imagen no existe
            abort(404);
        }
    }
}
