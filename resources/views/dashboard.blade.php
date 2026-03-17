@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2 class="page-title">Dashboard</h2>
<p class="page-subtitle">Visao geral do dataset Heart Disease</p>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card text-center">
            <div class="stat-value">{{ $totalRecords }}</div>
            <div class="stat-label">Total de Registros</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-center">
            <div class="stat-value">{{ $totalAttributes }}</div>
            <div class="stat-label">Atributos</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-center">
            <div class="stat-value text-danger">{{ $withDisease }}</div>
            <div class="stat-label">Com Doenca Cardiaca</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-center">
            <div class="stat-value text-success">{{ $withoutDisease }}</div>
            <div class="stat-label">Sem Doenca Cardiaca</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card text-center">
            <div class="stat-value">{{ $avgAge }}</div>
            <div class="stat-label">Idade Media</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-center">
            <div class="stat-value">{{ $maleCount }}</div>
            <div class="stat-label">Pacientes Masculinos</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-center">
            <div class="stat-value">{{ $femaleCount }}</div>
            <div class="stat-label">Pacientes Femininos</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-table"></i> Preview dos Dados (10 primeiros registros)</h5>
        <div class="table-responsive">
            <table class="table table-sm table-striped">
                <thead>
                    <tr>
                        <th>ID</th><th>Idade</th><th>Sexo</th><th>Dor Peito</th>
                        <th>Pressao</th><th>Colesterol</th><th>Acucar</th>
                        <th>ECG</th><th>FC Max</th><th>Angina</th>
                        <th>Oldpeak</th><th>Slope</th><th>CA</th><th>Thal</th><th>Target</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($preview as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->age }}</td>
                        <td>{{ $p->sex_label }}</td>
                        <td>{{ $p->cp }}</td>
                        <td>{{ $p->trestbps }}</td>
                        <td>{{ $p->chol }}</td>
                        <td>{{ $p->fbs }}</td>
                        <td>{{ $p->restecg }}</td>
                        <td>{{ $p->thalach }}</td>
                        <td>{{ $p->exang }}</td>
                        <td>{{ $p->oldpeak }}</td>
                        <td>{{ $p->slope }}</td>
                        <td>{{ $p->ca }}</td>
                        <td>{{ $p->thal }}</td>
                        <td>
                            <span class="badge {{ $p->target === 1 ? 'bg-danger' : 'bg-success' }}">
                                {{ $p->target_label }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
