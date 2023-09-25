<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;

class AssistControlController extends Controller
{
    public function index(Exam $exam)
    {
        return view('pages.evaluations.assists.index', compact('exam'));
    }
}
