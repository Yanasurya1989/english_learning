<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;


Route::get('/', function () {
    return redirect()->route('quiz.level1.start');
});

// ================= LEVEL 1 =================
Route::get('/quiz/level1/start', [QuizController::class, 'level1Start'])->name('quiz.level1.start');

// RESULT HARUS DI ATAS PARAM
Route::get('/quiz/level1/result', [QuizController::class, 'level1Result'])->name('quiz.level1.result');
Route::get('/quiz/level1/{number}', [QuizController::class, 'level1Show'])
    ->whereNumber('number')
    ->name('quiz.level1.show');

Route::post('/quiz/level1/{number}', [QuizController::class, 'level1Answer'])
    ->whereNumber('number')
    ->name('quiz.level1.answer');


// ================= LEVEL 2 =================
Route::get('/quiz/start', [QuizController::class, 'start'])->name('quiz.start');
Route::get('/quiz/{number}', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/quiz/{number}', [QuizController::class, 'answer'])->name('quiz.answer');
Route::get('/quiz-result', [QuizController::class, 'result'])->name('quiz.result');
