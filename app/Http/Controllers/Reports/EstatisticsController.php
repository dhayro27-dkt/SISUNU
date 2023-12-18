<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Modality;
use App\Models\PaymentType;
use App\Models\Place;
use App\Models\SimulacrumEnrollment;
use App\Models\SimulacrumPlace;
use Illuminate\Support\Facades\DB;

class EstatisticsController extends Controller
{
    public function postulantsByModalities($convocatory_id)
    {
        $modalitiesWithTotal = $this->calculateModalitiesWithTotal($convocatory_id);

        $modalitiesWithTotal->transform(function ($item) {
            $item->goal_total = intval($item->goal_total);

            $item->percentage = 0;

            if ($item->goal_total > 0) {
                $item->percentage = intval($item->total) / $item->goal_total * 100;
            } else {
                // Manejo cuando la meta es cero
                $item->state = 'Meta cero';
                $item->color = 'bg-gray'; // Color específico para meta cero
                $item->progressbar = 'bg-gray-light';
                // Opcional: asignar un valor predeterminado para el porcentaje
                $item->percentage = '-'; // Puedes utilizar cualquier valor que indique "meta cero"
                return $item;
            }

            $item->percentage = floatval($this->formatPercentage($item->percentage));

            // Definir el rango de colores
            if ($item->percentage >= 100) {
                $item->state = 'Meta cumplida (100% o más)';
                $item->color = 'bg-success'; // Meta cumplida (100% o más)
                $item->progressbar = 'bg-success-light';
            } elseif ($item->percentage >= 75) {
                $item->state = 'Cerca de alcanzar la meta (75% o más)';
                $item->color = 'bg-warning'; // Cerca de alcanzar la meta (75% o más)
                $item->progressbar = 'bg-warning-light';
            } else {
                $item->state = 'Por debajo de la meta (menos de 75%)';
                $item->color = 'bg-danger'; // Por debajo de la meta (menos de 75%)
                $item->progressbar = 'bg-danger-light';
            }

            return $item;
        });

        return response()->json($modalitiesWithTotal, 200);
    }

    private function calculateModalitiesWithTotal($convocatory_id)
    {
        return Modality::select('modalities.name AS modality', 'modalities.abbreviature', DB::raw('COUNT(enrollments.id) AS total'), 'subquery.goal AS goal_total')
            ->join('convocatory_modalities', 'modalities.id', '=', 'convocatory_modalities.modality_id')
            ->join('enrollments', 'convocatory_modalities.id', '=', 'enrollments.convocatory_modality_id')
            ->join(DB::raw('(SELECT modality_id, SUM(goal) AS goal FROM convocatory_modalities GROUP BY modality_id) AS subquery'), 'modalities.id', '=', 'subquery.modality_id')
            ->where('convocatory_modalities.convocatory_id', $convocatory_id)
            ->where('enrollments.state', 1)
            ->whereNull('enrollments.deleted_at')
            ->groupBy('modalities.id', 'modalities.name', 'modalities.abbreviature', 'goal_total')
            ->get();
    }

    private function formatPercentage($percentage)
    {
        return number_format($percentage, 2, '.', ''); // Formatear el porcentaje con 2 decimales y eliminar el separador de miles
    }

    public function postulantsByMonth($convocatory_id)
    {
        DB::statement("SET lc_time_names = 'es_ES'");
        
        $monthTotals = Enrollment::join('convocatory_modalities', 'enrollments.convocatory_modality_id', '=', 'convocatory_modalities.id')
        ->where('convocatory_modalities.convocatory_id', $convocatory_id)
        ->where('enrollments.state', 1)
        ->whereNull('enrollments.deleted_at')
        ->selectRaw("MONTH(enrollments.created_at) as month_number, DATE_FORMAT(enrollments.created_at, '%M') as month, COUNT(*) as total")
        ->groupBy('month_number')
        ->get();

        foreach ($monthTotals as $total) {
            $total->month = ucfirst(strtolower($total->month));
        }

        return response()->json($monthTotals, 200);
    }

    public function postulantsByExamPlace($convocatory_id)
    {
        $placesWithTotalEnrollments = Place::whereRelation('convocatory_modality_places.convocatory_modality', 'convocatory_id', $convocatory_id)
                                            ->withCount(['convocatory_modality_places as total_enrollments' => function ($query) {
                                                $query->withCount('enrollments');
                                            }])->get();
        

        return response()->json($placesWithTotalEnrollments, 200);
    }

    public function postulantsByPaymentTypes($convocatory_id, $type)
    {
        $paymentTypesWithTotalDeposits = PaymentType::with(['enrollments' => function ($query) use ($convocatory_id, $type) {
            $query->whereRelation('convocatory_modality', 'convocatory_id', $convocatory_id)
                ->whereRelation('deposits.payment_concept', 'type', $type)
                ->withSum([
                    'deposits' => function ($query) use ($type) {
                        $query->whereRelation('payment_concept', 'type', $type);
                    }
                ], 'amount_deposited');
        }])
        ->whereRelation('enrollments.deposits.payment_concept', 'type', $type)
        ->get();
        
        $resultCollection = collect();

        foreach ($paymentTypesWithTotalDeposits as $paymentType) {
            $totalDeposits = $paymentType->enrollments->sum('deposits_sum_amount_deposited');
            
            $resultCollection->push([
                'payment_type' => $paymentType->name,
                'total_deposits' => $totalDeposits,
            ]);
        }

        return response()->json($resultCollection, 200);
    }

    public function participantsByExamPlaces($convocatory_id)
    {
        $simulacrumEnrollmentsByPlace = SimulacrumPlace::withCount('simulacrum_enrollments')
        ->whereRelation('simulacrum', 'convocatory_id', $convocatory_id)
        ->with('exam_place:id,name')
        ->get();

        $placesWithEnrollmentTotalsCollection = collect();

        foreach ($simulacrumEnrollmentsByPlace as $simulacrumPlace) {
            $placeName = $simulacrumPlace->exam_place->name;
            $enrollmentCount = $simulacrumPlace->simulacrum_enrollments_count;
        
            $placesWithEnrollmentTotalsCollection[] = [
                'place' => $placeName,
                'enrollmentTotal' => $enrollmentCount,
            ];
        }

        return response()->json($placesWithEnrollmentTotalsCollection, 200);
    }

    public function participantsByMonth($convocatory_id)
    {
        DB::statement("SET lc_time_names = 'es_ES'");

        $monthTotals = SimulacrumEnrollment::selectRaw("MONTH(created_at) as month_number, DATE_FORMAT(created_at, '%M') as month, COUNT(*) as total")
        ->whereRelation('simulacrum_place.simulacrum', 'convocatory_id', $convocatory_id)
        ->where('state', 1)
        ->whereNull('deleted_at')
        ->groupByRaw('month_number')
        ->get();

        foreach ($monthTotals as $total) {
            $total->month = ucfirst(strtolower($total->month));
        }

        return response()->json($monthTotals, 200);
    }

    public function participantDepositsByExamPlaces($convocatory_id, $type)
    {
        $placesWithDepositTotal = Place::with([
                                        'simulacrum_places' => function ($query) use ($convocatory_id) {
                                            $query->whereRelation('simulacrum', 'convocatory_id', $convocatory_id);
                                        },
                                        'simulacrum_places.simulacrum_enrollments.deposits' => function ($query) use ($type) {
                                            $query->whereRelation('payment_concept', 'type', $type);
                                        }])
                                        ->whereRelation('simulacrum_places.simulacrum', 'convocatory_id', $convocatory_id)
                                        ->whereRelation('simulacrum_places.simulacrum_enrollments', 'deleted_at', NULL)
                                        ->whereRelation('simulacrum_places.simulacrum_enrollments.deposits', 'deleted_at', NULL)
                                        ->get();
        
        $result = $placesWithDepositTotal->map(function ($place) {
            $depositTotal = $place->simulacrum_places->flatMap->simulacrum_enrollments->flatMap->deposits->sum('amount_deposited');
        
            return [
                'place' => $place->name,
                'deposit_total' => $depositTotal,
            ];
        });

        return response()->json($result, 200);
    }
}
