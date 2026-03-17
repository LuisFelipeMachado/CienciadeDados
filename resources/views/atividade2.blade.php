@extends('layouts.app')

@section('title', 'Atividade 2 - Dados')

@section('content')
<h2 class="page-title">Atividade 2 - Descricao Detalhada dos Dados</h2>
<p class="page-subtitle">Atributos, tipos de dados e limpeza</p>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-list-columns-reverse"></i> 2.1 Descricao dos Atributos</h5>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Atributo</th>
                        <th>Nome</th>
                        <th>Tipo de Dado</th>
                        <th>Descricao</th>
                        <th>Valores Unicos</th>
                        <th>Min</th>
                        <th>Max</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attributes as $key => $attr)
                    <tr>
                        <td><code>{{ $key }}</code></td>
                        <td>{{ $attr['nome'] }}</td>
                        <td>
                            @if(str_contains($attr['tipo'], 'Numerico'))
                                <span class="badge badge-numeric">{{ $attr['tipo'] }}</span>
                            @else
                                <span class="badge badge-categoric">{{ $attr['tipo'] }}</span>
                            @endif
                        </td>
                        <td>{{ $attr['descricao'] }}</td>
                        <td class="text-center">{{ $distributions[$key]['unique'] }}</td>
                        <td class="text-center">{{ $distributions[$key]['min'] }}</td>
                        <td class="text-center">{{ $distributions[$key]['max'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-brush"></i> 2.2 Limpeza de Dados</h5>
        <hr>

        <h6 class="fw-bold">Verificacao de Valores Ausentes</h6>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Atributo</th>
                        <th>Valores Ausentes</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attributes as $key => $attr)
                    <tr>
                        <td><code>{{ $key }}</code> - {{ $attr['nome'] }}</td>
                        <td class="text-center">{{ $distributions[$key]['missing'] }}</td>
                        <td>
                            @if($distributions[$key]['missing'] === 0)
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Completo</span>
                            @else
                                <span class="badge bg-warning"><i class="bi bi-exclamation-triangle"></i> {{ $distributions[$key]['missing'] }} ausentes</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="alert alert-success mt-3">
            <i class="bi bi-check-circle-fill"></i>
            <strong>Resultado da Limpeza:</strong> O dataset Heart Disease nao apresenta valores ausentes em nenhum dos
            {{ count($attributes) }} atributos. Todos os {{ $patients->count() }} registros estao completos e prontos para analise.
        </div>

        <h6 class="fw-bold mt-3">Procedimento de Limpeza (caso houvesse valores ausentes)</h6>
        <ul>
            <li><strong>Atributos numericos (age, trestbps, chol, thalach, oldpeak):</strong> Substituicao pela media ou mediana do atributo</li>
            <li><strong>Atributos categoricos (sex, cp, fbs, restecg, exang, slope, thal, target):</strong> Substituicao pelo valor mais frequente (moda)</li>
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-table"></i> Amostra dos Dados</h5>
        <hr>
        <div class="table-responsive">
            <table class="table table-sm table-striped">
                <thead>
                    <tr>
                        @foreach(array_keys($attributes) as $key)
                        <th>{{ $key }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($patients->take(15) as $p)
                    <tr>
                        @foreach(array_keys($attributes) as $key)
                        <td>{{ $p->$key }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <small class="text-muted">Exibindo 15 de {{ $patients->count() }} registros</small>
    </div>
</div>
@endsection
