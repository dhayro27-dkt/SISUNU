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
}
