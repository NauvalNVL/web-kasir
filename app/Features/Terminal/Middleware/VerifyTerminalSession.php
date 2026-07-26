<?php

namespace App\Features\Terminal\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyTerminalSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('terminal_id')) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Terminal session not initialized.'], 403);
            }
            return redirect()->route('cashier.select_terminal');
        }

        return $next($request);
    }
}
