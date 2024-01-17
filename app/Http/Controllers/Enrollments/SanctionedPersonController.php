<?php

namespace App\Http\Controllers\Enrollments;

use App\Http\Controllers\Controller;
use App\Http\Requests\SanctionedPersonRequest;
use App\Models\SanctionedPerson;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SanctionedPersonController extends Controller
{
    public function index()
    {
        return view('pages.enrollments.sanctioned_people.index');
    }

    public function getAllData()
    {
        $now = Carbon::now()->format('Y-m-d');
        
        $sanctioned_people = SanctionedPerson::with('document_type')
                                            ->where(function ($query) use ($now) {
                                                $query->where(function ($q) use ($now){
                                                    $q->where('start_date', '<=', $now)
                                                        ->whereNull('end_date');
                                                })
                                                ->orWhere(function ($q) use ($now){
                                                    $q->where('start_date', '<=', $now)
                                                        ->where('end_date', '>=', $now);
                                                });
                                            })
                                            ->orderBy('end_date', 'desc')
                                            ->paginate();

        return response()->json($sanctioned_people, 200);
    }

    public function search(Request $request)
    {
        $now = Carbon::now()->format('Y-m-d');
        
        $sanctioned_people = SanctionedPerson::with('document_type')
                                            ->where(function ($query) use ($now) {
                                                $query->where(function ($q) use ($now){
                                                    $q->where('start_date', '<=', $now)
                                                        ->whereNull('end_date');
                                                })
                                                ->orWhere(function ($q) use ($now){
                                                    $q->where('start_date', '<=', $now)
                                                        ->where('end_date', '>=', $now);
                                                });
                                            })
                                            ->where('fullname', 'LIKE', '%' . $request->search . '%')
                                            ->orWhere('document_number', 'LIKE', '%' . $request->search . '%')
                                            ->orderBy('end_date', 'desc')
                                            ->paginate(5);

        return response()->json($sanctioned_people, 200);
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
    public function store(SanctionedPersonRequest $request)
    {
        $file = $request->file('file');

        $data = [
            'document_type_id' => $request->document_type_id,
            'document_number' => $request->document_number,
            'fullname' => $request->fullname,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date ? $request->end_date : null,
            'description' => $request->description,
        ];

        if ($request->hasFile('file')) $data['file'] = $file->store('inhabilitados', 'archivos', ['recursive' => true]);

        $sanctioned_person = SanctionedPerson::create($data);

        return response()->json(['data' => $sanctioned_person, 'message' => 'Se guardó con éxito!'], 200);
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
    public function update(SanctionedPersonRequest $request, SanctionedPerson $sanctioned_person)
    {
        $file = $request->file('file');

        $data = [
            'document_type_id' => $request->document_type_id,
            'document_number' => $request->document_number,
            'fullname' => $request->fullname,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
        ];
        
        if ($request->hasFile('file')) {
            $data['file'] = $file->store('inhabilitados', 'archivos', ['recursive' => true]);
            Storage::disk('archivos')->delete($sanctioned_person->file);
        }

        $sanctioned_person->update($data);

        return response()->json(['data' => $sanctioned_person, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function showDocumentPdf(SanctionedPerson $sanctioned_person){
        $filename = $sanctioned_person->file;
        $name = 'Documento de Inhabilitación - ' . $sanctioned_person->document_number . ' - ' . $sanctioned_person->fullname;

        $path = Storage::disk('archivos')->path($filename);
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$name.'.pdf"'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(SanctionedPerson $sanctioned_person)
    {
        $sanctioned_person->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
