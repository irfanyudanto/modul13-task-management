<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Menampilkan halaman utama
Route::get('/', [TaskController::class, 'index']);

// Menambahkan task
Route::post('/tasks', [TaskController::class, 'store']);

// Menampilkan halaman edit
Route::get('/tasks/{id}/edit', [TaskController::class, 'edit']);

// Memperbarui task
Route::put('/tasks/{id}', [TaskController::class, 'update']);

// Menghapus task
Route::delete('/tasks/{id}', [TaskController::class, 'delete']);
