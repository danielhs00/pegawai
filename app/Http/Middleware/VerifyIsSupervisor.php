<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyIsSupervisor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user_id = $request->user()->role_id;
        $superVisorId = Role::where('role_name', 'supervisor')->first()->id;

        if ($user_id != $superVisorId) {
            toast('Gagal, Anda tidak memiliki akses ke halaman ini', 'error');
            return redirect()->route('home');
        }
        return $next($request);
    }
}
