<?php

namespace App\Http\Controllers\Enrollments;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;

class PostulantDocumentController extends Controller
{
    public function showFilePDF(Enrollment $enrollment)
    {
        $pdfFilePath = $enrollment->file;
        
        $pdfPath = Storage::disk('archivos')->path($pdfFilePath);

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

    public function previewMergeDocuments(Request $request)
    {
        $enrollment = Enrollment::find($request->enrollment_id);
        $position = intval($request->position);
        
        $pdfPath1 = Storage::disk('archivos')->path($enrollment->file);
        $pdfPath2 = $request->file('file_upload')->getRealPath();

        $pdf = new Fpdi();

        if($position === -1){
            $this->addPages($pdf, $pdfPath2);
            $this->addPages($pdf, $pdfPath1);
        }else if($position){
            $this->addPages($pdf, $pdfPath1, 1, $position);
            $this->addPages($pdf, $pdfPath2);
            $this->addPages($pdf, $pdfPath1, $position + 1);
        }else{
            $this->addPages($pdf, $pdfPath1);
            $this->addPages($pdf, $pdfPath2);
        }
        
        $pdfContentMerged = $pdf->Output('S');

        return response()->streamDownload(function () use ($pdfContentMerged) {
            echo $pdfContentMerged;
        }, 'preview.pdf');
    }

    public function storeMergeDocuments(Request $request)
    {
        $enrollment = Enrollment::find($request->enrollment_id);
        $position = intval($request->position);
        
        $pdfPath1 = Storage::disk('archivos')->path($enrollment->file);
        $pdfPath2 = $request->file('file_upload')->getRealPath();

        $pdf = new Fpdi();

        if($position === -1){
            $this->addPages($pdf, $pdfPath2);
            $this->addPages($pdf, $pdfPath1);
        }else if($position){
            $this->addPages($pdf, $pdfPath1, 1, $position);
            $this->addPages($pdf, $pdfPath2);
            $this->addPages($pdf, $pdfPath1, $position + 1);
        }else{
            $this->addPages($pdf, $pdfPath1);
            $this->addPages($pdf, $pdfPath2);
        }

        $pdf->Output($pdfPath1, "F");

        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }

    public function addPages(&$pdf, $sourceFile, $startPage = 1, $endPage = null) {
        $pageCount = $pdf->setSourceFile($sourceFile);
        $endPage = $endPage ?? $pageCount;
        for ($pageNumber = $startPage; $pageNumber <= $endPage; $pageNumber++) {
            $tpl = $pdf->importPage($pageNumber);
            $pdf->AddPage();
            $pdf->useTemplate($tpl, ['adjustPageSize' => true]);
        }
    }


    public function previewRemoveDocuments(Request $request)
    {
        $enrollment = Enrollment::find($request->enrollment_id);
        $pages = explode(",", $request->pages);
        $pdfPath = Storage::disk('archivos')->path($enrollment->file);

        $pdf = new Fpdi();

        $pageCount = $pdf->setSourceFile($pdfPath);
        for($i = 1; $i <= $pageCount; $i++){
            
            if(!in_array($i, $pages)){
                $tpl = $pdf->importPage($i);
                $pdf->getTemplateSize($tpl);
                $pdf->AddPage();

                $pdf->useTemplate($tpl, ['adjustPageSize' => true]);
            }
        }
        
        $pdfContentMerged = $pdf->Output('S');

        return response()->streamDownload(function () use ($pdfContentMerged) {
            echo $pdfContentMerged;
        }, 'preview.pdf');
    }

    public function storeRemoveDocuments(Request $request)
    {
        $enrollment = Enrollment::find($request->enrollment_id);
        $pages = explode(",", $request->pages);
        $pdfPath = Storage::disk('archivos')->path($enrollment->file);

        $pdf = new Fpdi();

        $pageCount = $pdf->setSourceFile($pdfPath);
        for($i = 1; $i <= $pageCount; $i++)
        {
            if(!in_array($i, $pages)){
                $tpl = $pdf->importPage($i);
                $pdf->getTemplateSize($tpl);
                $pdf->AddPage();

                $pdf->useTemplate($tpl, ['adjustPageSize' => true]);
            }
        }
        
        $pdf->Output($pdfPath, "F");

        return response()->json(['message' => 'Se guardó con éxito!'], 200);
    }
}
