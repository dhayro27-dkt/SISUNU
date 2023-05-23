<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class PhotoController extends Controller
{

    public function index(){
        return view('pages.enrollments.photos');
    }

    public function upload(Request $request){
        
        $image = $request->file('file');

        $route = storage_path('app').'/temp/photos';
        if(!file_exists($route)) mkdir($route, 0777, true);

        $name = explode(".",$image->getClientOriginalName())[0];
        $name = md5($name);

        $path = $route . "/" . $name . ".jpg";

        $img = Image::make($image);
        $img->resize(240, 288);
        $img->encode('jpg', 75);
        $img->save($path);

        return response()->json(['status' => 'OK', 'message' => 'Se guardó con correctamente!']);

    }

    public function show($name_img)
    {
        $directory = 'photos';
        $imagePath = $directory . '/' . $name_img . '.jpg';
        
        if (Storage::disk('local')->exists($imagePath)) {
            $imageFullPath = Storage::disk('local')->path($imagePath);
            $mimeType = Storage::disk('local')->mimeType($imagePath);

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
        $directory = 'temp/photos';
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

    public function getPhotoList()
    {
        $directory = 'temp/photos';

        $files = Storage::disk('local')->allFiles($directory);

        usort($files, function ($a, $b) {
            return Storage::disk('local')->lastModified($b) <=> Storage::disk('local')->lastModified($a);
        });

        $limitedFiles = array_slice($files, 0, 15);

        $imageUrls = [];
        foreach ($limitedFiles as $file) {
            // return $file;
            $doc = explode('/', $file);
            $doc = explode('.', $doc[2]);
            $imageUrl = env('APP_URL').'/opening/photos/' . $doc[0] . '/show-temporary';
            $imageUrls[] = $imageUrl;
        }
        
        return response()->json(['imageUrls' => $imageUrls]);
    }

    public function store(Request $request, $convocatory_id){
        $files = array();
        $count = 0;

        $route = storage_path('app').'/convocatories/'. $convocatory_id;
        if(!file_exists($route)) mkdir($route, 0777, true);
        $route .= '/photos';
        if(!file_exists($route)) mkdir($route, 0777, true);
        $route .= '/cepreunu';
        if(!file_exists($route)) mkdir($route, 0777, true);

        foreach($request->file('images') as $image){
            try{
                $name = explode(".",$image->getClientOriginalName())[0];
                $name = md5($name);
                $path = $route . "/" . $name . ".jpg";
                Image::make($image)->resize(240,288)->encode('jpg')->save($path);
                $count++;
            }catch(Exception $e){
                $files[] = array(
                    'file' => $image->getClientOriginalName()
                );
            }
        }

        return response()->json(['observation' => $files, 'upload_count' => $count, 'observation_count' => count($files)], 200);
    }
}
