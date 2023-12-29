<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserStatisticController extends Controller
{
    public function index()
    {
        return view('pages.settings.users.statistics');
    }

    public function getYearsEnrollments()
    {
        $years = Enrollment::where('state', 1)
        ->where('user_id', auth()->id())
        ->whereNull('deleted_at')
        ->selectRaw("YEAR(created_at) as year")
        ->groupBy('year')
        ->orderBy('year', 'DESC')
        ->get();

        $currentYear = now()->year;

        $hasCurrentYear = $years->contains('year', $currentYear);

        if (!$hasCurrentYear) {
            $years->prepend((object)['year' => $currentYear]);
        }

        return response()->json($years, 200);
    }

    public function getStatisticForYear($year)
    {
        DB::statement("SET lc_time_names = 'es_ES'");
        
        $monthTotals = Enrollment::where('state', 1)
        ->where('user_id', auth()->id())
        ->whereNull('deleted_at')
        ->whereYear('created_at', $year)
        ->selectRaw("MONTH(created_at) as month_number, DATE_FORMAT(created_at, '%M') as month, COUNT(*) as total")
        ->groupBy('month_number')
        ->get();

        foreach ($monthTotals as $total) {
            $total->month = ucfirst(strtolower($total->month));
        }

        return response()->json($monthTotals, 200);
    }

    public function statisticsUsers()
    {
        return view('pages.settings.users.records');
    }

    public function gerRecordsUsers($year)
    {
        DB::statement("SET lc_time_names = 'es_ES'");
        
        $monthTotals = Enrollment::join('users', 'enrollments.user_id', '=', 'users.id')
        ->where('enrollments.state', 1)
        ->where('enrollments.user_id', auth()->id())
        ->whereNull('enrollments.deleted_at')
        ->whereYear('enrollments.created_at', $year)
        ->selectRaw("users.id as user_id, users.fullname as fullname, MONTH(enrollments.created_at) as month_number, DATE_FORMAT(enrollments.created_at, '%M') as month, COUNT(*) as total")
        ->groupBy('user_id')
        ->groupBy('fullname')
        ->groupBy('month_number')
        ->get();

        $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        $userData = [];

        foreach ($monthTotals as $entry) {
            $userId = $entry['user_id'];
            $monthIndex = $entry['month_number'] - 1;

            if (!isset($userData[$userId])) {
                $userData[$userId] = [
                    'name' => ucwords(strtolower($entry['fullname'])),
                    'data' => array_fill(0, 12, 0),
                ];
            }

            $userData[$userId]['data'][$monthIndex] = $entry['total'];
        }

        $series = array_values($userData);

        return response()->json([
            'categories' => $months,
            'series' => $series
        ], 200);
    }
}
