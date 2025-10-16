<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpleTaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/simple', [SimpleTaskController::class, 'index'])->name('simple');
    Route::post('/simple', [SimpleTaskController::class, 'store']);
    Route::get('/Tasks/create', [SimpleTaskController::class, 'create'])->name('tasks.create');
    Route::delete('/tasks/{task}', [SimpleTaskController::class, 'destroy'])->name('tasks.destroy');
    Route::get('/tasks/{id}', [SimpleTaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{id}/edit', [SimpleTaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [SimpleTaskController::class, 'update'])->name('tasks.update');
    Route::post('/simple', [SimpleTaskController::class, 'update']);
});




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
