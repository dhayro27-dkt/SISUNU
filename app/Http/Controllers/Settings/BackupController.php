<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Config;
use ZipArchive;

class BackupController extends Controller
{
    public function index()
    {
        return view('pages.settings.backups.index');
    }

    public function getAllData()
    {
        $disk = Storage::disk(config('project.backup.disk'));
        $files = $disk->files();
        $backups = [];
        foreach($files as $k => $f){
            if(substr($f, -4) == '.zip' && $disk->exists($f)){

                $fullname = explode('_', $f);
                $filename = $fullname[1];
                $typeBackup = $this->getFileType($fullname[0]);

                $backups[] = [
                    'file_path' => $f,
                    'fullname' => $f,
                    'file_name' => $filename,
                    'file_type' => $typeBackup,
                    'file_size' => $this->human_filesize($disk->size($f)),
                    'last_modified' => $this->getDate($disk->lastModified($f)),
                    'full_date' => $disk->lastModified($f)
                ];
            }
        }

        usort($backups, function($a, $b) {
            return $b['full_date'] - $a['full_date'];  // De más reciente a más antigua
        });

        // Paginación manual
        $perPage = 15;
        $currentPage = request()->get('page', 1);
        $start = ($currentPage - 1) * $perPage;
        $pagedBackups = array_slice($backups, $start, $perPage);

        // Calcular `from` y `to`
        $total = count($backups);
        $from = $total > 0 ? $start + 1 : 0;
        $to = min($start + $perPage, $total);

        // Obtener la URL base sin el parámetro de página
        $path = request()->url();

        // Retornar los backups con el número total de elementos
        return response()->json([
            'data' => $pagedBackups,
            'current_page' => $currentPage,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'from' => $from,
            'to' => $to,
            'path' => $path,
        ]);
    }

    public function getFileType($backup)
    {
        if($backup === 'D') return 'Base de datos';
        if($backup === 'F') return 'Archivos';
        if($backup === 'DF') return 'Base de datos y Archivos';
    }

    public function getDiskCapacity()
    {
        $disk = Storage::disk(config('project.backup.disk'));
        $backupPath = $disk->path('/'); // Ruta base del disco de backup
        
        $totalSpace = disk_total_space($backupPath);  // Capacidad total en bytes
        $freeSpace = disk_free_space($backupPath);    // Espacio libre en bytes

        return response()->json([
            'total_space' => $this->human_filesize($totalSpace),
            'free_space' => $this->human_filesize($freeSpace),
            'used_space' => $this->human_filesize($totalSpace - $freeSpace),
            'total_space_value' => $totalSpace,
            'free_space_value' => $freeSpace 
        ]);
    }

    public function getBackupSize()
    {
        $totalSize = 0;
        $files = Storage::disk('archivos')->allFiles(); // Usa el disk 'archivos'

        foreach ($files as $file) {
            $totalSize += Storage::disk('archivos')->size($file); // Obtiene el tamaño de cada archivo
        }

        $databaseSize = $this->getDatabaseSize();

        // Tamaño total en GB
        $totalSizeDBGB = $this->human_filesize($databaseSize);
        $totalSizeFileGB = $this->human_filesize($totalSize);
        $totalSizeFileDBGB = $this->human_filesize($totalSize + $databaseSize);

        return response()->json([
            'db_size' => $totalSizeDBGB,
            'file_size' => $totalSizeFileGB,
            'dbFile_size' => $totalSizeFileDBGB
        ], 200);
    }

    function getDatabaseSize()
    {
        $databaseName = env('DB_DATABASE');
        $query = "
            SELECT SUM(data_length + index_length) AS size
            FROM information_schema.TABLES
            WHERE table_schema = ?
        ";
        
        $sizeInBytes = DB::select($query, [$databaseName])[0]->size ?? 0;
        return $sizeInBytes;
    }

    public function store(Request $request)
    {
        ini_set('max_execution_time', 10000);

        try {
            $backup = $request->backup;
            $date = now()->format('Y-m-d-H-i-s');
            $filesFolder = storage_path('app/archivos');

            // Ejecutar los casos de backup según la opción seleccionada
            switch ($backup) {
                case 1: // Solo base de datos en un ZIP

                    $zipFileName = "D_{$date}.zip";
                    $zipFilePath = Storage::disk('backup_local')->path($zipFileName);
                    $databaseFileName = "backup_database_{$date}.sql";
                    $this->backupDatabase($databaseFileName);
                    $this->createZip($zipFilePath, null, Storage::disk('backup_local')->path($databaseFileName));
                    Storage::disk('backup_local')->delete($databaseFileName); // Eliminar archivo temporal
                    break;

                case 2: // Solo archivos en un ZIP
                    $zipFileName = "F_{$date}.zip";
                    $zipFilePath = Storage::disk('backup_local')->path($zipFileName);
                    $this->createZip($zipFilePath, $filesFolder);
                    break;

                case 0: // Base de datos y archivos en un solo ZIP
                    $zipFileName = "DF_{$date}.zip";
                    $zipFilePath = Storage::disk('backup_local')->path($zipFileName);
                    $databaseFileName = "backup_database_{$date}.sql";
                    $this->backupDatabase($databaseFileName);
                    $this->createZip($zipFilePath, $filesFolder, Storage::disk('backup_local')->path($databaseFileName));
                    Storage::disk('backup_local')->delete($databaseFileName); // Eliminar archivo temporal
                    break;

                default:
                    return response()->json(['message' => 'Opción de backup no válida.'], 400);
            }

            return response()->json(['message' => 'El backup se realizó con éxito!', 'zip_file' => $zipFilePath], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    protected function backupDatabase($databaseFileName)
    {
        // Guardar el archivo SQL en el disco 'backup_local'
        $databasePath = Storage::disk('backup_local')->path($databaseFileName);
        $dbConfig = config('database.connections.mysql');
        
        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            $dbConfig['username'],
            $dbConfig['password'],
            $dbConfig['host'],
            $dbConfig['database'],
            $databasePath
        );

        system($command);
    }

    protected function createZip($zipFilePath, $filesFolder = null, $databaseFilePath = null)
    {
        $zip = new ZipArchive;

        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            // Agregar archivos de la carpeta especificada
            if ($filesFolder && is_dir($filesFolder)) {
                $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($filesFolder));
                foreach ($files as $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $relativePath = 'archivos/' . substr($filePath, strlen($filesFolder) + 1);
                        $zip->addFile($filePath, $relativePath);
                    }
                }
            }

            // Agregar base de datos si se proporcionó
            if ($databaseFilePath && file_exists($databaseFilePath)) {
                $zip->addFile($databaseFilePath, basename($databaseFilePath));
            }

            $zip->close();
        }
    }

    public function download($file_name){
        $file = $file_name;
        $disk = Storage::disk(config('project.backup.disk'));

        if ($disk->exists($file)) {
            $mimeType = $disk->mimeType($file); // Obtener el tipo MIME
            $stream = $disk->readStream($file);

            return Response::stream(function () use ($stream) {
                fpassthru($stream);
                fclose($stream); // Cerrar el stream después de su uso
            }, 200, [
                "Content-Type" => $mimeType,
                "Content-Length" => $disk->size($file),
                "Content-Disposition" => "attachment; filename=\"" . basename($file) . "\"",
            ]);
        } else {
            abort(404, "The backup file doesn't exist");
        }
    }

    public function destroy(Request $request){
        $file_name = $request->file_name;
        $disk = Storage::disk(config('project.backup.disk'));
        if($disk->exists($file_name)){
            $disk->delete($file_name);
            return response()->json(['message' => 'Se eliminó con éxito!'], 200);
        }else{
            abort(404, "The backup file doesn't exist.");
        }
    }



    /* Create function date modify */
    function getDate($date_modify){
        return Carbon::createFromTimestamp($date_modify)->formatLocalized('%d/%m/%Y %H:%Mh');
    }
    /* Create Function to get size into bytes kb mb gb ... */
    function human_filesize($bytes, $decimals = 2){
        if($bytes < 1024) return $bytes . 'B';

        $factor = floor(log($bytes, 1024));

        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)).['B', 'KB', 'MB', 'GB', 'TB', 'PB'][$factor];
    }

}