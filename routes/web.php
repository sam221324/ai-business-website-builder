<?php

use App\Http\Controllers\BuilderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BuilderController::class, 'index'])->name('builder.index');
Route::post('/analyze', [BuilderController::class, 'analyze'])->name('builder.analyze');
Route::post('/generate', [BuilderController::class, 'generate'])->name('builder.generate');
Route::get('/edit/{website}', [BuilderController::class, 'edit'])->name('builder.edit');
Route::post('/edit/{website}/section', [BuilderController::class, 'updateSection'])->name('builder.section.update');
Route::post('/edit/{website}/regenerate', [BuilderController::class, 'regenerateSection'])->name('builder.section.regenerate');
Route::post('/edit/{website}/publish', [BuilderController::class, 'publish'])->name('builder.publish');
Route::get('/site/{slug}', [BuilderController::class, 'showPublic'])->name('builder.public');
