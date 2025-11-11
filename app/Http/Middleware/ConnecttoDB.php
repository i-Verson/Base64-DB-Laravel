<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\Response;

class ConnecttoDB
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (env('SESSION_DRIVER') === 'file') {
                return $next($request);
            }
            if (env('SESSION_DRIVER') == 'array') {
                $connectionOk = false;
                try {
                    DB::connection('sqlsrv')->getPdo();
                    $connectionOk = true;
                    
                } catch (Exception $e) {
                    $connectionOk = false;
                    Log::error('Database connection failed: ' . $e->getMessage());
                }
                $envPath = app()->environmentFilePath();
                $envContent = file_get_contents($envPath);
                if ($connectionOk) {
                    $db = 'database';
                } else {
                    $db = 'file';
                }
                $envContent = preg_replace('/SESSION_DRIVER=.*/', 'SESSION_DRIVER=' . $db, $envContent);
                file_put_contents($envPath, $envContent);
                
                Artisan::call('config:clear');
                Artisan::call('cache:clear');
                Artisan::call('route:clear');
                Artisan::call('view:clear');
                Artisan::call('optimize:clear');
                return Inertia::location(route('home'));
            }
        } catch (Exception $e) {
            $envPath = app()->environmentFilePath();
            $envContent = file_get_contents($envPath);
            $db = 'file';
            $envContent = preg_replace('/SESSION_DRIVER=.*/', 'SESSION_DRIVER=' . $db, $envContent);
            file_put_contents($envPath, $envContent);
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            Artisan::call('optimize:clear');
                return Inertia::location(route('home'));
        }
        return $next($request);
    }
}
