<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsOwnProfile
{
    /**
     * Permite que cada usuário veja, edite e exclua apenas o próprio perfil.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        abort_unless((int) $request->route('id') === auth()->id(), 403);

        return $next($request);
    }
}
