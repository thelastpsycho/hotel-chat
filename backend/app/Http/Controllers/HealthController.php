<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    /**
     * GET /health
     * Basic health check endpoint (INFRA-01)
     */
    public function index(Request $request)
    {
        $checks = [
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
            'version' => config('app.version', '1.0.0'),
        ];

        // Detailed health check (if requested)
        if ($request->query('detailed')) {
            $checks['checks'] = [
                'database' => $this->checkDatabase(),
                'storage' => $this->checkStorage(),
                'cache' => $this->checkCache(),
            ];
        }

        return response()->json($checks, 200);
    }

    /**
     * Check database connection
     */
    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'ok'];
        } catch (\Exception $e) {
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }

    /**
     * Check storage disk
     */
    private function checkStorage(): array
    {
        try {
            Storage::disk('local')->put('.healthcheck', 'ok');
            Storage::disk('local')->delete('.healthcheck');
            return ['status' => 'ok'];
        } catch (\Exception $e) {
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }

    /**
     * Check cache
     */
    private function checkCache(): array
    {
        try {
            cache()->put('healthcheck', 'ok', 10);
            cache()->get('healthcheck');
            return ['status' => 'ok'];
        } catch (\Exception $e) {
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }
}
