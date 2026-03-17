<?php

namespace App\Http\Controllers;

use App\Models\Patient;

class DiagnosticController extends Controller
{
    public function atividade6()
    {
        $totalRecords = Patient::count();
        $withDisease = Patient::where('target', 1)->count();
        $withoutDisease = Patient::where('target', 0)->count();

        return view('atividade6', compact('totalRecords', 'withDisease', 'withoutDisease'));
    }
}
