<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

use App\Http\Controllers\EstudianteController;
Route::get('/', [EstudianteController::class, 'index'])->name('home');
Route::post('estudiantes/bulk-destroy', [EstudianteController::class, 'bulkDestroy'])->name('estudiantes.bulk-destroy');
Route::resource('estudiantes', EstudianteController::class)->except(['show']);


Route::get('/welcome', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
