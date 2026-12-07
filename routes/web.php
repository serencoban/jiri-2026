<?php

use App\Http\Controllers\EvaluatorController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::livewire('/', 'pages::admin.epreuves.index')->name('epreuves');
    Route::livewire('/contacts', 'pages::admin.contacts.index')->name('contacts');
    Route::livewire('/projects', 'pages::admin.projets.index')->name('projects');
    Route::livewire('/profile', 'pages::admin.profile.index')->name('profile');
    Route::livewire('/epreuves/{jiri}', 'pages::admin.epreuves.show')->name('epreuves.show');

    Route::livewire('/epreuves/{jiri}/students/{student}', 'pages::admin.epreuves.students.index')->name('students.index');
    Route::livewire('/epreuves/{jiri}/evaluators/{evaluator}', 'pages::admin.epreuves.evaluators.index')->name('evaluators.index');

    Route::livewire('/epreuves/{jiri}/students/{student}/evaluators/{evaluator}', 'pages::admin.epreuves.students.show')->name('students.show.show');
    Route::livewire('/epreuves/{jiri}/evaluators/{evaluator}/students/{student}', 'pages::admin.epreuves.evaluators.show')->name('evaluators.show');

    Route::livewire('/evaluators', 'pages::evaluators.epreuves.index')->name('evaluator.epreuves.index');
    Route::livewire('/evaluators/{jiri}/students/{student}', 'pages::evaluators.epreuves.show')->name('evaluator.epreuves.show');

    Route::post('/send-invitation', [InvitationController::class, 'send'])->name('send-invitation');
});
