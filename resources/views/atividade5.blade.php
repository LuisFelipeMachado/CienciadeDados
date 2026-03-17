@extends('layouts.app')

@section('title', 'Atividade 5 - Machine Learning')

@section('content')
<h2 class="page-title">Atividade 5 - Revisao sobre Aprendizado de Maquina</h2>
<p class="page-subtitle">Perspectivas de aplicacao de metodos de ML nos dados analisados</p>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-question-circle"></i> 1. Os dados estao adequados para ML?</h5>
        <hr>
        <p>
            Sim, o dataset Heart Disease e amplamente utilizado na comunidade cientifica para aplicacao de metodos
            de aprendizado de maquina. Com <strong>{{ $totalRecords }}</strong> registros e <strong>{{ $totalAttributes }}</strong>
            atributos, o dataset possui tamanho adequado para a maioria dos algoritmos classicos.
        </p>
        <h6 class="fw-bold">O que poderia ser melhorado:</h6>
        <ul>
            <li><strong>Mais dados:</strong> Um volume maior de registros (1.000+) melhoraria a generalizacao dos modelos</li>
            <li><strong>Dados temporais:</strong> Historico de exames ao longo do tempo permitiria analise de series temporais</li>
            <li><strong>Atributos adicionais:</strong> Dados como historico familiar, habitos (tabagismo, sedentarismo), peso e altura poderiam enriquecer a analise</li>
            <li><strong>Normalizacao:</strong> Os atributos numericos possuem escalas diferentes e deveriam ser normalizados antes de aplicar alguns algoritmos</li>
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-diagram-3"></i> 2. Tarefas Adequadas</h5>
        <hr>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-check2-square"></i> Classificacao</h6>
                        <p>A tarefa mais adequada para este dataset. O objetivo seria classificar pacientes em
                        "com doenca cardiaca" ou "sem doenca cardiaca" (atributo target) com base nos demais atributos.</p>
                        <span class="badge bg-success">Altamente Recomendada</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-circle"></i> Agrupamento (Clustering)</h6>
                        <p>Identificar grupos de pacientes com perfis semelhantes, sem usar o atributo target. Util para
                        descobrir subgrupos de risco que nao sao evidentes na analise convencional.</p>
                        <span class="badge bg-info">Recomendada</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-graph-up"></i> Predicao Numerica</h6>
                        <p>Prever valores numericos como pressao arterial ou colesterol com base nos demais atributos.
                        Menos relevante que a classificacao para este contexto, mas viavel.</p>
                        <span class="badge bg-warning text-dark">Possivel</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary"><i class="bi bi-link-45deg"></i> Regras de Associacao</h6>
                        <p>Descobrir relacoes entre atributos categoricos, como associacoes entre tipo de dor no peito,
                        sexo e presenca de doenca cardiaca.</p>
                        <span class="badge bg-warning text-dark">Possivel</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-cpu"></i> 3. Metodos e Algoritmos Aplicaveis</h5>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Algoritmo</th>
                        <th>Tipo</th>
                        <th>Adequacao</th>
                        <th>Justificativa</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Arvore de Decisao</strong></td>
                        <td>Classificacao</td>
                        <td><span class="badge bg-success">Excelente</span></td>
                        <td>Facil interpretacao, identifica os atributos mais relevantes. Ideal para contexto medico onde a explicabilidade e essencial.</td>
                    </tr>
                    <tr>
                        <td><strong>Random Forest</strong></td>
                        <td>Classificacao</td>
                        <td><span class="badge bg-success">Excelente</span></td>
                        <td>Conjunto de arvores que reduz overfitting. Oferece boa acuracia e importancia de atributos.</td>
                    </tr>
                    <tr>
                        <td><strong>Regressao Logistica</strong></td>
                        <td>Classificacao</td>
                        <td><span class="badge bg-success">Excelente</span></td>
                        <td>Modelo simples e interpretavel para classificacao binaria. Amplamente usado em estudos clinicos.</td>
                    </tr>
                    <tr>
                        <td><strong>Redes Neurais Artificiais</strong></td>
                        <td>Classificacao</td>
                        <td><span class="badge bg-info">Boa</span></td>
                        <td>Capacidade de capturar relacoes complexas, porem requer mais dados e e menos interpretavel.</td>
                    </tr>
                    <tr>
                        <td><strong>K-Nearest Neighbors (KNN)</strong></td>
                        <td>Classificacao</td>
                        <td><span class="badge bg-info">Boa</span></td>
                        <td>Simples e eficaz para datasets pequenos. Sensivel a escala dos atributos.</td>
                    </tr>
                    <tr>
                        <td><strong>Support Vector Machine (SVM)</strong></td>
                        <td>Classificacao</td>
                        <td><span class="badge bg-info">Boa</span></td>
                        <td>Eficaz para classificacao binaria com margens de separacao claras.</td>
                    </tr>
                    <tr>
                        <td><strong>K-Means</strong></td>
                        <td>Agrupamento</td>
                        <td><span class="badge bg-warning text-dark">Moderada</span></td>
                        <td>Util para descobrir perfis de pacientes. Requer normalizacao dos dados.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-columns-gap"></i> 4. Atributos para Aplicacao dos Metodos</h5>
        <hr>

        <h6 class="fw-bold">Atributo Alvo (Classificacao):</h6>
        <p><code>target</code> - Diagnostico de doenca cardiaca (1 = presente, 0 = ausente)</p>

        <h6 class="fw-bold">Atributos Preditores Recomendados:</h6>
        <div class="row g-2">
            <div class="col-md-4">
                <div class="alert alert-primary py-2 mb-2">
                    <strong>age</strong> - Idade<br>
                    <small>Fator de risco classico</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-primary py-2 mb-2">
                    <strong>cp</strong> - Tipo de Dor no Peito<br>
                    <small>Forte indicador de doenca</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-primary py-2 mb-2">
                    <strong>trestbps</strong> - Pressao Arterial<br>
                    <small>Indicador de saude cardiovascular</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-primary py-2 mb-2">
                    <strong>chol</strong> - Colesterol<br>
                    <small>Fator de risco conhecido</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-primary py-2 mb-2">
                    <strong>thalach</strong> - FC Maxima<br>
                    <small>Capacidade cardiaca</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-primary py-2 mb-2">
                    <strong>oldpeak</strong> - Depressao ST<br>
                    <small>Indicador eletrocardiografico</small>
                </div>
            </div>
        </div>

        <h6 class="fw-bold mt-3">Atributos para Predicao Numerica:</h6>
        <p><code>chol</code> (colesterol) e <code>trestbps</code> (pressao arterial) poderiam ser usados como variaveis alvo em modelos de regressao linear, com os demais atributos como preditores.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-trash"></i> 5. Atributos que Poderiam ser Removidos</h5>
        <hr>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr><th>Atributo</th><th>Motivo para Possivel Remocao</th><th>Recomendacao</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>fbs</code></td>
                        <td>Distribuicao muito desbalanceada (maioria valor 0). Baixa correlacao com target em estudos anteriores.</td>
                        <td><span class="badge bg-warning text-dark">Avaliar remocao</span></td>
                    </tr>
                    <tr>
                        <td><code>restecg</code></td>
                        <td>Baixa variabilidade e correlacao moderada com o diagnostico.</td>
                        <td><span class="badge bg-warning text-dark">Avaliar remocao</span></td>
                    </tr>
                    <tr>
                        <td><code>ca</code></td>
                        <td>Manter - apesar de poucos valores unicos, e clinicamente relevante.</td>
                        <td><span class="badge bg-success">Manter</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
