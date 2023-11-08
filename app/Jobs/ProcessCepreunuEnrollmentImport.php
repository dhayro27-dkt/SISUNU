<?php

namespace App\Jobs;

use App\Imports\CepreunuEnrollmentImport;
use App\Models\BulkUpload;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\File;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProcessCepreunuEnrollmentImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 1800;

    protected $filePath;
    protected $yearStudy;
    protected $convocatoryId;
    protected $bulkUploadId;

    /**
     * Create a new job instance.
     *
     * @param string $filePath
     * @param int $yearStudy
     * @param int $convocatoryId
     * @param int $userId
     */
    public function __construct($filePath, $yearStudy, $convocatoryId, $bulkUploadId)
    {
        $this->filePath = $filePath;
        $this->yearStudy = $yearStudy;
        $this->convocatoryId = $convocatoryId;
        $this->bulkUploadId = $bulkUploadId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $filePath = $this->filePath;
        $fullPath = Storage::disk('archivos')->path($filePath);
        
        $errorFileName = 'cepreunu_' . time() . '.xlsx';
        $newFilePath = $this->yearStudy . '/cepreunu/documentos/' . $errorFileName;
        $errorStoragePath = Storage::disk('archivos')->path($newFilePath);

        $spreadsheet = IOFactory::load($fullPath);
        $sheet = $spreadsheet->getActiveSheet();
        $totalRows = $sheet->getHighestDataRow() - 1;

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        $bulkUpload = BulkUpload::find($this->bulkUploadId);
        $bulkUploadOldPath = $bulkUpload->file_path;

        DB::beginTransaction();

        try {
            Excel::import(new CepreunuEnrollmentImport, $fullPath);
            $writer->save($errorStoragePath);

            $bulkUpload->update([
                'file_path' => $newFilePath,
                'total_data' => $totalRows,
                'total_errors' => 0,
                'state' => 1,
            ]);

            Storage::disk('archivos')->delete($bulkUploadOldPath);

            DB::commit();

        } catch (ValidationException $e) {

            DB::rollback();

            $failures = $e->failures();
            $errors = [];
            foreach ($failures as $failure) {
                $errors[$failure->row()] = 1;
            }

            $cellWidth = 80;

            $sheet->getColumnDimension('AH')->setWidth($cellWidth);
            $sheet->setCellValue('AH1', 'ERRORES DE DATOS');
            $sheet->getStyle('AH1:AH1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            foreach ($failures as $failure) {
                $errorString = $failure->errors()[0];
                $currentCellValue = $sheet->getCell('AH' . $failure->row())->getValue();
                $newCellValue = $currentCellValue === '' || $currentCellValue === null ? $errorString : $currentCellValue . "; " . $errorString;
                $sheet->setCellValue('AH' . $failure->row(), $newCellValue);
                $sheet->getStyle('AH' . $failure->row())->getAlignment()->setWrapText(true);
                $sheet->getStyle('AH' . $failure->row())->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
                $sheet->getStyle('AH' . $failure->row())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            }

            $writer->save($errorStoragePath);

            $bulkUpload->update([
                'file_path' => $newFilePath,
                'total_data' => $totalRows,
                'total_errors' => count($errors),
                'state' => 0,
            ]);

            Storage::disk('archivos')->delete($bulkUploadOldPath);
        }
        
    }
}
