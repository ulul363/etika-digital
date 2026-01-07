<?php

use App\Events\MyEvent;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumThreadController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ForumCommentController;

// Auth routes
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/pusher-test', function () {
    return view('pusher-test');
});

Route::get('/fire-event', function () {
    event(new MyEvent('Halo dari MyEvent 🔥'));
    return 'Event fired';
});

// Routes yang butuh auth
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('consultations', ConsultationController::class);
    Route::resource('articles', ArticleController::class);
    Route::patch('articles/{article}/toggle-status', [ArticleController::class, 'toggleStatus'])->name('articles.toggleStatus');
    Route::patch('articles/{article}/toggle-featured', [ArticleController::class, 'toggleFeatured'])->name('articles.toggleFeatured');
    Route::get('/consultations/create', [ConsultationController::class, 'create'])->name('consultations.create');
    Route::post('/consultations', [ConsultationController::class, 'store'])->name('consultations.store');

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

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::post('/report/thread/{id}', [ReportController::class, 'reportThreadAdmin'])->name('report.thread.admin');
    Route::delete('/thread/{id}', [ForumThreadController::class, 'destroy'])->name('admin.thread.delete');
    Route::patch('/thread/{id}/toggle', [ForumThreadController::class, 'toggleStatus'])->name('admin.thread.toggle');
    Route::patch('/thread/{id}/restore', [ForumThreadController::class, 'restore'])->name('threads.restore');
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::delete('/report/{id}', [ReportController::class, 'destroy'])->name('admin.report.delete');
    Route::get('/forum', [ForumThreadController::class, 'adminIndex'])->name('admin.forum.index');


    // Menampilkan semua user
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    // Menampilkan detail user
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('admin.users.show');
    // Menampilkan halaman edit user
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    // Update user
    Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    // Hapus user
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    Route::patch('users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    // Menambahkan route untuk mengupdate status user
    Route::patch('/admin/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('admin.users.updateStatus');

    Route::get('settings', [SettingsController::class, 'index'])->name('admin.settings.index');
    Route::patch('settings', [SettingsController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'role:konsultan'])->group(function () {
    // Konsultan ambil konsultasi
    Route::post('/consultation/{id}/take', [ConsultationController::class, 'take'])->name('consultation.take');

    // Konsultan jawab konsultasi
    Route::post('/consultation/{id}/answer', [ConsultationController::class, 'answer'])->name('consultation.answer');
});
