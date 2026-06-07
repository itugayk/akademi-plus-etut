<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/programlar', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programlar/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');

Route::get('/egitmenler', [PageController::class, 'instructors'])->name('instructors');
Route::get('/basarilarimiz', [PageController::class, 'success'])->name('success');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/kayit', [PageController::class, 'apply'])->name('apply');
Route::get('/iletisim', [PageController::class, 'contact'])->name('contact');
