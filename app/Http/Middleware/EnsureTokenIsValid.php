<?php

namespace App\Http\Middleware;

use App\Enums\EnumsAttendanceRole;
use App\Models\Attendance;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->query('token');

        abort_unless(is_string($token) && $token !== '', 403);

        $attendance = Attendance::query()
            ->where('token', $token)
            ->where('role', EnumsAttendanceRole::Evaluator->value)
            ->firstOrFail();

        if ($attendance->jiri->status !== 'ongoing') {
            return response()->view('pages.evaluation.unavailable', [
                'jiri' => $attendance->jiri,
            ], 403);
        }

        return $next($request);
    }
}
