<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logs remotos divididos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

</head>
<body>

@php
    $quickFilters = [
        ['label' => 'INFO', 'search' => 'INFO', 'class' => 'success'],
        ['label' => 'ERROR', 'search' => 'ERROR', 'class' => 'danger'],
        ['label' => 'WARNING', 'search' => 'WARNING', 'class' => 'warning'],
        ['label' => 'WARN', 'search' => 'WARN', 'class' => 'warning'],
        ['label' => 'ALERT', 'search' => 'ALERT', 'class' => 'warning'],
        ['label' => 'CRITICAL', 'search' => 'CRITICAL', 'class' => 'danger'],
        ['label' => 'DEBUG', 'search' => 'DEBUG', 'class' => ''],

        ['label' => 'SQLSTATE', 'search' => 'SQLSTATE', 'class' => ''],
        ['label' => 'QueryException', 'search' => 'QueryException', 'class' => ''],
        ['label' => 'PDOException', 'search' => 'PDOException', 'class' => ''],
        ['label' => 'Column not found', 'search' => 'Column not found', 'class' => ''],
        ['label' => 'Table not found', 'search' => 'Table not found', 'class' => ''],
        ['label' => 'Duplicate entry', 'search' => 'Duplicate entry', 'class' => ''],
        ['label' => 'Integrity constraint', 'search' => 'Integrity constraint', 'class' => ''],
        ['label' => 'ORA-', 'search' => 'ORA-', 'class' => ''],

        ['label' => 'Exception', 'search' => 'Exception', 'class' => ''],
        ['label' => 'ErrorException', 'search' => 'ErrorException', 'class' => ''],
        ['label' => 'RuntimeException', 'search' => 'RuntimeException', 'class' => ''],
        ['label' => 'Fatal error', 'search' => 'Fatal error', 'class' => 'danger'],
        ['label' => 'Undefined', 'search' => 'Undefined', 'class' => 'warning'],
        ['label' => 'Trying to access', 'search' => 'Trying to access', 'class' => 'warning'],
        ['label' => 'Class not found', 'search' => 'Class not found', 'class' => 'danger'],
        ['label' => 'Method not found', 'search' => 'Method not found', 'class' => 'danger'],
        ['label' => 'Call to undefined', 'search' => 'Call to undefined', 'class' => 'danger'],

        ['label' => '500', 'search' => '500', 'class' => 'danger'],
        ['label' => '404', 'search' => '404', 'class' => 'warning'],
        ['label' => '403', 'search' => '403', 'class' => 'warning'],
        ['label' => '401', 'search' => '401', 'class' => 'warning'],
        ['label' => '419', 'search' => '419', 'class' => 'warning'],
        ['label' => '422', 'search' => '422', 'class' => 'warning'],
        ['label' => 'timeout', 'search' => 'timeout', 'class' => 'warning'],
        ['label' => 'Maximum execution time', 'search' => 'Maximum execution time', 'class' => 'warning'],
        ['label' => 'Connection refused', 'search' => 'Connection refused', 'class' => 'danger'],
        ['label' => 'Connection timed out', 'search' => 'Connection timed out', 'class' => 'warning'],
        ['label' => 'cURL', 'search' => 'cURL', 'class' => ''],
        ['label' => 'Guzzle', 'search' => 'Guzzle', 'class' => ''],
        ['label' => 'Client error', 'search' => 'Client error', 'class' => 'warning'],
        ['label' => 'Server error', 'search' => 'Server error', 'class' => 'danger'],

        ['label' => 'Permission denied', 'search' => 'Permission denied', 'class' => 'danger'],
        ['label' => 'No such file', 'search' => 'No such file', 'class' => 'warning'],
        ['label' => 'failed to open stream', 'search' => 'failed to open stream', 'class' => 'warning'],

        ['label' => 'token', 'search' => 'token', 'class' => ''],
        ['label' => 'Unauthorized', 'search' => 'Unauthorized', 'class' => 'warning'],
        ['label' => 'Forbidden', 'search' => 'Forbidden', 'class' => 'warning'],
        ['label' => 'CSRF', 'search' => 'CSRF', 'class' => 'warning'],
        ['label' => 'session', 'search' => 'session', 'class' => ''],

        ['label' => 'gestor', 'search' => 'gestor', 'class' => ''],
        ['label' => 'gestor64', 'search' => 'gestor64', 'class' => ''],
        ['label' => 'idGlobal', 'search' => 'idGlobal', 'class' => ''],
        ['label' => 'documento recuperado', 'search' => 'documento recuperado', 'class' => 'success'],
        ['label' => 'sin datos', 'search' => 'sin datos', 'class' => 'warning'],
        ['label' => 'status', 'search' => 'status', 'class' => ''],
    ];
@endphp

<div class="container">

    <div class="header">
        <h1>Consulta dividida de logs remotos</h1>
        <p>Consulta uno o varios logs remotos desde una misma pantalla.</p>
    </div>

    <div class="top-actions">
        <strong>Dividir vista:</strong>

        <a href="{{ route('logs.remotos.split', ['count' => 1]) }}" class="{{ $count == 1 ? 'active' : '' }}">
            1 cuadro
        </a>

        <a href="{{ route('logs.remotos.split', ['count' => 2]) }}" class="{{ $count == 2 ? 'active' : '' }}">
            2 cuadros
        </a>

        <a href="{{ route('logs.remotos.split', ['count' => 3]) }}" class="{{ $count == 3 ? 'active' : '' }}">
            3 cuadros
        </a>

        <a href="{{ route('logs.remotos.split', ['count' => 4]) }}" class="{{ $count == 4 ? 'active' : '' }}">
            4 cuadros
        </a>

    </div>

    <div class="panels-grid cols-{{ $count }}">
        @foreach($panels as $panel)
            @php
                $index = $panel['index'];
                $serverKey = $panel['serverKey'];
                $logKey = $panel['logKey'];
                $date = $panel['date'];
                $lines = $panel['lines'];
                $search = $panel['search'];
                $page = $panel['page'];
                $data = $panel['data'];
                $error = $panel['error'];

                $currentServer = $servers[$serverKey] ?? null;
                $currentLogs = $currentServer['logs'] ?? [];
            @endphp

            <div class="panel-card">
                <div class="panel-header">
                    <h2>Cuadro {{ $index + 1 }}</h2>
                    <small>{{ $currentServer['nombre'] ?? 'Servidor no seleccionado' }}</small>
                </div>

                <div class="panel-body">

                    <details class="dropdown-panel" open>
                        <summary>
                            Configuración y filtros del cuadro {{ $index + 1 }}
                        </summary>

                        <div class="dropdown-content">
                            <form method="GET" action="{{ route('logs.remotos.split') }}" class="mini-form">
                                <input type="hidden" name="count" value="{{ $count }}">

                                @foreach($panels as $hiddenPanel)
                                    @if($hiddenPanel['index'] !== $index)
                                        <input type="hidden" name="panels[{{ $hiddenPanel['index'] }}][server]" value="{{ $hiddenPanel['serverKey'] }}">
                                        <input type="hidden" name="panels[{{ $hiddenPanel['index'] }}][log]" value="{{ $hiddenPanel['logKey'] }}">
                                        <input type="hidden" name="panels[{{ $hiddenPanel['index'] }}][date]" value="{{ $hiddenPanel['date'] }}">
                                        <input type="hidden" name="panels[{{ $hiddenPanel['index'] }}][lines]" value="{{ $hiddenPanel['lines'] }}">
                                        <input type="hidden" name="panels[{{ $hiddenPanel['index'] }}][search]" value="{{ $hiddenPanel['search'] }}">
                                        <input type="hidden" name="panels[{{ $hiddenPanel['index'] }}][page]" value="{{ $hiddenPanel['page'] }}">
                                    @endif
                                @endforeach

                                <input type="hidden" name="panels[{{ $index }}][page]" value="1">

                                <div>
                                    <label>Servidor</label>
                                    <select
                                        name="panels[{{ $index }}][server]"
                                        class="panel-server-select"
                                        data-panel="{{ $index }}"
                                    >
                                        @foreach($servers as $key => $server)
                                            <option value="{{ $key }}" @selected($serverKey === $key)>
                                                {{ $server['nombre'] ?? $key }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label>Log</label>
                                    <select
                                        name="panels[{{ $index }}][log]"
                                        class="panel-log-select"
                                        id="panelLogSelect{{ $index }}"
                                        data-panel="{{ $index }}"
                                    >
                                        @foreach($currentLogs as $key => $log)
                                            @php
                                                $logName = is_array($log) ? ($log['nombre'] ?? $key) : $key;
                                                $logType = is_array($log) ? ($log['type'] ?? 'fixed') : 'fixed';
                                            @endphp

                                            <option
                                                value="{{ $key }}"
                                                data-type="{{ $logType }}"
                                                @selected($logKey === $key)
                                            >
                                                {{ $logName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-row-2">
                                    <div class="panel-date-wrapper" id="panelDateWrapper{{ $index }}">
                                        <label>Fecha</label>
                                        <input type="date" name="panels[{{ $index }}][date]" value="{{ $date }}">
                                    </div>

                                    <div>
                                        <label>Líneas</label>
                                        <input
                                            type="number"
                                            name="panels[{{ $index }}][lines]"
                                            min="10"
                                            max="1000"
                                            value="{{ $lines }}"
                                        >
                                    </div>
                                </div>

                                <div>
                                    <label>Buscar en servidor</label>
                                    <input
                                        type="text"
                                        name="panels[{{ $index }}][search]"
                                        value="{{ $search }}"
                                        placeholder="ERROR, SQLSTATE, INFO, 500..."
                                    >
                                </div>

                                <button type="submit" class="btn">
                                    Consultar
                                </button>
                            </form>

                            <div class="quick-filters">
                                <span class="quick-filters-title">Filtros rápidos del cuadro {{ $index + 1 }}</span>

                                @foreach($quickFilters as $filter)
                                    @php
                                        $filterPanels = [];

                                        foreach ($panels as $panelItem) {
                                            $panelIndex = $panelItem['index'];

                                            $filterPanels[$panelIndex] = [
                                                'server' => $panelItem['serverKey'],
                                                'log' => $panelItem['logKey'],
                                                'date' => $panelItem['date'],
                                                'lines' => $panelItem['lines'],
                                                'search' => $panelItem['search'],
                                                'page' => $panelItem['page'],
                                            ];
                                        }

                                        $filterPanels[$index]['search'] = $filter['search'];
                                        $filterPanels[$index]['page'] = 1;
                                    @endphp

                                    <a class="filter-chip {{ $filter['class'] }}" href="{{ route('logs.remotos.split', [
                                        'count' => $count,
                                        'panels' => $filterPanels,
                                    ]) }}">
                                        {{ $filter['label'] }}
                                    </a>
                                @endforeach

                                @php
                                    $clearPanels = [];

                                    foreach ($panels as $panelItem) {
                                        $panelIndex = $panelItem['index'];

                                        $clearPanels[$panelIndex] = [
                                            'server' => $panelItem['serverKey'],
                                            'log' => $panelItem['logKey'],
                                            'date' => $panelItem['date'],
                                            'lines' => $panelItem['lines'],
                                            'search' => $panelItem['search'],
                                            'page' => $panelItem['page'],
                                        ];
                                    }

                                    $clearPanels[$index]['search'] = '';
                                    $clearPanels[$index]['page'] = 1;
                                @endphp

                                <a class="filter-chip clear" href="{{ route('logs.remotos.split', [
                                    'count' => $count,
                                    'panels' => $clearPanels,
                                ]) }}">
                                    Limpiar
                                </a>
                            </div>
                        </div>
                    </details>

                    @if($error)
                        <div class="panel-error">
                            {{ $error }}
                        </div>
                    @endif

                    {{-- @if($data)
                        <div class="panel-info">
                            <strong>Host:</strong> {{ $data['host'] ?? 'N/A' }} <br>
                            <strong>Log:</strong> {{ $data['log_name'] ?? $data['log_key'] ?? 'N/A' }} <br>
                            <strong>Búsqueda:</strong> {{ $data['search'] ?? 'Sin filtro' }} <br>
                            <strong>Archivo:</strong>
                            <span class="path">{{ $data['path'] ?? 'N/A' }}</span>
                        </div>
                    @endif --}}

                    @if(!empty($data['output'] ?? null))
                        <div class="local-search">
                            <label for="localSearch{{ $index }}">Buscar dentro del resultado</label>

                            <div class="local-search-row">
                                <input
                                    type="text"
                                    id="localSearch{{ $index }}"
                                    class="local-search-input"
                                    data-panel="{{ $index }}"
                                    value="{{ $search }}"
                                    placeholder="Resaltar palabra..."
                                >

                                <button
                                    type="button"
                                    class="btn-clear clear-local-search"
                                    data-panel="{{ $index }}"
                                >
                                    Limpiar
                                </button>
                            </div>

                            <span id="matchCount{{ $index }}" class="match-count">
                                Sin búsqueda local
                            </span>
                        </div>

                        <script type="application/json" id="rawLogJson{{ $index }}">
                            @json($data['output'] ?? '')
                        </script>

                        <pre class="log-box" id="logBox{{ $index }}"></pre>
                    @else
                        <div class="empty">
                            Sin resultados para este cuadro.
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    const servers = @json($servers);
</script>

<script src="{{ asset('js/logs-split.js') }}?v={{ filemtime(public_path('js/logs-split.js')) }}"></script>

</body>
</html>