<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureCcr2Access
{
    public function handle(Request $request, Closure $next): Response
    {
        $group = (string) ($request->user()?->ERMGRP ?? '');

        if ($group === '') {
            abort(403);
        }

        $granted = DB::connection('prd')
            ->table('prd.ZPR_ERMGRP')
            ->where('GRP', $group)
            ->where('SCODE', (string) config('ccr2.access_scode'))
            ->exists();

        abort_unless($granted, 403);

        return $next($request);
    }
}
