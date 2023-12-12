<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntranceCertificateRequest;
use App\Models\EntranceCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EntranceCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.entrance_certificates.index');
    }

    public function getAllData()
    {
        $entrance_certificates = EntranceCertificate::orderBy('id', 'desc')->paginate(5);
        return response()->json($entrance_certificates, 200);
    }

    public function search(Request $request)
    {
        $entrance_certificates = EntranceCertificate::orderBy('id', 'desc')->where('description', 'LIKE', '%' . $request->description . '%')->paginate(5);
        return response()->json($entrance_certificates, 200);
    }

    public function getDataEnable()
    {
        $entrance_certificates = EntranceCertificate::orderBy('id', 'desc')->where('state', 1)->get();
        return response()->json($entrance_certificates, 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EntranceCertificateRequest $request)
    {
        $file_signature = $request->file('stamp_image');
        $file_background = $request->file('background_image');

        $data = [
            'name' => $request->name,
            'content' => $request->content,
            'color_signature' => $request->color_signature,
            'position_init' => $request->position_init,
            'position_signature' => $request->position_signature,
            'state' => $request->state,
        ];

        if($request->save_file_signature == 'true'){
            $data['stamp_image'] = $file_signature->store('constancias', 'archivos', ['recursive' => true]);
            // Storage::disk('archivos')->delete($convocatory->path_resolution_vacants);
        }

        if($request->save_file_background == 'true'){
            $data['background_image'] = $file_background->store('constancias', 'archivos', ['recursive' => true]);
            // Storage::disk('archivos')->delete($convocatory->path_resolution_vacants);
        }

        $entrance_certificates = EntranceCertificate::create($data);

        return response()->json(['data' => $entrance_certificates, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function showImage(EntranceCertificate $entrance_certificate, $type)
    {
        if($type == 1) $imagePath = $entrance_certificate->background_image;
        else $imagePath = $entrance_certificate->stamp_image;
        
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EntranceCertificateRequest $request, EntranceCertificate $entrance_certificate)
    {
        $file_signature = $request->file('stamp_image');
        $file_background = $request->file('background_image');

        $data = [
            'name' => $request->name,
            'content' => $request->content,
            'color_signature' => $request->color_signature,
            'position_init' => $request->position_init,
            'position_signature' => $request->position_signature,
            'state' => $request->state,
        ];

        if($request->save_file_signature == 'true'){
            $data['stamp_image'] = $file_signature->store('constancias', 'archivos', ['recursive' => true]);
            Storage::disk('archivos')->delete($entrance_certificate->stamp_image);
        }

        if($request->save_file_background == 'true'){
            $data['background_image'] = $file_background->store('constancias', 'archivos', ['recursive' => true]);
            Storage::disk('archivos')->delete($entrance_certificate->background_image);
        }

        $entrance_certificate->update($data);

        return response()->json(['data' => $entrance_certificate, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(EntranceCertificate $entrance_certificate)
    {
        $entrance_certificate->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
