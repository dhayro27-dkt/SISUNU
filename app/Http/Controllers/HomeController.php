<?php

namespace App\Http\Controllers;

use App\Models\Convocatory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $convocatory = Convocatory::select('id', 'name', 'process_id')
                                    ->with([
                                        'process' => function ($query) {
                                            $query->select('id', 'name');
                                        }
                                    ])
                                    ->withExists('simulacrums')
                                    ->orderBy('id', 'desc')
                                    ->first();

        if(!$convocatory) $convocatory = null;

        return view('pages.dashboard.index', compact('convocatory'));
    }
}
