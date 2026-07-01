<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticuloController; 
use App\Http\Controllers\Api\AuthController;       // <-- CORREGIDO: Faltaba importar
use App\Http\Controllers\Api\ProductoController;   // <-- CORREGIDO: Faltaba importar
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas Web
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/movil', function () {
    return '<h1>Estás navegando desde un celular 📱</h1>';
});

/*
|--------------------------------------------------------------------------
| Práctica 4: Middleware 'SoloCelular'
|--------------------------------------------------------------------------
*/
Route::middleware(['solo.celular'])->group(function () {
    Route::get('/inicio', function () {
        return 'Bienvenido desde una Computadora 💻';
    });

    Route::get('/perfil-pc', function () {
        return 'Perfil del usuario (Solo PC)';
    });

    Route::get('/configuracion', function () {
        return 'Configuración del sistema (Solo PC)';
    });
});

/*
|--------------------------------------------------------------------------
| Práctica 4: Middlewares de Rol (Admin y Editor)
|--------------------------------------------------------------------------
*/
Route::get('/admin/panel', function () {
    return view('admin.panel');
})->middleware(['auth', 'verificar.rol:admin'])->name('admin.panel');

Route::middleware(['auth', 'verificar.rol:editor'])->group(function () {
    Route::get('/editor/articulos', [ArticuloController::class, 'index']);
    Route::post('/editor/articulos', [ArticuloController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación Web (Laravel Breeze)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/perfil', function () {
        return view('perfil', ['user' => auth()->user()]);
    })->name('perfil');
});

/*
|--------------------------------------------------------------------------
| Práctica 5: Autenticación API con Laravel Sanctum
|--------------------------------------------------------------------------
| Nota: Añadimos el prefijo 'api/' para que las pruebas en Postman se hagan a 
| http://127.0.0.1:8000/api/login, api/perfil, etc. y no choquen con la web.
*/
/*
|--------------------------------------------------------------------------
| Práctica 5: Autenticación API con Laravel Sanctum
|--------------------------------------------------------------------------
*/
// Movemos login totalmente limpio para que ignore el CSRF web
Route::post('api/login', [AuthController::class, 'login'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class, \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

Route::middleware('auth:sanctum')->prefix('api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/perfil', [AuthController::class, 'perfil']);
    Route::apiResource('productos', ProductoController::class);
});

require __DIR__.'/auth.php';