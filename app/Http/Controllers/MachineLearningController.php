<?php

namespace App\Http\Controllers;

use App\Models\Patient;

class MachineLearningController extends Controller
{
    public function atividade5()
    {
        $totalRecords = Patient::count();
        $totalAttributes = 14;

        return view('atividade5', compact('totalRecords', 'totalAttributes'));
    }
}
