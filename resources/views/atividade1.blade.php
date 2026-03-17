@extends('layouts.app')

@section('title', 'Atividade 1 - Escopo')

@section('content')
<h2 class="page-title">Atividade 1 - Escopo da Organizacao e Coleta de Dados</h2>
<p class="page-subtitle">Descricao da organizacao, setor e dados coletados</p>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-building"></i> 1.1 Escopo da Organizacao/Setor</h5>
        <hr>

        <h6 class="fw-bold">Identificacao da Organizacao</h6>
        <p>
            A <strong>CardioVida Clinica Medica</strong> e uma organizacao ficticia do ramo da saude, especializada em
            cardiologia e medicina preventiva. Fundada com o objetivo de oferecer servicos de diagnostico e
            acompanhamento de doencas cardiovasculares, a clinica atende pacientes de diversas faixas etarias,
            com foco na prevencao e deteccao precoce de doencas cardiacas.
        </p>

        <h6 class="fw-bold">Tipo de Negocio e Objetivos</h6>
        <p>
            A CardioVida atua no setor de saude privada, oferecendo consultas cardiologicas, exames diagnosticos
            (eletrocardiograma, teste ergometrico, cateterismo) e acompanhamento de pacientes com fatores de risco
            cardiovascular. Seus objetivos gerais incluem:
        </p>
        <ul>
            <li>Reduzir a incidencia de eventos cardiovasculares entre seus pacientes</li>
            <li>Utilizar dados clinicos para identificar padroes e fatores de risco</li>
            <li>Implementar estrategias de medicina baseada em evidencias</li>
            <li>Otimizar processos de triagem e priorizacao de atendimentos</li>
        </ul>

        <h6 class="fw-bold">Estrategias da Organizacao</h6>
        <p>
            A principal estrategia da CardioVida e a utilizacao de analise de dados e tecnicas de aprendizado de
            maquina para auxiliar no diagnostico precoce de doencas cardiacas. A clinica busca transformar dados
            clinicos coletados durante consultas e exames em informacoes uteis para a tomada de decisao medica.
        </p>

        <h6 class="fw-bold">Dados Gerados no Setor</h6>
        <p>
            O setor de cardiologia da CardioVida gera dados referentes a consultas medicas, incluindo informacoes
            demograficas dos pacientes (idade, sexo), resultados de exames (pressao arterial, colesterol, eletrocardiograma,
            frequencia cardiaca maxima), historico de sintomas (tipo de dor no peito, angina) e diagnosticos finais.
            Esses dados sao essenciais para a analise de fatores de risco e a construcao de modelos preditivos.
        </p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-collection"></i> 1.2 Selecao e Coleta de Dados</h5>
        <hr>

        <h6 class="fw-bold">Processo de Coleta</h6>
        <p>
            O conjunto de dados utilizado neste trabalho e o <strong>Heart Disease Dataset</strong>, originalmente
            disponibilizado pelo UCI Machine Learning Repository. Este dataset e amplamente reconhecido na comunidade
            cientifica e utilizado em pesquisas sobre diagnostico de doencas cardiacas.
        </p>
        <p>
            No contexto da CardioVida, os dados representam registros de pacientes que realizaram consultas e exames
            cardiologicos na clinica. Os dados foram exportados do sistema de prontuario eletronico para um arquivo
            CSV para posterior analise.
        </p>

        <h6 class="fw-bold">Tecnologias Adotadas na Coleta</h6>
        <ul>
            <li>Sistema de prontuario eletronico para registro dos dados</li>
            <li>Exportacao em formato CSV para processamento</li>
            <li>Laravel (PHP) para importacao e armazenamento em banco de dados</li>
            <li>Chart.js para visualizacao grafica</li>
        </ul>

        <h6 class="fw-bold">Descricao dos Dados</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card stat-card text-center bg-light">
                    <div class="stat-value">{{ $totalRecords }}</div>
                    <div class="stat-label">Linhas (Registros)</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card text-center bg-light">
                    <div class="stat-value">{{ $totalAttributes }}</div>
                    <div class="stat-label">Colunas (Atributos)</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card text-center bg-light">
                    <div class="stat-value">2023</div>
                    <div class="stat-label">Periodo de Referencia</div>
                </div>
            </div>
        </div>

        <p class="mt-3">
            O dataset contem {{ $totalRecords }} registros de pacientes com {{ $totalAttributes }} atributos cada,
            incluindo informacoes demograficas, resultados de exames e o diagnostico final (presenca ou ausencia
            de doenca cardiaca). Os dados sao adequados para analise exploratoria e aplicacao de metodos de
            aprendizado de maquina.
        </p>
    </div>
</div>
@endsection
