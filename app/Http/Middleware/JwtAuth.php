<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class JwtAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = session('jwt_token');

        // Periksa apakah token tersedia
        if (!$token) {
            return redirect('/login');
        }

        // Periksa validitas token melalui API JWT
        $response = Http::withToken($token)
            ->acceptJson()
            ->get('http://127.0.0.1:8001/api/profile');
        

        // Jika token tidak valid atau kedaluwarsa
        if (!$response->successful()) {
            session()->forget('jwt_token');

            return redirect('/login')
                ->withErrors([
                    'email' => 'Sesi login berakhir. Silakan login kembali.'
                ]);
        }

        return $next($request);
    }
}
