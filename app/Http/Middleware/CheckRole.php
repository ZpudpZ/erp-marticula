<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ... $roles): Response
    {
        //Usuario logueado
        if(!Auth::check()) {
            return redirect('/login');
        }
        //Roles permitidos
        if (!in_array(Auth::user()->rol, $roles)) {
            abort(403, 'Acceso denegado. Nivel de autorizacion insuficiente para esta area.');
        }

        return $next($request);
    }
}
