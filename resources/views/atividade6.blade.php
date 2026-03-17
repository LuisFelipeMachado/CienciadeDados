@extends('layouts.app')

@section('title', 'Atividade 6 - Diagnostico Final')

@section('content')
<h2 class="page-title">Atividade 6 - Diagnostico Final</h2>
<p class="page-subtitle">Sintese da analise e perspectivas de aplicacao de aprendizado de maquina</p>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-clipboard-data"></i> Diagnostico sobre a Analise dos Dados</h5>
        <hr>
        <p>
            Ao longo das atividades realizadas, o dataset Heart Disease foi analisado de forma abrangente, desde a
            descricao dos dados e atributos ate a analise estatistica e grafica. O dataset contem
            <strong>{{ $totalRecords }}</strong> registros de pacientes, com <strong>{{ $withDisease }}</strong>
            diagnosticados com doenca cardiaca e <strong>{{ $withoutDisease }}</strong> sem doenca.
        </p>

        <h6 class="fw-bold mt-3">Principais Achados:</h6>
        <ul>
            <li>O dataset esta <strong>bem balanceado</strong> entre as classes (com e sem doenca), o que e favoravel para modelos de classificacao</li>
            <li>Os dados nao apresentam <strong>valores ausentes</strong>, eliminando a necessidade de imputacao</li>
            <li>Foram identificados <strong>outliers</strong> em atributos como colesterol e pressao arterial, que podem representar casos clinicamente relevantes</li>
            <li>A <strong>idade media</strong> dos pacientes esta em torno de 54 anos, com predominancia do sexo masculino</li>
            <li>Os atributos apresentam <strong>boa variabilidade</strong>, com diferentes tipos de dados (numericos e categoricos) que enriquecem a analise</li>
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-robot"></i> Perspectivas de Aplicacao de ML</h5>
        <hr>
        <p>
            A aplicacao de metodos de aprendizado de maquina neste dataset apresenta <strong>grande potencial</strong>
            para beneficiar a organizacao CardioVida de diversas formas:
        </p>

        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-shield-check"></i> Triagem Automatizada</h6>
                        <p>Modelos de classificacao (Arvore de Decisao, Random Forest, Regressao Logistica) podem ser
                        usados para criar um sistema de triagem que identifica automaticamente pacientes com maior
                        risco de doenca cardiaca, priorizando atendimentos.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="fw-bold text-success"><i class="bi bi-graph-up-arrow"></i> Apoio a Decisao Medica</h6>
                        <p>Os modelos podem fornecer uma "segunda opiniao" baseada em dados, auxiliando medicos na
                        interpretacao de exames e na identificacao de fatores de risco que poderiam passar despercebidos.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="fw-bold text-warning"><i class="bi bi-people"></i> Perfis de Pacientes</h6>
                        <p>Tecnicas de agrupamento (K-Means) podem identificar perfis de pacientes com caracteristicas
                        semelhantes, permitindo a criacao de programas de prevencao direcionados para cada grupo.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-info">
                    <div class="card-body">
                        <h6 class="fw-bold text-info"><i class="bi bi-bar-chart-line"></i> Monitoramento Continuo</h6>
                        <p>Com a coleta continua de dados, os modelos podem ser atualizados e refinados ao longo do tempo,
                        melhorando sua acuracia e adaptando-se a novos padroes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-briefcase"></i> Como os Gestores Podem Utilizar os Resultados</h5>
        <hr>
        <ol>
            <li class="mb-2">
                <strong>Planejamento Estrategico:</strong> Os dados mostram que a maioria dos pacientes esta na faixa dos 45-65 anos.
                A clinica pode direcionar campanhas de prevencao e marketing para essa faixa etaria.
            </li>
            <li class="mb-2">
                <strong>Alocacao de Recursos:</strong> Com a identificacao dos fatores de risco mais importantes (tipo de dor no peito,
                depressao ST, frequencia cardiaca maxima), a clinica pode investir em equipamentos e profissionais especializados
                nos exames mais relevantes.
            </li>
            <li class="mb-2">
                <strong>Programas de Prevencao:</strong> Os perfis de risco identificados permitem criar programas preventivos
                personalizados, como acompanhamento intensivo para pacientes com colesterol elevado e pressao alta.
            </li>
            <li class="mb-2">
                <strong>Eficiencia Operacional:</strong> A triagem automatizada baseada em ML pode reduzir o tempo de espera
                e melhorar a alocacao de consultas, priorizando pacientes de maior risco.
            </li>
            <li class="mb-2">
                <strong>Indicadores de Qualidade:</strong> Os dashboards e graficos gerados podem ser usados como indicadores
                de desempenho clinico, monitorando a evolucao dos pacientes ao longo do tempo.
            </li>
        </ol>
    </div>
</div>

<div class="card mb-4 border-primary">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-lightbulb"></i> Conclusao</h5>
        <hr>
        <p>
            A analise exploratoria realizada demonstrou que o dataset Heart Disease possui qualidade e estrutura
            adequadas para a aplicacao de metodos de aprendizado de maquina. A combinacao de atributos numericos
            e categoricos, o balanceamento entre as classes e a ausencia de valores faltantes fazem deste um
            dataset robusto para a construcao de modelos preditivos.
        </p>
        <p>
            A recomendacao principal e a implementacao de um modelo de <strong>classificacao</strong> utilizando
            <strong>Arvore de Decisao</strong> ou <strong>Random Forest</strong>, devido a sua interpretabilidade
            e adequacao ao contexto medico. Complementarmente, tecnicas de agrupamento podem revelar padroes
            ocultos nos dados que beneficiem a gestao clinica.
        </p>
        <p class="mb-0">
            A CardioVida, ao adotar estas abordagens, estaria na vanguarda da medicina baseada em dados,
            oferecendo um servico mais preciso, eficiente e personalizado aos seus pacientes.
        </p>
    </div>
</div>
@endsection
