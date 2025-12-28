<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MergeContactController;

Route::get('/', [ContactController::class, 'index']);
Route::get('/merge-contacts/list/{id}', [MergeContactController::class, 'index']);
Route::post('/merge-contact', [MergeContactController::class, 'merge']);

Route::resource('contacts', ContactController::class);
Route::post('/contacts/{id}/restore', [ContactController::class, 'restore']);
Route::delete('/contacts/{id}/delete', [ContactController::class, 'deletePermanently']);

