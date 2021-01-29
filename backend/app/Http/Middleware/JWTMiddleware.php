<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\ExpiredException;
use Illuminate\Support\Facades\DB;

class JWTMiddleware {
    public function handle($request, Closure $next, $guard = null) {
        $queryToken = $request->get('token');
        $token = str_replace('Bearer ', '', $request->header('authorization'));

        if ($queryToken) {
            $token = $queryToken;
        }

        if (!$token) {
            return response()->json(['message' => 'Token não informado.'], 401);
        }

        try {
            $credentials = JWT::decode($token, env('JWT_SECRET'), ['HS256']);
        } catch(ExpiredException $e) {
            return response()->json(['message' => 'Token expirado.'], 400);
        } catch(Exception $e) {
            return response()->json(['message' => 'Erro ao validar o Token.'], 400);
        }

        $user = DB::table('USUARIO')->where('ID_USUARIO', $credentials->sub)->first();

        $request->auth = $user;

        return $next($request);
    }
}
