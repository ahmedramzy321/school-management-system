<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\QueryLog;
use InvalidArgumentException;
use Throwable;

class QueryConsoleService
{
    protected array $blocked = [
        'INSERT','UPDATE','DELETE','DROP','ALTER','CREATE','TRUNCATE',
        'EXEC','EXECUTE','MERGE','GRANT','REVOKE','REPLACE','RENAME','MODIFY',
    ];

    public function execute(string $sql, string $connection = 'mysql', ?int $userId = null): array
    {
        $sql = trim(rtrim($sql, ';'));
        $this->guard($sql);

        if (!in_array($connection, ['mysql','sqlsrv'], true)) {
            throw new InvalidArgumentException('Invalid connection.');
        }

        $start = microtime(true);
        try {
            $rows  = DB::connection($connection)->select($sql);
            $ms    = (int) ((microtime(true) - $start) * 1000);
            $count = is_array($rows) ? count($rows) : 0;

            QueryLog::create([
                'user_id'           => $userId,
                'connection'        => $connection,
                'query'             => $sql,
                'execution_time_ms' => $ms,
                'rows_returned'     => $count,
                'status'            => 'success',
            ]);

            return [
                'success'           => true,
                'rows'              => $rows,
                'count'             => $count,
                'execution_time_ms' => $ms,
            ];
        } catch (Throwable $e) {
            $ms = (int) ((microtime(true) - $start) * 1000);
            QueryLog::create([
                'user_id'           => $userId,
                'connection'        => $connection,
                'query'             => $sql,
                'execution_time_ms' => $ms,
                'rows_returned'     => 0,
                'status'            => 'failed',
                'error'             => $e->getMessage(),
            ]);
            return ['success' => false, 'error' => $e->getMessage(), 'execution_time_ms' => $ms];
        }
    }

    protected function guard(string $sql): void
    {
        $normalized = strtoupper(preg_replace('/\s+/', ' ', $sql));

        if (!str_starts_with(ltrim($normalized), 'SELECT') && !str_starts_with(ltrim($normalized), 'WITH')) {
            throw new InvalidArgumentException('Only SELECT statements are permitted.');
        }
        foreach ($this->blocked as $kw) {
            if (preg_match('/(?<![A-Z_])' . $kw . '(?![A-Z_])/', $normalized)) {
                throw new InvalidArgumentException("Blocked keyword detected: {$kw}");
            }
        }
        if (substr_count($sql, ';') > 0) {
            throw new InvalidArgumentException('Multiple statements are not allowed.');
        }
    }
}
