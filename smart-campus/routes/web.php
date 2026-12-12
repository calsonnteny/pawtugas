<?php
use App\Http\Controllers\{AuthController, DashboardController, LetterRequestController, NotificationController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/letters', [LetterRequestController::class, 'index'])->name('letters.index');
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/letters/create', [LetterRequestController::class, 'create'])->name('letters.create');
        Route::post('/letters', [LetterRequestController::class, 'store'])->name('letters.store');
        Route::post('/letters/{letter}/pay', [LetterRequestController::class, 'pay'])->name('letters.pay');
    });
    Route::get('/letters/{letter}', [LetterRequestController::class, 'show'])->name('letters.show');
    Route::patch('/letters/{letter}/status', [LetterRequestController::class, 'updateStatus'])
        ->middleware('role:admin,dosen')->name('letters.status');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
});
