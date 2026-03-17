<?php

namespace App\Http\Controllers;

use App\Models\Patient;

class DataController extends Controller
{
    public function atividade1()
    {
        $totalRecords = Patient::count();
        $totalAttributes = 14;

        return view('atividade1', compact('totalRecords', 'totalAttributes'));
    }

    public function atividade2()
    {
        $patients = Patient::all();

        $attributes = [
            'age' => ['nome' => 'Idade', 'tipo' => 'Numerico Discreto', 'descricao' => 'Idade do paciente em anos'],
            'sex' => ['nome' => 'Sexo', 'tipo' => 'Categorico Binario', 'descricao' => '1 = Masculino, 0 = Feminino'],
            'cp' => ['nome' => 'Tipo de Dor no Peito', 'tipo' => 'Categorico Nominal', 'descricao' => '0=Angina Tipica, 1=Atipica, 2=Nao-Anginosa, 3=Assintomatico'],
            'trestbps' => ['nome' => 'Pressao Arterial em Repouso', 'tipo' => 'Numerico Continuo', 'descricao' => 'Pressao arterial em repouso (mm Hg)'],
            'chol' => ['nome' => 'Colesterol Serico', 'tipo' => 'Numerico Continuo', 'descricao' => 'Colesterol serico em mg/dl'],
            'fbs' => ['nome' => 'Acucar no Sangue em Jejum', 'tipo' => 'Categorico Binario', 'descricao' => '1 = acucar > 120 mg/dl, 0 = caso contrario'],
            'restecg' => ['nome' => 'ECG em Repouso', 'tipo' => 'Categorico Nominal', 'descricao' => '0=Normal, 1=Anormalidade ST-T, 2=Hipertrofia ventricular esquerda'],
            'thalach' => ['nome' => 'Freq. Cardiaca Maxima', 'tipo' => 'Numerico Continuo', 'descricao' => 'Frequencia cardiaca maxima alcancada'],
            'exang' => ['nome' => 'Angina Induzida por Exercicio', 'tipo' => 'Categorico Binario', 'descricao' => '1 = sim, 0 = nao'],
            'oldpeak' => ['nome' => 'Depressao ST', 'tipo' => 'Numerico Continuo', 'descricao' => 'Depressao ST induzida por exercicio relativo ao repouso'],
            'slope' => ['nome' => 'Inclinacao do Segmento ST', 'tipo' => 'Categorico Ordinal', 'descricao' => '0=Descendente, 1=Plano, 2=Ascendente'],
            'ca' => ['nome' => 'Vasos Coloridos por Fluoroscopia', 'tipo' => 'Numerico Discreto', 'descricao' => 'Numero de vasos principais (0-3)'],
            'thal' => ['nome' => 'Talassemia', 'tipo' => 'Categorico Nominal', 'descricao' => '0=Normal, 1=Defeito fixo, 2=Defeito reversivel, 3=Defeito reversivel'],
            'target' => ['nome' => 'Diagnostico', 'tipo' => 'Categorico Binario', 'descricao' => '1 = doenca cardiaca, 0 = sem doenca'],
        ];

        $distributions = [];
        foreach (array_keys($attributes) as $attr) {
            $values = $patients->pluck($attr)->toArray();
            $distributions[$attr] = [
                'unique' => count(array_unique($values)),
                'min' => min($values),
                'max' => max($values),
                'missing' => count(array_filter($values, fn($v) => $v === null || $v === '')),
            ];
        }

        return view('atividade2', compact('attributes', 'distributions', 'patients'));
    }
}
