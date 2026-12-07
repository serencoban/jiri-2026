<?php

namespace App\Http\Middleware;

use App\Enums\EnumsAttendanceRole;
use App\Models\Attendance;
use App\Models\Jiri;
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
        $jiri = $request->route('jiri');
        $token = $request->query('token');
        $attendance = Attendance::query()
            ->where('jiri_id', $jiri->id)
            ->where('role', EnumsAttendanceRole::Evaluator->value)
            ->where('token', hash('sha256', $token))
            ->first();

        return $next($request);
    }
}
