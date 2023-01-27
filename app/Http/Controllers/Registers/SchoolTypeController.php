<?php

namespace App\Http\Controllers\Registers;

use App\Http\Controllers\Controller;
use App\Models\SchoolType;
use Illuminate\Http\Request;

class SchoolTypeController extends Controller
{
    public function allData()
    {
        $types = SchoolType::where('state', 1)->get();
        return response()->json($types);
    }
}
