<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes(['verify' => true]); 

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::post('/notes/{note}/pin', [App\Http\Controllers\NoteController::class, 'togglePin'])->name('notes.pin');
    Route::post('/notes/{note}/labels', [App\Http\Controllers\NoteController::class, 'toggleLabel']);
    Route::post('/notes/{note}/password', [App\Http\Controllers\NoteController::class, 'updatePassword']);
    Route::post('/notes/{note}/share', [App\Http\Controllers\NoteController::class, 'share']);
    
    Route::get('/notes/{note}/unlock', [App\Http\Controllers\NoteController::class, 'unlockForm'])->name('notes.unlockForm');
    Route::post('/notes/{note}/unlock', [App\Http\Controllers\NoteController::class, 'unlock'])->name('notes.unlock');

    Route::resource('notes', App\Http\Controllers\NoteController::class);

    Route::get('/labels', [App\Http\Controllers\LabelController::class, 'index'])->name('labels.index');
    Route::post('/labels', [App\Http\Controllers\LabelController::class, 'store'])->name('labels.store');
    Route::put('/labels/{label}', [App\Http\Controllers\LabelController::class, 'update'])->name('labels.update');
    Route::delete('/labels/{label}', [App\Http\Controllers\LabelController::class, 'destroy'])->name('labels.destroy');
});