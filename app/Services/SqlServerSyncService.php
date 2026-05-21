<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\{SyncLog, FailedSync};
use Throwable;

class SqlServerSyncService
{
    public function testConnection(): array
    {
        try {
            DB::connection('sqlsrv')->getPdo();
            return ['status' => 'ok', 'message' => 'SQL Server reachable.'];
        } catch (Throwable $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function fetchStudents(int $limit = 100): array
    {
        return DB::connection('sqlsrv')->table('students')->limit($limit)->get()->toArray();
    }

    public function fetchTeachers(int $limit = 100): array
    {
        return DB::connection('sqlsrv')->table('teachers')->limit($limit)->get()->toArray();
    }

    public function syncStudents(): SyncLog
    {
        $log = SyncLog::create([
            'entity' => 'students',
            'direction' => 'sqlsrv_to_mysql',
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $rows = $this->fetchStudents(1000);
            $count = 0;
            foreach ($rows as $row) {
                // Map & upsert via Eloquent here
                $count++;
            }
            $log->update([
                'status' => 'success',
                'records_processed' => $count,
                'finished_at' => now(),
            ]);
        } catch (Throwable $e) {
            FailedSync::create([
                'entity'  => 'students',
                'payload' => [],
                'error'   => $e->getMessage(),
            ]);
            $log->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => $e->getMessage(),
            ]);
            Log::error('SQL Server sync failed', ['error' => $e->getMessage()]);
        }
        return $log;
    }
}
