<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TandartsController;
use App\Http\Controllers\PatiëntController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tandarts', [App\Http\Controllers\TandartsController::class, 'index'])
->name('tandarts.index')
->middleware(['auth', 'role:tandarts,praktijkmanagement']);

Route::get('/patiënt', [App\Http\Controllers\PatiëntController::class, 'index'])
->name('patiënt.index')
->middleware(['auth', 'role:patiënt,praktijkmanagement']);

Route::get('/mondhygiënist', [App\Http\Controllers\MondhygiënistController::class, 'index'])
->name('mondhygiënist.index')
->middleware(['auth', 'role:mondhygiënist,praktijkmanagement']);

Route::get('/assistent', [App\Http\Controllers\AssistentController::class, 'index'])
->name('assistent.index')
->middleware(['auth', 'role:assistent,praktijkmanagement']);

Route::get('/praktijkmanagement', [App\Http\Controllers\PraktijkmanagementController::class, 'index'])
->name('praktijkmanagement.index')
->middleware(['auth', 'role:praktijkmanagement']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
