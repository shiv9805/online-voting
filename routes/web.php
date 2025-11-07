<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\CandidateRequestController;

Route::get('/', [VotingController::class, 'login'])->name('vote.login');
Route::post('/login', [VotingController::class, 'doLogin'])->name('vote.login.submit');
Route::get('/vote', [VotingController::class, 'index'])->name('vote.index');
Route::post('/vote/store', [VotingController::class, 'store'])->name('vote.store');
Route::get('/logout', [VotingController::class, 'logout'])->name('vote.logout');

//  Candidate request routes
Route::get('/candidate/request', [CandidateRequestController::class, 'create'])->name('candidate.request');
Route::post('/candidate/request', [CandidateRequestController::class, 'store'])->name('candidate.request.store');

//  Admin login/logout routes
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

//  Protected admin area (requires admin middleware)
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Candidate Management (Approved candidates)
    Route::get('/admin/candidates', [CandidateController::class, 'index'])->name('candidates.index');
    Route::get('/admin/candidates/create', [CandidateController::class, 'create'])->name('candidates.create');
    Route::post('/admin/candidates', [CandidateController::class, 'store'])->name('candidates.store');
    Route::get('/admin/candidates/{id}/edit', [CandidateController::class, 'edit'])->name('candidates.edit');
    Route::put('/admin/candidates/{id}', [CandidateController::class, 'updateCandidate'])->name('candidates.updateCandidate');
    Route::delete('/admin/candidates/{id}', [CandidateController::class, 'destroy'])->name('candidates.destroy');

    // Candidate request approval/rejection
    Route::post('/admin/candidates/{id}/action', [CandidateController::class, 'update'])->name('candidates.update');
});
