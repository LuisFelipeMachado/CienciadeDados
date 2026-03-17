<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'age', 'sex', 'cp', 'trestbps', 'chol', 'fbs',
        'restecg', 'thalach', 'exang', 'oldpeak', 'slope',
        'ca', 'thal', 'target',
    ];

    protected $casts = [
        'age' => 'integer',
        'sex' => 'integer',
        'cp' => 'integer',
        'trestbps' => 'integer',
        'chol' => 'integer',
        'fbs' => 'integer',
        'restecg' => 'integer',
        'thalach' => 'integer',
        'exang' => 'integer',
        'oldpeak' => 'float',
        'slope' => 'integer',
        'ca' => 'integer',
        'thal' => 'integer',
        'target' => 'integer',
    ];

    public function getSexLabelAttribute(): string
    {
        return $this->sex === 1 ? 'Masculino' : 'Feminino';
    }

    public function getTargetLabelAttribute(): string
    {
        return $this->target === 1 ? 'Com doenca' : 'Sem doenca';
    }

    public function getCpLabelAttribute(): string
    {
        return match ($this->cp) {
            0 => 'Angina Tipica',
            1 => 'Angina Atipica',
            2 => 'Dor Nao-Anginosa',
            3 => 'Assintomatico',
            default => 'Desconhecido',
        };
    }
}
