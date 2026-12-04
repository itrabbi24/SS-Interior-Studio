<?php

namespace App\Support;

use App\Models\ErrorLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Stores server errors (5xx) in the error_logs table + a dedicated daily log file (storage/logs/errors-*.log),
 * and remembers a short reference for the current request so the error page / JSON can show it.
 * 4xx (not found, unauthorized, validation...) are normal traffic and are not stored.
 */
class ErrorReporter
{
    public static ?string $ref = null;

    public static function report(Throwable $e): void
    {
        $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
        if ($status < 500) {
            return;
        }
        self::$ref = strtoupper(Str::random(8));
        $req = request();

        $row = [
            'ref' => self::$ref,
            'status' => $status,
            'type' => get_class($e),
            'message' => Str::limit($e->getMessage(), 2000),
            'file' => Str::after($e->getFile(), base_path().DIRECTORY_SEPARATOR),
            'line' => $e->getLine(),
            'method' => $req?->method(),
            'url' => $req?->fullUrl(),
            'ip' => $req?->ip(),
            'user_id' => $req?->user()?->id,
            'user_agent' => Str::limit((string) $req?->userAgent(), 500),
        ];

        Log::build(['driver' => 'daily', 'path' => storage_path('logs/errors.log'), 'days' => 30])
            ->error("[{$row['ref']}] {$row['type']}: {$row['message']}", $row);

        try {
            ErrorLog::create($row + ['trace' => Str::limit($e->getTraceAsString(), 20000)]);
        } catch (Throwable) {
            // DB may be the thing that failed; the log file above still has it.
        }
    }
}
