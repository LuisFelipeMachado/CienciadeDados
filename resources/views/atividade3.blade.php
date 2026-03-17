@extends('layouts.app')

@section('title', 'Atividade 3 - Estatistica')

@section('content')
<h2 class="page-title">Atividade 3 - Analise Exploratoria: Estatistica</h2>
<p class="page-subtitle">Medidas de posicao, dispersao e deteccao de outliers</p>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-calculator"></i> 3.1 Medidas Estatisticas - Atributos Numericos</h5>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Atributo</th>
                        <th>N</th>
                        <th>Media</th>
                        <th>Mediana</th>
                        <th>Moda</th>
                        <th>Desvio Padrao</th>
                        <th>Variancia</th>
                        <th>Min</th>
                        <th>Max</th>
                        <th>Q1</th>
                        <th>Q2</th>
                        <th>Q3</th>
                        <th>IQR</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($numericStats as $attr => $stats)
                    <tr>
                        <td><strong>{{ $attributeLabels[$attr] }}</strong></td>
                        <td>{{ $stats['count'] }}</td>
                        <td>{{ $stats['mean'] }}</td>
                        <td>{{ $stats['median'] }}</td>
                        <td>{{ $stats['mode'] }}</td>
                        <td>{{ $stats['std_dev'] }}</td>
                        <td>{{ $stats['variance'] }}</td>
                        <td>{{ $stats['min'] }}</td>
                        <td>{{ $stats['max'] }}</td>
                        <td>{{ $stats['quartiles']['Q1'] }}</td>
                        <td>{{ $stats['quartiles']['Q2'] }}</td>
                        <td>{{ $stats['quartiles']['Q3'] }}</td>
                        <td>{{ $stats['iqr'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-pie-chart"></i> 3.1 Contagem por Classe - Atributos Categoricos</h5>
        <hr>
        <div class="row g-4">
            @foreach($categoricStats as $attr => $counts)
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $attributeLabels[$attr] }}</h6>
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Valor</th><th>Contagem</th><th>%</th></tr></thead>
                            <tbody>
                                @php $total = array_sum($counts); @endphp
                                @foreach($counts as $value => $count)
                                <tr>
                                    <td>{{ $value }}</td>
                                    <td>{{ $count }}</td>
                                    <td>{{ round($count / $total * 100, 1) }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-exclamation-triangle"></i> 3.2 Deteccao de Outliers (Metodo IQR)</h5>
        <hr>
        <div class="row g-4">
            @foreach($numericStats as $attr => $stats)
            <div class="col-md-6">
                <div class="card {{ $stats['outliers']['count'] > 0 ? 'border-warning' : 'border-success' }}">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $attributeLabels[$attr] }}</h6>
                        <p class="mb-1">
                            <small>Limite inferior: <strong>{{ $stats['outliers']['lower_bound'] }}</strong> |
                            Limite superior: <strong>{{ $stats['outliers']['upper_bound'] }}</strong></small>
                        </p>
                        @if($stats['outliers']['count'] > 0)
                            <span class="badge bg-warning text-dark">
                                {{ $stats['outliers']['count'] }} outlier(s) detectado(s)
                            </span>
                        @else
                            <span class="badge bg-success">Nenhum outlier detectado</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-chat-text"></i> Interpretacao dos Resultados</h5>
        <hr>
        <p><strong>Idade:</strong> Os pacientes possuem idade media em torno de 54 anos, com distribuicao relativamente simetrica (mediana proxima da media). A maioria dos pacientes tem entre 47 e 61 anos (intervalo interquartil).</p>
        <p><strong>Pressao Arterial (trestbps):</strong> A pressao arterial em repouso apresenta media em torno de 131 mmHg, indicando que muitos pacientes estao no limiar da hipertensao. Valores outliers superiores podem indicar pacientes com hipertensao severa.</p>
        <p><strong>Colesterol (chol):</strong> O colesterol serico medio esta em torno de 246 mg/dl, acima do nivel desejavel (< 200 mg/dl). A alta variabilidade (desvio padrao elevado) indica grande dispersao nos valores.</p>
        <p><strong>Frequencia Cardiaca Maxima (thalach):</strong> A media de frequencia cardiaca maxima e de aproximadamente 149 bpm, com boa variabilidade entre os pacientes.</p>
        <p><strong>Depressao ST (oldpeak):</strong> Este atributo apresenta distribuicao assimetrica positiva, com mediana menor que a media, indicando que a maioria dos pacientes tem valores baixos de depressao ST.</p>
    </div>
</div>
@endsection
