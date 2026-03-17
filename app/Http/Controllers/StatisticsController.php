<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\StatisticsService;

class StatisticsController extends Controller
{
    public function __construct(
        private StatisticsService $stats
    ) {}

    public function atividade3()
    {
        $patients = Patient::all();

        $numericAttributes = ['age', 'trestbps', 'chol', 'thalach', 'oldpeak', 'ca'];
        $categoricAttributes = ['sex', 'cp', 'fbs', 'restecg', 'exang', 'slope', 'thal', 'target'];

        $numericStats = [];
        foreach ($numericAttributes as $attr) {
            $values = $patients->pluck($attr)->toArray();
            $numericStats[$attr] = $this->stats->fullAnalysis($values);
        }

        $categoricStats = [];
        foreach ($categoricAttributes as $attr) {
            $values = $patients->pluck($attr)->toArray();
            $categoricStats[$attr] = $this->stats->countByClass($values);
        }

        $attributeLabels = [
            'age' => 'Idade',
            'trestbps' => 'Pressao Arterial',
            'chol' => 'Colesterol',
            'thalach' => 'Freq. Cardiaca Max.',
            'oldpeak' => 'Depressao ST',
            'ca' => 'Num. Vasos',
            'sex' => 'Sexo',
            'cp' => 'Tipo Dor no Peito',
            'fbs' => 'Acucar Jejum > 120',
            'restecg' => 'ECG Repouso',
            'exang' => 'Angina por Exercicio',
            'slope' => 'Inclinacao ST',
            'thal' => 'Talassemia',
            'target' => 'Diagnostico',
        ];

        return view('atividade3', compact('numericStats', 'categoricStats', 'attributeLabels'));
    }
}
