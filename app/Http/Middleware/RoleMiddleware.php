<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class RoleMiddleware { public function handle(Request $request, Closure $next, string ...$roles) { $user=$request->user(); if(!$user || !$user->hasAnyRole($roles)) abort(403,'Vous ne disposez pas des autorisations nécessaires.'); return $next($request); } }
