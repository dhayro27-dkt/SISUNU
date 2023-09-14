<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\CepreunuEnrollment;
use App\Models\Classroom;
use App\Models\Desk;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Floor;
use App\Models\Pavilion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassroomLocationController extends Controller
{

    public function getDataForReports($exam_id)
    {
        $exam = Exam::with('pavilions')->find($exam_id);
        $reports = null;
        if(count($exam->pavilions)){
            $reports = [
                'padron_general' => [
                                        'name' => 'PADRÓN GENERAL',
                                        'url' => '/reports/classroom-locations/' . $exam_id . '/general-registers',
                                    ],
                'lista_asistencia' => [
                                        'name' => 'LISTA DE ASISTENCIA / CALIDAD',
                                        'url' => '/reports/classroom-locations/' . $exam_id . '/assistance-calidad',
                                    ],
                'lista_asistencia_2' => [
                                        'name' => 'LISTA DE ASISTENCIA',
                                        'url' => '/reports/classroom-locations/' . $exam_id . '/assistance',
                                    ],
                'ubicacion_aulas' => [
                                        'name' => 'PADRÓN POR AULAS',
                                        'url' => '/reports/classroom-locations/' . $exam_id . '/classroom-registers',
                                    ],
                'distribucion_aulas' => [
                                        'name' => 'DISTRIBUCIÓN DE EXÁMENES POR AULA Y ÁREA',
                                        'url' => '/reports/classroom-locations/' . $exam_id . '/classroom-distribution',
                                    ],
            ];
        }
        
        return response()->json(['reports' => $reports], 200);
    }

    public function store(Request $request)
    {

        DB::beginTransaction();

        try {
            $exam_id = $request->exam_id;
            $exam = Exam::find($exam_id);

            $classroom_locations = $request->classroom_locations;

            $convocatoryModalityPlaceIds = Exam::findOrFail($exam_id)
                            ->modality_variable_exams()
                            ->pluck('convocatory_modality_place_id')
                            ->toArray();
            
            if($exam->type === 'admission')
            {
                $enrollments = Enrollment::whereHas('person', function ($query) {
                    $query->where('disabling_condition', 1);
                })
                ->where('state', 1)
                ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                ->inRandomOrder()
                ->get()
                ->sortBy(function ($enrollment) {
                    return $enrollment->convocatory_modality_vacancy->career->area_id;
                });
                
                $enrollmentsWithoutDisability = Enrollment::whereHas('person', function ($query) {
                    $query->where('disabling_condition', 0);
                })
                ->where('state', 1)
                ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                ->inRandomOrder()
                ->get()
                ->sortBy(function ($enrollment) {
                    return $enrollment->convocatory_modality_vacancy->career->area_id;
                });
            
            }else if($exam->type === 'cepreunu')
            {
                $enrollments = CepreunuEnrollment::whereHas('person', function ($query) {
                    $query->where('disabling_condition', 1);
                })
                ->where('state', 1)
                ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                ->inRandomOrder()
                ->get()
                ->sortBy(function ($enrollment) {
                    return $enrollment->convocatory_modality_vacancy->career->area_id;
                });
                
                $enrollmentsWithoutDisability = CepreunuEnrollment::whereHas('person', function ($query) {
                    $query->where('disabling_condition', 0);
                })
                ->where('state', 1)
                ->whereIn('convocatory_modality_place_id', $convocatoryModalityPlaceIds)
                ->inRandomOrder()
                ->get()
                ->sortBy(function ($enrollment) {
                    return $enrollment->convocatory_modality_vacancy->career->area_id;
                });
            }
            
            $enrollments = $enrollments->concat($enrollmentsWithoutDisability);
            $enrollmentsArray = $enrollments->toArray();
    
            $createdPavilions = [];
            $pavilionFloors = []; // Almacenar pisos por pabellón

            foreach ($classroom_locations as $location) {

                if (empty($enrollmentsArray)) break; //deteniendo enrollments vacio

                $pavilionName = $location['pavilion'];
                $floorName = $location['floor'];

                // Verificar si el pavilion ya fue creado previamente
                if (!isset($createdPavilions[$pavilionName])) {
                    $pavilion = Pavilion::create(['number' => $pavilionName, 'exam_id' => $exam_id]);
                    $createdPavilions[$pavilionName] = $pavilion->id;
                    $pavilionFloors[$pavilionName] = []; // Inicializar pisos para el pavilion
                }

                // Verificar si el floor ya existe para el pabellón
                if (!in_array($floorName, $pavilionFloors[$pavilionName])) {
                    $floor = Floor::create(['number' => $floorName, 'pavilion_id' => $createdPavilions[$pavilionName]]);
                    $pavilionFloors[$pavilionName][] = $floorName;
                }

                $classroomRange = explode('-', $location['classroom']); // Obtener el rango del aula
                $classroomStart = intval($classroomRange[0]); // Obtener el inicio del rango
                $classroomEnd = intval($classroomRange[1]); // Obtener el final del rango

                for ($classroomNumber = $classroomStart; $classroomNumber <= $classroomEnd; $classroomNumber++) {
                    if (empty($enrollmentsArray)) break; //deteniendo enrollments vacio

                    $classroom = Classroom::create([
                        'floor_id' => $floor->id,
                        'number' => $classroomNumber,
                    ]);

                    $deskCount = intval($location['desk']); // Convertir a entero

                    for ($deskNumber = 1; $deskNumber <= $deskCount; $deskNumber++) {
                        if (!empty($enrollmentsArray)) {
                            $enrollment = array_shift($enrollmentsArray);
                            
                            if($exam->type === 'admission')
                            {
                                $desks = Desk::create([
                                    'classroom_id' => $classroom->id,
                                    'enrollment_id' => $enrollment['id'],
                                    'number' => $deskNumber,
                                ]);
                            }else if($exam->type === 'cepreunu')
                            {
                                $desks = Desk::create([
                                    'classroom_id' => $classroom->id,
                                    'cepreunu_enrollment_id' => $enrollment['id'],
                                    'number' => $deskNumber,
                                ]);
                            }
                        }
                    }
                }
            }
        
            DB::commit();
        
            return response()->json(['message' => 'Se generó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function destroy(Exam $exam)
    {
        DB::beginTransaction();

        try {
            if ($exam) {
                $exam->pavilions()->each(function ($pavilion) {
                    $pavilion->floors()->each(function ($floor) {
                        $floor->classrooms()->each(function ($classroom) {
                            $classroom->desks()->delete();
                            $classroom->delete();
                        });
                        $floor->delete();
                    });
                    $pavilion->delete();
                });
            }

            DB::commit();
        
            return response()->json(['message' => 'Se eliminó con éxito!'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }
}
