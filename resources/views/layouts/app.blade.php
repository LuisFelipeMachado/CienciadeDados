<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Analise de Dados') - Unisc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-width: 280px;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
            color: white;
            padding: 0;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-header {
            padding: 1.5rem;
            background: rgba(0,0,0,0.15);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .sidebar-header small {
            opacity: 0.7;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.2s;
            font-size: 0.9rem;
        }
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: rgba(255,255,255,0.5);
        }
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.15);
            border-left-color: #63b3ed;
            font-weight: 600;
        }
        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 8px;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-1px);
        }
        .stat-card {
            padding: 1.25rem;
        }
        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2c5282;
        }
        .stat-card .stat-label {
            color: #718096;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .page-title {
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.25rem;
        }
        .page-subtitle {
            color: #718096;
            margin-bottom: 2rem;
        }
        .table th {
            background-color: #edf2f7;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #4a5568;
        }
        .badge-numeric { background-color: #3182ce; }
        .badge-categoric { background-color: #38a169; }
        .section-divider {
            border-top: 2px solid #e2e8f0;
            margin: 2rem 0;
        }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="sidebar-header">
            <h4><i class="bi bi-heart-pulse"></i> Analise de Dados</h4>
            <small>Heart Disease - Unisc</small>
        </div>
        <ul class="nav flex-column mt-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('atividade1') ? 'active' : '' }}" href="{{ route('atividade1') }}">
                    <i class="bi bi-building"></i> Atividade 1 - Escopo
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('atividade2') ? 'active' : '' }}" href="{{ route('atividade2') }}">
                    <i class="bi bi-database"></i> Atividade 2 - Dados
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('atividade3') ? 'active' : '' }}" href="{{ route('atividade3') }}">
                    <i class="bi bi-calculator"></i> Atividade 3 - Estatistica
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('atividade4') ? 'active' : '' }}" href="{{ route('atividade4') }}">
                    <i class="bi bi-bar-chart"></i> Atividade 4 - Graficos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('atividade5') ? 'active' : '' }}" href="{{ route('atividade5') }}">
                    <i class="bi bi-robot"></i> Atividade 5 - Machine Learning
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('atividade6') ? 'active' : '' }}" href="{{ route('atividade6') }}">
                    <i class="bi bi-clipboard-data"></i> Atividade 6 - Diagnostico
                </a>
            </li>
        </ul>
    </nav>

    <main class="main-content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
