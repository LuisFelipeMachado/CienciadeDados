<?php

namespace App\Http\Controllers;

use App\Models\Patient;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRecords = Patient::count();
        $totalAttributes = 14;
        $withDisease = Patient::where('target', 1)->count();
        $withoutDisease = Patient::where('target', 0)->count();
        $avgAge = round(Patient::avg('age'), 1);
        $maleCount = Patient::where('sex', 1)->count();
        $femaleCount = Patient::where('sex', 0)->count();
        $preview = Patient::take(10)->get();

        return view('dashboard', compact(
            'totalRecords', 'totalAttributes', 'withDisease',
            'withoutDisease', 'avgAge', 'maleCount', 'femaleCount', 'preview'
        ));
    }
}
