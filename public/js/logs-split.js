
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

    function renderLogsByServer(panelIndex, serverKey) {
        const logSelect = document.getElementById(`panelLogSelect${panelIndex}`);
        const server = servers[serverKey];

        if (!logSelect || !server || !server.logs) {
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

        toggleDateInput(panelIndex);
    }

    function toggleDateInput(panelIndex) {
        const logSelect = document.getElementById(`panelLogSelect${panelIndex}`);
        const dateWrapper = document.getElementById(`panelDateWrapper${panelIndex}`);

        if (!logSelect || !dateWrapper) {
            return;
        }

        const selectedOption = logSelect.options[logSelect.selectedIndex];
        const type = selectedOption ? selectedOption.dataset.type : 'fixed';

        dateWrapper.style.display = type === 'daily' ? 'block' : 'none';
    }

    document.querySelectorAll('.panel-server-select').forEach((select) => {
        select.addEventListener('change', function () {
            renderLogsByServer(this.dataset.panel, this.value);
        });
    });

    document.querySelectorAll('.panel-log-select').forEach((select) => {
        select.addEventListener('change', function () {
            toggleDateInput(this.dataset.panel);
        });
    });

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
            .replace(/\b(INFO)\b/gi, '<span class="log-word-info">$1</span>')
            .replace(/\b(DEBUG)\b/gi, '<span class="log-word-info">$1</span>')
            .replace(/\b(WARNING|WARN)\b/gi, '<span class="log-word-warning">$1</span>')
            .replace(/\b(ERROR)\b/gi, '<span class="log-word-error">$1</span>')
            .replace(/\b(ALERT)\b/gi, '<span class="log-word-alert">$1</span>')
            .replace(/\b(CRITICAL|EMERGENCY)\b/gi, '<span class="log-word-critical">$1</span>')
            .replace(/\b(SQLSTATE)\b/gi, '<span class="log-word-sqlstate">$1</span>')
            .replace(/\b(Exception|QueryException|PDOException|ErrorException|RuntimeException)\b/gi, '<span class="log-word-exception">$1</span>');

        return html;
    }

    function getRawLogText(panelIndex) {
        const rawLogJson = document.getElementById(`rawLogJson${panelIndex}`);

        if (!rawLogJson) {
            return '';
        }

        try {
            return JSON.parse(rawLogJson.textContent || '""');
        } catch (error) {
            return '';
        }
    }

    function renderLogSearch(panelIndex) {
        const logBox = document.getElementById(`logBox${panelIndex}`);
        const input = document.getElementById(`localSearch${panelIndex}`);
        const count = document.getElementById(`matchCount${panelIndex}`);

        if (!logBox || !input) {
            return;
        }

        const rawText = getRawLogText(panelIndex);
        const term = input.value || '';
        const total = countMatches(rawText, term);

        logBox.innerHTML = highlightLogText(rawText, term);

        if (count) {
            if (term.trim() === '') {
                count.textContent = 'Sin búsqueda local';
            } else {
                count.textContent = `${total} coincidencia${total === 1 ? '' : 's'}`;
            }
        }
    }

    document.querySelectorAll('.local-search-input').forEach((input) => {
        input.addEventListener('input', function () {
            renderLogSearch(this.dataset.panel);
        });
    });

    document.querySelectorAll('.clear-local-search').forEach((button) => {
        button.addEventListener('click', function () {
            const panelIndex = this.dataset.panel;
            const input = document.getElementById(`localSearch${panelIndex}`);

            if (input) {
                input.value = '';
                renderLogSearch(panelIndex);
                input.focus();
            }
        });
    });

    document.querySelectorAll('.panel-log-select').forEach((select) => {
        toggleDateInput(select.dataset.panel);
    });

    document.querySelectorAll('.local-search-input').forEach((input) => {
        renderLogSearch(input.dataset.panel);
    });