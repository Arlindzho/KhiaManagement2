<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Dans routes/web.php (pas api.php)
Route::get('/test-ping', function() {
    return response()->json([
        'message' => 'API fonctionne via route web!', 
        'timestamp' => now()
    ]);
});

Route::get('/', function () {
    return view('welcome');
});

// Add a named login route for web redirects
Route::get('/login', function () {
    return response()->json(['message' => 'Veuillez utiliser le point de terminaison APU de connexion à /api/login'], 401);
})->name('login');

