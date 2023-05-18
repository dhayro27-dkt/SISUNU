<?php

namespace App\Http\Controllers\Opening;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Intervention\Image\Facades\Image;

class PhotoController extends Controller
{

    public function index(){
        return view('pages.enrollments.photos');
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
