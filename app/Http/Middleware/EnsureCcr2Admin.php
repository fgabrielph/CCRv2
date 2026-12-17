<?php

namespace App\Http\Middleware;

use App\Models\Ccr2Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCcr2Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = (string) ($request->user()?->USERID ?? '');

        if ($userId === '') {
            abort(403);
        }

        $isAdmin = Ccr2Admin::query()->where('USERID', $userId)->exists();

        abort_unless($isAdmin, 403);

        return $next($request);
    }
}
