<?php

use App\Http\Controllers\EvaluatorController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.welcome')->name('home');
Route::middleware('auth')->group(function () {
    Route::livewire('/epreuves', 'pages::admin.epreuves.index')->name('epreuves');
    Route::livewire('/contacts', 'pages::admin.contacts.index')->name('contacts');
    Route::livewire('/projects', 'pages::admin.projets.index')->name('projects');
    Route::livewire('/profile', 'pages::admin.profile.index')->name('profile');
    Route::livewire('/epreuves/{jiri}', 'pages::admin.epreuves.show')->name('epreuves.show');

    Route::livewire('/epreuves/{jiri}/students/{student}', 'pages::admin.epreuves.students.index')->name('students.index');
    Route::livewire('/epreuves/{jiri}/evaluators/{evaluator}', 'pages::admin.epreuves.evaluators.index')->name('evaluators.index');

    Route::livewire('/epreuves/{jiri}/students/{student}/evaluators/{evaluator}', 'pages::admin.epreuves.students.show')->name('students.show');
    Route::livewire('/epreuves/{jiri}/evaluators/{evaluator}/students/{student}', 'pages::admin.epreuves.evaluators.show')->name('evaluators.show');
    Route::livewire('/epreuves/{jiri}/students/{student}/evaluators/{evaluator}/edit', 'pages::admin.epreuves.students.edit')->name('evaluations.edit');

    Route::post('/send-invitation', [InvitationController::class, 'send'])->name('send-invitation');
});

Route::middleware(['token_active'])->prefix('evaluation')->group(function () {
    Route::livewire('/evaluated', 'pages::evaluation.epreuves.index')->name('evaluation.evaluated.index');
    Route::livewire('/evaluated/{student}', 'pages::evaluation.epreuves.show')->name('evaluation.evaluated.show');
});
