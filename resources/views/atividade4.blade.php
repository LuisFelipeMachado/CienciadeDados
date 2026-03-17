@extends('layouts.app')

@section('title', 'Atividade 4 - Graficos')

@section('content')
<h2 class="page-title">Atividade 4 - Analise Exploratoria: Graficos</h2>
<p class="page-subtitle">Visualizacoes graficas para os principais atributos do dataset</p>

{{-- Atributo 1: Age --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Idade - Histograma (Distribuicao de Frequencia)</h6>
                <canvas id="ageHistogram"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Idade - Distribuicao por Diagnostico</h6>
                <canvas id="ageByTarget"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Atributo 2: Cholesterol --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Colesterol - Histograma</h6>
                <canvas id="cholHistogram"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Idade vs Colesterol - Dispersao</h6>
                <canvas id="scatterAgeChol"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Atributo 3: Blood Pressure --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Pressao Arterial - Histograma</h6>
                <canvas id="bpHistogram"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Freq. Cardiaca Maxima - Histograma</h6>
                <canvas id="thalachHistogram"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Atributo 4: Target --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Diagnostico (Target) - Grafico de Pizza</h6>
                <canvas id="targetPie"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Diagnostico (Target) - Grafico de Barras</h6>
                <canvas id="targetBar"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Atributo 5: Sex e CP --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Sexo - Grafico de Pizza</h6>
                <canvas id="sexPie"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Tipo de Dor no Peito - Grafico de Barras</h6>
                <canvas id="cpBar"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-chat-text"></i> Analise dos Graficos</h5>
        <hr>
        <p><strong>Idade:</strong> A distribuicao da idade segue aproximadamente uma curva normal, com concentracao entre 45 e 65 anos. Pacientes com doenca cardiaca tendem a ser ligeiramente mais jovens que aqueles sem doenca neste dataset.</p>
        <p><strong>Colesterol:</strong> O colesterol apresenta distribuicao aproximadamente normal com leve assimetria positiva. Valores extremos (> 400 mg/dl) sao raros e podem representar outliers clinicamente significativos.</p>
        <p><strong>Pressao Arterial:</strong> A pressao arterial em repouso concentra-se entre 120 e 150 mmHg, com a maioria dos pacientes na faixa de pre-hipertensao ou hipertensao estagio 1.</p>
        <p><strong>Diagnostico:</strong> O dataset apresenta uma distribuicao relativamente equilibrada entre pacientes com e sem doenca cardiaca, o que e favoravel para a aplicacao de metodos de aprendizado de maquina.</p>
        <p><strong>Sexo:</strong> Ha predominancia de pacientes do sexo masculino no dataset, o que reflete a maior prevalencia de doencas cardiacas em homens.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
const colors = {
    blue: 'rgba(49, 130, 206, 0.7)',
    red: 'rgba(229, 62, 62, 0.7)',
    green: 'rgba(56, 161, 105, 0.7)',
    purple: 'rgba(128, 90, 213, 0.7)',
    orange: 'rgba(237, 137, 54, 0.7)',
    teal: 'rgba(56, 178, 172, 0.7)',
    yellow: 'rgba(236, 201, 75, 0.7)',
    pink: 'rgba(237, 100, 166, 0.7)',
};

// Age Histogram
new Chart(document.getElementById('ageHistogram'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($ageDistribution, 'label')) !!},
        datasets: [{
            label: 'Frequencia',
            data: {!! json_encode(array_column($ageDistribution, 'count')) !!},
            backgroundColor: colors.blue,
            borderColor: 'rgba(49, 130, 206, 1)',
            borderWidth: 1
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false }}, scales: { y: { beginAtZero: true, title: { display: true, text: 'Frequencia' }}, x: { title: { display: true, text: 'Faixa Etaria' }}}}
});

// Age by Target
new Chart(document.getElementById('ageByTarget'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($ageByTargetDist['com_doenca'], 'label')) !!},
        datasets: [{
            label: 'Com Doenca',
            data: {!! json_encode(array_column($ageByTargetDist['com_doenca'], 'count')) !!},
            backgroundColor: colors.red
        }, {
            label: 'Sem Doenca',
            data: {!! json_encode(array_column($ageByTargetDist['sem_doenca'], 'count')) !!},
            backgroundColor: colors.green
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true, title: { display: true, text: 'Frequencia' }}}}
});

// Cholesterol Histogram
new Chart(document.getElementById('cholHistogram'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($cholDistribution, 'label')) !!},
        datasets: [{
            label: 'Frequencia',
            data: {!! json_encode(array_column($cholDistribution, 'count')) !!},
            backgroundColor: colors.purple,
            borderColor: 'rgba(128, 90, 213, 1)',
            borderWidth: 1
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false }}, scales: { y: { beginAtZero: true, title: { display: true, text: 'Frequencia' }}, x: { title: { display: true, text: 'Colesterol (mg/dl)' }}}}
});

// Scatter Age vs Chol
new Chart(document.getElementById('scatterAgeChol'), {
    type: 'scatter',
    data: {
        datasets: [{
            label: 'Idade vs Colesterol',
            data: {!! json_encode($scatterData) !!},
            backgroundColor: colors.teal,
            pointRadius: 3
        }]
    },
    options: { responsive: true, scales: { x: { title: { display: true, text: 'Idade' }}, y: { title: { display: true, text: 'Colesterol (mg/dl)' }}}}
});

// BP Histogram
new Chart(document.getElementById('bpHistogram'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($bpDistribution, 'label')) !!},
        datasets: [{
            label: 'Frequencia',
            data: {!! json_encode(array_column($bpDistribution, 'count')) !!},
            backgroundColor: colors.orange,
            borderColor: 'rgba(237, 137, 54, 1)',
            borderWidth: 1
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false }}, scales: { y: { beginAtZero: true }}}
});

// Thalach Histogram
new Chart(document.getElementById('thalachHistogram'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($thalachDistribution, 'label')) !!},
        datasets: [{
            label: 'Frequencia',
            data: {!! json_encode(array_column($thalachDistribution, 'count')) !!},
            backgroundColor: colors.teal,
            borderColor: 'rgba(56, 178, 172, 1)',
            borderWidth: 1
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false }}, scales: { y: { beginAtZero: true }}}
});

// Target Pie
new Chart(document.getElementById('targetPie'), {
    type: 'pie',
    data: {
        labels: ['Com Doenca (1)', 'Sem Doenca (0)'],
        datasets: [{
            data: [{!! $targetCounts['1'] ?? 0 !!}, {!! $targetCounts['0'] ?? 0 !!}],
            backgroundColor: [colors.red, colors.green]
        }]
    },
    options: { responsive: true }
});

// Target Bar
new Chart(document.getElementById('targetBar'), {
    type: 'bar',
    data: {
        labels: ['Com Doenca', 'Sem Doenca'],
        datasets: [{
            label: 'Pacientes',
            data: [{!! $targetCounts['1'] ?? 0 !!}, {!! $targetCounts['0'] ?? 0 !!}],
            backgroundColor: [colors.red, colors.green]
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false }}, scales: { y: { beginAtZero: true }}}
});

// Sex Pie
new Chart(document.getElementById('sexPie'), {
    type: 'pie',
    data: {
        labels: ['Masculino (1)', 'Feminino (0)'],
        datasets: [{
            data: [{!! $sexCounts['1'] ?? 0 !!}, {!! $sexCounts['0'] ?? 0 !!}],
            backgroundColor: [colors.blue, colors.pink]
        }]
    },
    options: { responsive: true }
});

// CP Bar
new Chart(document.getElementById('cpBar'), {
    type: 'bar',
    data: {
        labels: ['Angina Tipica (0)', 'Angina Atipica (1)', 'Dor Nao-Anginosa (2)', 'Assintomatico (3)'],
        datasets: [{
            label: 'Pacientes',
            data: [{!! $cpCounts['0'] ?? 0 !!}, {!! $cpCounts['1'] ?? 0 !!}, {!! $cpCounts['2'] ?? 0 !!}, {!! $cpCounts['3'] ?? 0 !!}],
            backgroundColor: [colors.blue, colors.orange, colors.green, colors.purple]
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false }}, scales: { y: { beginAtZero: true }}}
});
</script>
@endpush
