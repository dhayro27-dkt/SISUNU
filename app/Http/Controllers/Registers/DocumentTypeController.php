<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentTypeRequest;
use App\Models\DocumentType;
use Illuminate\Http\Request;

class DocumentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.registers.document_types.index');
    }

    public function getAllData()
    {
        $document_types = DocumentType::paginate(5);
        return response()->json($document_types, 200);
    }

    public function search(Request $request)
    {
        $document_types = DocumentType::where('description', 'LIKE', '%' . $request->description . '%')->paginate(5);
        return response()->json($document_types, 200);
    }

    public function getDataEnable()
    {
        $document_types = DocumentType::where('state', 1)->get();
        return response()->json($document_types, 200);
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
    public function store(DocumentTypeRequest $request)
    {
        $document_types = DocumentType::create($request->all());
        return response()->json(['data' => $document_types, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(DocumentTypeRequest $request, DocumentType $document_type)
    {
        $document_type->update($request->all());
        return response()->json(['data' => $document_type, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(DocumentType $document_type)
    {
        $document_type->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
