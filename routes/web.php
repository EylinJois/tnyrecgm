<?php

use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionsController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/pertanyaan', [QuestionController::class, 'index'])->name('questions.index');
Route::get('/pertanyaan/{question}', [QuestionController::class, 'show'])->name('questions.show');
// Route::get('/pertanyaan/search-suggestions', [QuestionController::class, 'searchSuggestions'])
//     ->name('questions.suggestions');