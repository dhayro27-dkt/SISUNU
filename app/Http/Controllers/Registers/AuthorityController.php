<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthorityRequest;
use App\Models\Authority;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.authorities.index');
    }

    public function getAllData()
    {
        $authorities = Authority::orderBy('state', 'desc')
                                ->orderBy('created_at')
                                ->paginate();
        return response()->json($authorities, 200);
    }

    public function search(Request $request)
    {
        $authorities = Authority::where('dni', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('fullname', 'LIKE', '%' . $request->search . '%')
                            ->orderBy('state', 'desc')
                            ->orderBy('created_at')
                            ->paginate();

        return response()->json($authorities, 200);
    }

    public function getDataEnable()
    {
        $authorities = Authority::where('state', 1)->get();
        return response()->json($authorities, 200);
    }

    public function showPdf(Authority $authority){
        $filename = $authority->resolution;
        $number = $authority->number_resolution;

        $path = Storage::disk('archivos')->path($filename);
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-cache, must-revalidate',
            'Content-Disposition' => 'inline; filename="'.$number.'.pdf"'
        ]);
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
    public function store(AuthorityRequest $request)
    {
        $file = $request->file('resolution');
        
        $authority = Authority::create([
            'dni' => $request->dni,
            'fullname' => $request->fullname,
            'cellphone' => $request->cellphone,
            'charge' => $request->charge,
            'job_description' => $request->job_description,
            'number_resolution' => $request->number_resolution,
            'resolution' => $file->store('autoridades', 'archivos', ['recursive' => true]),
        ]);
        
        return response()->json(['data' => $authority, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(AuthorityRequest $request, Authority $authority)
    {
        $data = [
            'dni' => $request->dni,
            'fullname' => $request->fullname,
            'cellphone' => $request->cellphone,
            'job_description' => $request->job_description,
            'state' => $request->state,
        ];

        if($request->change_file == 'true'){
            $file = $request->file('resolution');

            $data['number_resolution'] = $request->number_resolution;
            $data['resolution'] = $file->store('autoridades', 'archivos', ['recursive' => true]);
            Storage::disk('archivos')->delete($authority->resolution);
        }

        $authority->update($data);
        return response()->json(['data' => $authority, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Authority $authority)
    {
        $authority->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
