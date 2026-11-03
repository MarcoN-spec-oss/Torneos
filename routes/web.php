<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\PartidoController;
use App\Http\Controllers\TorneoController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

Route::view('/', 'welcome')->name('home');

Route::view('/mi-calendario', 'torneos.index')->name('mi-calendario');

Route::middleware(['auth'])->group(function () {

    Route::get('/mi-calendario', [CalendarioController::class, 'index'])->name('mi-calendario');
});

Route::get('/auto-login', function () {
    $user = User::first() ?? User::factory()->create([
        'email' => 'admin@torneos.com',
        'password' => bcrypt('12345678')
    ]);
    
    Auth::login($user);
    
    return redirect('/dashboard'); // Cambia '/dashboard' por la ruta principal de tu app
});

Route::middleware(['auth'])->group(function () {
    Route::get('/torneos/crear', [TorneoController::class, 'create'])->name('torneos.create');
    Route::post('/torneos', [TorneoController::class, 'store'])->name('torneos.store');
    Route::post('/torneos/{torneo}/equipos', [EquipoController::class, 'store'])->name('equipos.store');
    Route::post('/torneos/{torneo}/fixture', [TorneoController::class, 'generarFixture'])->name('torneos.fixture');
    Route::post('/torneos/{torneo}/avanzar', [TorneoController::class, 'avanzarRonda'])->name('torneos.avanzar');
    Route::put('/partidos/{partido}', [PartidoController::class, 'update'])->name('partidos.update');
});

Route::get('/torneos', [TorneoController::class, 'index'])->name('torneos.index');
Route::get('/torneos/{torneo}', [TorneoController::class, 'show'])->name('torneos.show');
Route::get('/equipos/{equipo}', [EquipoController::class, 'show'])->name('equipos.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
