<?php

use Inertia\Inertia;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Middleware\ConnecttoDB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\updateDatabaseENV;

Route::get('/', function () {
   
    if (env('SESSION_DRIVER') === 'array') {
        return redirect()->to('/');
    }
    if(env('SESSION_DRIVER') === 'database'){
        return redirect('/login');
    }
    if(env('SESSION_DRIVER') === 'file' && empty(env('DB_DATABASE')) || empty(env('DB_USERNAME')) || empty(env('DB_PASSWORD'))){
        return Inertia::render('UpdateENV');
    }
    if (env('DB_DATABASE') || env('DB_USERNAME') || env('DB_PASSWORD')) {
        return Inertia::render('UpdateENV', [
            'message' => 'Database does not exist!',
        ]);
    }
    
    return Inertia::render('UpdateENV');
})->middleware('connecttodb')->name('home');

Route::get('/login', function(){
    return Inertia::render('auth/Login', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
});

Route::post('/updateENV', [updateDatabaseENV::class, 'updateENVDatabase']);

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/settings.php';
