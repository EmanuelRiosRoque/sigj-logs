<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;
use phpseclib3\Net\SSH2;

class RemoteLogService
{
    public function read(string $serverKey, string $logKey, int $lines = 100, ?string $date = null): array
    {
        $server = $this->getServer($serverKey);
        $logConfig = $this->getLogConfig($server, $logKey);

        $path = $this->resolveLogPath($logConfig, $date);
        $lines = max(10, min($lines, 1000));

        $ssh = $this->connect($server);

        $command = $this->buildTailCommand($path, $lines);

        $output = $ssh->exec($command);
        $output = $this->cleanOutput($output);

        return [
            'server_key' => $serverKey,
            'server_name' => $server['nombre'],
            'host' => $server['host'],
            'log_key' => $logKey,
            'log_name' => $logConfig['nombre'] ?? $logKey,
            'path' => $path,
            'lines' => $lines,
            'date' => $date,
            'command' => $command,
            'exit_status' => $ssh->getExitStatus(),
            'output' => $output,
        ];
    }

    public function search(string $serverKey, string $logKey, string $search, int $lines = 200, ?string $date = null): array
    {
        $server = $this->getServer($serverKey);
        $logConfig = $this->getLogConfig($server, $logKey);

        $path = $this->resolveLogPath($logConfig, $date);
        $lines = max(10, min($lines, 1000));
        $search = trim($search);

        if ($search === '') {
            return $this->read($serverKey, $logKey, $lines, $date);
        }

        $ssh = $this->connect($server);

        $command = $this->buildSearchCommand($path, $search, $lines);

        $output = $ssh->exec($command);
        $output = $this->cleanOutput($output);

        return [
            'server_key' => $serverKey,
            'server_name' => $server['nombre'],
            'host' => $server['host'],
            'log_key' => $logKey,
            'log_name' => $logConfig['nombre'] ?? $logKey,
            'path' => $path,
            'lines' => $lines,
            'date' => $date,
            'search' => $search,
            'command' => $command,
            'exit_status' => $ssh->getExitStatus(),
            'output' => $output,
        ];
    }

    private function getServer(string $serverKey): array
    {
        $server = config("remote_logs.servers.$serverKey");

        if (! $server) {
            throw new Exception('Servidor no configurado.');
        }

        if (empty($server['host'])) {
            throw new Exception('El servidor no tiene host configurado.');
        }

        if (empty($server['user'])) {
            throw new Exception('El servidor no tiene usuario configurado.');
        }

        if (empty($server['password'])) {
            throw new Exception('El servidor no tiene contraseña configurada.');
        }

        return $server;
    }

    private function getLogConfig(array $server, string $logKey): array
    {
        if (! isset($server['logs'][$logKey])) {
            throw new Exception('El log solicitado no está permitido.');
        }

        $logConfig = $server['logs'][$logKey];

        if (is_string($logConfig)) {
            return [
                'nombre' => $logKey,
                'type' => 'fixed',
                'path' => $logConfig,
            ];
        }

        return $logConfig;
    }

    private function resolveLogPath(array $logConfig, ?string $date = null): string
    {
        $type = $logConfig['type'] ?? 'fixed';

        if ($type === 'fixed') {
            if (empty($logConfig['path'])) {
                throw new Exception('La ruta del log fijo está vacía.');
            }

            return $logConfig['path'];
        }

        if ($type === 'daily') {
            if (empty($logConfig['pattern'])) {
                throw new Exception('El patrón del log diario está vacío.');
            }

            $date = $date ?: now()->toDateString();

            if (! $this->isValidDate($date)) {
                throw new Exception('La fecha del log no es válida. Usa formato YYYY-MM-DD.');
            }

            return str_replace('{date}', $date, $logConfig['pattern']);
        }

        throw new Exception('Tipo de log no soportado.');
    }

    private function isValidDate(string $date): bool
    {
        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $date);

            return $parsed && $parsed->format('Y-m-d') === $date;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function connect(array $server): SSH2
    {
        $ssh = new SSH2(
            $server['host'],
            (int) ($server['port'] ?? 22),
            10
        );

        $ssh->setTimeout(20);

        if (! $ssh->login($server['user'], $server['password'])) {
            throw new Exception('No se pudo conectar por SSH al servidor.');
        }

        return $ssh;
    }

    private function buildTailCommand(string $path, int $lines): string
    {
        $safePath = escapeshellarg($path);

        return 'if [ -f ' . $safePath . ' ]; then '
            . 'tail -n ' . (int) $lines . ' -- ' . $safePath . '; '
            . 'else echo "No existe el archivo de log: ' . $path . '"; fi';
    }

    private function buildSearchCommand(string $path, string $search, int $lines): string
    {
        $safePath = escapeshellarg($path);
        $safeSearch = escapeshellarg($search);

        return 'if [ -f ' . $safePath . ' ]; then '
            . 'grep -i -- ' . $safeSearch . ' ' . $safePath . ' | tail -n ' . (int) $lines . '; '
            . 'else echo "No existe el archivo de log: ' . $path . '"; fi';
    }

    private function cleanOutput(?string $output): string
    {
        $output = $output ?? '';

        return collect(explode("\n", $output))
            ->reject(function ($line) {
                return str_contains($line, 'Could not chdir to home directory');
            })
            ->implode("\n");
    }
}