<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumThreadController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ConsultationController;

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 👉 ROUTE KONSULTASI (DI SINI)
    Route::resource('consultations', ConsultationController::class);

    Route::resource('articles', ArticleController::class);
    Route::patch('articles/{article}/toggle-status', [ArticleController::class, 'toggleStatus'])->name('articles.toggleStatus');
    Route::patch('articles/{article}/toggle-featured', [ArticleController::class, 'toggleFeatured'])->name('articles.toggleFeatured');

    Route::prefix('forum')->group(function () {
        Route::get('/', [ForumThreadController::class, 'index'])->name('threads.index');
        Route::get('/create', [ForumThreadController::class, 'create'])->name('threads.create');
        Route::post('/', [ForumThreadController::class, 'store'])->name('threads.store');
        Route::get('/{id}', [ForumThreadController::class, 'show'])->name('threads.show');
        Route::get('/{id}/edit', [ForumThreadController::class, 'edit'])->name('threads.edit');
        Route::put('/{id}', [ForumThreadController::class, 'update'])->name('threads.update');
        Route::delete('/{id}', [ForumThreadController::class, 'destroy'])->name('threads.destroy');
        Route::post('/{threadId}/comment', [ForumCommentController::class, 'store'])->name('comments.store');
    });

    Route::delete('/comment/{id}', [ForumCommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/report/thread/{id}', [ReportController::class, 'reportThreadUser'])->name('report.thread');
    Route::post('/report/comment/{id}', [ReportController::class, 'reportCommentUser'])->name('report.comment');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::post('/report/thread/{id}', [ReportController::class, 'reportThreadAdmin'])->name('report.thread.admin');
    Route::delete('/thread/{id}', [ForumThreadController::class, 'destroy'])->name('admin.thread.delete');
    Route::patch('/thread/{id}/toggle', [ForumThreadController::class, 'toggleStatus'])->name('admin.thread.toggle');
    Route::patch('/thread/{id}/restore', [ForumThreadController::class, 'restore'])->name('threads.restore');
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::delete('/report/{id}', [ReportController::class, 'destroy'])->name('admin.report.delete');
    Route::get('/forum', [ForumThreadController::class, 'adminIndex'])->name('admin.forum.index');
});
