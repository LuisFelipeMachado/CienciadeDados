<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\StatisticsService;

class ChartsController extends Controller
{
    public function __construct(
        private StatisticsService $stats
    ) {}

    public function atividade4()
    {
        $patients = Patient::all();

        // Age - Histograma
        $ageValues = $patients->pluck('age')->toArray();
        $ageDistribution = $this->stats->frequencyDistribution($ageValues, 8);

        // Cholesterol - Histograma
        $cholValues = $patients->pluck('chol')->toArray();
        $cholDistribution = $this->stats->frequencyDistribution($cholValues, 8);

        // Trestbps - Histograma
        $bpValues = $patients->pluck('trestbps')->toArray();
        $bpDistribution = $this->stats->frequencyDistribution($bpValues, 8);

        // Target - Pizza
        $targetCounts = $this->stats->countByClass($patients->pluck('target')->toArray());

        // Sex - Barras
        $sexCounts = $this->stats->countByClass($patients->pluck('sex')->toArray());

        // CP - Barras
        $cpCounts = $this->stats->countByClass($patients->pluck('cp')->toArray());

        // Thalach - Histograma
        $thalachValues = $patients->pluck('thalach')->toArray();
        $thalachDistribution = $this->stats->frequencyDistribution($thalachValues, 8);

        // Age vs Chol scatter data
        $scatterData = $patients->map(fn($p) => ['x' => $p->age, 'y' => $p->chol])->toArray();

        // Age by target
        $ageByTarget = [
            'com_doenca' => $patients->where('target', 1)->pluck('age')->toArray(),
            'sem_doenca' => $patients->where('target', 0)->pluck('age')->toArray(),
        ];
        $ageByTargetDist = [
            'com_doenca' => $this->stats->frequencyDistribution($ageByTarget['com_doenca'], 8),
            'sem_doenca' => $this->stats->frequencyDistribution($ageByTarget['sem_doenca'], 8),
        ];

        return view('atividade4', compact(
            'ageDistribution', 'cholDistribution', 'bpDistribution',
            'targetCounts', 'sexCounts', 'cpCounts',
            'thalachDistribution', 'scatterData', 'ageByTargetDist'
        ));
    }
}
