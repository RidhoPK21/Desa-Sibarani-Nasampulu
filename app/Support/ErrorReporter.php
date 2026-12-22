<?php

namespace App\Support;

use App\Models\ErrorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

// catat error 5xx ke tabel error_logs dan kembalikan id-nya sebagai error_id untuk dilaporkan user
final class ErrorReporter
{
    private const SENSITIVE_KEYS = ['password', 'password_confirmation', 'current_password', 'token', 'new_password'];

    public static function record(Throwable $e, Request $request, int $status = 500): ?string
    {
        $errorId = (string) Str::uuid();
        $frame = $e->getTrace()[0] ?? [];

        Log::error(sprintf(
            'Error in function %s in file %s : %s',
            $frame['function'] ?? 'unknown',
            basename($e->getFile()).':'.$e->getLine(),
            $e->getMessage()
        ), ['error_id' => $errorId, 'url' => $request->path(), 'user_id' => $request->user()?->getKey()]);

        try {
            $log = new ErrorLog([
                'method' => $request->method(),
                'status_code' => $status,
                'url' => Str::limit($request->fullUrl(), 2000, ''),
                'payload' => $request->except(self::SENSITIVE_KEYS),
                'message' => Str::limit($e->getMessage(), 5000),
                'exception' => $e::class,
                'stack_trace' => Str::limit($e->getTraceAsString(), 20000),
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
            ]);
            $log->id = $errorId;
            $log->user_id = $request->user()?->getKey();
            $log->save();
        } catch (Throwable $inner) {
            Log::error('Gagal menyimpan error log ke DB: '.$inner->getMessage(), ['error_id' => $errorId]);

            return null;
        }

        return $errorId;
    }
}
