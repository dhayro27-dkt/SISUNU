<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExamSettingsController extends Controller
{
    public function settings(){
        return view('pages.evaluation.index');
    }
}
