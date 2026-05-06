<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logs remotos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 24px;
        }

        .header {
            background: linear-gradient(135deg, #111827, #1f2937);
            color: white;
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,.15);
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .header p {
            margin: 8px 0 0;
            color: #d1d5db;
            font-size: 14px;
        }

        .header-actions {
            margin-top: 16px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-split {
            display: inline-block;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 999px;
            background: #facc15;
            color: #111827;
            font-weight: bold;
            font-size: 14px;
            box-shadow: 0 8px 18px rgba(0,0,0,.18);
            transition: .2s ease;
        }

        .btn-split:hover {
            background: #eab308;
            transform: translateY(-1px);
        }

        .btn-split-secondary {
            display: inline-block;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(255,255,255,.12);
            color: white;
            font-weight: bold;
            font-size: 14px;
            border: 1px solid rgba(255,255,255,.25);
            transition: .2s ease;
        }

        .btn-split-secondary:hover {
            background: rgba(255,255,255,.2);
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(170px, 1fr));
            gap: 14px;
            align-items: end;
        }

        .form-group {
            width: 100%;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            font-size: 13px;
            color: #374151;
        }

        select,
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background: white;
            color: #111827;
            outline: none;
            font-size: 14px;
        }

        select:focus,
        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }

        .btn {
            width: 100%;
            padding: 11px 16px;
            border: none;
            border-radius: 10px;
            background: #1f2937;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: .2s ease;
        }

        .btn:hover {
            background: #111827;
        }

        .btn-secondary {
            display: inline-block;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 999px;
            background: #eef2ff;
            color: #3730a3;
            font-size: 13px;
            font-weight: bold;
            margin: 4px 4px 0 0;
        }

        .btn-secondary:hover {
            background: #e0e7ff;
        }

        .quick-searches {
            margin-top: 14px;
            border-top: 1px solid #e5e7eb;
            padding-top: 14px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 12px;
            border: 1px solid #fecaca;
            font-weight: bold;
        }

        .info {
            background: #eff6ff;
            color: #1e3a8a;
            padding: 14px;
            border-radius: 12px;
            border: 1px solid #bfdbfe;
            line-height: 1.7;
            font-size: 14px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(180px, 1fr));
            gap: 10px;
        }

        .info-item {
            background: white;
            border: 1px solid #bfdbfe;
            padding: 10px;
            border-radius: 10px;
        }

        .info-item strong {
            display: block;
            font-size: 12px;
            color: #1d4ed8;
            margin-bottom: 4px;
        }

        .log-toolbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 12px;
        }

        .log-toolbar h3 {
            margin: 0;
            font-size: 18px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .badge-error {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .badge-alert {
            background: #ffedd5;
            color: #9a3412;
            border-color: #fed7aa;
        }

        .badge-ok {
            background: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        .local-log-search {
            margin-bottom: 14px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 14px;
            border-radius: 12px;
        }

        .local-log-search-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .local-log-search input {
            flex: 1;
            min-width: 260px;
        }

        .btn-clear {
            padding: 10px 14px;
            border: none;
            border-radius: 10px;
            background: #e5e7eb;
            color: #111827;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-clear:hover {
            background: #d1d5db;
        }

        .match-count {
            font-size: 13px;
            font-weight: bold;
            color: #374151;
        }

        .log-box {
            background: #0f172a;
            color: #e5e7eb;
            padding: 18px;
            border-radius: 14px;
            overflow: auto;
            max-height: 680px;
            white-space: pre-wrap;
            font-family: Consolas, Monaco, "Courier New", monospace;
            font-size: 13px;
            line-height: 1.55;
            border: 1px solid #1e293b;
        }

        .log-search-hit {
            background: #facc15;
            color: #111827;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 3px;
            border-radius: 4px;
            padding: 0 3px;
        }

        .log-word-error {
            color: #fecaca;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-color: #ef4444;
            text-decoration-thickness: 2px;
            text-underline-offset: 3px;
        }

        .log-word-alert {
            color: #fed7aa;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-color: #f97316;
            text-decoration-thickness: 2px;
            text-underline-offset: 3px;
        }

        .log-word-sqlstate {
            color: #bfdbfe;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-color: #3b82f6;
            text-decoration-thickness: 2px;
            text-underline-offset: 3px;
        }

        .log-word-exception {
            color: #ddd6fe;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-color: #8b5cf6;
            text-decoration-thickness: 2px;
            text-underline-offset: 3px;
        }

        .log-date {
            color: #86efac;
            font-weight: bold;
            text-decoration: underline;
            text-decoration-color: #22c55e;
            text-decoration-thickness: 1px;
            text-underline-offset: 3px;
        }

        .empty {
            background: #f9fafb;
            color: #6b7280;
            padding: 20px;
            border-radius: 12px;
            border: 1px dashed #d1d5db;
            text-align: center;
        }

        .path-text {
            word-break: break-all;
        }

        @media (max-width: 1200px) {
            .form-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .container {
                padding: 14px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .local-log-search-row {
                display: block;
            }

            .local-log-search input,
            .btn-clear,
            .match-count {
                width: 100%;
                margin-bottom: 8px;
            }

            .header h1 {
                font-size: 22px;
            }

            .header-actions a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

@php
    $servers = $servers ?? [];
    $serverKey = $serverKey ?? array_key_first($servers);
    $currentServer = $servers[$serverKey] ?? null;
    $currentLogs = $currentServer['logs'] ?? [];

    $logKey = $logKey ?? array_key_first($currentLogs);
    $date = $date ?? now()->toDateString();
    $lines = $lines ?? 100;
    $search = $search ?? '';
@endphp

<div class="container">

    <div class="header">
        <h1>Consulta de logs remotos</h1>
        <p>Visualizador local para consultar logs de servidores por SSH en modo lectura.</p>

        <div class="header-actions">
            <a href="{{ route('logs.remotos.split', ['count' => 2]) }}" class="btn-split">
                Dividir pantalla
            </a>

            <a href="{{ route('logs.remotos.split', ['count' => 2]) }}" class="btn-split-secondary">
                2 cuadros
            </a>

            <a href="{{ route('logs.remotos.split', ['count' => 3]) }}" class="btn-split-secondary">
                3 cuadros
            </a>

            <a href="{{ route('logs.remotos.split', ['count' => 4]) }}" class="btn-split-secondary">
                4 cuadros
            </a>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('logs.remotos') }}" id="logForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="server">Servidor</label>
                    <select name="server" id="server">
                        @foreach($servers as $key => $server)
                            <option value="{{ $key }}" @selected($serverKey === $key)>
                                {{ $server['nombre'] ?? $key }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="log">Archivo log</label>
                    <select name="log" id="log">
                        @foreach($currentLogs as $key => $log)
                            @php
                                $logName = is_array($log)
                                    ? ($log['nombre'] ?? $key)
                                    : $key;

                                $logType = is_array($log)
                                    ? ($log['type'] ?? 'fixed')
                                    : 'fixed';
                            @endphp

                            <option value="{{ $key }}" data-type="{{ $logType }}" @selected($logKey === $key)>
                                {{ $logName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" id="dateWrapper">
                    <label for="date">Fecha</label>
                    <input
                        type="date"
                        name="date"
                        id="date"
                        value="{{ $date }}"
                    >
                </div>

                <div class="form-group">
                    <label for="lines">Líneas</label>
                    <input
                        type="number"
                        name="lines"
                        id="lines"
                        min="10"
                        max="1000"
                        value="{{ $lines }}"
                    >
                </div>

                <div class="form-group">
                    <label for="search">Buscar texto en servidor</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="SQLSTATE, ERROR, gestor64..."
                    >
                </div>

                <div class="form-group">
                    <button type="submit" class="btn">
                        Consultar
                    </button>
                </div>
            </div>

            <div class="quick-searches">
                <strong style="font-size: 13px; color: #374151;">Búsquedas rápidas:</strong>
                <br>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => 'ERROR'
                ]) }}">
                    ERROR
                </a>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => 'ALERT'
                ]) }}">
                    ALERT
                </a>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => 'SQLSTATE'
                ]) }}">
                    SQLSTATE
                </a>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => 'Exception'
                ]) }}">
                    Exception
                </a>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => 'Maximum execution time'
                ]) }}">
                    Timeout
                </a>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => '403'
                ]) }}">
                    403
                </a>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => '500'
                ]) }}">
                    500
                </a>

                <a class="btn-secondary" href="{{ route('logs.remotos', [
                    'server' => $serverKey,
                    'log' => $logKey,
                    'date' => $date,
                    'lines' => $lines,
                    'search' => ''
                ]) }}">
                    Limpiar búsqueda
                </a>
            </div>
        </form>
    </div>

    @if($error)
        <div class="card">
            <div class="error">
                {{ $error }}
            </div>
        </div>
    @endif

    @if($data)
        {{-- <div class="card">
            <div class="info">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Servidor</strong>
                        {{ $data['server_name'] ?? 'N/A' }}
                    </div>

                    <div class="info-item">
                        <strong>Host</strong>
                        {{ $data['host'] ?? 'N/A' }}
                    </div>

                    <div class="info-item">
                        <strong>Log</strong>
                        {{ $data['log_name'] ?? $data['log_key'] ?? 'N/A' }}
                    </div>

                    <div class="info-item">
                        <strong>Fecha</strong>
                        {{ $data['date'] ?? 'N/A' }}
                    </div>

                    <div class="info-item">
                        <strong>Líneas</strong>
                        {{ $data['lines'] ?? 'N/A' }}
                    </div>

                    <div class="info-item">
                        <strong>Búsqueda servidor</strong>
                        {{ $data['search'] ?? 'Sin filtro' }}
                    </div>

                    <div class="info-item">
                        <strong>Exit status</strong>
                        {{ $data['exit_status'] ?? 'N/A' }}
                    </div>

                    <div class="info-item">
                        <strong>Archivo</strong>
                        <span class="path-text">{{ $data['path'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="card">
            <div class="log-toolbar">
                <h3>Resultado del log</h3>

                <div>
                    @if(str_contains(strtoupper($data['output'] ?? ''), 'ERROR'))
                        <span class="badge badge-error">Contiene ERROR</span>
                    @endif

                    @if(str_contains(strtoupper($data['output'] ?? ''), 'ALERT'))
                        <span class="badge badge-alert">Contiene ALERT</span>
                    @endif

                    @if(!empty($data['output']))
                        <span class="badge badge-ok">Consulta realizada</span>
                    @endif
                </div>
            </div>

            @if(!empty($data['output']))

                <div class="local-log-search">
                    <label for="logLocalSearch">Buscar dentro del resultado y resaltar</label>

                    <div class="local-log-search-row">
                        <input
                            type="text"
                            id="logLocalSearch"
                            placeholder="Escribe una palabra para resaltarla..."
                            value="{{ $search ?? '' }}"
                        >

                        <button type="button" id="clearLogSearch" class="btn-clear">
                            Limpiar
                        </button>

                        <span id="logMatchCount" class="match-count">
                            Sin búsqueda local
                        </span>
                    </div>
                </div>

                <script type="application/json" id="rawLogJson">
                    @json($data['output'] ?? '')
                </script>

                <pre class="log-box" id="logBox"></pre>

            @else
                <div class="empty">
                    Sin salida del comando o no se encontraron coincidencias.
                </div>
            @endif
        </div>
    @else
        <div class="card">
            <div class="empty">
                Selecciona un servidor, archivo de log y presiona consultar.
            </div>
        </div>
    @endif

</div>

<script>
    const servers = @json($servers);

    const serverSelect = document.getElementById('server');
    const logSelect = document.getElementById('log');
    const dateWrapper = document.getElementById('dateWrapper');

    function getLogName(key, log) {
        if (typeof log === 'object' && log !== null) {
            return log.nombre ?? key;
        }

        return key;
    }

    function getLogType(log) {
        if (typeof log === 'object' && log !== null) {
            return log.type ?? 'fixed';
        }

        return 'fixed';
    }

    function renderLogsByServer(serverKey) {
        const server = servers[serverKey];

        if (!server || !server.logs) {
            logSelect.innerHTML = '';
            return;
        }

        logSelect.innerHTML = '';

        Object.entries(server.logs).forEach(([key, log]) => {
            const option = document.createElement('option');
            option.value = key;
            option.textContent = getLogName(key, log);
            option.dataset.type = getLogType(log);

            logSelect.appendChild(option);
        });

        toggleDateInput();
    }

    function toggleDateInput() {
        const selectedOption = logSelect.options[logSelect.selectedIndex];
        const type = selectedOption ? selectedOption.dataset.type : 'fixed';

        if (type === 'daily') {
            dateWrapper.style.display = 'block';
        } else {
            dateWrapper.style.display = 'none';
        }
    }

    if (serverSelect) {
        serverSelect.addEventListener('change', function () {
            renderLogsByServer(this.value);
        });
    }

    if (logSelect) {
        logSelect.addEventListener('change', function () {
            toggleDateInput();
        });
    }

    toggleDateInput();

    const rawLogJson = document.getElementById('rawLogJson');
    const logBox = document.getElementById('logBox');
    const logLocalSearch = document.getElementById('logLocalSearch');
    const clearLogSearch = document.getElementById('clearLogSearch');
    const logMatchCount = document.getElementById('logMatchCount');

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function escapeRegex(value) {
        return String(value).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function countMatches(text, term) {
        const cleanTerm = String(term || '').trim();

        if (!cleanTerm) {
            return 0;
        }

        const regex = new RegExp(escapeRegex(cleanTerm), 'gi');
        const matches = String(text || '').match(regex);

        return matches ? matches.length : 0;
    }

    function highlightLogText(rawText, term) {
        let html = escapeHtml(rawText);

        const cleanTerm = String(term || '').trim();

        if (cleanTerm !== '') {
            const escapedTerm = escapeHtml(cleanTerm);
            const searchRegex = new RegExp(escapeRegex(escapedTerm), 'gi');

            html = html.replace(searchRegex, function (match) {
                return `<mark class="log-search-hit">${match}</mark>`;
            });
        }

        html = html
            .replace(/\[(\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2})\]/g, '<span class="log-date">[$1]</span>')
            .replace(/\b(ERROR)\b/gi, '<span class="log-word-error">$1</span>')
            .replace(/\b(ALERT)\b/gi, '<span class="log-word-alert">$1</span>')
            .replace(/\b(SQLSTATE)\b/gi, '<span class="log-word-sqlstate">$1</span>')
            .replace(/\b(Exception)\b/gi, '<span class="log-word-exception">$1</span>');

        return html;
    }

    function getRawLogText() {
        if (!rawLogJson) {
            return '';
        }

        try {
            return JSON.parse(rawLogJson.textContent || '""');
        } catch (error) {
            return '';
        }
    }

    function renderLogSearch() {
        if (!rawLogJson || !logBox || !logLocalSearch) {
            return;
        }

        const rawText = getRawLogText();
        const term = logLocalSearch.value || '';
        const total = countMatches(rawText, term);

        logBox.innerHTML = highlightLogText(rawText, term);

        if (logMatchCount) {
            if (term.trim() === '') {
                logMatchCount.textContent = 'Sin búsqueda local';
            } else {
                logMatchCount.textContent = `${total} coincidencia${total === 1 ? '' : 's'}`;
            }
        }
    }

    if (logLocalSearch) {
        logLocalSearch.addEventListener('input', renderLogSearch);
    }

    if (clearLogSearch) {
        clearLogSearch.addEventListener('click', function () {
            logLocalSearch.value = '';
            renderLogSearch();
            logLocalSearch.focus();
        });
    }

    renderLogSearch();
</script>

</body>
</html>