<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntranceCertificateRequest;
use App\Models\EntranceCertificate;
use Illuminate\Http\Request;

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
        $entrance_certificates = EntranceCertificate::paginate(5);
        return response()->json($entrance_certificates, 200);
    }

    public function search(Request $request)
    {
        $entrance_certificates = EntranceCertificate::where('description', 'LIKE', '%' . $request->description . '%')->paginate(5);
        return response()->json($entrance_certificates, 200);
    }

    public function getDataEnable()
    {
        $entrance_certificates = EntranceCertificate::where('state', 1)->get();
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
        $entrance_certificates = EntranceCertificate::create($request->all());
        return response()->json(['data' => $entrance_certificates, 'message' => 'Se guardó con éxito!'], 200);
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
        $entrance_certificate->update($request->all());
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
