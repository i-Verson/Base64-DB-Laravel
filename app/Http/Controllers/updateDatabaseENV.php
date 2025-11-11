<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;

class updateDatabaseENV extends Controller
{
    public function updateENVDatabase(Request $request)
    {
        try {
            $envPath = app()->environmentFilePath();
            $envContent = file_get_contents($envPath);
            $db = 'array';

            $base64host = base64_encode($request->hostname);
            $base64port = base64_encode($request->portnumber);
            $base64database = base64_encode($request->databasename);
            $base64user = base64_encode($request->username);
            $base64password = base64_encode($request->password);

            $envContent = preg_replace('/DB_HOST=.*/', 'DB_HOST=' . $base64host, $envContent);
            $envContent = preg_replace('/DB_PORT=.*/', 'DB_PORT=' . $base64port, $envContent);
            $envContent = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=' . $base64database, $envContent);
            $envContent = preg_replace('/DB_USERNAME=.*/', 'DB_USERNAME=' . $base64user, $envContent);
            $envContent = preg_replace('/DB_PASSWORD=.*/', 'DB_PASSWORD=' . $base64password, $envContent);

            $envContent = preg_replace('/SESSION_DRIVER=.*/', 'SESSION_DRIVER='. $db, $envContent);

            file_put_contents($envPath, $envContent);

            Artisan::call('optimize:clear');
            return redirect()->to('/');
        } catch (Exception $e) {
            return response()->json([
                'statusCode' => 500,
                'message' => 'SERVER ERROR',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
