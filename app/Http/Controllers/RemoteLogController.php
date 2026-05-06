<?php

namespace App\Http\Controllers;

use App\Services\RemoteLogService;
use Illuminate\Http\Request;

class RemoteLogController extends Controller
{
    public function index(Request $request, RemoteLogService $remoteLogService)
    {
        $serverKey = $request->get('server', 'front_civil');
        $logKey = $request->get('log', 'laravel');
        $lines = (int) $request->get('lines', 100);
        $search = trim($request->get('search', ''));
        $date = $request->get('date', now()->toDateString());

        $servers = config('remote_logs.servers');

        if (! isset($servers[$serverKey])) {
            $serverKey = array_key_first($servers);
        }

        if (! isset($servers[$serverKey]['logs'][$logKey])) {
            $logKey = array_key_first($servers[$serverKey]['logs']);
        }

        $data = null;
        $error = null;

        try {
            if ($search !== '') {
                $data = $remoteLogService->search($serverKey, $logKey, $search, $lines, $date);
            } else {
                $data = $remoteLogService->read($serverKey, $logKey, $lines, $date);
            }
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }

        return view('remote-logs.index', [
            'servers' => $servers,
            'serverKey' => $serverKey,
            'logKey' => $logKey,
            'lines' => $lines,
            'search' => $search,
            'date' => $date,
            'data' => $data,
            'error' => $error,
        ]);
    }

    public function split(Request $request, RemoteLogService $remoteLogService)
    {
        $servers = config('remote_logs.servers', []);

        $count = (int) $request->get('count', 1);
        $count = max(1, min($count, 4));

        $serverKeys = array_keys($servers);
        $inputPanels = $request->get('panels', []);

        $panels = [];

        for ($i = 0; $i < $count; $i++) {
            $defaultServerKey = $serverKeys[$i] ?? ($serverKeys[0] ?? null);

            $serverKey = $inputPanels[$i]['server'] ?? $defaultServerKey;

            if (! isset($servers[$serverKey])) {
                $serverKey = $serverKeys[0] ?? null;
            }

            $currentLogs = $servers[$serverKey]['logs'] ?? [];
            $logKeys = array_keys($currentLogs);

            $logKey = $inputPanels[$i]['log'] ?? ($logKeys[0] ?? null);

            if (! isset($currentLogs[$logKey])) {
                $logKey = $logKeys[0] ?? null;
            }

            $date = $inputPanels[$i]['date'] ?? now()->toDateString();
            $lines = max(10, min((int) ($inputPanels[$i]['lines'] ?? 100), 1000));
            $search = trim($inputPanels[$i]['search'] ?? '');
            $page = max(1, (int) ($inputPanels[$i]['page'] ?? 1));

            $data = null;
            $error = null;

            try {
                if ($serverKey && $logKey) {
                    if ($search !== '') {
                        $data = $remoteLogService->search($serverKey, $logKey, $search, $lines, $date, $page);
                    } else {
                        $data = $remoteLogService->read($serverKey, $logKey, $lines, $date, $page);
                    }
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }

            $panels[] = [
                'index' => $i,
                'serverKey' => $serverKey,
                'logKey' => $logKey,
                'date' => $date,
                'lines' => $lines,
                'search' => $search,
                'page' => $page,
                'data' => $data,
                'error' => $error,
            ];
        }

        return view('remote-logs.split', [
            'servers' => $servers,
            'count' => $count,
            'panels' => $panels,
        ]);
    }
}