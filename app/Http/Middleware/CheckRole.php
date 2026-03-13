<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            // Au lieu de abort(403), on redirige vers le bon dashboard
            return match(Auth::user()->role) {
                'student'         => redirect()->route('student.dashboard'),
                'teacher'         => redirect()->route('teacher.dashboard'),
                'department_head' => redirect()->route('department.dashboard'),
                default           => redirect()->route('login'),
            };
        }

        return $next($request);
    }
}